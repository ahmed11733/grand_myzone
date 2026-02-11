<?php

namespace App\Http\Controllers\Api\V100\Categories;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Categories\GetSubAttributesCategoryRequest;
use App\Http\Resources\Categories\AttributesCategoryResource;
use App\Models\SubAttributeCategory;
use App\Services\RespondActive;

class GetSubAttributesCategory extends Controller
{
    public function __invoke(GetSubAttributesCategoryRequest $request)
    {
        $sub = SubAttributeCategory::where('attribute_category_id', $request->attribute_category_id)->get();

        $sub_attributes = AttributesCategoryResource::collection($sub);

        return RespondActive::success('The action ran successfully!', $sub_attributes);
    }
}
