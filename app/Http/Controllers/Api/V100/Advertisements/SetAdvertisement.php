<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Advertisements\SetAdvertisementRequest;
use App\Models\Advertisement;
use App\Models\AdvertisementType;
use App\Models\Category;
use App\Models\CompanyAttributes;
use App\Models\Setting;
use App\Services\RespondActive;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class SetAdvertisement extends Controller
{
    public function __invoke(SetAdvertisementRequest $request)
    {
//        Storage::disk('local')->put('eslam', 'str: '.$request);

//        if($request->vip==1) {
//            $expireTime = Setting::where('key', 'vip_advertisement_expire_time_in_weeks')->first()->value;
//        }
//        else{
//            $expireTime = Setting::where('key', 'advertisement_expire_time_in_weeks')->first()->value;
//
//        }
        $advertisement = Advertisement::create(Arr::except($request->validated(),['sub_category_child_ids','properties','images','category_id','sub_category_id']) + [
                'category_id'           => $request->sub_category_id,
                'user_id'           => $request->user()->id,
                'type_id'           => $request->type_id,
            ]);


//        if ($request->premium == 1) {
//            Category::find($request->category_id)->update([
//                'has_premium_ads' => 1
//            ]);
//        }

//            $advertisement->sub_category_child()->attach($request->sub_category_child_ids);
//


            foreach ($request->properties as $key=>$value){

                $advertisement->properties()->attach([$request->properties[$key]['id'] => ['text' => isset($request->properties[$key]['text'])?$request->properties[$key]['text']:null]]);

            }


        foreach ($request->images as $image) {
            $advertisement->images()->create([
                'image' => $image
            ]);
        }
//

        return RespondActive::success('The action ran successfully!');
    }
}
