<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Advertisements\SetAdvertisementSpecialRequest;
use App\Models\Advertisement;
use App\Models\Setting;
use App\Services\RespondActive;

class SetAdvertisementSpecial extends Controller
{
    public function __invoke(SetAdvertisementSpecialRequest $request)
    {
        $cost = Setting::where('key', 'premium_cost')->first();

        $request->user()->special_advertisements()->attach($request->advertisement_ids, [
            'cost' => $cost->value
        ]);

//        foreach ($request->advertisement_ids as $advertisement_id) {
//            Advertisement::find($advertisement_id)->update([
//                'special' => 1
//            ]);
//        }

        return RespondActive::success('The action ran successfully!');
    }
}
