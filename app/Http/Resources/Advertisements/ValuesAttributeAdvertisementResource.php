<?php

namespace App\Http\Resources\Advertisements;

use App\Models\Advertisement;
use Illuminate\Http\Resources\Json\JsonResource;

class ValuesAttributeAdvertisementResource extends JsonResource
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
            $this->mergeWhen(app()->getLocale() == 'ar', [
                'key_name'      => $this->name,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'key_name'     => optional($this->translation)->name,
                ];
            }),
            $this->mergeWhen(app()->getLocale() == 'ar', [
                'text'          => $this->parent_id!=null ? $this->name  :$this->pivot->text,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'text'          => $this->parent_id!=null ? $this->translation->name  :$this->pivot->text,
                ];
            }),

//            'text'          => $this->parent_id!=null ? $this->name  :$this->pivot->text,
//            'used_tag'      => optional($this->parent)->used_tag,
            'type'          => $this->parent_id==null ? $this->type:$this->parent->type,
//            'attribute_type'=> optional($this->parent)->attribute_type,
            'image'         => $this->image,
            'is_category_type'         => $this->is_category_type
        ];
    }
}
