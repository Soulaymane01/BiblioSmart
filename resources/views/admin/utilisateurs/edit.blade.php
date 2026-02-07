<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Modifier l\'utilisateur') }}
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

                <!-- User Info Header -->
                <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-bold text-xl">
                        {{ strtoupper(substr($utilisateur->prenom ?? '', 0, 1) . substr($utilisateur->nom ?? '', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $utilisateur->name }}</h3>
                        <p class="text-sm text-gray-500 font-mono">{{ $utilisateur->numero_carte }}</p>
                    </div>
                </div>

                <form action="{{ route('admin.utilisateurs.update', $utilisateur->id_utilisateur) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="prenom" :value="__('Prénom')" />
                            <x-text-input id="prenom" class="block mt-1 w-full" type="text" name="prenom" :value="old('prenom', $utilisateur->prenom)" required />
                        </div>
                        <div>
                            <x-input-label for="nom" :value="__('Nom')" />
                            <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom" :value="old('nom', $utilisateur->nom)" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $utilisateur->email)" required />
                        </div>
                        <div>
                            <x-input-label for="telephone" :value="__('Téléphone')" />
                            <x-text-input id="telephone" class="block mt-1 w-full" type="tel" name="telephone" :value="old('telephone', $utilisateur->telephone)" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="id_type" :value="__('Type d\'utilisateur')" />
                            <select id="id_type" name="id_type" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                                @foreach($types as $type)
                                    <option value="{{ $type->id_type }}" {{ old('id_type', $utilisateur->id_type) == $type->id_type ? 'selected' : '' }}>
                                        {{ $type->nom_type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="statut_compte" :value="__('Statut du compte')" />
                            <select id="statut_compte" name="statut_compte" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" required>
                                <option value="actif" {{ old('statut_compte', $utilisateur->statut_compte) == 'actif' ? 'selected' : '' }}>{{ __('Actif') }}</option>
                                <option value="suspendu" {{ old('statut_compte', $utilisateur->statut_compte) == 'suspendu' ? 'selected' : '' }}>{{ __('Suspendu') }}</option>
                                <option value="expire" {{ old('statut_compte', $utilisateur->statut_compte) == 'expire' ? 'selected' : '' }}>{{ __('Expiré') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="date_naissance" :value="__('Date de naissance')" />
                            <x-text-input id="date_naissance" class="block mt-1 w-full" type="date" name="date_naissance" :value="old('date_naissance', $utilisateur->date_naissance?->format('Y-m-d'))" />
                        </div>
                        <div>
                            <x-input-label for="date_expiration" :value="__('Date d\'expiration')" />
                            <x-text-input id="date_expiration" class="block mt-1 w-full" type="date" name="date_expiration" :value="old('date_expiration', $utilisateur->date_expiration?->format('Y-m-d'))" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="adresse" :value="__('Adresse')" />
                        <x-text-input id="adresse" class="block mt-1 w-full" type="text" name="adresse" :value="old('adresse', $utilisateur->adresse)" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="code_postal" :value="__('Code postal')" />
                            <x-text-input id="code_postal" class="block mt-1 w-full" type="text" name="code_postal" :value="old('code_postal', $utilisateur->code_postal)" />
                        </div>
                        <div>
                            <x-input-label for="ville" :value="__('Ville')" />
                            <x-text-input id="ville" class="block mt-1 w-full" type="text" name="ville" :value="old('ville', $utilisateur->ville)" />
                        </div>
                    </div>

                    <!-- Password Change Section -->
                    <div class="pt-6 border-t border-gray-100 dark:border-gray-700">
                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">{{ __('Changer le mot de passe (optionnel)') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="password" :value="__('Nouveau mot de passe')" />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" />
                            </div>
                            <div>
                                <x-input-label for="password_confirmation" :value="__('Confirmer')" />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.utilisateurs.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">{{ __('Enregistrer') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
