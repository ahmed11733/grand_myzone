<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Advertisements\GetAdvertisementsRequest;
use App\Http\Resources\Advertisements\AdvertisementsResource;
use App\Http\Resources\Categories\AttributesCategoryResource;
use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Models\Advertisement;
use App\Models\AdvertisementType;
use App\Models\Category;
use App\Services\RespondActive;

class GetAdvertisements extends Controller
{
    public function __invoke(GetAdvertisementsRequest $request)
    {
        $advertisements =
        Advertisement::where('visible', 1)->when($request->category_id, function ($query) use ($request) {
            $sub_categories = Category::with('subcategory')
                ->find($request->category_id)->subcategory->pluck('id');

            $query->whereIn('category_id', $sub_categories);
        })
            ->when($request->tag_id , function ($query) use ($request) {
                $tag=AdvertisementType::whereId($request->tag_id)->first();
                if($tag->translationChild)
                $query->whereIn('type_id',[$request->tag_id,$tag->translationChild->id]);
                else
                $query->whereIn('type_id',[$request->tag_id,$tag->translationParent->id]);
            })
        ->when($request->sub_category_id, function ($query) use ($request) {
            $query->where('category_id', $request->sub_category_id);
        })
        ->when($request->search, function ($query) use ($request) {
            $query->where('title', 'like', '%'.$request->search.'%');
        })
        ->when($request->order_by == 'newest', function ($query){
            $query->orderBy('id', 'desc');
        })
        ->when($request->order_by == 'oldest', function ($query){
            $query->orderBy('id', 'asc');
        })
        ->when($request->order_by == 'lowest', function ($query){
            $query->orderBy('price', 'asc');
        })
        ->when($request->order_by == 'highest', function ($query){
            $query->orderBy('price', 'desc');
        })
        ->where('purchased', 0)
        ->with('value', 'images','city', 'government', 'properties')
        ->orderByVerifiedUsers()
        ->orderBy('special', 'desc')
        ->orderBy('id', 'desc')
        ->paginate(30);

        if(count($advertisements) > 0){
//            $data['specifications'] = AttributesCategoryResource::collection($advertisements->first()->used_tag_key);
//
//            $data['advertisements'] = AdvertisementsResource::collection($advertisements)->response()->getData();
            $data['specifications'] = ValuesAttributeCategoryResource::collection(AdvertisementType::where(['category_id'=>$request->category_id])        ->whereNull('translation_id')
                ->with('translation')
                ->get());


            $data['advertisements'] = AdvertisementsResource::collection($advertisements)->response()->getData();

        }else {
            $data = null;
        }

        return RespondActive::success('The action ran successfully!', $data);
    }
}
