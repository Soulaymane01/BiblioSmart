<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Catalogue') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-6">
                
                <!-- Sidebar -->
                <div class="w-full md:w-1/4">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('Catégories') }}</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('ouvrages.index') }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 {{ !request('categorie') ? 'font-bold' : '' }}">
                                    {{ __('Toutes les catégories') }}
                                </a>
                            </li>
                            @foreach($categories as $categorie)
                                <li>
                                    <a href="{{ route('ouvrages.index', ['categorie' => $categorie->id_categorie]) }}" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request('categorie') == $categorie->id_categorie ? 'font-bold text-indigo-600' : '' }}">
                                        {{ $categorie->libelle }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="w-full md:w-3/4">
                    
                    <!-- Search Bar -->
                    <div class="mb-6">
                        <form action="{{ route('ouvrages.index') }}" method="GET" class="flex gap-2">
                             @if(request('categorie'))
                                <input type="hidden" name="categorie" value="{{ request('categorie') }}">
                            @endif
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Rechercher un livre, un auteur...') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white transition ease-in-out duration-150">
                                {{ __('Rechercher') }}
                            </button>
                        </form>
                    </div>

                    <!-- Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($ouvrages as $ouvrage)
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-full hover:shadow-md transition-shadow">
                                <div class="h-48 bg-gray-200 dark:bg-gray-700 w-full object-cover flex items-center justify-center text-gray-500 dark:text-gray-400">
                                    @if($ouvrage->image_couverture)
                                        <img src="{{ asset('storage/' . $ouvrage->image_couverture) }}" alt="{{ $ouvrage->titre }}" class="h-full w-full object-cover">
                                    @else
                                        <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="p-6 flex-1 flex flex-col">
                                    <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-2">{{ $ouvrage->titre }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                        {{ $ouvrage->auteurs->pluck('prenom')->merge($ouvrage->auteurs->pluck('nom'))->join(' ') }}
                                    </p>
                                    <div class="mt-auto">
                                        <a href="{{ route('ouvrages.show', $ouvrage->isbn) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            {{ __('Voir détails') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-10 text-gray-500 dark:text-gray-400">
                                {{ __('Aucun ouvrage trouvé.') }}
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $ouvrages->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
