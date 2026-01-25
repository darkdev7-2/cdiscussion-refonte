<x-modern-layout>
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Blog & Conseils</h1>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Articles Grid -->
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($articles as $article)
                            <article
                                class="flex flex-col bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-200">
                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="flex-shrink-0 h-48 bg-gray-200 block relative group">
                                    @if($article->image_path)
                                        <img class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                            src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-gray-400">
                                            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </a>
                                <div class="flex-1 p-6 flex flex-col justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-primary-600">
                                            Conseils Carrière
                                        </p>
                                        <a href="{{ route('articles.show', $article->slug) }}" class="block mt-2">
                                            <p
                                                class="text-xl font-semibold text-gray-900 hover:text-primary-600 transition-colors">
                                                {{ $article->title }}</p>
                                            <p class="mt-3 text-base text-gray-500 line-clamp-3">
                                                {{ Str::limit($article->excerpt ?? strip_tags($article->content), 120) }}
                                            </p>
                                        </a>
                                    </div>
                                    <div class="mt-6 flex items-center">
                                        <div class="flex-shrink-0">
                                            <span class="sr-only">{{ $article->author->name }}</span>
                                            <div
                                                class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold">
                                                {{ substr($article->author->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $article->author->name }}
                                            </p>
                                            <div class="flex space-x-1 text-sm text-gray-500">
                                                <time
                                                    datetime="{{ $article->published_at ? $article->published_at->format('Y-m-d') : '' }}">
                                                    {{ $article->published_at ? $article->published_at->format('d/m/Y') : 'Brouillon' }}
                                                </time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-2 text-center py-12 text-gray-500">
                                Aucun article trouvé.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $articles->links() }}
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Recherche</h3>
                        <form>
                            <div class="relative rounded-md shadow-sm">
                                <input type="text"
                                    class="focus:ring-primary-500 focus:border-primary-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Rechercher...">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>