<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $company->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 md:flex gap-8">
                    <!-- Company Info -->
                    <div class="md:w-1/3 mb-6 md:mb-0">
                        @if($company->logo)
                            <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}"
                                class="w-full rounded-lg shadow-md mb-4 bg-white">
                        @else
                            <div
                                class="w-full aspect-square rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-5xl mb-4">
                                {{ substr($company->name, 0, 1) }}
                            </div>
                        @endif

                        <div class="space-y-4">
                            @if($company->website)
                                <a href="{{ $company->website }}" target="_blank"
                                    class="block w-full text-center bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-900 dark:text-gray-200 font-bold py-2 px-4 rounded transition">
                                    Website
                                </a>
                            @endif

                            <div class="text-gray-600 dark:text-gray-400">
                                <h3 class="font-bold text-gray-900 dark:text-white mb-2">Location</h3>
                                {{ $company->location }}
                            </div>
                        </div>
                    </div>

                    <!-- Description & Jobs -->
                    <div class="md:w-2/3">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">About Us</h3>
                        <div
                            class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 mb-8 whitespace-pre-line">
                            {{ $company->description }}
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Open Positions</h3>
                        <div class="space-y-4">
                            @forelse($jobs as $job)
                                <a href="{{ route('jobs.show', $job->slug) }}"
                                    class="block bg-gray-50 dark:bg-gray-700 p-4 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h4 class="font-bold text-lg text-indigo-600 dark:text-indigo-400">
                                                {{ $job->title }}</h4>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $job->location }} • {{ $job->contract_type }}
                                            </div>
                                        </div>
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                            @empty
                                <p class="text-gray-500 italic">No active job openings at the moment.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>