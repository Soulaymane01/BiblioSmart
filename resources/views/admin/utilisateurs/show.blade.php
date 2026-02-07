<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Profil utilisateur') }}
            </h2>
            <a href="{{ route('admin.utilisateurs.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Retour') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <!-- User Profile Card -->
            <div class="card-elegant p-6 mb-6">
                <div class="flex items-start gap-6">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
                        {{ strtoupper(substr($utilisateur->prenom ?? '', 0, 1) . substr($utilisateur->nom ?? '', 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $utilisateur->name }}</h3>
                                <p class="text-gray-500 font-mono">{{ $utilisateur->numero_carte }}</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $utilisateur->type && strtolower($utilisateur->type->nom_type) === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $utilisateur->type->nom_type ?? 'Membre' }}
                                    </span>
                                    @if($utilisateur->statut_compte === 'actif')
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">{{ __('Actif') }}</span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('Suspendu') }}</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('admin.utilisateurs.edit', $utilisateur->id_utilisateur) }}" class="btn-secondary text-sm">
                                {{ __('Modifier') }}
                            </a>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 text-sm">
                            <div>
                                <span class="text-gray-500">{{ __('Email') }}</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $utilisateur->email }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ __('Téléphone') }}</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $utilisateur->telephone ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ __('Inscription') }}</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $utilisateur->date_inscription?->format('d/m/Y') ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ __('Expiration') }}</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $utilisateur->date_expiration?->format('d/m/Y') ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Loans -->
                <div class="card-elegant">
                    <div class="p-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                        <h4 class="font-bold text-gray-900 dark:text-white">{{ __('Derniers emprunts') }}</h4>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($recentEmprunts as $emprunt)
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white line-clamp-1">{{ $emprunt->exemplaire->ouvrage->titre ?? 'Inconnu' }}</p>
                                    <p class="text-xs text-gray-500">{{ $emprunt->date_emprunt?->format('d/m/Y') }}</p>
                                </div>
                                @if($emprunt->date_retour_effective)
                                    <span class="text-xs text-emerald-600">{{ __('Retourné') }}</span>
                                @elseif($emprunt->date_retour_prevue?->isPast())
                                    <span class="text-xs text-red-600">{{ __('En retard') }}</span>
                                @else
                                    <span class="text-xs text-indigo-600">{{ __('En cours') }}</span>
                                @endif
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500">{{ __('Aucun emprunt') }}</div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Reservations -->
                <div class="card-elegant">
                    <div class="p-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                        <h4 class="font-bold text-gray-900 dark:text-white">{{ __('Dernières réservations') }}</h4>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($recentReservations as $reservation)
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white line-clamp-1">{{ $reservation->ouvrage->titre ?? 'Inconnu' }}</p>
                                    <p class="text-xs text-gray-500">{{ $reservation->date_reservation?->format('d/m/Y') }}</p>
                                </div>
                                @switch($reservation->statut)
                                    @case('en_attente')
                                        <span class="text-xs text-amber-600">{{ __('En attente') }}</span>
                                        @break
                                    @case('terminee')
                                        <span class="text-xs text-emerald-600">{{ __('Terminée') }}</span>
                                        @break
                                    @default
                                        <span class="text-xs text-gray-500">{{ $reservation->statut }}</span>
                                @endswitch
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500">{{ __('Aucune réservation') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
