<?php

namespace App\Http\Requests\Setting;

use App\Abstracts\Http\FormRequest;

class Category extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        // Check if store or update
        if (in_array($this->getMethod(), ['PATCH', 'PUT'])) {
            $id = is_numeric($this->category) ? $this->category : $this->category->getAttribute('id');
        } else {
            $id = null;
        }

        $company_id = (int) $this->request->get('company_id', company_id());

        $types = collect(config('type.category'))->keys();

        $type = $this->request->get('type');
        $config = config('type.category.' . $type, []);
        $code_hidden = !empty($config['hide']) && in_array('code', $config['hide']);
        $code = $code_hidden
            ? 'nullable|string'
            : 'required|string|unique:categories,NULL,' . ($id ?? 'null') . ',id,company_id,' . $company_id . ',deleted_at,NULL';

        return [
            'name' => 'required|string|max:255',
            'code' => $code,
            'type' => 'required|string|in:' . $types->implode(','),
            'color' => 'required|string|colour',
            'parent_id' => 'nullable|integer|exists:categories,id,company_id,' . company_id() . ',deleted_at,NULL',
        ];
    }
}
