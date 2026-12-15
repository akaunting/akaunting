<?php

namespace App\Http\Requests\Document;

use App\Abstracts\Http\FormRequest;

class DocumentTotal extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $company_id = (int) $this->request->get('company_id', company_id());

        return [
            'type' => 'required|string',
            'document_id' => 'required|integer|exists:documents,id,company_id,' . $company_id . ',deleted_at,NULL',
            'name' => 'required|string',
            'amount' => 'required|amount:0', // A tax or discount of 0 has its own total too
            'sort_order' => 'required|integer',
        ];
    }
}
