<?php

namespace App\Http\Controllers\Api\V100\Categories;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Categories\GetSubCategoryRequest;
use App\Http\Resources\Categories\SubCategoryResource;
use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Models\Category;
use App\Services\RespondActive;

class GetSubCategory extends Controller
{
    public function __invoke(GetSubCategoryRequest $request)
    {
        $category = Category::whereId($request->category_id)->first();

        $data['tags'] = ValuesAttributeCategoryResource::collection($category->tags()        ->whereNull('translation_id')
            ->with('translation')
            ->get());

        $categories = Category::where('parent_id', $request->category_id)->with('translation')->get();

        $data['sub_categories'] = SubCategoryResource::collection($categories);

        return RespondActive::success('The action ran successfully!', $data);
    }
}
