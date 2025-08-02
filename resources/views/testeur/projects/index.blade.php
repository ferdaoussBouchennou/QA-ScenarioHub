<x-app-layout>
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-800 to-blue-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-tasks mr-3"></i>
                                Mes Projets Assignés
                            </h1>
                            <p class="text-blue-100 text-lg">
                                Consultez les projets où vous êtes assigné en tant que testeur
                            </p>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-xl px-4 py-3 text-white">
                            <div class="flex items-center">
                                <i class="fas fa-user-check mr-2"></i>
                                <span class="font-medium">Testeur Junior</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Projets Assignés -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Projets Assignés</p>
                            <p class="text-3xl font-bold text-blue-800 mt-2">{{ $projects->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-800 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-folder text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Projets Actifs -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Actifs</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">{{ $projects->where('status', 'active')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-play-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Scénarios -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Scénarios</p>
                            <p class="text-3xl font-bold text-blue-300 mt-2">{{ $projects->sum('test_scenarios_count') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-300 to-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-list-check text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Tests en Attente -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">À Tester</p>
                            <p class="text-3xl font-bold text-orange-500 mt-2">{{ $projects->sum('pending_tests_count') ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-400 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-xl shadow-lg border border-blue-200 mb-6">
                <div class="p-6">
                    <form action="{{ route('testeur.projects.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
                        
                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-blue-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-12 pr-4 py-3 border border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-blue-900 placeholder-blue-400"
                                    placeholder="Rechercher un projet..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par statut --}}
                        <div class="lg:w-48">
                            <select name="status"
                                class="block w-full px-4 py-3 border border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-blue-900">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>En pause</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivé</option>
                            </select>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-blue-800 hover:bg-blue-900 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-filter mr-2"></i>
                                Filtrer
                            </button>

                            @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('testeur.projects.index') }}"
                                    class="bg-blue-100 hover:bg-blue-200 text-blue-700 font-medium px-4 py-3 rounded-xl transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des projets sous forme de cards --}}
            <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                <div class="px-6 py-4 border-b border-blue-200">
                    <h2 class="text-xl font-semibold text-blue-800 flex items-center">
                        <i class="fas fa-project-diagram mr-3 text-blue-600"></i>
                        Projets Assignés ({{ $projects->total() }})
                    </h2>
                </div>

                <div class="p-6">
                    @forelse($projects as $project)
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-300 rounded-xl p-6 mb-4 hover:shadow-lg transition-all duration-300 hover:border-blue-400 hover:from-blue-100 hover:to-blue-200">
                            <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                
                                {{-- Informations principales --}}
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        {{-- Avatar du projet --}}
                                        <div class="w-16 h-16 rounded-xl bg-gradient-to-r from-blue-800 to-blue-600 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                            {{ strtoupper(substr($project->name, 0, 2)) }}
                                        </div>
                                        
                                        {{-- Détails --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-xl font-semibold text-blue-800">{{ $project->name }}</h3>
                                                @if($project->version)
                                                    <span class="bg-blue-200 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                                        v{{ $project->version }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($project->description)
                                                <p class="text-blue-700 mb-3 line-clamp-2">{{ $project->description }}</p>
                                            @endif
                                            
                                            {{-- Manager du projet --}}
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="w-8 h-8 bg-blue-300 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-user text-blue-800 text-sm"></i>
                                                </div>
                                                <span class="text-blue-700 font-medium">{{ $project->creator->name }}</span>
                                                <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded-full text-xs">Manager</span>
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-blue-600">
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar-plus mr-2"></i>
                                                    Assigné le {{ ($project->pivot && $project->pivot->joined_at) ? \Carbon\Carbon::parse($project->pivot->joined_at)->format('d/m/Y') : $project->created_at->format('d/m/Y') }}
                                                </span>
                                                @if($project->start_date)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-play mr-2"></i>
                                                        Début: {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                                @if($project->end_date)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-flag-checkered mr-2"></i>
                                                        Fin: {{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Métriques et actions --}}
                                <div class="flex flex-col items-end gap-4">
                                    
                                    {{-- Statut --}}
                                    <div class="flex items-center gap-3">
                                        @switch($project->status)
                                            @case('active')
                                                <span class="bg-green-100 text-green-800 px-3 py-2 rounded-full text-sm font-medium flex items-center">
                                                    <i class="fas fa-check-circle mr-2"></i>Actif
                                                </span>
                                                @break
                                            @case('inactive')
                                                <span class="bg-amber-100 text-amber-800 px-3 py-2 rounded-full text-sm font-medium flex items-center">
                                                    <i class="fas fa-pause-circle mr-2"></i>En pause
                                                </span>
                                                @break
                                            @case('archived')
                                                <span class="bg-gray-100 text-gray-800 px-3 py-2 rounded-full text-sm font-medium flex items-center">
                                                    <i class="fas fa-archive mr-2"></i>Archivé
                                                </span>
                                                @break
                                        @endswitch
                                    </div>

                                    {{-- Métriques --}}
                                    <div class="flex gap-4">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-blue-800">{{ $project->test_scenarios_count ?? $project->testScenarios->count() }}</div>
                                            <div class="text-xs text-blue-600 uppercase tracking-wide">Scénarios</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-blue-300">{{ $project->modules_count ?? $project->modules->count() }}</div>
                                            <div class="text-xs text-blue-600 uppercase tracking-wide">Modules</div>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.projects.show', $project->id) }}"
                                            class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-eye mr-2"></i>Voir Détails
                                        </a>
                                        @if($project->test_scenarios_count > 0)
                                            <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                                class="bg-blue-300 hover:bg-blue-400 text-blue-800 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                <i class="fas fa-tasks mr-2"></i>Scénarios
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- État vide --}}
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-r from-blue-100 to-blue-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-tasks text-4xl text-blue-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-blue-800 mb-2">Aucun projet assigné</h3>
                            <p class="text-blue-600 mb-6">
                                @if(request()->hasAny(['search', 'status']))
                                    Aucun projet ne correspond à vos critères de recherche
                                @else
                                    Vous n'êtes assigné à aucun projet pour le moment
                                @endif
                            </p>
                            @if(!request()->hasAny(['search', 'status']))
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 max-w-md mx-auto">
                                    <p class="text-blue-700 text-sm">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Contactez votre manager pour être assigné à des projets
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($projects->hasPages())
                    <div class="px-6 py-4 border-t border-blue-200">
                        {{ $projects->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>