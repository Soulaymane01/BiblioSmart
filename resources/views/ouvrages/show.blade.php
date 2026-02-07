<x-app-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-16">
        <!-- Hero Section -->
        <div class="hero-elegant text-white relative overflow-hidden">
            <!-- Background Image with Blur -->
            <div class="absolute inset-0 overflow-hidden">
                @if($ouvrage->image_couverture)
                    <img src="{{ asset('storage/' . $ouvrage->image_couverture) }}" class="w-full h-full object-cover opacity-15 scale-110 filter blur-2xl" alt="Cover Background">
                @endif
                <div class="absolute inset-0 bg-gradient-to-br from-gray-900/95 via-gray-900/90 to-gray-800/95"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative pt-12 pb-16 lg:pb-28 lg:pt-16">
                <!-- Breadcrumb -->
                <nav class="mb-8 flex items-center gap-2 text-sm text-gray-400">
                    <a href="{{ route('ouvrages.index') }}" class="hover:text-white transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        {{ __('Catalogue') }}
                    </a>
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    <span class="text-white font-medium truncate max-w-xs">{{ $ouvrage->titre }}</span>
                </nav>

                <div class="flex flex-col lg:flex-row gap-10 lg:gap-14 items-start">
                    <!-- Cover Image -->
                    <div class="w-full lg:w-2/5 flex-shrink-0 z-10">
                        <div class="book-cover-elegant max-w-sm mx-auto lg:mx-0">
                            @if($ouvrage->image_couverture)
                                <img src="{{ asset('storage/' . $ouvrage->image_couverture) }}" alt="{{ $ouvrage->titre }}" class="w-full h-auto object-cover">
                            @else
                                <div class="w-full aspect-[2/3] flex items-center justify-center bg-gradient-to-br from-emerald-600 to-emerald-700">
                                    <svg class="w-28 h-28 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="w-full lg:w-3/5 text-white z-10">
                        <!-- Categories -->
                        <div class="flex flex-wrap gap-2 mb-5">
                            @foreach($ouvrage->categories as $categorie)
                                <span class="px-3 py-1.5 rounded-lg text-sm font-medium bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    {{ $categorie->nom_categorie }}
                                </span>
                            @endforeach
                        </div>
                        
                        <!-- Title -->
                        <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold tracking-tight mb-3 leading-tight">
                            {{ $ouvrage->titre }}
                        </h1>
                        
                        <!-- Authors -->
                        <p class="text-lg lg:text-xl text-gray-300 mb-8 font-medium flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            {{ $ouvrage->auteurs->map(fn($a) => $a->prenom . ' ' . $a->nom)->join(', ') }}
                        </p>
                        
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                            <div class="bg-white/5 border border-white/10 rounded-lg p-4 text-center">
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('Éditeur') }}</div>
                                <div class="font-semibold text-sm truncate">{{ $ouvrage->editeur->nom ?? '-' }}</div>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-lg p-4 text-center">
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('Année') }}</div>
                                <div class="font-semibold text-sm">{{ $ouvrage->annee_publication }}</div>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-lg p-4 text-center">
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('ISBN') }}</div>
                                <div class="font-semibold text-sm font-mono">{{ $ouvrage->isbn }}</div>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-lg p-4 text-center">
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('Pages') }}</div>
                                <div class="font-semibold text-sm">{{ $ouvrage->nombre_pages ?? '-' }}</div>
                            </div>
                        </div>

                        <!-- Reservation Card -->
                        <div class="bg-white/5 border border-white/10 rounded-xl p-6">
                            <h3 class="text-lg font-bold mb-5 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-emerald-500 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                {{ __('Réserver cet ouvrage') }}
                            </h3>
                            
                            @auth
                                <form action="{{ route('member.reservations.store') }}" method="POST" class="flex flex-col lg:flex-row gap-4 items-end">
                                    @csrf
                                    <input type="hidden" name="isbn" value="{{ $ouvrage->isbn }}">
                                    
                                    <div class="w-full lg:flex-1">
                                        <label for="id_succursale" class="block text-sm font-medium text-gray-300 mb-2">{{ __('Choisir la succursale de retrait') }}</label>
                                        <select name="id_succursale" id="id_succursale" class="w-full rounded-lg border-0 bg-white/10 text-white px-4 py-3 focus:ring-2 focus:ring-emerald-500 transition-all">
                                            @foreach($disponibiliteParSuccursale as $info)
                                                <option value="{{ $info['succursale']->id_succursale }}" class="text-gray-900 bg-white">
                                                    {{ $info['succursale']->nom }} ({{ $info['disponible'] }} {{ __('disponible(s)') }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <button type="submit" class="btn-primary w-full lg:w-auto whitespace-nowrap">
                                        <span class="flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{ __('Confirmer la réservation') }}
                                        </span>
                                    </button>
                                </form>
                            @else
                                <div class="bg-white/5 rounded-lg p-4 border border-white/10">
                                    <p class="flex items-center gap-3 text-sm">
                                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>
                                            <a href="{{ route('login') }}" class="font-semibold underline text-emerald-400 hover:text-emerald-300 transition-colors">{{ __('Connectez-vous') }}</a> 
                                            {{ __('pour réserver cet ouvrage.') }}
                                        </span>
                                    </p>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Summary Card -->
                    <div class="card-elegant p-6 lg:p-8">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="icon-container">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('Résumé') }}</h3>
                        </div>
                        <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ $ouvrage->resume ?? __('Aucun résumé disponible pour cet ouvrage.') }}
                        </div>
                    </div>

                    <!-- Availability Card -->
                    <div class="card-elegant p-6 lg:p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-3">
                                <div class="icon-container">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('Disponibilité en bibliothèque') }}</h3>
                            </div>
                            @if($disponibiliteParSuccursale->sum('disponible') > 0)
                                <span class="status-available">
                                    {{ $disponibiliteParSuccursale->sum('disponible') }} {{ __('disponible(s)') }}
                                </span>
                            @else
                                <span class="status-unavailable">
                                    {{ __('Indisponible') }}
                                </span>
                            @endif
                        </div>
                        
                        <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="table-elegant">
                                <thead>
                                    <tr>
                                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Succursale') }}</th>
                                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Copies') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Statut') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden md:table-cell">{{ __('Adresse') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                    @forelse($disponibiliteParSuccursale as $info)
                                        <tr>
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 font-bold text-sm">
                                                        {{ substr($info['succursale']->nom, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="font-semibold text-gray-900 dark:text-white text-sm">{{ $info['succursale']->nom }}</div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $info['succursale']->ville }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 py-4 text-center">
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 font-semibold text-gray-900 dark:text-white text-sm">
                                                    {{ $info['total'] }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4">
                                                @if($info['disponible'] > 0)
                                                    <span class="status-available">
                                                        {{ $info['disponible'] }} {{ __('Disponible(s)') }}
                                                    </span>
                                                @else
                                                    <span class="status-unavailable">
                                                        {{ __('Tous empruntés') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4 hidden md:table-cell">
                                                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <span class="truncate">{{ $info['succursale']->adresse }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-5 py-10 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-3">
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('Cet ouvrage n\'est disponible dans aucune succursale.') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Technical Details Card -->
                    <div class="card-elegant p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="icon-container-light">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Détails Techniques') }}</h3>
                        </div>
                        
                        <dl class="space-y-3">
                            <div class="info-accent flex justify-between items-center">
                                <dt class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    {{ __('Format') }}
                                </dt>
                                <dd class="font-semibold text-gray-900 dark:text-gray-200 text-sm capitalize">{{ $ouvrage->type_ouvrage }}</dd>
                            </div>
                            <div class="info-accent flex justify-between items-center">
                                <dt class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                                    </svg>
                                    {{ __('Langue') }}
                                </dt>
                                <dd class="font-semibold text-gray-900 dark:text-gray-200 text-sm">{{ $ouvrage->langue }}</dd>
                            </div>
                            <div class="info-accent flex justify-between items-center">
                                <dt class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    {{ __('Édition') }}
                                </dt>
                                <dd class="font-semibold text-gray-900 dark:text-gray-200 text-sm">{{ $ouvrage->edition ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Quick Actions Card -->
                    <div class="card-elegant p-6">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">{{ __('Actions rapides') }}</h3>
                        <div class="space-y-2">
                            <a href="{{ route('ouvrages.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                <div class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 transition-colors">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-700 dark:text-gray-300 text-sm group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">{{ __('Retour au catalogue') }}</span>
                            </a>
                            @auth
                                <a href="{{ route('member.reservations.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                    <div class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 transition-colors">
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-700 dark:text-gray-300 text-sm group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">{{ __('Mes réservations') }}</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>
