<?php

namespace App\Http\Resources\Categories;

use Illuminate\Http\Resources\Json\JsonResource;

class ValuesAttributeCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        //                ->whereDate('ended_at', '>', now()->format('Y-m-d'));
            return [
                'id' => $this->id,
                $this->mergeWhen(app()->getLocale() == 'ar' && $this->translation_id != null, [
                    'key_name' => optional($this->translationChild)->name??$this->translation->name,
                ]),
                $this->mergeWhen(app()->getLocale() == 'ar' && $this->translation_id == null, function () {
                    return [
                        'key_name' => $this->name,
                    ];
                }),

                $this->mergeWhen(app()->getLocale() != 'ar' && $this->translation_id == null, function () {
                    return [
                        'key_name' => optional($this->translationParent)->name??$this->translation->name,
                    ];
                }),
                $this->mergeWhen(app()->getLocale() != 'ar' && $this->translation_id != null, function () {
                    return [
                        'key_name' => $this->name,
                    ];
                }),
            ];

    }
}
