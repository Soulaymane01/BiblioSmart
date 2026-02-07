<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Prolonger l\'emprunt') }}
            </h2>
            <a href="{{ route('admin.emprunts.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1">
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
                <!-- Loan Info -->
                <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Utilisateur') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $emprunt->utilisateur->name ?? 'Inconnu' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Ouvrage') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $emprunt->exemplaire->ouvrage->titre ?? 'Inconnu' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Date d\'emprunt') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $emprunt->date_emprunt?->format('d/m/Y') ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Renouvellements') }}:</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $emprunt->nombre_renouvellements ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.emprunts.update', $emprunt->id_emprunt) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="date_retour_prevue" :value="__('Nouvelle date de retour')" />
                        <x-text-input id="date_retour_prevue" class="block mt-1 w-full" type="date" name="date_retour_prevue" 
                                      :value="old('date_retour_prevue', $emprunt->date_retour_prevue?->addWeeks(1)->format('Y-m-d'))" required />
                        <p class="text-xs text-gray-500 mt-1">{{ __('Date actuelle: ') }} {{ $emprunt->date_retour_prevue?->format('d/m/Y') ?? '-' }}</p>
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('notes', $emprunt->notes) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.emprunts.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">{{ __('Prolonger') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
