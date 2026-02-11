<?php

namespace App\Http\Controllers\Api\V100\Messages;

use App\Http\Controllers\Controller;
use App\Http\Resources\Message\ConversationResource;
use App\Http\Resources\Message\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetChats extends Controller
{
    public function __invoke(Request $request)
    {
        $conversations =
        Conversation::where(function ($query) use ($request) {
            $query->where( 'user_one_id', $request->user()->id );
        })
        ->orWhere(function ($query) use ($request) {
            $query->where( 'user_two_id', $request->user()->id );
        })
        ->with(['message'=>function($query){
            $query->orderBy('read','asc');
        }])
//                        ->latest()
            ->selectRaw("conversations.*, (SELECT MAX(created_at) from messages WHERE messages.conversation_id=conversations.id) as latest_message_on")
            ->orderBy("latest_message_on", "DESC")

            ->paginate();

        $messages = ConversationResource::collection($conversations)->response()->getData();

        return RespondActive::success('The action ran successfully!', $messages);
    }
}
