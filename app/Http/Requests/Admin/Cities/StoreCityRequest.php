<?php

namespace App\Http\Requests\Admin\Cities;

use Illuminate\Foundation\Http\FormRequest;

class StoreCityRequest extends FormRequest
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
            'name_ar'       => ['required', 'string', 'max:250', 'unique:cities,name,ar,language'],
            'name_en'       => ['required', 'string', 'max:250', 'unique:cities,name,en,language'],
            'government_id' => ['required', 'exists:governments,id']
        ];
    }
}
