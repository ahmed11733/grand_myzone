<?php

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;

class BannersResource extends JsonResource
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
            'id'            => $this->id,
//            $this->mergeWhen(app()->getLocale() == 'ar', [
                'link_type' => $this->link_type,
                'link_id'   => $this->link_id,
            $this->mergeWhen($this->link_type=='sub_category', function () {
                return [
                    'category_id'       => Category::whereId($this->link_id)->first()->parent_id,
                    'category_name'       => Category::whereId($this->link_id)->first()->name,
                ];
            }),

                'image'     => $this->image,
//            $this->mergeWhen(app()->getLocale() != 'ar', function() {
//                return [
//                    'image' => optional($this->translation)->image,
//                ];
//            })
        ];
    }
}
