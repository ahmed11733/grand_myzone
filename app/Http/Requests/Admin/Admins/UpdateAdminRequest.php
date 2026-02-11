<?php

namespace App\Http\Requests\Admin\Admins;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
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
            'edit_name'      => ['required', 'string', 'max:200', 'unique:users,name,'.request()->admin.',id,deleted_at,NULL,account_type,admin'],
            'edit_email'     => ['required', 'email', 'max:200', 'unique:users,email,'.request()->admin.',id,deleted_at,NULL,account_type,admin'],
            'edit_phone'     => ['nullable', 'string', 'unique:users,phone,'.request()->admin.',id,deleted_at,NULL,account_type,admin'],
            'edit_password'  => ['nullable', 'min:6', 'max:100'],
            'edit_image'     => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
        ];
    }
}
