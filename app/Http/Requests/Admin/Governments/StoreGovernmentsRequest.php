<?php

namespace App\Http\Requests\Admin\Governments;

use Illuminate\Foundation\Http\FormRequest;

class StoreGovernmentsRequest extends FormRequest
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
            'name_ar' => ['required', 'string', 'max:250', 'unique:governments,name,ar,language'],
            'name_en' => ['required', 'string', 'max:250', 'unique:governments,name,en,language'],
        ];
    }
}
