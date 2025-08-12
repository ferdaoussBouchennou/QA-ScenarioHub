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
                                    <i class="fas fa-tasks text-lg"></i>
                                </div>
                                Mes Projets Assignés
                            </h1>
                            <p class="text-blue-100">
                                Consultez et gérez les projets où vous êtes assigné en tant que testeur
                            </p>
                        </div>
                        <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-sm">Testeur Junior</div>
                                    <div class="text-blue-100 text-xs">Niveau d'accès</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Projets Assignés -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Projets Assignés</p>
                            <p class="text-xl font-bold text-blue-800">{{ $projects->total() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-folder text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Projets Actifs -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Projets Actifs</p>
                            <p class="text-xl font-bold text-emerald-600">{{ $projects->where('status', 'active')->count() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play-circle text-emerald-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Scénarios -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Total Scénarios</p>
                            <p class="text-xl font-bold text-indigo-600">{{ $projects->sum('test_scenarios_count') }}</p>
                        </div>
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-list-check text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Tests en Attente -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">À Tester</p>
                            <p class="text-xl font-bold text-amber-600">{{ $projects->sum('pending_tests_count') ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-amber-600"></i>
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

                    <form action="{{ route('testeur.projects.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 placeholder-gray-400"
                                    placeholder="Rechercher..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:w-48">
                            <select name="status"
                                class="block w-full px-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>En pause</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivé</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center shadow-sm">
                                <i class="fas fa-search mr-2"></i>
                                Rechercher
                            </button>

                            @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('testeur.projects.index') }}"
                                    class="bg-white hover:bg-gray-50 text-gray-700 font-medium px-3 py-2 rounded-lg transition-colors flex items-center border border-gray-300">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des projets --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-project-diagram text-white text-sm"></i>
                        </div>
                        Mes Projets 
                        <span class="ml-2 bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $projects->total() }}</span>
                    </h2>
                </div>

                <div class="p-6">
                    @forelse($projects as $project)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                            <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        <div class="relative">
                                            <div class="w-12 h-12 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                {{ strtoupper(substr($project->name, 0, 2)) }}
                                            </div>
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h3 class="text-lg font-bold text-gray-800">{{ $project->name }}</h3>
                                                @if($project->version)
                                                    <span class="bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full text-xs font-medium">
                                                        v{{ $project->version }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($project->description)
                                                <p class="text-gray-600 mb-3 text-sm line-clamp-2">{{ $project->description }}</p>
                                            @endif
                                            
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="w-8 h-8 bg-gray-400 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-user text-white text-xs"></i>
                                                </div>
                                                <span class="text-gray-700 text-sm">{{ $project->creator->name }}</span>
                                                <span class="bg-purple-100 text-purple-800 px-2 py-0.5 rounded-full text-xs">Manager</span>
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                                <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                    <i class="fas fa-calendar-plus mr-1 text-indigo-500"></i>
                                                    Assigné le {{ ($project->pivot && $project->pivot->joined_at) ? \Carbon\Carbon::parse($project->pivot->joined_at)->format('d/m/Y') : $project->created_at->format('d/m/Y') }}
                                                </span>
                                                @if($project->start_date)
                                                    <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                        <i class="fas fa-play mr-1 text-green-500"></i>
                                                        Début: {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-3">
                                    @switch($project->status)
                                        @case('active')
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium flex items-center">
                                                <div class="w-2 h-2 bg-green-500 rounded-full mr-1"></div>Actif
                                            </span>
                                            @break
                                        @case('inactive')
                                            <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-xs font-medium flex items-center">
                                                <i class="fas fa-pause mr-1 text-xs"></i>En pause
                                            </span>
                                            @break
                                        @case('archived')
                                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-medium flex items-center">
                                                <i class="fas fa-archive mr-1 text-xs"></i>Archivé
                                            </span>
                                            @break
                                    @endswitch

                                    <div class="flex gap-3">
                                        <div class="text-center">
                                            <div class="text-sm font-bold text-indigo-800">{{ $project->test_scenarios_count ?? $project->testScenarios->count() }}</div>
                                            <div class="text-xs text-gray-500">Scénarios</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-sm font-bold text-indigo-600">{{ $project->modules_count ?? $project->modules->count() }}</div>
                                            <div class="text-xs text-gray-500">Modules</div>
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.projects.show', $project->id) }}"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </a>
                                        @if($project->test_scenarios_count > 0)
                                            <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                                class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-tasks mr-1"></i>Scénarios
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-tasks text-3xl text-blue-500"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Aucun projet assigné</h3>
                            <p class="text-gray-600 mb-6 text-sm max-w-md mx-auto">
                                @if(request()->hasAny(['search', 'status']))
                                    Aucun projet ne correspond à vos critères de recherche.
                                @else
                                    Vous n'êtes assigné à aucun projet pour le moment.
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>

                @if($projects->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $projects->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>