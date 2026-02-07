<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Détails de l\'ouvrage') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="flex flex-col md:flex-row gap-8">
                        <!-- Image -->
                        <div class="w-full md:w-1/3 flex justify-center">
                            @if($ouvrage->image_couverture)
                                <img src="{{ asset('storage/' . $ouvrage->image_couverture) }}" alt="{{ $ouvrage->titre }}" class="max-w-full h-auto rounded shadow-lg object-cover" style="max-height: 500px;">
                            @else
                                <div class="bg-gray-200 dark:bg-gray-700 w-full h-80 flex items-center justify-center rounded shadow-lg text-gray-500 dark:text-gray-400">
                                    <svg class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="w-full md:w-2/3">
                            <h1 class="text-3xl font-bold mb-2">{{ $ouvrage->titre }}</h1>
                            <p class="text-xl text-gray-600 dark:text-gray-400 mb-4">
                                {{ __('Par') }} {{ $ouvrage->auteurs->map(fn($a) => $a->prenom . ' ' . $a->nom)->join(', ') }}
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <div>
                                    <span class="font-bold block">{{ __('Éditeur:') }}</span>
                                    <span>{{ $ouvrage->editeur->nom ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="font-bold block">{{ __('ISBN:') }}</span>
                                    <span>{{ $ouvrage->isbn }}</span>
                                </div>
                                <div>
                                    <span class="font-bold block">{{ __('Catégories:') }}</span>
                                    <span>{{ $ouvrage->categories->pluck('libelle')->join(', ') }}</span>
                                </div>
                                <div>
                                    <span class="font-bold block">{{ __('Année de publication:') }}</span>
                                    <span>{{ $ouvrage->annee_publication ?? '-' }}</span>
                                </div>
                            </div>

                            <div class="mb-6">
                                <h3 class="text-lg font-bold mb-2">{{ __('Description') }}</h3>
                                <p class="text-gray-700 dark:text-gray-300">
                                    {{ $ouvrage->description ?? __('Aucune description disponible.') }}
                                </p>
                            </div>

                            <!-- Action: Reservation -->
                            <div class="mb-8">
                                @auth
                                    <form action="{{ route('reservations.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="isbn" value="{{ $ouvrage->isbn }}">
                                        
                                        <!-- Optional: Branch selection if needed, or simple reserve button -->
                                        <!-- For now, simple reserve button -->
                                        
                                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-base text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            {{ __('Réserver cet ouvrage') }}
                                        </button>
                                    </form>
                                @else
                                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                                        <p class="font-bold">{{ __('Attention') }}</p>
                                        <p>{{ __('Vous devez être connecté pour réserver cet ouvrage.') }} <a href="{{ route('login') }}" class="underline">{{ __('Se connecter') }}</a></p>
                                    </div>
                                @endauth
                            </div>

                            <!-- Exemplaires -->
                            <div>
                                <h3 class="text-lg font-bold mb-4">{{ __('Disponibilité en succursale') }}</h3>
                                @if($ouvrage->exemplaires->isEmpty())
                                    <p class="text-gray-500">{{ __('Aucun exemplaire disponible.') }}</p>
                                @else
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700 rounded-lg">
                                            <thead class="bg-gray-50 dark:bg-gray-700">
                                                <tr>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Succursale') }}</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('État') }}</th>
                                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('Statut') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                                @foreach($ouvrage->exemplaires as $exemplaire)
                                                    <tr>
                                                        <td class="px-4 py-2">{{ $exemplaire->succursale->nom ?? 'Inconnue' }}</td>
                                                        <td class="px-4 py-2">{{ $exemplaire->etat ?? '-' }}</td>
                                                        <td class="px-4 py-2">
                                                            @if($exemplaire->disponible) 
                                                            {{-- Assuming 'disponible' attribute or logic exists, else use status --}}
                                                                <span class="text-green-600 font-semibold">{{ __('Disponible') }}</span>
                                                            @else
                                                                <span class="text-red-600 font-semibold">{{ __('Non disponible') }}</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
