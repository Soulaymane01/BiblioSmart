<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Catalogue') }}
            </h2>
            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>{{ $ouvrages->total() }} {{ __('ouvrages') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- Sidebar -->
                <div class="w-full lg:w-1/4">
                    <div class="sidebar-elegant sticky top-6">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">
                            <div class="icon-container">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('Catégories') }}</h3>
                        </div>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('ouvrages.index') }}" class="nav-item {{ !request('categorie') ? 'active' : '' }}">
                                    <span class="flex items-center gap-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        {{ __('Toutes les catégories') }}
                                    </span>
                                </a>
                            </li>
                            @foreach($categories as $categorie)
                                <li>
                                    <a href="{{ route('ouvrages.index', ['categorie' => $categorie->id_categorie]) }}" class="nav-item {{ request('categorie') == $categorie->id_categorie ? 'active' : '' }}">
                                        <span class="flex items-center gap-3">
                                            <span class="w-2 h-2 rounded-full {{ request('categorie') == $categorie->id_categorie ? 'bg-white' : 'bg-emerald-500' }}"></span>
                                            {{ $categorie->nom_categorie }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        
                        <!-- Stats Card -->
                        <div class="mt-8 p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-600">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-emerald-600 dark:text-emerald-500">{{ $ouvrages->total() }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Ouvrages disponibles') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="w-full lg:w-3/4">
                    
                    <!-- Search Bar -->
                    <div class="mb-8">
                        <form action="{{ route('ouvrages.index') }}" method="GET" class="search-elegant">
                            @if(request('categorie'))
                                <input type="hidden" name="categorie" value="{{ request('categorie') }}">
                            @endif
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none z-10">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Rechercher par titre, auteur, ISBN...') }}" class="dark:text-white dark:placeholder-gray-500">
                            <button type="submit" class="btn-primary absolute right-2 top-2 bottom-2 !py-0">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    {{ __('Rechercher') }}
                                </span>
                            </button>
                        </form>
                    </div>

                    <!-- Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse($ouvrages as $ouvrage)
                            <a href="{{ route('ouvrages.show', $ouvrage->isbn) }}" class="group">
                                <div class="card-elegant flex flex-col h-full">
                                    <!-- Image Container -->
                                    <div class="relative h-64 overflow-hidden bg-gray-100 dark:bg-gray-700">
                                        @if($ouvrage->image_couverture)
                                            <img src="{{ asset('storage/' . $ouvrage->image_couverture) }}" alt="{{ $ouvrage->titre }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/30 dark:to-emerald-800/30">
                                                <svg class="h-16 w-16 text-emerald-300 dark:text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        <!-- Gradient Overlay on Hover -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-400">
                                            <div class="absolute bottom-4 left-4 right-4">
                                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white text-gray-900 font-semibold text-sm shadow-lg">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                    {{ __('Voir détails') }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Year Badge -->
                                        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-white/90 dark:bg-gray-800/90 text-gray-700 dark:text-gray-300 text-xs font-semibold shadow-sm">
                                            {{ $ouvrage->annee_publication }}
                                        </div>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="p-5 flex-1 flex flex-col">
                                        <!-- Categories -->
                                        <div class="flex flex-wrap gap-2 mb-3">
                                            @foreach($ouvrage->categories->take(2) as $cat)
                                                <span class="badge-category">
                                                    {{ $cat->nom_categorie }}
                                                </span>
                                            @endforeach
                                        </div>
                                        
                                        <!-- Title -->
                                        <h4 class="text-base font-bold text-gray-900 dark:text-white line-clamp-2 mb-2 group-hover:text-emerald-600 dark:group-hover:text-emerald-500 transition-colors duration-300">
                                            {{ $ouvrage->titre }}
                                        </h4>
                                        
                                        <!-- Author -->
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span class="truncate">{{ $ouvrage->auteurs->map(fn($a) => $a->prenom . ' ' . $a->nom)->join(', ') }}</span>
                                        </p>
                                        
                                        <!-- Footer -->
                                        <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $ouvrage->annee_publication }}
                                            </div>
                                            <span class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-500 font-semibold text-sm group-hover:gap-2 transition-all duration-300">
                                                {{ __('Explorer') }}
                                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="col-span-full">
                                <div class="text-center py-16 glass-card rounded-xl">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-gray-100 dark:bg-gray-700 mb-5">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Aucun ouvrage trouvé') }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto mb-6">{{ __('Essayez de modifier votre recherche ou explorez d\'autres catégories.') }}</p>
                                    <a href="{{ route('ouvrages.index') }}" class="btn-primary inline-flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        {{ __('Réinitialiser') }}
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-10">
                        {{ $ouvrages->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
