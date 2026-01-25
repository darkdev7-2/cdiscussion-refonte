<div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }} mb-4 message-item" data-id="{{ $message->id }}">
    <div
        class="{{ $isMe ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-bl-none' }} rounded-lg px-4 py-2 max-w-[70%] shadow relative group">
        <p class="text-sm break-words">{{ $message->content }}</p>
        <span class="text-[10px] opacity-70 block mt-1 {{ $isMe ? 'text-indigo-100' : 'text-gray-500' }}">
            {{ $message->created_at->format('H:i') }}
            @if($isMe)
                <span class="ml-1">{{ $message->read_at ? '✓✓' : '✓' }}</span>
            @endif
        </span>
    </div>
</div>