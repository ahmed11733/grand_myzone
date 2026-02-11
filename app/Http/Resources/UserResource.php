<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'image'      => $this->image,
            'token'      => $this->token,
            'completed_profile'      => (int)$this->completed_profile,
            'is_follow'  => auth('sanctum')->user() ? auth('sanctum')->user()->following->contains($this->id) : false,
            'verified'   => $this->isCurrentlyVerified() && $this->verified_views_remaining > 0,
            'varify_start_date'   => $this->verified_from ? $this->verified_from->format('Y-m-d') : $this->requested_verified_from?->format('Y-m-d'),
            'varify_end_date'   => $this->verified_to ? $this->verified_to->format('Y-m-d') : $this->requested_verified_to?->format('Y-m-d'),
            'verified_views_remaining'   => $this->verified_views_remaining ?? null,
        ];
    }
}
