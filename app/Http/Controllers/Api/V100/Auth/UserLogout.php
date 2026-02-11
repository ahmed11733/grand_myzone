<?php

namespace App\Http\Controllers\Api\V100\Auth;

use App\Http\Controllers\Controller;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class UserLogout extends Controller
{
    public function __invoke(Request $request)
    {
        //UPDATE DEVICE TOKEN
        if(auth('sanctum')->user()) {
            auth('sanctum')->user()->currentAccessToken()->delete();
            auth('sanctum')->user()->device_token()->delete();
//            auth('sanctum')->user()->update([
//                'active' => 0
//            ]);
        }

        return RespondActive::success('Logged out successfully.');
    }
}
