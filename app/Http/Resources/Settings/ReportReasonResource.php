<?php

namespace App\Http\Resources\Settings;

use Illuminate\Http\Resources\Json\JsonResource;

class ReportReasonResource extends JsonResource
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
                'reason'     => $this->reason,
            ]),
            $this->mergeWhen(app()->getLocale() != 'ar', function() {
                return [
                    'reason' => optional($this->translation)->reason,
                ];
            }),
        ];
    }
}
