<?php

namespace App\Http\Controllers\Api\V100\Profile;

use App\Http\Controllers\Api\V100\Auth\RegisterUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Profile\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\RespondActive;

class UpdateProfile extends Controller
{
    public function __invoke(UpdateProfileRequest $request)
    {
        $user = $request->user();
        if($user->phone != $request->phone){
                $activation_code = rand(1000, 9999);

            RegisterUser::verificationCode($user->id, 'update', 'phone', $request->phone, $activation_code);
            $user = new UserResource($user);


        }

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
//            'phone' => $request->phone,
            'image' => $request->image,
        ]);

        $user['token'] = $user->createToken($user->last_device_token->device_token)->plainTextToken;

        $user = new UserResource($user);

        return RespondActive::success('The action ran successfully!', $user);
    }
}
