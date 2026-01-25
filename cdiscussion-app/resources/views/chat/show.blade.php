<x-app-layout>
    <div class="h-[calc(100vh-65px)] flex overflow-hidden bg-gray-100 dark:bg-gray-900">

        <!-- Sidebar Contacts (Md+) -->
        <div
            class="hidden md:flex flex-col w-80 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">Discussions</h2>
            </div>
            <div class="flex-1 overflow-y-auto">
                @foreach($contacts as $contact)
                    <a href="{{ route('chat.show', $contact->id) }}"
                        class="flex items-center p-4 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700 {{ $contact->id === $user->id ? 'bg-indigo-50 dark:bg-gray-700' : '' }}">
                        <div class="flex-shrink-0">
                            <div
                                class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                                {{ substr($contact->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $contact->name }}</p>
                            <p class="text-xs text-gray-500">{{ $contact->email }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Chat Area -->
        <div class="flex-1 flex flex-col min-w-0 bg-white dark:bg-gray-900">
            <!-- Header -->
            <div
                class="p-4 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm flex items-center justify-between z-10">
                <div class="flex items-center">
                    <a href="{{ route('chat.index') }}" class="md:hidden mr-4 text-gray-500 hover:text-gray-700">
                        &larr;
                    </a>
                    <div
                        class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $user->name }}</h3>
                        <span class="text-xs text-green-500 flex items-center">● En ligne (simulé)</span>
                    </div>
                </div>
            </div>

            <!-- Messages Stream -->
            <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 dark:bg-gray-900">
                @foreach($messages as $message)
                    @include('chat.message-bubble', ['message' => $message, 'isMe' => $message->sender_id === auth()->id()])
                @endforeach
            </div>

            <!-- Input Area -->
            <div class="p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <form id="chat-form" class="flex space-x-3">
                    <input type="text" id="message-input"
                        class="flex-1 rounded-full border-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Type a message...">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-full p-3 shadow-lg transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const messagesContainer = document.getElementById('messages-container');
        let lastMessageId = {{ $messages->last() ? $messages->last()->id : 0 }};
        const receiverId = {{ $user->id }};

        // Scroll to bottom on load
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Send Message
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const content = messageInput.value.trim();
            if (!content) return;

            // Optimistic Update (Optional) or Wait for Server
            messageInput.value = '';

            try {
                const response = await fetch(`/chat/${receiverId}/send`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ content })
                });

                const data = await response.json();
                if (data.success) {
                    messagesContainer.insertAdjacentHTML('beforeend', data.html);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    lastMessageId = data.message.id;
                }
            } catch (error) {
                console.error('Error sending message:', error);
                alert('Erreur lors de l\'envoi');
            }
        });

        // Poll for new messages
        setInterval(async () => {
            try {
                const response = await fetch(`/chat/${receiverId}/fetch?last_id=${lastMessageId}`);
                const data = await response.json();

                if (data.count > 0) {
                    messagesContainer.insertAdjacentHTML('beforeend', data.html);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    lastMessageId = data.last_id;
                }
            } catch (error) {
                // Silent fail on polling errors
                console.error('Polling error', error);
            }
        }, 3000); // 3 seconds
    </script>
</x-app-layout>