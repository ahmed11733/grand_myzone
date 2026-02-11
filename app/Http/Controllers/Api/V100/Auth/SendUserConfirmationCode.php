<?php

namespace App\Http\Controllers\Api\V100\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Auth\SendUserConfirmationCodeRequest;
use App\Models\User;
use App\Services\RespondActive;

class SendUserConfirmationCode extends Controller
{
    public function __invoke(SendUserConfirmationCodeRequest $request)
    {
        //CHECK USER EXISTENCE
        $user = User::where(['phone' => $request->phone, 'account_type' => 'client'])->select('id')->first();

        //ACTIVATION CODE
//        $activation_code = 1111;
        $activation_code = rand(1000, 9999);

        //CREATE VERIFICATION CODE
        RegisterUser::verificationCode($user->id, $request->type, 'phone', $request->phone, $activation_code);

        return RespondActive::success('Code sent successfully.');
    }
}
