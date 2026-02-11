<?php

namespace App\Http\Controllers\Api\V100\Stories;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Carbon\Carbon;
use App\Services\RespondActive;

class GetAdminStories extends Controller
{
    public function __invoke()
    {
        $stories = Story::adminStories()
            ->adminAccepted()
            ->where('created_at', '>=', Carbon::now()->subDay())
            ->select('id', 'file_type', 'file', 'filter_image', 'cover', 'title', 'created_at')
            ->latest()
            ->get();

        return RespondActive::success('The action ran successfully!', $stories);
    }
}
