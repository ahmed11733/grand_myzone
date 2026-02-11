<?php

namespace App\Http\Controllers\Api\V100\Advertisements\Filters;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Advertisements\Filters\GetSearchRequest;
use App\Http\Resources\Advertisements\SearchAdvertisementsResource;
use App\Models\Advertisement;
use App\Services\RespondActive;

class GetSearch extends Controller
{
    public function __invoke(GetSearchRequest $request)
    {
        $advertisements = Advertisement::where('title', 'like', '%'.$request->search.'%')
                            ->visible()->take(10)->get();

        $advertisements = SearchAdvertisementsResource::collection($advertisements);

        return RespondActive::success('The action ran successfully!', $advertisements);
    }
}
