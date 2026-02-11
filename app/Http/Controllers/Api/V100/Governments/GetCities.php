<?php

namespace App\Http\Controllers\Api\V100\Governments;

use App\Http\Controllers\Controller;
use App\Http\Resources\Categories\CategoriesResource;
use App\Http\Resources\Countries\LocationsResource;
use App\Models\Category;
use App\Models\City;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetCities extends Controller
{
    public function __invoke(Request $request)
    {
        $cities =
        City::where('government_id', $request->government_id)
        ->whereNull('translation_id')
        ->with('translation')
        ->get();

        $cities = LocationsResource::collection($cities);

        return RespondActive::success('The action ran successfully!', $cities);
    }
}
