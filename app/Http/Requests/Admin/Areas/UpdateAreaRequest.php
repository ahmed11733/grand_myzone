<?php

namespace App\Http\Requests\Admin\Areas;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAreaRequest extends FormRequest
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
            'edit_name_ar'  => ['required', 'string', 'max:250'],
            'edit_name_en'  => ['required', 'string', 'max:250'],
            'edit_city_id'  => ['required', 'exists:cities,id']
        ];
    }
}
