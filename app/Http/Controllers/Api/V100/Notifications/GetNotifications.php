<?php

namespace App\Http\Controllers\Api\V100\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Resources\Notifications\NotificationResource;
use App\Models\Notification;
use App\Models\Following;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetNotifications extends Controller
{
    public function __invoke(Request $request)
    {
        $followers=$request->user()->followers()->pluck('id')->toArray();
       // ->pluck('follower_id')->toArray();
        $notifications = Notification::
        where(function($query)use($request){
            $query->where('user_id', $request->user()->id);
            // ->orWhere('is_all', 1);
        })
        // ->whereIn('action_by_id',$followers)
        
            ->latest('id')->paginate();

        $notifications = NotificationResource::collection($notifications)->response()->getData();

        auth()->user()->notifications()->update([ 'seen' => 1 ]);

        return RespondActive::success('The action ran successfully!', $notifications);
    }
}
