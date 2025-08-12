<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec breadcrumb --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            {{-- Breadcrumb --}}
                            <nav class="mb-4">
                                <ol class="flex items-center space-x-2 text-blue-200 text-sm">
                                    <li>
                                        <a href="{{ route('testeur.projects.index') }}" class="hover:text-white transition-colors">
                                            <i class="fas fa-home mr-1"></i>Mes Projets
                                        </a>
                                    </li>
                                    <li>
                                        <i class="fas fa-chevron-right text-xs"></i>
                                    </li>
                                    <li class="text-white font-medium">{{ $project->name }}</li>
                                </ol>
                            </nav>
                            
                            <div class="flex items-center mb-3">
                                <div class="w-16 h-16 rounded-xl bg-white/20 flex items-center justify-center mr-4 text-xl font-bold">
                                    {{ strtoupper(substr($project->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h1 class="text-3xl font-bold mb-1">{{ $project->name }}</h1>
                                    @if($project->version)
                                        <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-medium">
                                            Version {{ $project->version }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($project->description)
                                <p class="text-blue-100 text-base leading-relaxed max-w-3xl">
                                    {{ $project->description }}
                                </p>
                            @endif
                        </div>
                        
                        <div class="flex flex-col gap-3">
                            @switch($project->status)
                                @case('active')
                                    <div class="bg-green-500/20 text-green-100 px-4 py-2 rounded-lg flex items-center border border-green-400/30">
                                        <div class="w-3 h-3 bg-green-400 rounded-full mr-2"></div>
                                        <span class="font-medium">Projet Actif</span>
                                    </div>
                                    @break
                                @case('inactive')
                                    <div class="bg-amber-500/20 text-amber-100 px-4 py-2 rounded-lg flex items-center border border-amber-400/30">
                                        <i class="fas fa-pause mr-2"></i>
                                        <span class="font-medium">En Pause</span>
                                    </div>
                                    @break
                                @case('archived')
                                    <div class="bg-gray-500/20 text-gray-100 px-4 py-2 rounded-lg flex items-center border border-gray-400/30">
                                        <i class="fas fa-archive mr-2"></i>
                                        <span class="font-medium">Archivé</span>
                                    </div>
                                    @break
                            @endswitch
                            
                            <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-sm">Testeur Assigné</div>
                                        <div class="text-blue-100 text-xs">Mon rôle</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistiques du projet --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Scénarios de test -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Scénarios</p>
                            <p class="text-2xl font-bold text-blue-800">{{ $project->testScenarios->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">À tester</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tasks text-blue-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Modules -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Modules</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ $project->modules->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">Composants</p>
                        </div>
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-puzzle-piece text-indigo-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Campagnes -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Campagnes</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $project->campaigns->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">Tests lancées</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-rocket text-purple-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Durée -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Durée</p>
                            @if($project->start_date && $project->end_date)
                                <p class="text-2xl font-bold text-emerald-600">
                                    {{ \Carbon\Carbon::parse($project->start_date)->diffInDays(\Carbon\Carbon::parse($project->end_date)) }}j
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Planifiée</p>
                            @else
                                <p class="text-lg font-bold text-gray-400">Non définie</p>
                                <p class="text-xs text-gray-500 mt-1">À planifier</p>
                            @endif
                        </div>
                        <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-emerald-600 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Colonne principale --}}
                <div class="lg:col-span-2 space-y-6">
                    
                    {{-- Actions rapides --}}
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-bolt text-white text-sm"></i>
                                </div>
                                Actions Rapides
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @if($project->testScenarios->count() > 0)
                                    <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white p-4 rounded-lg transition-all transform hover:scale-105 shadow-sm">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-tasks"></i>
                                            </div>
                                            <div>
                                                <div class="font-semibold">Voir Scénarios</div>
                                                <div class="text-blue-100 text-sm">{{ $project->testScenarios->count() }} scénarios</div>
                                            </div>
                                        </div>
                                    </a>
                                @endif
                                
                                @if($project->campaigns->count() > 0)
                                    <a href="{{ route('testeur.campaigns.index', ['project' => $project->id]) }}"
                                        class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white p-4 rounded-lg transition-all transform hover:scale-105 shadow-sm">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-rocket"></i>
                                            </div>
                                            <div>
                                                <div class="font-semibold">Campagnes</div>
                                                <div class="text-purple-100 text-sm">{{ $project->campaigns->count() }} campagnes</div>
                                            </div>
                                        </div>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Scénarios de test récents --}}
                    @if($project->testScenarios->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-list-check text-white text-sm"></i>
                                </div>
                                Scénarios de Test
                            </h3>
                            <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Voir tout <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @foreach($project->testScenarios->take(5) as $scenario)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-play text-indigo-600 text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-800">{{ $scenario->name }}</div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $scenario->testCases->count() }} cas de test
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">
                                                {{ ucfirst($scenario->priority) }}
                                            </span>
                                            <a href="{{ route('testeur.scenarios.show', $scenario->id) }}"
                                                class="text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Modules du projet --}}
                    @if($project->modules->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-puzzle-piece text-white text-sm"></i>
                                </div>
                                Modules du Projet
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($project->modules as $module)
                                    <div class="flex items-center p-3 bg-emerald-50 rounded-lg border border-emerald-200">
                                        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-cube text-emerald-600 text-sm"></i>
                                        </div>
                                        <div class="font-medium text-gray-800">{{ $module->name }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Informations projet --}}
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-gray-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-info-circle text-white text-sm"></i>
                                </div>
                                Informations
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</label>
                                <div class="flex items-center mt-2">
                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-purple-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-800">{{ $project->creator->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $project->creator->email }}</div>
                                    </div>
                                </div>
                            </div>

                            @if($project->start_date)
                            <div>
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Date de début</label>
                                <div class="flex items-center mt-2">
                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-play text-green-600 text-sm"></i>
                                    </div>
                                    <div class="font-medium text-gray-800">
                                        {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($project->end_date)
                            <div>
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Date de fin</label>
                                <div class="flex items-center mt-2">
                                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-stop text-red-600 text-sm"></i>
                                    </div>
                                    <div class="font-medium text-gray-800">
                                        {{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div>
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Assigné le</label>
                                <div class="flex items-center mt-2">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-calendar-plus text-blue-600 text-sm"></i>
                                    </div>
                                    <div class="font-medium text-gray-800">
                                        {{ $project->created_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Équipe --}}
                    @if($project->testers->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-users text-white text-sm"></i>
                                </div>
                                Équipe de Test
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @foreach($project->testers as $tester)
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-blue-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-800">{{ $tester->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $tester->email }}</div>
                                            </div>
                                        </div>
                                        @if($tester->id === auth()->id())
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                                                <i class="fas fa-check mr-1"></i>Vous
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Navigation rapide --}}
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-compass text-white text-sm"></i>
                                </div>
                                Navigation
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-2">
                                <a href="{{ route('testeur.projects.index') }}"
                                    class="flex items-center p-2 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                                    <i class="fas fa-arrow-left mr-3 text-blue-600"></i>
                                    <span>Retour aux projets</span>
                                </a>
                                
                                @if($project->testScenarios->count() > 0)
                                <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                    class="flex items-center p-2 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                                    <i class="fas fa-tasks mr-3 text-indigo-600"></i>
                                    <span>Tous les scénarios</span>
                                </a>
                                @endif
                                
                                @if($project->campaigns->count() > 0)
                                <a href="{{ route('testeur.campaigns.index', ['project' => $project->id]) }}"
                                    class="flex items-center p-2 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                                    <i class="fas fa-rocket mr-3 text-purple-600"></i>
                                    <span>Campagnes de test</span>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>