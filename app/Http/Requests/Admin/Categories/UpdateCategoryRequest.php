<?php

namespace App\Http\Requests\Admin\Categories;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateCategoryRequest extends FormRequest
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
            'edit_name_ar'      => ['required', 'string', 'max:100'],
            'edit_name_en'      => ['required', 'string', 'max:100'],
            'edit_parent_id'    => ['nullable', 'exists:categories,id'],
            'edit_all_ads'      => ['nullable'],
            'edit_link'         => ['nullable', 'string', 'max:200'],
            'edit_image'        => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
            'edit_order' => ['nullable', 'integer', 'min:0',
                Rule::unique('categories', 'order')->ignore($this->route('category')->id),
            ],
        ];
    }
}
