<?php

namespace App\Http\Requests\Admin\Admins;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdminRequest extends FormRequest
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
            'name'          => ['required', 'string', 'max:200', 'unique:users,name,NULL,id,deleted_at,NULL,account_type,admin'],
            'email'         => ['nullable', 'email', 'max:200', 'unique:users,email,NULL,id,deleted_at,NULL,account_type,admin'],
            'phone'         => ['nullable', 'string', 'unique:users,phone,NULL,id,deleted_at,NULL,account_type,admin'],
            'password'      => ['required', 'string', 'min:6', 'max:100'],
            'image'         => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
            'permissions'   => ['required', 'array', 'min:1'],
        ];
    }
}
