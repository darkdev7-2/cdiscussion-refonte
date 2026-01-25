<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Category') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.forum.categories.update', $category->id) }}" method="POST"
                        class="max-w-xl">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Title</label>
                            <input type="text" name="title"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                value="{{ old('title', $category->title) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Color (Hex)</label>
                            <input type="color" name="color"
                                class="w-full h-10 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                value="{{ old('color', $category->color) }}">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Order</label>
                            <input type="number" name="order"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                value="{{ old('order', $category->order) }}">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Description</label>
                            <input type="text" name="description"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                value="{{ old('description', $category->description) }}">
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.forum.categories') }}" class="text-gray-500 mr-4">Cancel</a>
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Update
                                Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>