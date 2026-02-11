<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $guarded = [];

    protected $dates = ['created_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function unread_count()
    {
        return $this->where(['sender_id' => $this->sender_id, 'receiver_id' => $this->receiver_id])
            ->withCount([
                'messages as unread_messages_count' => function ($query) {
                    $query->where('read', 0);
            }])->first();
    }
}
