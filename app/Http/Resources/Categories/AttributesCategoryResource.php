<?php

namespace App\Http\Resources\Categories;

use Illuminate\Http\Resources\Json\JsonResource;

class AttributesCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
//        return [
//            'id'        => $this->id,
//            $this->mergeWhen(app()->getLocale() == 'ar', [
//                'name'      => $this->key,
//            ]),
//            $this->mergeWhen(app()->getLocale() != 'ar', function() {
//                return [
//                    'name'     => optional($this->translation)->key,
//                ];
//            }),
//            'key_type'  => $this->value_type,
//            'values'    => ValuesAttributeCategoryResource::collection($this->values)
//        ];
        return [
            'id'                => $this->id,
            $this->mergeWhen(app()->getLocale() == 'ar', [
                'key_name'      => $this->name,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'key_name'     => optional($this->translation)->name,
                ];
            }),

            'type'              => $this->type,
//            'used_tag'          => $this->is_category_type,
            'image'             => $this->image,
            'values'            => ValuesAttributeCategoryResource::collection($this->values)
        ];

    }
}
