<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-indigo-50 dark:bg-gray-700 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Job Board</h3>
                        <p class="text-sm mb-4">Manage job offers and companies.</p>
                        <a href="{{ route('admin.jobs') }}"
                            class="text-indigo-600 dark:text-indigo-400 hover:underline">Manage Jobs &rarr;</a>
                    </div>

                    <div class="bg-indigo-50 dark:bg-gray-700 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Blog / Articles</h3>
                        <p class="text-sm mb-4">Manage news and articles.</p>
                        <a href="{{ route('admin.articles.index') }}"
                            class="text-indigo-600 dark:text-indigo-400 hover:underline">Manage Articles &rarr;</a>
                    </div>

                    <div class="bg-indigo-50 dark:bg-gray-700 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Users</h3>
                        <p class="text-sm mb-4">Manage user accounts.</p>
                        <a href="#" class="text-gray-400 cursor-not-allowed">Coming Soon</a>
                    </div>

                    <div class="bg-indigo-50 dark:bg-gray-700 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Forum</h3>
                        <p class="text-sm mb-4">Manage categories and moderate discussions.</p>
                        <div class="flex flex-col space-y-2">
                            <a href="{{ route('admin.forum.categories') }}"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline">Manage Categories
                                &rarr;</a>
                            <a href="{{ route('admin.forum.threads') }}"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline">Moderation Queue &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>