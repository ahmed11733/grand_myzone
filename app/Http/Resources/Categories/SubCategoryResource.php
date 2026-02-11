<?php

namespace App\Http\Resources\Categories;

use App\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;

class SubCategoryResource extends JsonResource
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
                'id'        => $this->id,
                $this->mergeWhen(app()->getLocale() == 'ar', [
                    'name'      => $this->name,
                ]),
                $this->mergeWhen(app()->getLocale() != 'ar', function() {
                    return [
                        'name'     => optional($this->translation)->name,
                    ];
                }),
                'all_ads'   => $this->all_ads,
                'image'     => $this->image,
                'link'      => $this->link,
                $this->mergeWhen($this->category->is_event == 1, [
                    'description'  => $this->description
                ]),
                'attributes'    => $this->attributes->count()
//                $this->mergeWhen($request->tag == 1, [
//                    'tags'  => ValuesAttributeCategoryResource::collection(Category::values())
//                ]),
            ];
    }
}
