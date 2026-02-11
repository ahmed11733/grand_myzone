<?php

namespace App\Http\Requests\Admin\Products;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'edit_category_id'    => ['required', 'exists:categories,id'],
            'edit_name_ar'        => ['required', 'string', 'max:100', 'unique:products,name,'.request()->product->id.',id,language,ar'],
            'edit_name_en'        => ['required', 'string', 'max:100', 'unique:products,name,'.request()->product->id.',id,language,en'],
            'edit_price_before'   => ['required', 'numeric', 'min:1', 'max:9999'],
            'edit_price_after'    => ['required', 'numeric', 'min:1', 'max:9999'],
            'edit_quantity'       => ['required', 'numeric', 'min:1', 'max:9999'],
            'edit_description_ar' => ['nullable', 'string', 'max:450'],
            'edit_description_en' => ['nullable', 'string', 'max:450'],
            'edit_image'          => ['sometimes', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
        ];
    }
}
