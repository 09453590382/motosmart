<?php

namespace App\Services\Shop;

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChatService
{
    public function getMessagesWithAdmin()
    {
        $receiverId = User::where('role_id', 1)->value('user_id');

        $messages = Message::where(function ($query) use ($receiverId) {
            $query->where('sender_id', Auth::id())
                  ->where('receiver_id', $receiverId);
        })
        ->orWhere(function ($query) use ($receiverId) {
            $query->where('sender_id', $receiverId)
                  ->where('receiver_id', Auth::id());
        })
        ->orderBy('created_at', 'asc')
        ->get();

        return compact('messages', 'receiverId');
    }

    public function sendMessage($receiverId, $content)
    {
        return Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $receiverId,
            'content' => $content,
        ]);
    }
}
