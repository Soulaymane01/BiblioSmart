<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Modifier la succursale') }}
            </h2>
            <a href="{{ route('admin.succursales.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Retour') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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

                <form action="{{ route('admin.succursales.update', $succursale->id_succursale) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="nom" :value="__('Nom de la succursale')" />
                        <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom" :value="old('nom', $succursale->nom)" required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="adresse" :value="__('Adresse')" />
                            <x-text-input id="adresse" class="block mt-1 w-full" type="text" name="adresse" :value="old('adresse', $succursale->adresse)" required />
                        </div>
                        <div>
                            <x-input-label for="code_postal" :value="__('Code postal')" />
                            <x-text-input id="code_postal" class="block mt-1 w-full" type="text" name="code_postal" :value="old('code_postal', $succursale->code_postal)" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="ville" :value="__('Ville')" />
                            <x-text-input id="ville" class="block mt-1 w-full" type="text" name="ville" :value="old('ville', $succursale->ville)" required />
                        </div>
                        <div>
                            <x-input-label for="telephone" :value="__('Téléphone')" />
                            <x-text-input id="telephone" class="block mt-1 w-full" type="tel" name="telephone" :value="old('telephone', $succursale->telephone)" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $succursale->email)" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="horaire_ouverture" :value="__('Horaire d\'ouverture')" />
                            <x-text-input id="horaire_ouverture" class="block mt-1 w-full" type="time" name="horaire_ouverture" :value="old('horaire_ouverture', $succursale->horaire_ouverture)" />
                        </div>
                        <div>
                            <x-input-label for="horaire_fermeture" :value="__('Horaire de fermeture')" />
                            <x-text-input id="horaire_fermeture" class="block mt-1 w-full" type="time" name="horaire_fermeture" :value="old('horaire_fermeture', $succursale->horaire_fermeture)" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="capacite_maximale" :value="__('Capacité maximale')" />
                        <x-text-input id="capacite_maximale" class="block mt-1 w-full" type="number" name="capacite_maximale" :value="old('capacite_maximale', $succursale->capacite_maximale)" min="1" />
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="actif" name="actif" value="1" {{ old('actif', $succursale->actif) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500">
                        <x-input-label for="actif" :value="__('Succursale active')" class="!mb-0" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.succursales.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">{{ __('Enregistrer') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
