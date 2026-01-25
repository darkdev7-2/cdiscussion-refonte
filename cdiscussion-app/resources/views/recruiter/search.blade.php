<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Find Candidates') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search Bar -->
            <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('recruiter.search') }}">
                        <div class="flex gap-4">
                            <x-text-input name="q" class="w-full" placeholder="Search by skills, title, or keywords..."
                                value="{{ request('q') }}" />
                            <x-primary-button>Search</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Results Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($profiles as $profile)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-4">
                                <div
                                    class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xl">
                                    {{ substr($profile->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg dark:text-white">{{ $profile->user->name }}</h3>
                                    <p class="text-indigo-600 dark:text-indigo-400 text-sm">{{ $profile->headline }}</p>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-3">
                                {{ $profile->bio ?? 'No bio available.' }}
                            </p>

                            <div class="mt-4">
                                @if($profile->skills)
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach(array_slice(json_decode(json_encode($profile->skills), true) ?? [], 0, 3) as $skill)
                                            <span
                                                class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-xs text-gray-700 dark:text-gray-300">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                @if($profile->cv_path)
                                    <div class="flex gap-2">
                                        <a href="{{ Storage::url($profile->cv_path) }}" target="_blank"
                                            class="flex-1 text-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            CV
                                        </a>
                                        <a href="{{ route('chat.show', $profile->user_id) }}"
                                            class="flex-1 text-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Message
                                        </a>
                                    </div>
                                @else
                                    <div class="flex gap-2">
                                        <span
                                            class="flex-1 text-center px-3 py-2 bg-gray-100 dark:bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-gray-400 uppercase tracking-widest cursor-not-allowed">
                                            No CV
                                        </span>
                                        <a href="{{ route('chat.show', $profile->user_id) }}"
                                            class="flex-1 text-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Message
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        No candidates found matching your criteria.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $profiles->links() }}
            </div>
        </div>
    </div>
</x-app-layout>