@if(Auth::check() && Auth::id())
    <!-- Floating Chat Button -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
        <button id="chatToggleBtn" class="btn btn-success rounded-circle shadow-lg d-flex align-items-center justify-content-center" 
                style="width: 60px; height: 60px; font-size: 1.25rem;">
            <i class="fas fa-comments"></i>
            <span id="chatBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                0
            </span>
        </button>
    </div>

    <!-- Chat Window -->
    <div id="chatbotBox" class="position-fixed bottom-0 end-0 p-3" style="display: none; z-index: 1051; width: 350px; max-width: 90%;">
        <div class="card shadow-lg rounded-4 border-0">
            <!-- Header -->
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle me-2"></i>
                    <span class="fw-semibold">Chat with Admin</span>
                </div>
                <button id="chatCloseBtn" type="button" class="btn-close btn-close-white"></button>
            </div>

            <!-- Messages -->
            <div id="chatMessages" class="card-body overflow-auto" style="height: 300px;">
                <div class="text-center text-muted small mb-2">Today</div>
                <div class="p-2 bg-light rounded-3 mb-2" style="max-width: 75%;">👋 Hi, how can I help you today?</div>
                @foreach($messages as $message)
                    @if($message->sender_id == Auth::id())
                        <div class="d-flex justify-content-end mb-2">
                            <div class="p-2 bg-primary text-white rounded-3" style="max-width: 75%;">
                                {{ $message->content }}
                                <div class="text-end text-white-50 small mt-1">
                                    {{ \Carbon\Carbon::parse($message->created_at)->format('h:i A') }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="d-flex justify-content-start mb-2">
                            <div class="p-2 bg-light rounded-3" style="max-width: 75%;">
                                {{ $message->content }}
                                <div class="text-start text-muted small mt-1">
                                    {{ \Carbon\Carbon::parse($message->created_at)->format('h:i A') }}
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Input -->
            <div class="card-footer bg-white rounded-bottom-4">
                <form action="{{ route('chats.store') }}" method="POST" class="d-flex">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $receiverId }}">
                    <input type="text" name="content" class="form-control rounded-pill me-2" placeholder="Type a message..." autocomplete="off">
                    <button class="btn btn-primary rounded-pill px-3" type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBox = document.getElementById('chatbotBox');
        const toggleBtn = document.getElementById('chatToggleBtn');
        const closeBtn = document.getElementById('chatCloseBtn');
        const chatMessages = document.getElementById('chatMessages');

        toggleBtn.addEventListener('click', () => {
            chatBox.style.display = 'block';
            toggleBtn.style.display = 'none';
            chatMessages.scrollTop = chatMessages.scrollHeight;
        });

        closeBtn.addEventListener('click', () => {
            chatBox.style.display = 'none';
            toggleBtn.style.display = 'flex';
        });

        @if(session('chat_open'))
            chatBox.style.display = 'block';
            toggleBtn.style.display = 'none';
            chatMessages.scrollTop = chatMessages.scrollHeight;
        @endif
    });
</script>

<style>
    #chatbotBox .card-body::-webkit-scrollbar {
        width: 6px;
    }
    #chatbotBox .card-body::-webkit-scrollbar-thumb {
        background-color: rgba(0,0,0,0.1);
        border-radius: 3px;
    }
    #chatbotBox .card-body::-webkit-scrollbar-track {
        background-color: transparent;
    }

    #chatToggleBtn:hover {
        transform: scale(1.1);
        transition: transform 0.2s;
    }

    /* Message bubbles smooth corners */
    #chatMessages .rounded-3 {
        border-radius: 12px;
    }

    /* Badge for unread messages */
    #chatBadge {
        font-size: 0.6rem;
        padding: 2px 5px;
    }
</style>
