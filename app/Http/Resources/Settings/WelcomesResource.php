<?php

namespace App\Http\Resources\Settings;

use Illuminate\Http\Resources\Json\JsonResource;

class WelcomesResource extends JsonResource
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
                'title'     => $this->title,
                'content'   => $this->content,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'title'     => optional($this->translation)->title,
                    'content'   => optional($this->translation)->content,
                ];
            }),
            'image'     => $this->image,
        ];
    }
}
