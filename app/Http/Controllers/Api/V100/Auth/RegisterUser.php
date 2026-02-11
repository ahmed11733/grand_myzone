<?php

namespace App\Http\Controllers\Api\V100\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Auth\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\External\SMSMISR;
use App\Services\RespondActive;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;

class RegisterUser extends Controller
{
    public function __invoke(RegisterUserRequest $request)
    {
        //CREATE NEW USER
        auth('sanctum')->user()->update([
            'name'  => $request->name??null,
            'email' => $request->email??null,
            'image' => $request->image??null,
            'completed_profile' => $request->completed_profile,
        ]);

        $user = auth('sanctum')->user();

        $token = $user->createToken($request->device_token)->plainTextToken;

        $user['token'] = $token;

        $user = new UserResource($user);

        return RespondActive::success('Registered Successfully.', $user);
    }

    public static function verificationCode($user_id, $objective, $information_type, $information, $activation_code)
    {

        $response = SMSMISR::sendOTP([
            'phone' => $information,
            'verification_code' => $activation_code
        ]);

        DB::table('verification_codes')->updateOrInsert(
            [
                'user_id'           => $user_id,
                'objective'         => $objective,
                'information_type'  => $information_type,
                'information'       => $information,
            ],
            [
                'code'              => $activation_code,
                'expired_at'        => Carbon::now()->addHour()->toDateTimeString(),
                'created_at'        => now(),
            ]
        );
    }
}
