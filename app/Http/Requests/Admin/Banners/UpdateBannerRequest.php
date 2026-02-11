<?php

namespace App\Http\Requests\Admin\Banners;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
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
            'edit_link_type'         => ['required', 'in:sub_category,advertisement'],
            'edit_sub_category_id'   => ['required_without:edit_advertisement_id', 'exists:categories,id,parent_id,!NULL'],
            'edit_advertisement_id'  => ['required_without:edit_sub_category_id', 'exists:advertisements,id,visible,1'],
            'edit_is_slider'         => ['nullable'],
            'edit_image'             => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:20000'],
        ];
    }
}
