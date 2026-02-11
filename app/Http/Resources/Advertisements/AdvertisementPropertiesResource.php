<?php

namespace App\Http\Resources\Advertisements;

use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Http\Resources\Comments\CommentsResource;
use App\Http\Resources\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvertisementPropertiesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'name_en' => $this->translation->name ?? $this->name,
            'type' => $this->type,
            'value' => $this->pivot->text,
        ];
    }
}
