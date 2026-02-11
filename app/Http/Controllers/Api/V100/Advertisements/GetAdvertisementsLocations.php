<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class GetAdvertisementsLocations extends Controller
{
    public function __invoke(): JsonResponse
    {
        $locations = Advertisement::select('id', 'latitude', 'longitude', 'title', 'description')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when(request('category_id'), function ($query, $categoryId) {
                $category = Category::find($categoryId);
                if ($category && is_null($category->parent_id)) {
                    // Parent category - get children IDs and search with them
                    $childrenIds = $category->subcategory()->pluck('id')->toArray();
                    $categoryIds = array_merge([$categoryId], $childrenIds);
                    $query->whereIn('category_id', $categoryIds);
                } else {
                    $query->where('category_id', $categoryId);
                }
            })
            ->when(request('government_id'), function ($query, $governmentId) {
                $query->where('government_id', $governmentId);
            })
            ->when(request('city_id'), function ($query, $cityId) {
                $query->where('city_id', $cityId);
            })
            ->when(request('search_text'), function ($query, $searchText) {
                $query->where(function ($q) use ($searchText) {
                    $q->where('title', 'like', '%' . $searchText . '%')
                      ->orWhere('description', 'like', '%' . $searchText . '%')
                      ->orWhere('area', 'like', '%' . $searchText . '%')
                      ->orWhere('address', 'like', '%' . $searchText . '%')
                      ->orWhereHas('government', function ($govQuery) use ($searchText) {
                          $govQuery->where('name', 'like', '%' . $searchText . '%')
                              ->orWhereHas('translations', function ($transQuery) use ($searchText) {
                                  $transQuery->where('name', 'like', '%' . $searchText . '%');
                              });
                      })
                      ->orWhereHas('city', function ($cityQuery) use ($searchText) {
                          $cityQuery->where('name', 'like', '%' . $searchText . '%')
                              ->orWhereHas('translations', function ($transQuery) use ($searchText) {
                                  $transQuery->where('name', 'like', '%' . $searchText . '%');
                              });
                      });
                });
            })
            ->get();
 
        return response()->json($locations);
    }
}
