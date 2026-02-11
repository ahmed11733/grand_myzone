<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Models\AttributeCategory;
use App\Models\Category;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetAdvertisementSpecifications extends Controller
{
    public function __invoke(Request $request)
    {
        $category = Category::whereId($request->category_id)->first();

        $data = ValuesAttributeCategoryResource::collection($category->tags()->whereNull('translation_id')
            ->with('translation')
            ->get());

        return RespondActive::success('The action ran successfully!', $data);
    }
}
