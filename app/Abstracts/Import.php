<?php

namespace App\Abstracts;

use App\Abstracts\Http\FormRequest;
use App\Events\Import\RowPreparing;
use App\Traits\Import as ImportHelper;
use App\Traits\Sources;
use App\Utilities\Date;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithLimit;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

abstract class Import implements HasLocalePreference, ShouldQueue, SkipsEmptyRows, WithChunkReading, WithHeadingRow, WithLimit, WithMapping, WithValidation, ToModel
{
    use Importable, ImportHelper, Sources;

    public $user;

    public $model;

    public $request_class = null;

    public $with_trashed = false;

    // Whether the rows are refused HTML the firewall refuses in the forms, see checkHtml()
    public $check_html = true;

    // Whether the rows of a sheet are validated before any sheet of its file is saved. The sheets are saved one by
    // one, so a later one that fails leaves the records of the earlier ones without it
    public $validate_before_import = false;

    public $columns = [];

    public $has_row = null;

    public function __construct()
    {
        $this->user = user();
    }

    public function map($row): array
    {
        // Uploaded files may contain invalid UTF-8 (e.g. latin-1 bytes), which breaks
        // the queue payload encoding and the insert. Sanitise the values up front.
        $row = $this->sanitizeRowEncoding($row);

        $row = $this->restoreEscapedValues($row);

        // Names are plain text, as the forms keep them, not markup from the file
        if (isset($row['name']) && is_string($row['name'])) {
            $row['name'] = strip_tags($row['name']);
        }

        $row['company_id'] = company_id();

        // created_by is equal to the owner id. Therefore, the value in export is owner email.
        $row['created_by'] = $this->getCreatedById($row);

        $row['created_from'] = $this->getSourcePrefix() . 'import';

        // Make enabled field integer
        if (isset($row['enabled'])) {
            $row['enabled'] = (int) $row['enabled'];
        }

        // Make reconciled field integer
        if (isset($row['reconciled'])) {
            $row['reconciled'] = (int) $row['reconciled'];
        }

        $date_fields = ['paid_at', 'invoiced_at', 'billed_at', 'due_at', 'issued_at', 'transferred_at'];
        foreach ($date_fields as $date_field) {
            if (!isset($row[$date_field])) {
                continue;
            }

            try {
                $row[$date_field] = is_numeric($row[$date_field]) 
                                    ? Date::parse(ExcelDate::excelToDateTimeObject($row[$date_field]))
                                            ->format('Y-m-d H:i:s')
                                    : Date::parseWithFallbackLocales($row[$date_field], null, [$this->preferredLocale()])
                                            ->format('Y-m-d H:i:s');
            } catch (InvalidFormatException | \Exception $e) {
                Log::info($e->getMessage());
            }
        }

        $event = new RowPreparing($this, $row);

        event($event);

        return $event->row;
    }

    /**
     * Convert any string value that is not valid UTF-8 so it can be encoded safely.
     */
    public function sanitizeRowEncoding(array $row): array
    {
        foreach ($row as $key => $value) {
            if (! is_string($value) || mb_check_encoding($value, 'UTF-8')) {
                continue;
            }

            $row[$key] = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        return $row;
    }

    /**
     * Take back the apostrophe the export puts before the values a spreadsheet may read as a formula, like the "+"
     * of a phone number or the "-" of a description. The values that start with one on their own, like "'t Hof",
     * are kept.
     */
    public function restoreEscapedValues(array $row): array
    {
        foreach ($row as $key => $value) {
            if (is_string($value) && preg_match('/^\'\s*[=+\-@]/', $value)) {
                $row[$key] = substr($value, 1);
            }
        }

        return $row;
    }

    public function rules(): array
    {
        return [];
    }

    /**
     * You can override this method to add custom rules for each row.
     */
    public function prepareRules(array $rules): array
    {
        return $rules;
    }

    /**
     * Validate each row data.
     *
     * @param \Illuminate\Validation\Validator $validator
     * @throws ValidationException
     */
    public function withValidator($validator)
    {
        $this->checkHtml($validator);

        $condition = class_exists($this->request_class)
                    ? ! ($request = new $this->request_class) instanceof FormRequest
                    : true;

        if ($condition) {
            return;
        }

        foreach ($validator->getData() as $row => $data) {
            $request->initialize(request: $data);

            $rules = $this->prepareRules($request->rules());

            try {
                Validator::make($data, $rules)->validate();
            } catch (ValidationException $e) {
                foreach ($e->validator->failed() as $attribute => $value) {
                    foreach ($value as $rule => $params) {
                        if ($rule === 'In' && !empty($params)) {
                            $actual_value = $data[$attribute] ?? 'null';
                            $expected_values = implode(', ', $params);
                            $custom_message = trans('validation.in_detailed', [
                                'attribute' => $attribute,
                                'value' => $actual_value,
                                'values' => $expected_values
                            ]);
                            $validator->errors()->add($row . '.' . $attribute, $custom_message);
                        } else {
                            $validator->addFailure($row . '.' . $attribute, $rule, $params);
                        }
                    }
                }

                throw new ValidationException($validator);
            }
        }
    }

    /**
     * Refuse the rows with the HTML the firewall refuses in the forms, like an event attribute or a script tag.
     * The firewall checks the fields of the requests only, so the rows of a file would reach the records without
     * it. Text like "Smith & Co" or "A < B" is kept, as it is in the forms.
     *
     * @param \Illuminate\Validation\Validator $validator
     * @throws ValidationException
     */
    public function checkHtml($validator): void
    {
        if (! $this->check_html || ! config('firewall.middleware.xss.enabled')) {
            return;
        }

        $patterns = config('firewall.middleware.xss.patterns', []);
        $only = config('firewall.middleware.xss.inputs.only', []);
        $except = config('firewall.middleware.xss.inputs.except', []);

        $failed = false;

        foreach ($validator->getData() as $row => $data) {
            foreach (Arr::dot((array) $data) as $attribute => $value) {
                if (! is_string($value) || ($value === '')) {
                    continue;
                }

                $field = Str::afterLast($attribute, '.');

                if ((! empty($only) && ! in_array($field, $only)) || in_array($field, $except)) {
                    continue;
                }

                foreach ($patterns as $pattern) {
                    if (! preg_match($pattern, $value)) {
                        continue;
                    }

                    $validator->addFailure($row . '.' . $attribute, 'not_regex');

                    $failed = true;

                    break;
                }
            }
        }

        if ($failed) {
            throw new ValidationException($validator);
        }
    }

    public function chunkSize(): int
    {
        return config('excel.imports.chunk_size');
    }

    public function limit(): int
    {
        return config('excel.imports.row_limit');
    }

    public function isNotValid($row)
    {
        return Validator::make($row, $this->rules())->fails();
    }

    public function isEmpty($row, $fields)
    {
        $fields = Arr::wrap($fields);

        foreach ($fields as $field) {
            if (!empty($row[$field])) {
                continue;
            }

            return true;
        }

        return false;
    }

    public function preferredLocale()
    {
        return $this->user->locale;
    }

    protected function replaceForBatchRules(array $rules): array
    {
        $dependent_rules = [
            'after:',
            'after_or_equal:',
            'before:',
            'before_or_equal:',
            'different:',
            'exclude_if:',
            'exclude_unless:',
            'gt:',
            'gte:',
            'in_array:',
            'lt:',
            'lte:',
            'prohibited_if:',
            'prohibited_unless:',
            'required_if:',
            'required_unless:',
            'required_with:',
            'required_with_all:',
            'required_without:',
            'required_without_all:',
            'same:',
        ];

        $batch_rules = [
            'after:*.',
            'after_or_equal:*.',
            'before:*.',
            'before_or_equal:*.',
            'different:*.',
            'exclude_if:*.',
            'exclude_unless:*.',
            'gt:*.',
            'gte:*.',
            'in_array:*.',
            'lt:*.',
            'lte:*.',
            'prohibited_if:*.',
            'prohibited_unless:*.',
            'required_if:*.',
            'required_unless:*.',
            'required_with:*.',
            'required_with_all:*.',
            'required_without:*.',
            'required_without_all:*.',
            'same:*.',
        ];

        return str_replace($dependent_rules, $batch_rules, $rules);
    }

    //This function is used in import classes. If the data in the row exists in the database, it is returned.
    public function hasRow($row)
    {
        // must be models and columns
        if (empty($this->model) || empty($this->columns)) {
            return false;
        }

        /*  This function is called for each row, so the rows of the model are read once per import (once per chunk
            on the queue) rather than once per row. The check here before compared the collection it read with the
            model class, which never held, so the whole table was read again for every row.
        */
        if ($this->has_row === null) {
            $this->has_row = $this->model::withoutEvents(function () {
                // withTrashed() should be used if there is no deleted_at field in the table or if the deleted data is to be retrieved.
                $query = $this->with_trashed ? $this->model::withTrashed() : $this->model::query();

                // The relations are dropped before the rows are compared, so the ones a model loads by default are not loaded
                return $query->setEagerLoads([])->get($this->columns)->each(function ($data) {
                    $data->setAppends([]);
                    $data->unsetRelations();
                })->toArray();
            });
        }

        $search_value = [];

        //In the model, the fields to be searched for the row are determined.
        foreach ($this->columns as $key) {
            $search_value[$key] = isset($row[$key]) ? $row[$key] : null;
        }

        if (in_array($search_value, $this->has_row)) {
            return true;
        }

        // The import saves this row before it reads the next one, so a row repeated in the file is still skipped
        $this->has_row[] = $search_value;

        return false;
    }
}
