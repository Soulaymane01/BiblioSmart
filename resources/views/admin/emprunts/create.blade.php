<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Nouvel emprunt') }}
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
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                        <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.emprunts.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="id_utilisateur" :value="__('Utilisateur')" />
                        <select id="id_utilisateur" name="id_utilisateur" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                            <option value="">{{ __('Sélectionner un utilisateur') }}</option>
                            @foreach($utilisateurs as $user)
                                <option value="{{ $user->id_utilisateur }}" {{ old('id_utilisateur') == $user->id_utilisateur ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->numero_carte }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="id_exemplaire" :value="__('Exemplaire disponible')" />
                        <select id="id_exemplaire" name="id_exemplaire" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                            <option value="">{{ __('Sélectionner un exemplaire') }}</option>
                            @foreach($exemplaires as $exemplaire)
                                <option value="{{ $exemplaire->id_exemplaire }}" {{ old('id_exemplaire') == $exemplaire->id_exemplaire ? 'selected' : '' }}>
                                    {{ $exemplaire->ouvrage->titre ?? 'Ouvrage inconnu' }} 
                                    ({{ $exemplaire->code_barre ?? $exemplaire->numero_exemplaire }}) 
                                    - {{ $exemplaire->succursale->nom ?? '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">{{ __('Seuls les exemplaires disponibles sont affichés') }}</p>
                    </div>

                    <div>
                        <x-input-label for="date_retour_prevue" :value="__('Date de retour prévue')" />
                        <x-text-input id="date_retour_prevue" class="block mt-1 w-full" type="date" name="date_retour_prevue" 
                                      :value="old('date_retour_prevue', now()->addWeeks(3)->format('Y-m-d'))" required min="{{ now()->addDay()->format('Y-m-d') }}" />
                        <p class="text-xs text-gray-500 mt-1">{{ __('Par défaut: 3 semaines') }}</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.emprunts.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">{{ __('Créer l\'emprunt') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
