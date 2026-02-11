<?php

namespace App\Http\Controllers\Api\V100\Follows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Follows\FollowRequest;
use App\Services\Notification;
use App\Services\RespondActive;

class StoreFollower extends Controller
{
    public function __invoke(FollowRequest $request)
    {
        if( $request->user()->following->contains($request->user_id) ) {

            $request->user()->following()->detach($request->user_id);

        }else {
            $request->user()->following()->attach($request->user_id);

            Notification::notify('follow', $request->user_id, $request->user()->id, null,
                __('Myzzone'), __('New follower').$request->user()->name);
        }

        return RespondActive::success('The action ran successfully!');
    }
}
