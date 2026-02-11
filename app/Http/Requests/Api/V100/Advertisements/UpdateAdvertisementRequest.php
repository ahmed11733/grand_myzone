<?php

namespace App\Http\Requests\Api\V100\Advertisements;

use App\Services\RespondActive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateAdvertisementRequest extends FormRequest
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
            'category_id'                    => ['required', 'exists:categories,id,parent_id,NULL,translation_id,NULL'],
            'sub_category_id'                => ['required', 'exists:categories,id,parent_id,'.request()->category_id.',translation_id,NULL,all_ads,0'],
            'attributes'                     => ['required', 'array', 'distinct', 'min:1'],
            'attributes.*.key_id'            => ['required', 'exists:attribute_categories,id'],
            'attributes.*.used_tag'          => ['required', 'in:0,1'],
            'attributes.*.key_text'          => ['nullable', 'string'],
            'attributes.*.values'            => ['nullable', 'array', 'distinct', 'min:1'],
            'attributes.*.values.*.value_id' => ['nullable', 'exists:attribute_categories,id'],
            'attributes.*.values.*.used_tag' => ['required', 'in:0,1'],
            'images'                         => ['nullable', 'array', 'min:1', 'max:12'],
            'images.*'                       => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:50000'],
            'title'                          => ['required', 'string', 'max:200'],
            'price'                          => ['required', 'numeric', 'min:1', 'max:999999999'],
            'negotiable'                     => ['required', 'in:0,1'],
            'government_id'                  => ['required', 'exists:governments,id,translation_id,NULL'],
            'city_id'                        => ['required', 'exists:cities,id,translation_id,NULL'],
            'area_id'                        => ['nullable', 'exists:areas,id,translation_id,NULL'],
            'address'                        => ['nullable', 'string', 'max:190'],
            'latitude'                       => ['nullable', 'string', 'max:100'],
            'longitude'                      => ['nullable', 'string', 'max:100'],
            'description'                    => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(RespondActive::clientError(
            RespondActive::stringifyErrors($validator->errors())
        ));
    }
}
