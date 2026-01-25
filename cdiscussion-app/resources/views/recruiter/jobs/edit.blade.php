<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Job Offer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('recruiter.jobs.update', $job) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Company -->
                        <div>
                            <x-input-label for="company_id" :value="__('Company')" />
                            <select id="company_id" name="company_id"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" {{ $job->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('company_id')" />
                        </div>

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Job Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                :value="old('title', $job->title)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <!-- Contract Type -->
                        <div>
                            <x-input-label for="contract_type" :value="__('Contract Type')" />
                            <select id="contract_type" name="contract_type"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="CDI" {{ $job->contract_type === 'CDI' ? 'selected' : '' }}>CDI</option>
                                <option value="CDD" {{ $job->contract_type === 'CDD' ? 'selected' : '' }}>CDD</option>
                                <option value="Freelance" {{ $job->contract_type === 'Freelance' ? 'selected' : '' }}>
                                    Freelance</option>
                                <option value="Internship" {{ $job->contract_type === 'Internship' ? 'selected' : '' }}>
                                    Internship</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('contract_type')" />
                        </div>

                        <!-- Location -->
                        <div>
                            <x-input-label for="location" :value="__('Location')" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                                :value="old('location', $job->location)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('location')" />
                        </div>

                        <!-- Salary -->
                        <div>
                            <x-input-label for="salary_range" :value="__('Salary Range (Optional)')" />
                            <x-text-input id="salary_range" name="salary_range" type="text" class="mt-1 block w-full"
                                :value="old('salary_range', $job->salary_range)" placeholder="e.g. 40k-50k / year" />
                            <x-input-error class="mt-2" :messages="$errors->get('salary_range')" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Job Description (Markdown supported)')" />
                            <textarea id="description" name="description"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm font-mono text-sm"
                                rows="10">{{ old('description', $job->description) }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">You can use **bold**, *italics*, - lists, etc.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <!-- Status -->
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="draft" {{ $job->status === 'draft' ? 'selected' : '' }}>Draft (Hidden)
                                </option>
                                <option value="active" {{ $job->status === 'active' ? 'selected' : '' }}>Active
                                    (Published)</option>
                                <option value="closed" {{ $job->status === 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('recruiter.jobs.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900">Cancel</a>
                            <x-primary-button>{{ __('Update Job') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>