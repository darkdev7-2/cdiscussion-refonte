<x-modern-layout>
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Forum de Discussion</h1>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-3 space-y-6">
                    @foreach($categories as $category)
                        <div
                            class="bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200 overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-12 w-12 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-sm"
                                            style="background-color: {{ $category->color }}">
                                            {{ substr($category->title, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-lg font-bold text-gray-900">
                                                <a href="{{ route('forum.category', $category->slug) }}"
                                                    class="hover:text-primary-600 transition-colors">
                                                    {{ $category->title }}
                                                </a>
                                            </h3>
                                            <div class="text-center">
                                                <span
                                                    class="block text-2xl font-bold text-gray-900">{{ $category->threads_count }}</span>
                                                <span
                                                    class="text-xs text-gray-500 uppercase tracking-wide">Discussions</span>
                                            </div>
                                        </div>
                                        <p class="text-gray-600 mt-1 text-sm">{{ $category->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Actions -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <a href="{{ route('forum.threads.create') }}"
                            class="flex items-center justify-center w-full px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            Nouvelle Discussion
                        </a>
                    </div>

                    <!-- Recent Threads -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Discussions Récentes</h3>
                        <ul class="space-y-4">
                            @foreach($recentThreads as $thread)
                                <li class="pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                    <a href="{{ route('forum.threads.show', [$thread->category->slug, $thread->slug]) }}"
                                        class="text-sm font-medium text-gray-900 hover:text-primary-600 transition-colors block">
                                        {{ $thread->title }}
                                    </a>
                                    <div class="mt-1 text-xs text-gray-500">
                                        par {{ $thread->author->name }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Poll Widget Placeholder (Needs update too) -->
                    <!-- For now, we omit it or need to update component -->
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>