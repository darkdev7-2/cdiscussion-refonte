<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Job Board') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filters -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('jobs.index') }}" class="flex flex-col md:flex-row gap-4">
                        <x-text-input name="q" class="flex-grow" placeholder="Search by title, keyword, or location..."
                            value="{{ request('q') }}" />
                        <select name="type"
                            class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="">All Contracts</option>
                            <option value="CDI" {{ request('type') == 'CDI' ? 'selected' : '' }}>CDI</option>
                            <option value="CDD" {{ request('type') == 'CDD' ? 'selected' : '' }}>CDD</option>
                            <option value="Freelance" {{ request('type') == 'Freelance' ? 'selected' : '' }}>Freelance
                            </option>
                            <option value="Internship" {{ request('type') == 'Internship' ? 'selected' : '' }}>Internship
                            </option>
                        </select>
                        <x-primary-button>Search</x-primary-button>
                    </form>
                </div>
            </div>

            <!-- Job List -->
            <div class="space-y-4">
                @forelse($jobs as $job)
                    <a href="{{ route('jobs.show', $job->slug) }}"
                        class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition">
                        <div class="p-6 flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $job->title }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    <span
                                        class="font-medium text-indigo-600 dark:text-indigo-400">{{ $job->company->name }}</span>
                                    • {{ $job->location }}
                                </p>
                                <div class="mt-2 text-xs text-gray-500">
                                    <span
                                        class="bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">{{ $job->contract_type }}</span>
                                    @if($job->salary_range)
                                        <span
                                            class="bg-green-50 dark:bg-green-900 text-green-700 dark:text-green-300 px-2 py-1 rounded ml-2">{{ $job->salary_range }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-shrink-0 text-gray-400">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-12 text-gray-500 bg-white dark:bg-gray-800 rounded-lg">
                        No active job offers found.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $jobs->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>