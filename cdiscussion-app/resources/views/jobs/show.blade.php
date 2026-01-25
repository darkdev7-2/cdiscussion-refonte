<x-modern-layout>
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex items-center">
                    @if($job->company->logo)
                        <img class="h-16 w-16 rounded-xl object-cover" src="{{ Storage::url($job->company->logo) }}"
                            alt="{{ $job->company->name }}">
                    @else
                        <div
                            class="h-16 w-16 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 font-bold text-2xl">
                            {{ substr($job->company->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="ml-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $job->title }}</h1>
                        <div class="mt-1 flex flex-col sm:flex-row sm:flex-wrap sm:mt-0 sm:space-x-6">
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                {{ $job->company->name }}
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $job->location }}
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $job->contract_type }}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Actions -->
                <div class="mt-5 flex xl:mt-0 xl:ml-4">
                    @auth
                        @if(auth()->user()->role === 'candidate')
                            <button type="button"
                                class="inline-flex items-center justify-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Postuler
                            </button>
                        @elseif(auth()->user()->role === 'recruiter' && $job->company->user_id === auth()->id())
                            <a href="{{ route('recruiter.jobs.edit', $job->id) }}"
                                class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Modifier
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                            Se connecter pour postuler
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Description -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white shadow-sm rounded-lg p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Description du poste</h2>
                        <div class="prose prose-blue max-w-none text-gray-600">
                            {!! $job->html_description !!}
                        </div>
                    </div>

                    <div class="bg-white shadow-sm rounded-lg p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">À propos de l'entreprise</h2>
                        <p class="text-gray-600 mb-4">{{ $job->company->description }}</p>
                        @if($job->company->website)
                            <a href="{{ $job->company->website }}" target="_blank"
                                class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center">
                                Visiter le site web
                                <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Détails de l'offre</h3>
                        <dl class="space-y-4 text-sm">
                            <div>
                                <dt class="text-gray-500">Publié le</dt>
                                <dd class="font-medium text-gray-900">{{ $job->created_at->format('d/m/Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Salaire</dt>
                                <dd class="font-medium text-gray-900">{{ $job->salary_range ?? 'Non spécifié' }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Type de contrat</dt>
                                <dd
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    {{ $job->contract_type }}
                                </dd>
                            </div>
                        </dl>

                        @auth
                            @if($job->company->user_id !== auth()->id())
                                <div class="mt-6 pt-6 border-t border-gray-100">
                                    <a href="{{ route('chat.show', $job->company->user_id) }}"
                                        class="flex items-center justify-center w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                        <svg class="mr-2 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        Contacter le recruteur
                                    </a>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>