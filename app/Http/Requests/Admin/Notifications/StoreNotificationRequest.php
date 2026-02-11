<?php

namespace App\Http\Requests\Admin\Notifications;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificationRequest extends FormRequest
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
            'text'          => ['required', 'string', 'max:800'],
            'notify_type'   => ['required', 'in:all,per_user'],
            'notify_user'   => ['nullable', 'array', 'min:1'],
            'notify_user.*' => ['nullable', 'exists:users,id,account_type,client'],
        ];
    }
}
