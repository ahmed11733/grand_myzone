<?php

namespace App\Http\Resources\Countries;

use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationsResource extends JsonResource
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
            'government_id'            => $this->government_id,
            $this->mergeWhen(app()->getLocale() == 'ar', [
                'name'      => $this->name,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'name'  => optional($this->translation)->name,
                ];
            })
        ];
    }
}
