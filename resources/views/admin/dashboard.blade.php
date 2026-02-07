<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tableau de bord Administrateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">{{ __('Bienvenue, Administrateur') }}</h3>
                    <p class="mb-6">{{ __('Ici vous pouvez gérer les ouvrages, les utilisateurs et les emprunts.') }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Card: Gestion des Ouvrages -->
                        <div class="bg-indigo-50 dark:bg-indigo-900 overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                {{ __('Ouvrages') }}
                                            </dt>
                                            <dd>
                                                <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                    {{ __('Gérer le catalogue') }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-indigo-100 dark:bg-indigo-800 px-5 py-3">
                                <div class="text-sm">
                                    <a href="{{ route('ouvrages.index') }}" class="font-medium text-indigo-700 dark:text-indigo-300 hover:text-indigo-900">
                                        {{ __('Voir tout') }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Gestion des Réservations -->
                        <div class="bg-green-50 dark:bg-green-900 overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                {{ __('Réservations') }}
                                            </dt>
                                            <dd>
                                                <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                    {{ __('Gérer les demandes') }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-green-100 dark:bg-green-800 px-5 py-3">
                                <div class="text-sm">
                                    <a href="#" class="font-medium text-green-700 dark:text-green-300 hover:text-green-900">
                                        {{ __('Voir les demandes (À faire)') }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Statistiques (Placeholder) -->
                         <div class="bg-yellow-50 dark:bg-yellow-900 overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                {{ __('Statistiques') }}
                                            </dt>
                                            <dd>
                                                <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                    {{ __('Vue d\'ensemble') }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-yellow-100 dark:bg-yellow-800 px-5 py-3">
                                <div class="text-sm">
                                    <a href="#" class="font-medium text-yellow-700 dark:text-yellow-300 hover:text-yellow-900">
                                        {{ __('Voir les rapports (À faire)') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
