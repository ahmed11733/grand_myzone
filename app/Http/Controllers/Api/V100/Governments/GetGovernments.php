<?php

namespace App\Http\Controllers\Api\V100\Governments;

use App\Http\Controllers\Controller;
use App\Http\Resources\Categories\CategoriesResource;
use App\Http\Resources\Countries\LocationsResource;
use App\Models\Category;
use App\Models\City;
use App\Models\Government;
use App\Services\RespondActive;

class GetGovernments extends Controller
{
    public function __invoke()
    {
        $governments =
        Government::with('translation')
        ->whereNull('translation_id')
        ->get();

        $governments = LocationsResource::collection($governments);

        return RespondActive::success('The action ran successfully!', $governments);
    }
}
