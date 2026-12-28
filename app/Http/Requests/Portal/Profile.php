<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class Profile extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = user()->getAttribute('id');

        $picture = 'nullable';

        if ($this->files->get('picture')) {
            $picture = 'mimes:' . config('filesystems.mimes')
                    . '|between:0,' . config('filesystems.max_size') * 1024
                    . '|dimensions:max_width=' . config('filesystems.max_width') . ',max_height=' . config('filesystems.max_height');
        }

        $email = 'required|email:rfc,dns|unique:users,email,' . $id . ',id,deleted_at,NULL';

        if (user()->contact) {
            $email .= '|unique:contacts,NULL,'
                      . user()->contact->id . ',id'
                      . ',company_id,' . company_id()
                      . ',type,customer'
                      . ',deleted_at,NULL';
        }

        // A new password asks for the current one, also without the change password box
        $change_password = $this->request->get('change_password') == true || $this->request->get('change_password') != null
            || $this->filled('password');

        // So does another email, as the reset link and the codes to sign in are sent to it
        $change_email = is_string($this->input('email'))
            && (mb_strtolower($this->input('email')) !== mb_strtolower((string) user()->email));

        $current_password = ($change_password || $change_email) ? 'required|current_password' : 'nullable';
        $password = $change_password ? 'required|confirmed' : 'nullable';

        return [
            'name'              => 'required|string',
            'email'             => $email,
            'current_password'  => $current_password,
            'password'          => $password,
            'picture'           => $picture,
            'tax_number'       => 'nullable|string|max:50',
            'phone'             => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:1000',
            'city'              => 'nullable|string|max:100',
            'state'             => 'nullable|string|max:100',
            'zip_code'          => 'nullable|string|max:20',
            'country'           => 'nullable|string|size:2',
        ];
    }

    public function messages()
    {
        $picture_dimensions = trans('validation.custom.invalid_dimension', [
            'attribute'     => Str::lower(trans_choice('general.pictures', 1)),
            'width'         => config('filesystems.max_width'),
            'height'        => config('filesystems.max_height'),
        ]);

        return [
            'picture.dimensions' => $picture_dimensions,
        ];
    }
}
