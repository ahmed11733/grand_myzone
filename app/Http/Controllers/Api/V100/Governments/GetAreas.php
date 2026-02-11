<?php

namespace App\Http\Controllers\Api\V100\Governments;

use App\Http\Controllers\Controller;
use App\Http\Resources\Countries\LocationsResource;
use App\Models\Area;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetAreas extends Controller
{
    public function __invoke(Request $request)
    {
        $areas =
        Area::where('city_id', $request->city_id)
        ->whereNull('translation_id')
        ->with('translation')
        ->get();

        $areas = LocationsResource::collection($areas);

        return RespondActive::success('The action ran successfully!', $areas);
    }
}
