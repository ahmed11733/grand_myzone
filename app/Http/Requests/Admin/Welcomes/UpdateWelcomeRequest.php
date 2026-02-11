<?php

namespace App\Http\Requests\Admin\Welcomes;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWelcomeRequest extends FormRequest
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
            'edit_title_ar'     => ['required'],
            'edit_title_en'     => ['required'],
            'edit_content_ar'   => ['required'],
            'edit_content_en'   => ['required'],
            'edit_image'        => ['nullable', 'mimes:jpeg,jpg,png,gif', 'max:10000'],
        ];
    }
}
