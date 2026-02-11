<?php

namespace App\Http\Controllers\Api\V100;

use App\Http\Controllers\Controller;
use App\Http\Resources\Settings\WelcomesResource;
use App\Models\Welcome;
use App\Services\RespondActive;

class GetWelcomePage extends Controller
{
    public function __invoke()
    {
        $welcome = Welcome::select('id','title', 'content', 'image')->whereNull('translation_id')->get();

        $welcome = WelcomesResource::collection($welcome);

        return RespondActive::success('The action ran successfully!', $welcome);
    }
}
