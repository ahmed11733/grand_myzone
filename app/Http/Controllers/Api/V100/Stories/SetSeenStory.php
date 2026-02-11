<?php

namespace App\Http\Controllers\Api\V100\Stories;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Stories\SetSeenStoriesRequest;
use App\Models\Story;
use App\Services\RespondActive;

class SetSeenStory extends Controller
{
    public function __invoke(SetSeenStoriesRequest $request)
    {
        $story = Story::find($request->story_id);

        if ($story->user_id != $request->user()->id) {
            $request->user()->seen_stories()->sync($story);
        }

        return RespondActive::success('The action ran successfully!');
    }
}
