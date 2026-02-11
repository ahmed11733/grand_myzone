<?php

namespace App\Http\Resources\Message;

use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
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
            'message'       => $this->messages()->first()->message,
            'time'          => $this->created_at->format('H:i'),
            'unread_count'  => $this->unread_count()->unread_messages_count,
            'user'          => new UserResource($this->user)
        ];
    }
}
