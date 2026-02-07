<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ __('Tableau de bord') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Bienvenue') }}, {{ Auth::user()->prenom ?? Auth::user()->name }}! 👋
                </p>
            </div>
            <div class="text-right text-sm text-gray-500 dark:text-gray-400">
                <div class="font-medium text-gray-900 dark:text-white">{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Emprunts en cours -->
                <div class="card-elegant p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 rounded-full bg-blue-100 dark:bg-blue-900/20 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats->emprunts_en_cours ?? 0 }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Emprunts en cours') }}</div>
                    </div>
                </div>

                <!-- Emprunts en retard -->
                <div class="card-elegant p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 rounded-full bg-red-100 dark:bg-red-900/20 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            @if(($stats->emprunts_en_retard ?? 0) > 0)
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-400 animate-pulse">
                                    {{ __('Attention') }}
                                </span>
                            @endif
                        </div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats->emprunts_en_retard ?? 0 }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Emprunts en retard') }}</div>
                    </div>
                </div>

                <!-- Réservations actives -->
                <div class="card-elegant p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 rounded-full bg-amber-100 dark:bg-amber-900/20 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ $stats->reservations_actives ?? 0 }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Réservations actives') }}</div>
                    </div>
                </div>

                <!-- Pénalités -->
                <div class="card-elegant p-5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 -mr-8 -mt-8 rounded-full bg-emerald-100 dark:bg-emerald-900/20 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white mb-1">{{ number_format($stats->penalites_non_payees ?? 0, 2) }} €</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Pénalités dues') }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Active Reservations Alert -->
                    @if($activeReservations->count() > 0)
                        <div class="card-elegant p-6 border-l-4 border-amber-500">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 dark:text-white mb-1">{{ __('Réservations en attente') }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                                        {{ __('Vous avez :count réservation(s) prête(s) à être récupérée(s).', ['count' => $activeReservations->count()]) }}
                                    </p>
                                    <div class="space-y-2">
                                        @foreach($activeReservations as $reservation)
                                            <div class="flex items-center gap-3 p-2 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                                <div class="w-8 h-10 rounded bg-gray-200 dark:bg-gray-600 overflow-hidden flex-shrink-0">
                                                    @if($reservation->ouvrage && $reservation->ouvrage->image_couverture)
                                                        <img src="{{ asset('storage/' . $reservation->ouvrage->image_couverture) }}" alt="" class="w-full h-full object-cover">
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-medium text-sm text-gray-900 dark:text-white truncate">{{ $reservation->ouvrage->titre ?? '-' }}</div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('Expire le') }} {{ $reservation->date_expiration ? \Carbon\Carbon::parse($reservation->date_expiration)->format('d/m/Y') : '-' }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('member.reservations.index') }}" class="inline-flex items-center gap-1 mt-3 text-sm font-medium text-amber-600 dark:text-amber-400 hover:underline">
                                        {{ __('Voir toutes les réservations') }}
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Recent Emprunts -->
                    <div class="card-elegant">
                        <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('Activité récente') }}
                            </h3>
                            <a href="{{ route('member.emprunts.index') }}" class="text-sm font-medium text-emerald-600 dark:text-emerald-500 hover:underline">
                                {{ __('Voir tout') }}
                            </a>
                        </div>
                        
                        @if($recentEmprunts->isEmpty())
                            <div class="p-8 text-center">
                                <div class="w-16 h-16 mx-auto rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400 mb-4">{{ __('Aucun emprunt récent') }}</p>
                                <a href="{{ route('ouvrages.index') }}" class="btn-primary inline-flex items-center gap-2 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    {{ __('Explorer le catalogue') }}
                                </a>
                            </div>
                        @else
                            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($recentEmprunts as $emprunt)
                                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 flex-shrink-0">
                                                @if($emprunt->exemplaire && $emprunt->exemplaire->ouvrage && $emprunt->exemplaire->ouvrage->image_couverture)
                                                    <img src="{{ asset('storage/' . $emprunt->exemplaire->ouvrage->image_couverture) }}" alt="" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="font-semibold text-gray-900 dark:text-white truncate">
                                                    {{ $emprunt->exemplaire->ouvrage->titre ?? __('Ouvrage inconnu') }}
                                                </div>
                                                @if($emprunt->exemplaire && $emprunt->exemplaire->ouvrage && $emprunt->exemplaire->ouvrage->auteurs->count() > 0)
                                                    <div class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                        {{ $emprunt->exemplaire->ouvrage->auteurs->map(fn($a) => $a->prenom . ' ' . $a->nom)->first() }}
                                                    </div>
                                                @endif
                                                <div class="flex items-center gap-3 mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                    <span class="inline-flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        {{ $emprunt->date_emprunt ? \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') : '-' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                @if($emprunt->date_retour_effective)
                                                    <span class="status-available !text-xs">{{ __('Retourné') }}</span>
                                                @elseif($emprunt->date_retour_prevue && \Carbon\Carbon::parse($emprunt->date_retour_prevue)->isPast())
                                                    <span class="status-unavailable !text-xs">{{ __('En retard') }}</span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800">
                                                        {{ __('En cours') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="card-elegant p-5">
                        <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            {{ __('Actions rapides') }}
                        </h3>
                        <div class="space-y-2">
                            <a href="{{ route('ouvrages.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white text-sm">{{ __('Explorer le catalogue') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('Rechercher des ouvrages') }}</div>
                                </div>
                            </a>
                            <a href="{{ route('member.reservations.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white text-sm">{{ __('Mes réservations') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('Gérer vos réservations') }}</div>
                                </div>
                            </a>
                            <a href="{{ route('member.emprunts.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white text-sm">{{ __('Mes emprunts') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('Historique des emprunts') }}</div>
                                </div>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white text-sm">{{ __('Mon profil') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('Paramètres du compte') }}</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Recommended Books -->
                    @if($recommendedBooks->count() > 0)
                        <div class="card-elegant p-5">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                </svg>
                                {{ __('Nouveautés') }}
                            </h3>
                            <div class="space-y-3">
                                @foreach($recommendedBooks as $book)
                                    <a href="{{ route('ouvrages.show', $book->isbn) }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                        <div class="w-10 h-14 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 flex-shrink-0">
                                            @if($book->image_couverture)
                                                <img src="{{ asset('storage/' . $book->image_couverture) }}" alt="{{ $book->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="font-medium text-gray-900 dark:text-white text-sm truncate group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">{{ $book->titre }}</div>
                                            @if($book->auteurs->count() > 0)
                                                <div class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $book->auteurs->first()->prenom }} {{ $book->auteurs->first()->nom }}</div>
                                            @endif
                                        </div>
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ route('ouvrages.index') }}" class="block mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 text-center text-sm font-medium text-emerald-600 dark:text-emerald-500 hover:underline">
                                {{ __('Voir tout le catalogue') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
