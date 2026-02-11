<?php

namespace App\Http\Requests\Api\V100\Profile;

use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProfileRequest extends FormRequest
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
            'name'  => ['required', 'string', 'max:200'],
            'email' => ['nullable', 'email', 'max:200', 'unique:users,email,'.request()->user()->id.',id,deleted_at,NULL,account_type,client'],
            'phone' => ['required', 'string', 'unique:users,phone,'.request()->user()->id.',id,deleted_at,NULL,account_type,client'],
            'image' => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
