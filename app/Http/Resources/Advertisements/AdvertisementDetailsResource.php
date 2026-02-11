<?php

namespace App\Http\Resources\Advertisements;

use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Http\Resources\Comments\CommentsResource;
use App\Http\Resources\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvertisementDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                => $this->id,
            'title'             => $this->title,
            'description'       => $this->description,
            'images'            => $this->images,
            'price'             => $this->price,
            'purchased'         => $this->purchased,
            'created_at'        => Carbon::parse($this->created_at)->diffForHumans(),
            'negotiable'        => $this->negotiable,
            'tag'               => new ValuesAttributeCategoryResource($this->tag),
//            'values'            => ValuesAttributeAdvertisementResource::collection($this->getValueKeyText),
            'values'            => ValuesAttributeAdvertisementResource::collection($this->properties),
            'is_favorite'       => $this->wishlist->contains(auth('sanctum')->user()),
            'address'           => $this->address,
            'latitude'          => $this->latitude == "null" || $this->latitude == null ? "0" : $this->latitude,
            'longitude'         => $this->longitude == "null" || $this->longitude == null ? "0" : $this->longitude,
            'government_id'     => optional($this->government)->id,
            'city_id'           => optional($this->city)->id,
            'area'           =>$this->area,
            $this->mergeWhen(app()->getLocale() == 'ar', [
                'government'        => optional($this->government)->name,
                'city'              => optional($this->city)->name,
                'area'              => $this->area,

            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'government'        => optional($this->government)->translation->name,
                    'city'              => optional($this->city)->translation->name,
                    'area'              => $this->area,

                ];
            }),
            'user'              => new UserResource($this->user),
            'comments_count'    => $this->comments()->count(),
            'comments'          => CommentsResource::collection($this->comments->take(10)),
            'category_name' => app()->getLocale() == 'ar'
                ? optional($this->category->category)->name
                : optional(optional($this->category->category)->translation)->name,
            'category_id'       => $this->category->category?$this->category->category->id:0,
            'sub_category_name' => app()->getLocale()=='ar'?$this->category->name:$this->category->translation->name,
            'sub_category_id'   => $this->category->id,
            'visible'   => $this->visible,
            'seen_count'   => $this->view_count,
        ];
    }
}
