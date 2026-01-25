<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My Companies') }}
            </h2>
            <a href="{{ route('recruiter.companies.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-bold shadow hover:bg-indigo-500">
                + New Company
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($companies as $company)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg relative group">
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-4">
                                @if($company->logo)
                                    <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}"
                                        class="h-12 w-12 rounded-full object-cover">
                                @else
                                    <div
                                        class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xl">
                                        {{ substr($company->name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-bold text-lg dark:text-white">{{ $company->name }}</h3>
                                    <a href="{{ $company->website }}" target="_blank"
                                        class="text-indigo-600 dark:text-indigo-400 text-xs hover:underline">{{ $company->website }}</a>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-3">
                                {{ $company->description }}
                            </p>

                            <div class="flex justify-end gap-2 mt-4">
                                <a href="{{ route('recruiter.companies.edit', $company) }}"
                                    class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 font-medium text-sm">Edit</a>
                                <form action="{{ route('recruiter.companies.destroy', $company) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500 bg-white dark:bg-gray-800 rounded-lg">
                        You haven't created any company profiles yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>