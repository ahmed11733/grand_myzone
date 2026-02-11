<?php

namespace App\Http\Controllers\Api\V100\Stories;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Stories\GetStoryDetailsRequest;
use App\Models\Story;
use App\Models\User;
use App\Services\RespondActive;

class GetStoryDetails extends Controller
{
    public function __invoke(GetStoryDetailsRequest $request)
    {
        if ($request->story_id){
            $story = Story::find($request->story_id);

            if ($story) {
                $story->setAttribute('created_at_human', optional($story->created_at)->diffForHumans());
                $story->setAttribute('updated_at_human', optional($story->updated_at)->diffForHumans());
            }

            return RespondActive::success('The action ran successfully!', $story);
        }
        $user = User::find($request->user_id);

        $stories = $user->stories()
            ->select('id', 'file_type', 'file', 'filter_image', 'created_at', 'updated_at')
            ->get()
            ->map(function ($story) {
                $story->setAttribute('created_at_human', optional($story->created_at)->diffForHumans());
                $story->setAttribute('updated_at_human', optional($story->updated_at)->diffForHumans());
                return $story;
            });

        if ($stories && auth()->user() && auth()->user()->id != $user->id) {
            $request->user()->seen_stories()->sync($stories[0]);
        }

        return RespondActive::success('The action ran successfully!', $stories);
    }
}
