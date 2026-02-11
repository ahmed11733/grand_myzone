<?php

namespace App\Http\Controllers\Api\V100\Advertisements\Filters;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Advertisements\Filters\GetFilterResultRequest;
use App\Http\Resources\Advertisements\AdvertisementsResource;
use App\Http\Resources\Categories\AttributesCategoryResource;
use App\Models\Advertisement;
use App\Models\Category;
use App\Services\RespondActive;
use Illuminate\Support\Facades\DB;


class GetFilterResult extends Controller
{
    public function __invoke(GetFilterResultRequest $request)
    {
        $advertisements = Advertisement::with('properties')
            ->visible()
            ->when($request->category_id && !$request->sub_category_id, function ($query) use ($request) {
                $sub_categories = Category::with('subcategory')
                    ->find($request->category_id)->subcategory->pluck('id');

                $query->whereIn('category_id', $sub_categories);
            })
        ->when($request->sub_category_id ,  function ($query) use ($request){
            $query->where('category_id', $request->sub_category_id);
        })
        ->when($request->government_ids, function ($query) use ($request){
            $query->whereIn('government_id', $request->government_ids);
        })
        ->when($request->city_ids, function ($query) use ($request){
            $query->whereIn('city_id', $request->city_ids);
        })
        ->when($request->min_price && $request->max_price, function ($query) use ($request){
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        })
        ->when($request->value_ids, function ($query) use ($request){
            $query->whereHas('attributes', function ($query) use ($request){
                $query->whereIn('attribute_category_id', $request->value_ids);
            });
        })
            ->when($request->properties, function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    foreach ($request->properties as $property) {
                        // Handle range type properties
                        if (isset($property['type']) && $property['type'] == 'range') {
                            $query->whereHas('properties', function ($q) use ($property) {
                                $q->where('advertisement_property.property_id', $property['id']);
                                $min = isset($property['min']) ? (float) $property['min'] : null;
                                $max = isset($property['max']) ? (float) $property['max'] : null;
                                $q->whereBetween(DB::raw('CAST(advertisement_property.text AS DECIMAL)'), [$min, $max]);
                            });
                        }
                        // Handle text search properties
                        elseif (isset($property['text'])) {
                            $query->whereHas('properties', function ($q) use ($property) {
                                $q->where('advertisement_property.property_id', $property['id'])
                                    ->where('advertisement_property.text', 'like', '%' . $property['text'] . '%');
                            });
                        }
                        // Handle simple ID properties
                        elseif (isset($property['id'])) {
                            $query->whereHas('properties', function ($q) use ($property) {
                                $q->where('advertisement_property.property_id', $property['id']);
                            });
                        }
                    }
                });
            })
            ->paginate();

        if(count($advertisements) > 0){
            $data['specifications'] = AttributesCategoryResource::collection($advertisements->first()->used_tag_key);

            $data['advertisements'] = AdvertisementsResource::collection($advertisements)->response()->getData();
        }else {
            $data = null;
        }
        return RespondActive::success('The action ran successfully!', $data);
    }
}
