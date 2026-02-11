<?php

namespace App\Http\Resources\Settings;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingsResource extends JsonResource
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
                'value' => $this->value,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'value'     => optional($this->translation)->value,
                ];
            }),
            'image'     => $this->image,
        ];
    }
}
