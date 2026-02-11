<?php

namespace App\Http\Resources\Message;

use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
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
            'message'       => $this->message->message != null ? $this->message->message : __('Photo sent.'),

            'unread_count'       => auth()->user()->id!=$this->message->sender_id?$this->unread_count():0,
            'user'          => new UserResource($this->other_node)
        ];
    }
}
