<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-rocket text-lg"></i>
                                </div>
                                Campagnes de Test
                            </h1>
                            <p class="text-indigo-100">
                                Visualisez et participez aux campagnes de test de vos projets assignés
                            </p>
                        </div>
                        
                        <div class="flex flex-col gap-3">
                            <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-sm">Testeur Junior</div>
                                        <div class="text-indigo-100 text-xs">Niveau d'accès</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Campagnes -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Total Campagnes</p>
                            <p class="text-xl font-bold text-indigo-800">{{ $campaigns->total() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-rocket text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <!-- En Cours -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">En Cours</p>
                            <p class="text-xl font-bold text-orange-600">
                                {{ $campaigns->where('status', 'in_progress')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play-circle text-orange-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Planifiées -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Planifiées</p>
                            <p class="text-xl font-bold text-blue-600">
                                {{ $campaigns->where('status', 'planned')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Terminées -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Terminées</p>
                            <p class="text-xl font-bold text-green-600">
                                {{ $campaigns->where('status', 'completed')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-6 h-6 bg-indigo-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-filter text-white text-xs"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Filtres & Recherche</h3>
                    </div>

                    <form action="{{ route('testeur.campaigns.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 placeholder-gray-400"
                                    placeholder="Rechercher une campagne, description ou projet..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <select name="status" 
                                class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Tous les statuts</option>
                                <option value="planned" {{ request('status') === 'planned' ? 'selected' : '' }}>Planifiée</option>
                                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>En cours</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminée</option>
                            </select>

                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center shadow-sm">
                                <i class="fas fa-search mr-2"></i>
                                Rechercher
                            </button>

                            @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('testeur.campaigns.index') }}"
                                    class="bg-white hover:bg-gray-50 text-gray-700 font-medium px-3 py-2 rounded-lg transition-colors flex items-center border border-gray-300">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des campagnes --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-rocket text-white text-sm"></i>
                            </div>
                            Campagnes de Test
                            <span class="ml-2 bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $campaigns->total() }}</span>
                        </h2>
                    </div>
                </div>

                <div class="p-6">
                    @forelse($campaigns as $campaign)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                            <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        <div class="relative">
                                            @switch($campaign->status)
                                                @case('planned')
                                                    <div class="w-12 h-12 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-calendar-alt text-lg"></i>
                                                    </div>
                                                    @break
                                                @case('in_progress')
                                                    <div class="w-12 h-12 rounded-lg bg-orange-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-play-circle text-lg"></i>
                                                    </div>
                                                    @break
                                                @case('completed')
                                                    <div class="w-12 h-12 rounded-lg bg-green-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-check-circle text-lg"></i>
                                                    </div>
                                                    @break
                                                @default
                                                    <div class="w-12 h-12 rounded-lg bg-gray-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-rocket text-lg"></i>
                                                    </div>
                                            @endswitch
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h3 class="text-lg font-bold text-gray-800">{{ $campaign->name }}</h3>
                                                
                                                @switch($campaign->status)
                                                    @case('planned')
                                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-calendar-alt mr-1"></i>Planifiée
                                                        </span>
                                                        @break
                                                    @case('in_progress')
                                                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-play-circle mr-1"></i>En cours
                                                        </span>
                                                        @break
                                                    @case('completed')
                                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-check-circle mr-1"></i>Terminée
                                                        </span>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            @if($campaign->description)
                                                <p class="text-gray-600 mb-3 text-sm line-clamp-2">{{ Str::limit($campaign->description, 120) }}</p>
                                            @endif
                                            
                                            <div class="flex items-center gap-4 mb-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-folder text-blue-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-700 text-sm font-medium">{{ $campaign->project->name }}</span>
                                                </div>
                                                
                                                @if($campaign->project->creator)
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-user-tie text-purple-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-700 text-sm">Manager: {{ $campaign->project->creator->name }}</span>
                                                </div>
                                                @endif
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                                @if($campaign->start_date)
                                                    <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                        <i class="fas fa-calendar-plus mr-1 text-green-500"></i>
                                                        Début: {{ $campaign->start_date->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                                @if($campaign->end_date)
                                                    <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                        <i class="fas fa-calendar-check mr-1 text-red-500"></i>
                                                        Fin: {{ $campaign->end_date->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                                <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                    <i class="fas fa-clock mr-1 text-blue-500"></i>
                                                    Créée le {{ $campaign->created_at->format('d/m/Y') }}
                                                </span>
                                            </div>

                                            {{-- Progression des tests --}}
                                            @if($campaign->test_cases_count > 0)
                                                <div class="mt-4 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <span class="text-sm font-medium text-gray-700">Progression des tests</span>
                                                        <span class="text-sm text-gray-600">
                                                            {{ $campaign->executions_count ?? 0 }} / {{ $campaign->test_cases_count }}
                                                        </span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                                        @php
                                                            $progressPercentage = $campaign->test_cases_count > 0 
                                                                ? round(($campaign->executions_count ?? 0) / $campaign->test_cases_count * 100, 1) 
                                                                : 0;
                                                        @endphp
                                                        <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" 
                                                             style="width: {{ $progressPercentage }}%"></div>
                                                    </div>
                                                    <div class="text-xs text-gray-500 mt-1">{{ $progressPercentage }}% terminé</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-3">
                                    <div class="flex items-center gap-6">
                                        <div class="text-center">
                                            <div class="text-sm font-bold text-indigo-800">{{ $campaign->test_cases_count ?? 0 }}</div>
                                            <div class="text-xs text-gray-500">Cas de test</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-sm font-bold text-orange-600">{{ $campaign->executions_count ?? 0 }}</div>
                                            <div class="text-xs text-gray-500">Exécutions</div>
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.campaigns.show', $campaign->id) }}"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </a>
                                        
                                        @if($campaign->status === 'in_progress')
                                            <a href="{{ route('testeur.executions.index', ['campaign' => $campaign->id]) }}"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-play mr-1"></i>Exécuter
                                            </a>
                                        @endif
                                        
                                        @if($campaign->test_cases_count > 0)
                                            <a href="{{ route('testeur.test-cases.index', ['campaign' => $campaign->id]) }}"
                                                class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-tasks mr-1"></i>Tests
                                            </a>
                                        @endif

                                        {{-- Export des résultats --}}
                                        @if($campaign->executions_count > 0)
                                            <a href="{{ route('testeur.campaigns.export', ['campaign' => $campaign->id, 'format' => 'pdf']) }}"
                                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-download mr-1"></i>PDF
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Informations additionnelles pour les campagnes en cours --}}
                            @if($campaign->status === 'in_progress' && ($campaign->start_date || $campaign->end_date))
                                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @if($campaign->start_date)
                                        <div class="flex items-center gap-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-calendar-plus text-green-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-green-800">Démarrée le</div>
                                                <div class="text-sm text-green-700">{{ $campaign->start_date->format('d/m/Y à H:i') }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($campaign->end_date)
                                        <div class="flex items-center gap-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-calendar-times text-red-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-red-800">Date limite</div>
                                                <div class="text-sm text-red-700">{{ $campaign->end_date->format('d/m/Y à H:i') }}</div>
                                                @if($campaign->end_date->isPast())
                                                    <div class="text-xs text-red-600 font-medium">⚠️ Échue</div>
                                                @elseif($campaign->end_date->isToday())
                                                    <div class="text-xs text-orange-600 font-medium">📅 Aujourd'hui</div>
                                                @elseif($campaign->end_date->isTomorrow())
                                                    <div class="text-xs text-orange-600 font-medium">⏰ Demain</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-rocket text-3xl text-indigo-500"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Aucune campagne trouvée</h3>
                            <p class="text-gray-600 mb-6 text-sm max-w-md mx-auto">
                                @if(request()->has('search') || request()->has('status'))
                                    Aucune campagne ne correspond à vos critères de recherche.
                                @else
                                    Vous n'avez pas encore accès à des campagnes de test.
                                @endif
                            </p>
                            @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('testeur.campaigns.index') }}"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2 rounded-lg transition-colors inline-flex items-center shadow-sm">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Voir toutes les campagnes
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                @if($campaigns->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $campaigns->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

            {{-- Légende des statuts --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
                <div class="p-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center">
                        <div class="w-6 h-6 bg-indigo-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-info text-white text-xs"></i>
                        </div>
                        Légende des Statuts
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center gap-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white text-sm"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-blue-800">Planifiée</div>
                                <div class="text-xs text-blue-600">Campagne créée mais pas encore démarrée</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 bg-orange-50 border border-orange-200 rounded-lg">
                            <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-play-circle text-white text-sm"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-orange-800">En cours</div>
                                <div class="text-xs text-orange-600">Tests en cours d'exécution</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check-circle text-white text-sm"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-green-800">Terminée</div>
                                <div class="text-xs text-green-600">Campagne clôturée avec résultats</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section des actions rapides --}}
            @if($campaigns->where('status', 'in_progress')->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
                    <div class="p-6">
                        <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center">
                            <div class="w-6 h-6 bg-orange-600 rounded-lg flex items-center justify-center mr-2">
                                <i class="fas fa-bolt text-white text-xs"></i>
                            </div>
                            Actions Rapides
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($campaigns->where('status', 'in_progress')->take(3) as $activeCampaign)
                                <div class="p-4 border border-orange-200 rounded-lg bg-orange-50 hover:bg-orange-100 transition-colors">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-rocket text-white text-sm"></i>
                                        </div>
                                        <div class="font-medium text-orange-800 text-sm">{{ Str::limit($activeCampaign->name, 25) }}</div>
                                    </div>
                                    <div class="text-xs text-orange-700 mb-3">
                                        Projet: {{ Str::limit($activeCampaign->project->name, 30) }}
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.campaigns.show', $activeCampaign->id) }}"
                                            class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center flex-1 justify-center">
                                            <i class="fas fa-eye mr-1"></i>Voir
                                        </a>
                                        <a href="{{ route('testeur.executions.index', ['campaign' => $activeCampaign->id]) }}"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center flex-1 justify-center">
                                            <i class="fas fa-play mr-1"></i>Tester
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>