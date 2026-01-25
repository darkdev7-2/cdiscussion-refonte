<x-modern-layout>
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Offres d'emploi</h1>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Filtrer</h2>
                        <form action="{{ route('jobs.index') }}" method="GET">
                            <div class="space-y-4">
                                <div>
                                    <label for="q" class="block text-sm font-medium text-gray-700">Mots-clés</label>
                                    <input type="text" name="q" id="q" value="{{ request('q') }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
                                        placeholder="Ex: Developpeur">
                                </div>
                                <div>
                                    <label for="location" class="block text-sm font-medium text-gray-700">Lieu</label>
                                    <input type="text" name="location" id="location" value="{{ request('location') }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
                                        placeholder="Ville, Pays">
                                </div>
                                <div>
                                    <label for="type" class="block text-sm font-medium text-gray-700">Type de
                                        contrat</label>
                                    <select name="type" id="type"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                        <option value="">Tous</option>
                                        <option value="CDI" {{ request('type') == 'CDI' ? 'selected' : '' }}>CDI</option>
                                        <option value="CDD" {{ request('type') == 'CDD' ? 'selected' : '' }}>CDD</option>
                                        <option value="Freelance" {{ request('type') == 'Freelance' ? 'selected' : '' }}>
                                            Freelance</option>
                                        <option value="Stage" {{ request('type') == 'Stage' ? 'selected' : '' }}>Stage
                                        </option>
                                    </select>
                                </div>
                                <button type="submit"
                                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                    Appliquer
                                </button>
                                @if(request()->anyFilled(['q', 'location', 'type']))
                                    <a href="{{ route('jobs.index') }}"
                                        class="block text-center mt-2 text-sm text-gray-500 hover:text-gray-700">Réinitialiser</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Job Listings -->
                <div class="lg:col-span-3">
                    <div class="space-y-4">
                        @forelse($jobs as $job)
                            <a href="{{ route('jobs.show', $job->slug) }}"
                                class="block bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 p-6 group">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        @if($job->company->logo)
                                            <img class="h-12 w-12 rounded-lg object-cover"
                                                src="{{ Storage::url($job->company->logo) }}" alt="{{ $job->company->name }}">
                                        @else
                                            <div
                                                class="h-12 w-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 font-bold text-xl">
                                                {{ substr($job->company->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <h3
                                                class="text-lg font-medium text-gray-900 group-hover:text-primary-600 transition-colors">
                                                {{ $job->title }}</h3>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                                {{ $job->contract_type }}
                                            </span>
                                        </div>
                                        <div class="mt-1 flex items-center text-sm text-gray-500">
                                            <span class="font-medium text-gray-900 mr-2">{{ $job->company->name }}</span>
                                            <span>&bull;</span>
                                            <span class="ml-2">{{ $job->location }}</span>
                                        </div>
                                        <p class="mt-3 text-sm text-gray-600 line-clamp-2">
                                            {{ Str::limit(strip_tags($job->description), 200) }}</p>
                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="text-xs text-gray-400">
                                                Publié {{ $job->created_at->diffForHumans() }}
                                            </div>
                                            <span
                                                class="text-sm font-medium text-primary-600 group-hover:text-primary-700">Voir
                                                l'offre &rarr;</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" aria-hidden="true">
                                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune offre trouvée</h3>
                                <p class="mt-1 text-sm text-gray-500">Essaie de modifier tes critères de recherche.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $jobs->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>