<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <a href="{{ route('forum.index') }}" class="text-gray-500 hover:text-gray-700">Forum</a>
                <span class="mx-2">/</span>
                <a href="{{ route('forum.category', $category->slug) }}"
                    class="text-gray-500 hover:text-gray-700">{{ $category->title }}</a>
                <span class="mx-2">/</span>
                {{ Str::limit($thread->title, 50) }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Thread Title & Status -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 flex items-center">
                    {{ $thread->title }}
                    @if($thread->is_locked)
                        <span class="ml-3 px-3 py-1 text-sm rounded-full bg-red-100 text-red-800">Locked</span>
                    @endif
                </h1>
            </div>

            <div class="space-y-6">
                @foreach($posts as $post)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                        id="post-{{ $post->id }}">
                        <div class="p-6 flex flex-col md:flex-row gap-6">
                            <!-- Author Info -->
                            <div
                                class="md:w-48 flex-shrink-0 text-center md:text-left md:border-r md:border-gray-100 dark:md:border-gray-700 md:pr-6">
                                <div class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ $post->author->name }}
                                </div>
                                <div class="text-sm text-gray-500 mb-2">Member</div>
                                <div class="text-xs text-gray-400">Joined {{ $post->author->created_at->format('M Y') }}
                                </div>
                            </div>

                            <!-- Post Content -->
                            <div class="flex-grow">
                                <div class="text-gray-400 text-xs mb-4 flex justify-between">
                                    <time
                                        datetime="{{ $post->created_at }}">{{ $post->created_at->format('M d, Y \a\t H:i') }}</time>
                                    <span>#{{ $loop->iteration + (($posts->currentPage() - 1) * $posts->perPage()) }}</span>
                                </div>

                                <div class="prose dark:prose-invert max-w-none mb-6">
                                    {!! nl2br(e($post->content)) !!}
                                </div>

                                @if(Auth::check() && (Auth::id() === $post->user_id || Auth::user()->hasRole('admin')))
                                    <div class="flex justify-end">
                                        <form action="{{ route('forum.posts.destroy', $post->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 hover:text-red-700 text-sm">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>

            <!-- Reply Form -->
            @auth
                @if(!$thread->is_locked)
                    <div class="mt-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">Reply to this discussion</h3>
                            <form action="{{ route('forum.posts.store', $thread->slug) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <textarea name="content" rows="5"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600"
                                        placeholder="Type your reply here..." required></textarea>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Post Reply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="mt-8 p-4 bg-yellow-100 text-yellow-800 rounded-md text-center">
                        This discussion has been locked. New replies are no longer accepted.
                    </div>
                @endif
            @else
                <div class="mt-8 p-6 bg-gray-100 dark:bg-gray-900 rounded-md text-center">
                    Please <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">log in</a> to reply to
                    this discussion.
                </div>
            @endauth
        </div>
    </div>
</x-app-layout>