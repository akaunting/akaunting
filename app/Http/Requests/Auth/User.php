<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class User extends FormRequest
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
        $picture = 'nullable';

        if ($this->files->get('picture')) {
            $picture = 'mimes:' . config('filesystems.mimes')
                    . '|between:0,' . config('filesystems.max_size') * 1024
                    . '|dimensions:max_width=' . config('filesystems.max_width') . ',max_height=' . config('filesystems.max_height');
        }

        $email = 'required|email:rfc,dns';

        if (in_array($this->getMethod(), ['PATCH', 'PUT'])) {
            // Updating user
            if (is_numeric($this->user)) {
                $id = $this->user;
                $user = user_model_class()::find($id);

                $this->user = $user;
            } else {
                $id = $this->user->getAttribute('id');
            }

            $companies = $this->user->can('read-common-companies') ? 'required' : '';
            $roles = $this->user->can('read-auth-roles') ? 'required|string' : '';

            if ($this->user->contact) {
                $email .= '|unique:contacts,NULL,'
                          . $this->user->contact->id . ',id'
                          . ',company_id,' . company_id()
                          . ',type,customer'
                          . ',deleted_at,NULL';
            }
        } else {
            // Creating user
            $id = null;
            $companies = 'required';
            $roles = 'required|string';
        }

        $email .= '|unique:users,email,' . ($id ?? 'null') . ',id,deleted_at,NULL';

        // A new password of your own asks for the current one, also without the change password box
        $change_password = $this->request->get('change_password') == true || $this->request->get('change_password') != null
            || ($this->filled('password') && ! empty($id) && ((int) $id === (int) user()?->id));

        // So does another email of your own, as the reset link and the codes to sign in are sent to it
        $change_email = ! empty($id) && ((int) $id === (int) user()?->id) && is_string($this->input('email'))
            && (mb_strtolower($this->input('email')) !== mb_strtolower((string) user()->email));

        // The default company is only your own, and one of the companies you stay in
        $default_company = (! empty($id) && ((int) $id === (int) user()?->id))
            ? ['nullable', 'integer', Rule::in($this->getDefaultCompanyIds())]
            : 'nullable';

        $current_password = ($change_password || $change_email) ? 'required|current_password' : 'nullable';
        $password = $change_password ? 'required|confirmed' : 'nullable';

        return [
            'name'                  => 'required|string|max:255',
            'email'                 => $email,
            'current_password'      => $current_password,
            'password'              => $password,
            'companies'             => $companies,
            'default_company_id'    => $default_company,
            'roles'                 => $roles,
            'picture'               => $picture,
            'landing_page'          => 'required|string',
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
            'picture.dimensions'    => $picture_dimensions,
            'default_company_id.in' => trans('validation.in', ['attribute' => Str::lower(trans('auth.companies.default_company'))]),
        ];
    }

    /**
     * Get the companies the logged in user can choose as the default one with this request.
     */
    protected function getDefaultCompanyIds(): array
    {
        $user = user();

        $company_ids = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->pluck('companies.id')->toArray();
        });

        if ($this->filled('companies')) {
            $company_ids = array_intersect($company_ids, (array) $this->input('companies'));
        }

        return $company_ids;
    }
}
