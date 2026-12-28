<?php

namespace App\Http\Requests\Auth;

use App\Abstracts\Http\FormRequest;

class DefaultCompany extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // Empty removes the default, the job checks that the company is of the user
            'default_company_id' => 'nullable|integer',
        ];
    }
}
