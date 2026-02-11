<?php

namespace App\Http\Controllers\Api\V100\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\RespondActive;

class GetOwnProfile extends Controller
{
    public function __invoke()
    {
        $user = auth('sanctum')->user();

        return RespondActive::success('The action ran successfully!', new UserResource($user));
    }
}
