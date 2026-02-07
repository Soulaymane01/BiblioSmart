<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('Ajouter un ouvrage') }}
            </h2>
            <a href="{{ route('admin.ouvrages.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Retour à la liste') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="card-elegant p-8">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                        <div class="flex items-center gap-3 mb-2">
                            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <h3 class="font-bold text-red-800 dark:text-red-200">{{ __('Erreur de validation') }}</h3>
                        </div>
                        <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.ouvrages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- ISBN & Titre -->
                        <div>
                            <x-input-label for="isbn" :value="__('ISBN')" />
                            <x-text-input id="isbn" class="block mt-1 w-full" type="text" name="isbn" :value="old('isbn')" required autofocus />
                            <p class="text-xs text-gray-500 mt-1">{{ __('Identifiant unique du livre (ISBN-10 ou ISBN-13)') }}</p>
                        </div>
                        <div>
                            <x-input-label for="titre" :value="__('Titre')" />
                            <x-text-input id="titre" class="block mt-1 w-full" type="text" name="titre" :value="old('titre')" required />
                        </div>

                        <!-- Editeur & Annee -->
                        <div>
                            <x-input-label for="id_editeur" :value="__('Éditeur')" />
                            <select id="id_editeur" name="id_editeur" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm">
                                <option value="">{{ __('Choisir un éditeur') }}</option>
                                @foreach($editeurs as $editeur)
                                    <option value="{{ $editeur->id_editeur }}" {{ old('id_editeur') == $editeur->id_editeur ? 'selected' : '' }}>
                                        {{ $editeur->nom_editeur }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="annee_publication" :value="__('Année de publication')" />
                            <x-text-input id="annee_publication" class="block mt-1 w-full" type="number" name="annee_publication" :value="old('annee_publication')" min="1000" max="{{ date('Y') + 1 }}" />
                        </div>
                        
                        <!-- Langue & Pages -->
                        <div>
                            <x-input-label for="langue" :value="__('Langue')" />
                            <x-text-input id="langue" class="block mt-1 w-full" type="text" name="langue" :value="old('langue')" placeholder="Français" />
                        </div>
                        <div>
                            <x-input-label for="nombre_pages" :value="__('Nombre de pages')" />
                            <x-text-input id="nombre_pages" class="block mt-1 w-full" type="number" name="nombre_pages" :value="old('nombre_pages')" min="1" />
                        </div>
                    </div>

                    <!-- Multiple Selects -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="auteurs" :value="__('Auteur(s)')" />
                            <select id="auteurs" name="auteurs[]" multiple class="block mt-1 w-full min-h-[120px] rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm p-2">
                                @foreach($auteurs as $auteur)
                                    <option value="{{ $auteur->id_auteur }}" {{ in_array($auteur->id_auteur, old('auteurs', [])) ? 'selected' : '' }}>
                                        {{ $auteur->nom }} {{ $auteur->prenom }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">{{ __('Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs auteurs.') }}</p>
                        </div>
                        <div>
                            <x-input-label for="categories" :value="__('Catégorie(s)')" />
                            <select id="categories" name="categories[]" multiple class="block mt-1 w-full min-h-[120px] rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm p-2">
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id_categorie }}" {{ in_array($categorie->id_categorie, old('categories', [])) ? 'selected' : '' }}>
                                        {{ $categorie->nom_categorie }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">{{ __('Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs catégories.') }}</p>
                        </div>
                    </div>

                    <!-- Resume -->
                    <div>
                        <x-input-label for="resume" :value="__('Résumé')" />
                        <textarea id="resume" name="resume" rows="4" class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm">{{ old('resume') }}</textarea>
                    </div>

                    <!-- Image -->
                    <div>
                        <x-input-label for="image_couverture" :value="__('Image de couverture')" />
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-700 border-dashed rounded-md bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer group relative">
                            <input id="image_couverture" name="image_couverture" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" onchange="previewImage(event)">
                            <div class="space-y-1 text-center" id="upload-placeholder">
                                <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-emerald-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                    <span class="font-medium text-indigo-600 dark:text-indigo-400">Télécharger un fichier</span>
                                    <p class="pl-1">ou glisser-déposer</p>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-500">PNG, JPG, GIF jusqu'à 2MB</p>
                            </div>
                            <img id="image-preview" src="#" alt="Aperçu" class="hidden max-h-48 mx-auto rounded shadow-lg object-contain" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.ouvrages.index') }}" class="btn-secondary">{{ __('Annuler') }}</a>
                        <button type="submit" class="btn-primary">
                            {{ __('Ajouter l\'ouvrage') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('image-preview');
                const placeholder = document.getElementById('upload-placeholder');
                output.src = reader.result;
                output.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
    @endpush
</x-app-layout>
