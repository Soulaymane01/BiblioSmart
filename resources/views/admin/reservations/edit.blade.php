<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Modifier la réservation') }}
            </h2>
            <a href="{{ route('admin.reservations.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1">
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
                <!-- Reservation Info -->
                <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Utilisateur') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $reservation->utilisateur->name ?? 'Inconnu' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Ouvrage') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $reservation->ouvrage->titre ?? 'Inconnu' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Date de réservation') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $reservation->date_reservation?->format('d/m/Y') ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Succursale de retrait') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $reservation->succursaleRetrait->nom ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.reservations.update', $reservation->id_reservation) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="statut" :value="__('Statut')" />
                        <select id="statut" name="statut" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                            <option value="en_attente" {{ old('statut', $reservation->statut) == 'en_attente' ? 'selected' : '' }}>{{ __('En attente') }}</option>
                            <option value="terminee" {{ old('statut', $reservation->statut) == 'terminee' ? 'selected' : '' }}>{{ __('Terminée') }}</option>
                            <option value="annulee" {{ old('statut', $reservation->statut) == 'annulee' ? 'selected' : '' }}>{{ __('Annulée') }}</option>
                        </select>
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('notes', $reservation->notes) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.reservations.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">{{ __('Enregistrer') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
