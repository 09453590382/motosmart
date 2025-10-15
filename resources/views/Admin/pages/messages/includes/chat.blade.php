{{-- <div class="col-md-8" style="height: 60vh; display: flex; flex-direction: column;">
    <div class="border rounded p-3 mb-3 flex-grow-1 overflow-auto bg-white">
        @if($selectedUser)
            @if(!$messages->isEmpty())
                @foreach($messages as $message)
                    <div class="mb-2 d-flex {{ $message->sender_id == auth()->user()->user_id ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="p-2 rounded {{ $message->sender_id == auth()->user()->user_id ? 'border bg-light' : 'bg-light border' }}" style="max-width: 50%;">
                            {{ $message->content }} 
                            <div class="form-text text-end mt-1" style="font-size: 10px;">
                                {{ $message->created_at->format('D h:i A') }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center text-muted">No messages yet.</p>
            @endif
        @else
            <p class="text-center text-muted">Select a customer to view messages.</p>
        @endif
    </div>
    @if($selectedUser)
        <form action="{{ route('messages.send', $selectedUser->user_id) }}" method="POST" class="d-flex">
            @csrf
            <input type="text" name="content" class="form-control me-2" placeholder="Type a message..." required>
            <button type="submit" class="btn btn-success">Send</button>
        </form>
    @endif
</div> --}}
