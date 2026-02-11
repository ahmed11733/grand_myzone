<?php

namespace App\Http\Resources\Advertisements;

use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvertisementsResource extends JsonResource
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
                'id' => $this->id,
                'title' => $this->title,
                'price' => $this->price,
                'special' => $this->special,
                'is_favorite' => $this->wishlist->contains(auth('sanctum')->user()),
                'image' => count($this->images) > 0 ? $this->images->first()->image : '',
                'count_images' => $this->images->count(),
                'visible' => $this->visible,
                'purchased' => $this->purchased,
                'tag' => new ValuesAttributeCategoryResource($this->tag),
                'created_at' => $this->created_at->diffForHumans(),
                'ended_at' => optional($this->ended_at)->diffInDays(),
                'user' => new UserResource($this->user),
                'city_object' => [
                    'id' => optional($this->city)->id,
                    'name' => app()->getLocale() == 'ar'
                        ? optional($this->city)->name
                        : optional($this->city->translation)->name ?? optional($this->city)->name,
                ],

                'government_object' => [
                    'id' => optional($this->government)->id,
                    'name' => app()->getLocale() == 'ar'
                        ? optional($this->government)->name
                        : optional($this->government->translation)->name ?? optional($this->government)->name,
                ],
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
                'properties' => AdvertisementPropertiesResource::collection($this->whenLoaded('properties')),
                'is_ground' => $this->id == 969 ? true : false,
                'seen_count'   => $this->view_count,
            ];
    }
}
