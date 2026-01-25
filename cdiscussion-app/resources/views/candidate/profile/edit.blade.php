<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit My Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Headline -->
                        <div>
                            <x-input-label for="headline" :value="__('Professional Headline')" />
                            <x-text-input id="headline" name="headline" type="text" class="mt-1 block w-full"
                                :value="old('headline', $profile->headline)"
                                placeholder="e.g. Senior Laravel Developer" />
                            <x-input-error class="mt-2" :messages="$errors->get('headline')" />
                        </div>

                        <!-- Bio -->
                        <div>
                            <x-input-label for="bio" :value="__('Bio / Summary')" />
                            <textarea id="bio" name="bio"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                rows="4">{{ old('bio', $profile->bio) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                        </div>

                        <!-- Website -->
                        <div>
                            <x-input-label for="website" :value="__('Portfolio / Website')" />
                            <x-text-input id="website" name="website" type="url" class="mt-1 block w-full"
                                :value="old('website', $profile->website)" />
                            <x-input-error class="mt-2" :messages="$errors->get('website')" />
                        </div>

                        <!-- Experience Years -->
                        <div>
                            <x-input-label for="experience_years" :value="__('Years of Experience')" />
                            <x-text-input id="experience_years" name="experience_years" type="number"
                                class="mt-1 block w-full" :value="old('experience_years', $profile->experience_years)" />
                            <x-input-error class="mt-2" :messages="$errors->get('experience_years')" />
                        </div>

                        <!-- CV Upload -->
                        <div>
                            <x-input-label for="cv" :value="__('Upload CV (PDF/DOC)')" />
                            <input id="cv" name="cv" type="file" class="mt-1 block w-full text-sm text-gray-400
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100" />
                            <x-input-error class="mt-2" :messages="$errors->get('cv')" />
                            @if($profile->cv_path)
                                <p class="mt-2 text-sm text-green-600">Current CV: <a
                                        href="{{ Storage::url($profile->cv_path) }}" target="_blank"
                                        class="underline">View</a></p>
                            @endif
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save Profile') }}</x-primary-button>

                            @if (session('status') === 'profile-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition
                                    x-init="setTimeout(() => show = false, 2000)"
                                    class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>