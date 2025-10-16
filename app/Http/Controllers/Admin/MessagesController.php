<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\Admin\MessageService;

class MessagesController extends Controller
{
    protected MessageService $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function index($user_id = null)
    {
        try {
            $customers = $this->messageService->getMessagedCustomers();
            $messages = collect();
            $selectedUser = null;

            if ($user_id) {
                $selectedUser = User::findOrFail($user_id);
                $messages = $this->messageService->getConversation($selectedUser);
            }

            return view('admin.pages.messages.index', compact('customers', 'messages', 'selectedUser'));
        } catch (\Throwable $e) {
            report($e); 
            return response()->view('error.admin500');
        }
    }

    public function send(Request $request, User $user)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        try {
            $this->messageService->sendMessage($user, $request->content);

            return redirect()
                ->route('admin.messages.index', $user->user_id)
                ->with('success', 'Message sent successfully.');
        } catch (\Throwable $e) {
            report($e); 
            return response()->view('error.admin500');
        }
    }
}
