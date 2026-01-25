<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <a href="{{ route('forum.index') }}" class="text-gray-500 hover:text-gray-700">Forum</a>
                <span class="mx-2">/</span>
                {{ $category->title }}
            </h2>
            <a href="{{ route('forum.threads.create') }}?category={{ $category->id }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                New Topic
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($threads as $thread)
                        <div
                            class="flex items-center justify-between py-4 border-b border-gray-100 dark:border-gray-700 last:border-0 {{ $thread->is_pinned ? 'bg-indigo-50 dark:bg-gray-700 -mx-6 px-6' : '' }}">
                            <div class="flex-1 min-w-0 pr-4">
                                <div class="flex items-center mb-1">
                                    @if($thread->is_pinned)
                                        <span
                                            class="mr-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                            Pinned
                                        </span>
                                    @endif
                                    @if($thread->is_locked)
                                        <span
                                            class="mr-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Locked
                                        </span>
                                    @endif
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 truncate">
                                        <a href="{{ route('forum.threads.show', [$category->slug, $thread->slug]) }}"
                                            class="hover:underline">
                                            {{ $thread->title }}
                                        </a>
                                    </h3>
                                </div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <span class="truncate">Started by {{ $thread->author->name }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $thread->created_at->diffForHumans() }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $thread->views_count }} views</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <div class="text-lg font-bold text-gray-800 dark:text-gray-200">
                                    {{ $thread->posts_count - 1 }}</div>
                                <div class="text-xs text-gray-500">Replies</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            No discussions in this category yet. Be the first to start one!
                        </div>
                    @endforelse

                    <div class="mt-6">
                        {{ $threads->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>