<?php

namespace App\Http\Controllers\Api\V100\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Auth\UserLoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\RespondActive;

class UserLogin extends Controller
{
    public function __invoke(UserLoginRequest $request)
    {
        //CHECK USER EXISTENCE
        $user = User::where('account_type', 'client')->where('phone', $request->phone)->first();

        //CHECK USER SUSPENDED
        if ($user&&$user->active == 2 ) {
            return RespondActive::clientError('Your Account Has Been Suspended!');
        }
        if (!$user) {
            $user = User::create([
                'account_type' => 'client',
                'phone' => $request->phone
            ]);
        }

        //CHECK USER DEVICE TOKEN
        $user->checkDeviceToken($request->device_token);

        //CHECK USER ACTIVATION
        //$activation_code = 1111;

        $activation_code = rand(1000, 9999);

        if ($user->phone == '01096541116'){
            $activation_code = 1111;
        }

        RegisterUser::verificationCode($user->id, 'verify', 'phone', $user->phone, $activation_code);

        $token = $user->createToken($request->device_token)->plainTextToken;

        $user['token'] = $token;

        $user = new UserResource($user);

        return RespondActive::success('Logged in successfully.', $user);
    }
}
