<?php

namespace App\Http\Controllers\Api\V100\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Profile\GetProfileRequest;
use App\Http\Resources\Advertisements\AdvertisementsResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\RespondActive;

class GetProfile extends Controller
{
    public function __invoke(GetProfileRequest $request)
    {
        $user = User::with('advertisements')->find($request->user_id);

        $data['user'] = new UserResource($user);

        $data['advertisements'] = AdvertisementsResource::collection($user->advertisements)->response()->getData();

        return RespondActive::success('The action ran successfully!', $data);
    }
}
