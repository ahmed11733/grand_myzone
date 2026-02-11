<?php

namespace App\Http\Controllers\Api\V100\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Message\MessageResource;
use App\Http\Resources\UserResource;
use App\Models\Message;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetProfileFollower extends Controller
{
    public function __invoke(Request $request, Message $message)
    {
        $followers = $request->user()->followers()->paginate();

        $followers = UserResource::collection($followers)->response()->getData();

        return RespondActive::success('The action ran successfully!', $followers);
    }
}
