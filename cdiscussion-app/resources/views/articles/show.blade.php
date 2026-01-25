<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <article class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                @if($article->image_path)
                    <div class="w-full h-64 md:h-96 relative">
                        <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}"
                            class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <div
                        class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <div class="font-semibold text-gray-700 dark:text-gray-300">{{ $article->author->name }}
                            </div>
                        </div>
                        <time
                            datetime="{{ $article->published_at }}">{{ $article->published_at->format('F j, Y') }}</time>
                    </div>

                    <div class="prose dark:prose-invert max-w-none">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('articles.index') }}"
                            class="text-indigo-600 dark:text-indigo-400 hover:underline">
                            &larr; Back to Articles
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>