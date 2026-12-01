<?php

namespace App\Http\Requests\Module;

use App\Abstracts\Http\FormRequest;
use App\Jobs\Install\DownloadFile;

class Install extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'name' => 'nullable|string',
            'alias' => 'alpha_dash',
            'version' => 'nullable|regex:/^[a-z0-9.]+$/i',
            'installed' => 'nullable|regex:/^[a-z0-9.]+$/i',
        ];

        $route_name = optional($this->route())->getName();

        if (in_array($route_name, ['apps.unzip', 'apps.copy', 'updates.unzip', 'updates.copy'], true)) {
            // Only the folder the download step of this session made
            $rules['path'] = [
                'required',
                'regex:' . DownloadFile::TEMP_PATH,
                function ($attribute, $value, $fail) {
                    if ($value !== session($this->get('alias') . '_install_path')) {
                        $fail(trans('validation.in', ['attribute' => $attribute]));
                    }
                },
            ];
        } else {
            // Path is not needed for download/install/finish endpoints.
            $rules['path'] = 'nullable';
        }

        return $rules;
    }
}
