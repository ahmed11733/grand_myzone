<?php

namespace App\Http\Requests\Admin\Products;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'category_id'    => ['required', 'exists:categories,id'],
            'name_ar'        => ['required', 'string', 'max:200', 'unique:products,name'],
            'name_en'        => ['required', 'string', 'max:200', 'unique:products,name'],
            'sku'            => ['nullable', 'string', 'max:100'],
            'min_price'      => ['required', 'numeric', 'min:1', 'max:9999'],
            'max_price'      => ['nullable', 'numeric', 'min:1', 'max:9999'],
            'stock_quantity' => ['required', 'numeric', 'min:1', 'max:9999'],
            'on_sale'        => ['nullable', 'string', 'max:450'],
            'stock_status'   => ['nullable', 'in:in_stock,out_stock'],
            'brand'          => ['nullable', 'string', 'max:100'],
            'weight'         => ['nullable', 'string', 'max:100'],
            'type'           => ['nullable', 'string', 'max:200'],
            'validity_period'=> ['nullable', 'string', 'max:200'],
            'description_ar' => ['nullable', 'string', 'max:450'],
            'description_en' => ['nullable', 'string', 'max:450'],
            'images'         => ['required', 'array'],
            'images.*'       => ['required', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
        ];
    }
}
