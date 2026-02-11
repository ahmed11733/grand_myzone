<?php

namespace App\Http\Controllers\Api\V100\Categories;

use App\Http\Controllers\Controller;
use App\Http\Resources\Categories\CategoriesResource;
use App\Models\Category;
use App\Services\RespondActive;

class GetCategories extends Controller
{
    public function __invoke()
    {
        $categories = Category::mainCategory()
            ->with('translation')
            ->orderByRaw('`order` IS NULL, `order` DESC')
            ->get();

        $categories = CategoriesResource::collection($categories);

        return RespondActive::success('The action ran successfully!', $categories);
    }
}
