<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Détails de la pénalité') }}
            </h2>
            <a href="{{ route('admin.penalites.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Retour') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="card-elegant p-8">
                
                <!-- Penalty Header -->
                <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-100 dark:border-gray-700">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                            ${{ number_format($penalite->montant, 2) }}
                        </h3>
                        <p class="text-gray-500">{{ __('Pénalité #') }}{{ $penalite->id_penalite }}</p>
                    </div>
                    @if($penalite->statut_paiement === 'paye')
                        <span class="inline-flex px-3 py-2 text-sm font-semibold rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            {{ __('Payé') }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-2 text-sm font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('Non payé') }}
                        </span>
                    @endif
                </div>

                <!-- Details -->
                <div class="space-y-4 text-sm">
                    <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500">{{ __('Utilisateur') }}</span>
                        <span class="font-medium text-gray-900 dark:text-white text-right">{{ $penalite->utilisateur->name ?? 'Inconnu' }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500">{{ __('Motif') }}</span>
                        <span class="font-medium text-right">
                            @switch($penalite->motif)
                                @case('retard')
                                    <span class="text-amber-600">{{ __('Retard') }}</span>
                                    @break
                                @case('deterioration')
                                    <span class="text-orange-600">{{ __('Détérioration') }}</span>
                                    @break
                                @case('perte')
                                    <span class="text-red-600">{{ __('Perte') }}</span>
                                    @break
                                @default
                                    <span class="text-gray-900 dark:text-white">{{ $penalite->motif }}</span>
                            @endswitch
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500">{{ __('Date de création') }}</span>
                        <span class="font-medium text-gray-900 dark:text-white text-right">{{ $penalite->date_creation?->format('d/m/Y') ?? '-' }}</span>
                    </div>

                    @if($penalite->date_paiement)
                        <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500">{{ __('Date de paiement') }}</span>
                            <span class="font-medium text-gray-900 dark:text-white text-right">{{ $penalite->date_paiement->format('d/m/Y') }}</span>
                        </div>
                    @endif

                    @if($penalite->mode_paiement)
                        <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500">{{ __('Mode de paiement') }}</span>
                            <span class="font-medium text-gray-900 dark:text-white text-right">{{ ucfirst($penalite->mode_paiement) }}</span>
                        </div>
                    @endif

                    @if($penalite->emprunt)
                        <div class="grid grid-cols-2 gap-4 py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500">{{ __('Emprunt lié') }}</span>
                            <span class="font-medium text-gray-900 dark:text-white text-right">
                                {{ $penalite->emprunt->exemplaire->ouvrage->titre ?? 'Inconnu' }}
                            </span>
                        </div>
                    @endif

                    @if($penalite->notes)
                        <div class="py-3">
                            <span class="text-gray-500 block mb-2">{{ __('Notes') }}</span>
                            <p class="text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg">{{ $penalite->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-gray-100 dark:border-gray-700">
                    @if($penalite->statut_paiement !== 'paye')
                        <form action="{{ route('admin.penalites.pay', $penalite->id_penalite) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-primary">
                                {{ __('Marquer comme payé') }}
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.penalites.destroy', $penalite->id_penalite) }}" method="POST" onsubmit="return confirm('{{ __('Êtes-vous sûr ?') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-secondary text-red-600 hover:text-red-800 border-red-200 hover:border-red-300">
                            {{ __('Supprimer') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
