<?php

namespace App\Http\Requests\Document;

use App\Abstracts\Http\FormRequest;
use App\Models\Document\Document as Model;
use App\Utilities\Date;
use Illuminate\Support\Str;

class Document extends FormRequest
{
    protected $items_quantity_size = [];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $company_logo = 'nullable';
        $attachment = 'nullable';

        $type = $this->request->get('type', Model::INVOICE_TYPE);

        $type = config('type.document.' . $type . '.route.parameter');

        // Check if store or update. Todo: check if this is the best way to do this
        if (in_array($this->getMethod(), ['PATCH', 'PUT'])) {
            $model = $this->isApi() ? 'document' : $type;

            $id = is_numeric($this->$model) ? $this->$model : $this->{$model}->getAttribute('id');
        } else {
            $id = null;
        }

        if ($this->files->get('company_logo')) {
            $company_logo = 'mimes:' . config('filesystems.mimes') . '|between:0,' . config('filesystems.max_size') * 1024 . '|dimensions:max_width=' . config('filesystems.max_width') . ',max_height=' . config('filesystems.max_height');
        }

        if ($this->files->get('attachment')) {
            $attachment = 'mimes:' . config('filesystems.mimes') . '|between:0,' . config('filesystems.max_size') * 1024;
        }

        // Get company id
        $company_id = (int) $this->request->get('company_id', company_id());

        $rules = [
            'type'                  => 'required|string',
            'document_number'       => 'required|string|unique:documents,NULL,' . ($id ?? 'null') . ',id,type,' . $type . ',company_id,' . $company_id . ',deleted_at,NULL',
            //'status'                => 'required|string|in:draft,paid,partial,sent,received,viewed,cancelled',
            'status'                => 'required|string|alpha_dash',
            'issued_at'             => 'required|date_format:Y-m-d H:i:s|before_or_equal:due_at',
            'due_at'                => 'required|date_format:Y-m-d H:i:s|after_or_equal:issued_at',
            'amount'                => 'required',
            'items.*.name'          => 'required|string|max:255',
            'items.*.price'         => 'required|amount',
            'items.*.tax_rates.*'   => 'nullable|numeric|min:0',
            'currency_code'         => 'required|string|currency',
            'currency_rate'         => 'required|gt:0',
            'contact_id'            => 'required|integer|exists:contacts,id,company_id,' . $company_id . ',deleted_at,NULL',
            'contact_name'          => 'required|string',
            'category_id'           => 'required|integer|exists:categories,id,company_id,' . $company_id . ',deleted_at,NULL',
            'company_logo'          => $company_logo,
            'attachment.*'          => $attachment,
            'recurring_count'       => 'gte:0',
            'recurring_interval'    => 'exclude_unless:recurring_frequency,custom|gt:0',
        ];

        // A document is paid, wholly or partly, by the payments added to it, so a new one of the API does not take
        // these statuses and an edit keeps only the one the document has
        if ($this->isApi()) {
            $current_status = $id ? Model::whereKey($id)->value('status') : null;

            $paid_statuses = array_diff(['paid', 'partial'], [$current_status]);

            if ($paid_statuses) {
                $rules['status'] .= '|not_in:' . implode(',', $paid_statuses);
            }
        }

        // Is Recurring
        if ($this->request->has('recurring_frequency')) {
            // first line of the recurring rule
            if ($this->request->get('recurring_frequency') == 'custom') {
                $rules['recurring_interval'] = 'required|gte:1';
                $rules['recurring_custom_frequency'] = 'required|string|in:daily,weekly,monthly,yearly';
            }

            // second line of the recurring rule
            $rules['recurring_started_at'] = 'required|date_format:Y-m-d H:i:s';

            switch($this->request->get('recurring_limit')) {
                case 'date':
                    $rules['recurring_limit_date'] = 'required|date_format:Y-m-d H:i:s|after_or_equal:recurring_started_at';
                    break;
                case 'count':
                    $rules['recurring_limit_count'] = 'required|gte:0';
                    break;
            }
        }

        $items = $this->request->all('items');

        // The amount left after the line discounts, which a fixed discount of the document does not pass
        $total = 0;

        if ($items) {
            foreach ($items as $key => $item) {
                $size = 10;
                $quantityRule = ['required', 'quantity'];

                // A request does not always carry a quantity for every item, which the
                // required rule below reports, so the key is not assumed to be there.
                $quantity = $item['quantity'] ?? null;

                $amount = null;

                try {
                    $items[$key]['quantity'] = calculation_to_quantity($quantity);

                    if (is_numeric($item['price'] ?? null)) {
                        $amount = (double) $item['price'] * (double) $items[$key]['quantity'];
                    }
                } catch (\InvalidArgumentException $e) {
                    $quantityRule[] = function ($attribute, $value, $fail) {
                        $fail(trans('validation.custom.invalid_quantity', [
                            'attribute' => Str::lower(trans('invoices.quantity')),
                        ]));
                    };
                }

                if (Str::contains((string) $quantity, ['.', ','])) {
                    $size = 12;
                }

                $quantityRule[] = 'max:' . $size;

                $rules['items.' . $key . '.quantity'] = $quantityRule;

                $discount_type = $item['discount_type'] ?? null;

                $rules['items.' . $key . '.discount'] = $this->getDiscountRule($discount_type, $amount);

                $total = $this->getDiscountedTotal($total, $amount, $item['discount'] ?? null, $discount_type);

                $this->items_quantity_size[$key] = $size;
            }

            $this->request->set('items', $items);
        }

        $rules['discount'] = $this->getDiscountRule($this->request->get('discount_type'), $total);

        return $rules;
    }

    /**
     * A discount lowers the amount, so it is not below zero, a percentage is not above 100 and
     * a fixed one is not above the amount it lowers, when the amount is known.
     */
    protected function getDiscountRule($type, ?float $amount = null): string
    {
        $rule = 'nullable|numeric|min:0';

        if ($type === 'percentage') {
            return $rule . '|max:100';
        }

        if (! is_null($amount)) {
            $rule .= '|max:' . number_format(max($amount, 0), 6, '.', '');
        }

        return $rule;
    }

    /**
     * The total with the amount of a line added after its discount, null once a line amount is not known.
     */
    protected function getDiscountedTotal(?float $total, ?float $amount, $discount, $type): ?float
    {
        if (is_null($total) || is_null($amount)) {
            return null;
        }

        $discount = is_numeric($discount) ? (double) $discount : 0;

        $amount -= ($type === 'percentage') ? ($amount * $discount / 100) : $discount;

        return $total + max($amount, 0);
    }

    public function withValidator($validator)
    {
        if ($validator->errors()->count()) {
            // Set date
            $issued_at = Date::parse($this->request->get('issued_at'))->format('Y-m-d');
            $due_at = Date::parse($this->request->get('due_at'))->format('Y-m-d');

            $this->request->set('issued_at', $issued_at);
            $this->request->set('due_at', $due_at);

            if ($this->request->has('recurring_started_at')) {
                $recurring_started_at = Date::parse($this->request->get('recurring_started_at'))->format('Y-m-d');

                $this->request->set('recurring_started_at', $recurring_started_at);
            }

            if ($this->request->has('recurring_limit_date')) {
                $recurring_limit_date = Date::parse($this->request->get('recurring_limit_date'))->format('Y-m-d');

                $this->request->set('recurring_limit_date', $recurring_limit_date);
            }
        }
    }

    public function messages()
    {
        $messages = [
            'items.*.name.required' => trans('validation.required', ['attribute' => Str::lower(trans('general.name'))]),
            'items.*.quantity.required' => trans('validation.required', ['attribute' => Str::lower(trans('invoices.quantity'))]),
            'items.*.price.required' => trans('validation.required', ['attribute' => Str::lower(trans('invoices.price'))]),
            'items.*.currency.required' => trans('validation.custom.invalid_currency'),
            'items.*.currency.string' => trans('validation.custom.invalid_currency'),
            'status.not_in' => trans('documents.messages.paid_by_payments'),
        ];

        if ($this->items_quantity_size) {
            foreach ($this->items_quantity_size as $key => $quantity_size) {
                $messages['items.' . $key . '.quantity.max'] = trans('validation.size', ['attribute' => Str::lower(trans('invoices.quantity')), 'size' => $quantity_size]);
            }
        }

        $messages['company_logo.dimensions'] = trans('validation.custom.invalid_dimension', [
            'attribute'     => Str::lower(trans('settings.company.logo')),
            'width'         => config('filesystems.max_width'),
            'height'        => config('filesystems.max_height'),
        ]);

        return $messages;
    }
}
