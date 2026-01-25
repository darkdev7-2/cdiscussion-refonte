<x-app-layout>
    <div class="h-[calc(100vh-65px)] flex overflow-hidden bg-gray-100 dark:bg-gray-900">

        <!-- Sidebar Contacts (Full Width on Mobile) -->
        <div
            class="flex-1 flex flex-col w-full md:max-w-md mx-auto bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-sm sm:rounded-lg sm:my-6 sm:h-[90%]">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">Discussions Récentes</h2>
            </div>
            <div class="flex-1 overflow-y-auto">
                @forelse($contacts as $contact)
                    <a href="{{ route('chat.show', $contact->id) }}"
                        class="flex items-center p-4 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700">
                        <div class="flex-shrink-0">
                            <div
                                class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                                {{ substr($contact->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $contact->name }}</p>
                            <p class="text-xs text-gray-500">Cliquez pour voir la discussion</p>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        <p>Aucune discussion récente.</p>
                        <p class="text-sm mt-2">Visitez un profil pour envoyer un message.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>