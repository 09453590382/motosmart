<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageService
{
    public function getMessagedCustomers(): Collection
    {
        $authUserId = Auth::user()->user_id;

        $userIds = Message::where('sender_id', $authUserId)
            ->orWhere('receiver_id', $authUserId)->pluck('sender_id', 'receiver_id')
            ->flatten()->unique()->reject(fn($id) => $id == $authUserId);

        return User::whereIn('user_id', $userIds)
            ->where('role_id', 2)
            ->get();
    }

    public function getConversation(User $selectedUser): Collection
    {
        $authUser = Auth::user();

        return Message::where(function ($q) use ($authUser, $selectedUser) {
                $q->where('sender_id', $authUser->user_id)
                  ->where('receiver_id', $selectedUser->user_id);
            })
            ->orWhere(function ($q) use ($authUser, $selectedUser) {
                $q->where('sender_id', $selectedUser->user_id)
                  ->where('receiver_id', $authUser->user_id);
            })
            ->orderBy('created_at')->get();
    }

    public function sendMessage(User $receiver, string $content): Message
    {
        return DB::transaction(function () use ($receiver, $content) {
            return Message::create([
                'sender_id'   => Auth::user()->user_id,
                'receiver_id' => $receiver->user_id,
                'content'     => $content,
            ]);
        });
    }
}
