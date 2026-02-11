<?php

namespace App\Http\Controllers\Api\V100\Settings;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\RespondActive;

class GetStoryControlSetting extends Controller
{
    public function __invoke()
    {
        $storySetting = Setting::where('key', 'story_enabled')->first();
        
        // If setting doesn't exist, create it with default value 0 (disabled)
        if (!$storySetting) {
            $storySetting = Setting::create([
                'key' => 'story_enabled',
                'value' => '0'
            ]);
        }

        $data = [
            'story_enabled' => (int)$storySetting->value
        ];

        return RespondActive::success('The action ran successfully!', $data);
    }
}
