<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Forum Categories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Create Category Form -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Create New Category</h3>
                    <form action="{{ route('admin.forum.categories.store') }}" method="POST"
                        class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium mb-1">Title</label>
                            <input type="text" name="title"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Color (Hex)</label>
                            <input type="color" name="color"
                                class="w-full h-10 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                value="#3b82f6">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Order</label>
                            <input type="number" name="order"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                value="0">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Description</label>
                            <input type="text" name="description"
                                class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                        </div>
                        <div class="md:col-span-2 text-right">
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Create
                                Category</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Categories List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Threads</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($categories as $category)
                                <tr>
                                    <td class="px-6 py-4">{{ $category->order }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <span class="w-4 h-4 rounded-full mr-2"
                                                style="background-color: {{ $category->color }}"></span>
                                            <span class="font-semibold">{{ $category->title }}</span>
                                        </div>
                                        <div class="text-sm text-gray-500">{{ $category->description }}</div>
                                    </td>
                                    <td class="px-6 py-4">{{ $category->threads_count }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.forum.categories.edit', $category->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                        <form action="{{ route('admin.forum.categories.destroy', $category->id) }}"
                                            method="POST" class="inline-block"
                                            onsubmit="return confirm('Delete category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>