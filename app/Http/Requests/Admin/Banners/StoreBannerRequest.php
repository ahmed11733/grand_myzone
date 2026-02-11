<?php

namespace App\Http\Requests\Admin\Banners;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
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
            'link_type'         => ['required', 'in:sub_category,advertisement'],
            'sub_category_id'   => ['required_without:advertisement_id', 'exists:categories,id,parent_id,!NULL'],
            'advertisement_id'  => ['required_without:sub_category_id', 'exists:advertisements,id,visible,1'],
            'is_slider'         => ['nullable'],
            'image_ar'             => ['required', 'mimes:jpeg,jpg,png,gif', 'max:20000'],
            'image_en'             => ['required', 'mimes:jpeg,jpg,png,gif', 'max:20000'],
        ];
    }
}
