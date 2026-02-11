<?php

namespace App\Http\Resources\Categories;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoriesResource extends JsonResource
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
                'is_event'  => $this->is_event,
                'order'  => $this->order,
                'image'     => $this->image,
            ];
    }
}
