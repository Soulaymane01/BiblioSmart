<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Nouvelle pénalité') }}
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
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                        <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.penalites.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="id_emprunt" :value="__('Emprunt associé')" />
                        <select id="id_emprunt" name="id_emprunt" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                            <option value="">{{ __('Sélectionner un emprunt') }}</option>
                            @foreach($emprunts as $emprunt)
                                <option value="{{ $emprunt->id_emprunt }}" {{ old('id_emprunt') == $emprunt->id_emprunt ? 'selected' : '' }}>
                                    {{ $emprunt->utilisateur->name ?? 'Inconnu' }} - {{ $emprunt->exemplaire->ouvrage->titre ?? 'Inconnu' }}
                                    ({{ $emprunt->date_emprunt?->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="type_penalite" :value="__('Type de pénalité')" />
                        <select id="type_penalite" name="type_penalite" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                            <option value="retard" {{ old('type_penalite') == 'retard' ? 'selected' : '' }}>{{ __('Retard') }}</option>
                            <option value="deterioration" {{ old('type_penalite') == 'deterioration' ? 'selected' : '' }}>{{ __('Détérioration') }}</option>
                            <option value="perte" {{ old('type_penalite') == 'perte' ? 'selected' : '' }}>{{ __('Perte') }}</option>
                        </select>
                    </div>

                    <div>
                        <x-input-label for="montant" :value="__('Montant ($)')" />
                        <x-text-input id="montant" class="block mt-1 w-full" type="number" step="0.01" min="0" name="montant" :value="old('montant', '5.00')" required />
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" rows="3" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.penalites.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">{{ __('Créer la pénalité') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
