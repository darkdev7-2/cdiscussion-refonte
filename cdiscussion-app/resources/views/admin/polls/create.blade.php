<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Poll') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.polls.store') }}" method="POST">
                        @csrf

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-2">Question</label>
                            <input type="text" name="question"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600" required
                                placeholder="Ex: What feature should we prioritize?">
                            @error('question') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-2">Options</label>
                            <div id="options-container" class="space-y-3">
                                <input type="text" name="options[]"
                                    class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                    required placeholder="Option 1">
                                <input type="text" name="options[]"
                                    class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                    required placeholder="Option 2">
                            </div>
                            <button type="button" onclick="addOption()"
                                class="mt-2 text-sm text-indigo-600 hover:text-indigo-800">+ Add Option</button>
                            @error('options') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-2">End Date (Optional)</label>
                            <input type="date" name="end_date"
                                class="rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                        </div>

                        <div class="flex justify-end">
                            <a href="{{ route('admin.polls.index') }}" class="text-gray-500 mr-4 py-2">Cancel</a>
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create
                                Poll</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addOption() {
            const container = document.getElementById('options-container');
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.className = 'w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 mt-2';
            input.placeholder = 'New Option';
            input.required = true;
            container.appendChild(input);
        }
    </script>
</x-app-layout>