<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Application Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Header -->
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold">{{ $application->user->name }}</h3>
                            <p class="text-gray-500">Applied for <span
                                    class="font-semibold">{{ $application->jobOffer->title }}</span></p>
                            <p class="text-sm text-gray-400">{{ $application->created_at->format('F j, Y, g:i a') }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                {{ $application->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $application->status === 'reviewed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $application->status === 'hired' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $application->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg mb-8 flex flex-wrap gap-4 items-center">
                        <span class="text-sm font-medium mr-2">Change Status:</span>
                        <form action="{{ route('recruiter.applications.update', $application->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="reviewed">
                            <button type="submit"
                                class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 disabled:opacity-50"
                                {{ $application->status === 'reviewed' ? 'disabled' : '' }}>Mark as Reviewed</button>
                        </form>
                        <form action="{{ route('recruiter.applications.update', $application->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="hired">
                            <button type="submit"
                                class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700 disabled:opacity-50"
                                {{ $application->status === 'hired' ? 'disabled' : '' }}>Hire Candidate</button>
                        </form>
                        <form action="{{ route('recruiter.applications.update', $application->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to reject this candidate?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit"
                                class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700 disabled:opacity-50"
                                {{ $application->status === 'rejected' ? 'disabled' : '' }}>Reject</button>
                        </form>
                    </div>

                    <!-- Cover Letter -->
                    <div class="mb-8">
                        <h4 class="text-lg font-bold mb-2">Cover Letter</h4>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg whitespace-pre-wrap">
                            {{ $application->cover_letter ?? 'No cover letter provided.' }}
                        </div>
                    </div>

                    <!-- Resume -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold mb-2">Resume / CV</h4>
                        @if($application->resume_path)
                            <a href="{{ Storage::url($application->resume_path) }}" target="_blank"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                Download Attached Resume
                            </a>
                        @elseif($application->user->candidateProfile && $application->user->candidateProfile->resume_path)
                            <div class="mb-2 text-sm text-gray-500">Applicant used their profile resume.</div>
                            <a href="{{ Storage::url($application->user->candidateProfile->resume_path) }}" target="_blank"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                View Profile Resume
                            </a>
                        @else
                            <p class="text-red-500 italic">No resume found.</p>
                        @endif
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                        <a href="{{ route('recruiter.applications.index') }}"
                            class="text-gray-600 dark:text-gray-400 hover:underline">
                            &larr; Back to Applications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>