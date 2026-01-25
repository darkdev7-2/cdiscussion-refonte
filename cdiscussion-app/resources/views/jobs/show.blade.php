<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Job Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Header -->
                <div class="p-8 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-6">
                        @if($job->company->logo)
                            <img src="{{ Storage::url($job->company->logo) }}" alt="{{ $job->company->name }}"
                                class="h-20 w-20 rounded-xl object-cover">
                        @else
                            <div
                                class="h-20 w-20 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-3xl">
                                {{ substr($job->company->name, 0, 1) }}
                            </div>
                        @endif

                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $job->title }}</h1>
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400">
                                <span
                                    class="font-medium text-indigo-600 dark:text-indigo-400">{{ $job->company->name }}</span>
                                <span>{{ $job->location }}</span>
                                <span
                                    class="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{{ $job->contract_type }}</span>
                                @if($job->salary_range)
                                    <span
                                        class="px-2 py-0.5 bg-green-50 dark:bg-green-900 text-green-700 dark:text-green-300 rounded">{{ $job->salary_range }}</span>
                                @endif
                                <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2 prose dark:prose-invert max-w-none">
                        <h3 class="text-lg font-bold mb-4">Job Description</h3>
                        <div class="text-gray-700 dark:text-gray-300">
                            {!! $job->html_description !!}
                        </div>

                        <h3 class="text-lg font-bold mt-8 mb-4">About the Company</h3>
                        <p class="text-gray-600 dark:text-gray-400">{{ $job->company->description }}</p>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 dark:bg-gray-700/50 p-6 rounded-lg">
                            <h3 class="font-bold mb-4 text-gray-900 dark:text-white">Interested?</h3>

                            @auth
                                @if(auth()->user()->role === 'candidate')
                                    <form action="#" method="POST"> <!-- Placeholder for Application -->
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition"
                                            onclick="alert('Applications coming in Phase 5!'); return false;">
                                            Apply Now
                                        </button>
                                    </form>
                                @else
                                    <div class="text-sm text-gray-500 text-center">
                                        Log in as a Candidate to apply.
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="block w-full text-center bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded-lg transition">
                                    Login to Apply
                                </a>
                            @endauth

                            @if($job->company->website)
                                <a href="{{ $job->company->website }}" target="_blank"
                                    class="block mt-4 text-center text-indigo-600 hover:underline text-sm">
                                    Visit Company Website
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>