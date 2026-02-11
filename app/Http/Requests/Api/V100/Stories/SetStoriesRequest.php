<?php

namespace App\Http\Requests\Api\V100\Stories;

use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SetStoriesRequest extends FormRequest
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
            'filter_image'  => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:20000'],
            'files'         => ['required', 'array', 'distinct', 'min:1'],
            'files.*'       => ['required', 'mimes:jpeg,jpg,png,gif,mp4,mov,wmv,flv,avi,ogg,qt', 'max:20000'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
