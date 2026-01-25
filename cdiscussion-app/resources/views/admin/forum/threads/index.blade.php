<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Forum Moderation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Filters -->
                    <form method="GET" action="{{ route('admin.forum.threads') }}" class="mb-6 flex gap-4">
                        <input type="text" name="search" placeholder="Search threads..."
                            class="rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                            value="{{ request('search') }}">
                        <select name="category"
                            class="rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 bg-gray-200 dark:bg-gray-600 rounded">Filter</button>
                    </form>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Threads Table -->
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($threads as $thread)
                                <tr>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('forum.threads.show', [$thread->category->slug, $thread->slug]) }}"
                                            target="_blank" class="font-semibold text-indigo-600 hover:underline">
                                            {{ Str::limit($thread->title, 40) }}
                                        </a>
                                        <div class="text-xs text-gray-500">{{ $thread->posts_count }} posts</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">{{ $thread->author->name }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $thread->category->title }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if($thread->is_pinned)
                                            <span class="px-2 py-1 text-xs bg-indigo-100 text-indigo-800 rounded">Pinned</span>
                                        @endif
                                        @if($thread->is_locked)
                                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded">Locked</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm">
                                        <form action="{{ route('admin.forum.threads.togglePin', $thread->id) }}"
                                            method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="text-blue-600 hover:text-blue-900 mr-2">{{ $thread->is_pinned ? 'Unpin' : 'Pin' }}</button>
                                        </form>
                                        <form action="{{ route('admin.forum.threads.toggleLock', $thread->id) }}"
                                            method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="text-yellow-600 hover:text-yellow-900 mr-2">{{ $thread->is_locked ? 'Unlock' : 'Lock' }}</button>
                                        </form>
                                        <form action="{{ route('admin.forum.threads.destroy', $thread->id) }}" method="POST"
                                            class="inline-block" onsubmit="return confirm('Delete thread completely?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $threads->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>