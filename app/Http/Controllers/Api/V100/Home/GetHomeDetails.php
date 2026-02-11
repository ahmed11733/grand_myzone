<?php

namespace App\Http\Controllers\Api\V100\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannersResource;
use App\Http\Resources\Categories\CategoriesResource;
use App\Http\Resources\UserResource;
use App\Models\Banner;
use App\Models\Category;
use App\Services\RespondActive;

class GetHomeDetails extends Controller
{
    public function __invoke()
    {
        $data['user_has_story'] = auth('sanctum')->user() ? auth('sanctum')->user()->stories()->exists() : false;

        $data['stories'] =
        auth('sanctum')->user() ?
        UserResource::collection(
            auth('sanctum')->user()
                ->following()
                ->whereHas('stories', function ($query) {
                    $query->where('created_at', '>=', now()->subDay());
                })
                ->get()
        )
        : [];

        $slider =
        Banner::with('translation')
        ->where('is_slider', 1)
        ->whereNull('translation_id')
        ->get();

        $data['slider'] = BannersResource::collection($slider);

        $banner =
        Banner::with('translation')
        ->where('is_slider', 0)
        ->whereNull('translation_id')
        ->get();

        $data['images'] = BannersResource::collection($banner);
//        $data['images'] = Banner::select('id', 'link_type', 'link_id', 'image')->where('is_slider', 0)->inRandomOrder()->get();

        $categories = Category::mainCategory()
            ->orderByRaw('`order` IS NULL, `order` ASC')
            ->get();

        $data['categories'] = CategoriesResource::collection($categories);

        $data['notification_count'] = auth('sanctum')->user() ?
        auth('sanctum')->user()
        ->notifications()
        ->whereSeen(0)
        ->count()
        : 0 ;

        return RespondActive::success('The action ran successfully!', $data);
    }
}
