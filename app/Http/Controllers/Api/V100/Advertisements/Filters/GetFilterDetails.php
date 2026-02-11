<?php

namespace App\Http\Controllers\Api\V100\Advertisements\Filters;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Categories\GetAttributesCategoryRequest;
use App\Http\Resources\Categories\AttributesCategoryResource;
use App\Http\Resources\Countries\LocationsResource;
use App\Models\Advertisement;
use App\Models\Area;
use App\Models\AttributeCategory;
use App\Models\Category;
use App\Models\City;
use App\Models\Government;
use App\Services\RespondActive;

class GetFilterDetails extends Controller
{
    public function __invoke(GetAttributesCategoryRequest $request)
    {

        $data['governments'] = LocationsResource::collection(Government::whereNull('translation_id')->get());

        $data['cities'] = LocationsResource::collection(City::whereNull('translation_id')->get());

        $category=Category::whereId($request->category_id)->first();
//        $attributes = AttributeCategory::where('category_id', $request->category_id)->get();

        $data['attributes'] = AttributesCategoryResource::collection($category->properties);

        $advertisements =
        Advertisement::visible()
        ->when($request->category_id, function ($query) use ($request) {
            $sub_categories = Category::with('subcategory')
                ->find($request->category_id)->subcategory->pluck('id');

            $query->whereIn('category_id', $sub_categories);
        })
        ->when($request->sub_category_id, function ($query) use ($request) {
            $query->where('category_id', $request->sub_category_id);
        });

        $data['min_price'] = $advertisements->min('price') ?: 0;

        $data['max_price'] = $advertisements->max('price') ?: 0;

        return RespondActive::success('The action ran successfully!', $data);
    }
}
