<x-modern-layout>
    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2"
                    fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="50,0 100,0 50,100 0,100" />
                </svg>

                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Trouvez votre prochain</span>
                            <span class="block text-primary-600 xl:inline">emploi de rêve</span>
                        </h1>
                        <p
                            class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Accédez à des centaines d'offres d'emploi en Afrique de l'Ouest. Postulez en un clic et
                            boostez votre carrière avec cDiscussion.
                        </p>

                        <!-- Search Bar -->
                        <div class="mt-8 sm:mt-10">
                            <form action="{{ route('jobs.index') }}" method="GET"
                                class="sm:flex sm:justify-center lg:justify-start gap-2">
                                <div class="relative rounded-md shadow-sm flex-grow sm:max-w-xs">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                    <input type="text" name="q"
                                        class="focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3"
                                        placeholder="Métier, mots-clés...">
                                </div>
                                <div class="mt-3 sm:mt-0 relative rounded-md shadow-sm sm:max-w-xs">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <input type="text" name="location"
                                        class="focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-3"
                                        placeholder="Ville ou Pays">
                                </div>
                                <div class="mt-3 sm:mt-0">
                                    <button type="submit"
                                        class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-3 md:text-lg md:px-10">
                                        Rechercher
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full"
                src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=2850&q=80"
                alt="Office working">
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-primary-600">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    La référence de l'emploi en Afrique
                </h2>
                <p class="mt-3 text-xl text-primary-200 sm:mt-4">
                    Rejoignez une communauté grandissante de talents et d'entreprises.
                </p>
            </div>
            <dl class="mt-10 text-center sm:max-w-3xl sm:mx-auto sm:grid sm:grid-cols-3 sm:gap-8">
                <div class="flex flex-col">
                    <dt class="order-2 mt-2 text-lg leading-6 font-medium text-primary-200">Offres actives</dt>
                    <dd class="order-1 text-5xl font-extrabold text-white">200+</dd>
                </div>
                <div class="flex flex-col mt-10 sm:mt-0">
                    <dt class="order-2 mt-2 text-lg leading-6 font-medium text-primary-200">Candidats</dt>
                    <dd class="order-1 text-5xl font-extrabold text-white">500+</dd>
                </div>
                <div class="flex flex-col mt-10 sm:mt-0">
                    <dt class="order-2 mt-2 text-lg leading-6 font-medium text-primary-200">Entreprises</dt>
                    <dd class="order-1 text-5xl font-extrabold text-white">50+</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Latest Jobs Section -->
    <div class="bg-gray-50 py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl tracking-tight font-extrabold text-gray-900 sm:text-4xl">Dernières Offres</h2>
                <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                    Explorez les opportunités les plus récentes publiées par nos recruteurs vérifiés.
                </p>
            </div>

            <div class="mt-12 grid gap-5 max-w-lg mx-auto lg:grid-cols-3 lg:max-w-none">
                @php
                    $latestJobs = \App\Models\JobOffer::with('company')->latest()->take(6)->get();
                @endphp

                @foreach($latestJobs as $job)
                    <div
                        class="flex flex-col rounded-lg shadow-lg overflow-hidden bg-white hover:shadow-xl transition-shadow duration-300">
                        <div
                            class="flex-shrink-0 bg-gray-200 h-32 flex items-center justify-center overflow-hidden relative">
                            @if($job->company->logo)
                                <img class="h-full w-full object-cover" src="{{ Storage::url($job->company->logo) }}"
                                    alt="{{ $job->company->name }}">
                            @else
                                <span class="text-4xl font-bold text-gray-400">{{ substr($job->company->name, 0, 1) }}</span>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            <span
                                class="absolute bottom-2 left-4 text-white font-bold text-lg drop-shadow-md">{{ $job->company->name }}</span>
                        </div>
                        <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-primary-600">
                                    {{ $job->contract_type }}
                                </p>
                                <a href="{{ route('jobs.show', $job->slug) }}" class="block mt-2">
                                    <p class="text-xl font-semibold text-gray-900 hover:text-primary-600 transition-colors">
                                        {{ $job->title }}</p>
                                    <p class="mt-3 text-base text-gray-500 line-clamp-3">
                                        {{ Str::limit(strip_tags($job->description), 100) }}
                                    </p>
                                </a>
                            </div>
                            <div class="mt-6 flex items-center">
                                <div class="flex-shrink-0">
                                    <span class="sr-only">{{ $job->company->name }}</span>
                                </div>
                                <div class="ml-0">
                                    <div class="flex space-x-1 text-sm text-gray-500">
                                        <time datetime="{{ $job->created_at->format('Y-m-d') }}">
                                            {{ $job->created_at->diffForHumans() }}
                                        </time>
                                        <span aria-hidden="true">&middot;</span>
                                        <span>{{ $job->location }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('jobs.index') }}"
                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700">
                    Voir toutes les offres
                </a>
            </div>
        </div>
    </div>
</x-modern-layout>