<x-app-layout>
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Breadcrumb --}}
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('testeur.projects.index') }}" class="inline-flex items-center text-blue-700 hover:text-blue-800 font-medium">
                            <i class="fas fa-home mr-2"></i>
                            Mes Projets
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-blue-400 mx-2"></i>
                            <span class="text-blue-600 font-medium">{{ $project->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            {{-- Header du projet --}}
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-800 to-blue-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="flex items-start gap-4 text-white">
                            {{-- Avatar du projet --}}
                            <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white font-bold text-2xl">
                                {{ strtoupper(substr($project->name, 0, 2)) }}
                            </div>
                            
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <h1 class="text-3xl font-bold">{{ $project->name }}</h1>
                                    @if($project->version)
                                        <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-medium">
                                            v{{ $project->version }}
                                        </span>
                                    @endif
                                </div>
                                @if($project->description)
                                    <p class="text-blue-100 text-lg mb-3">{{ $project->description }}</p>
                                @endif
                                
                                {{-- Manager du projet --}}
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-white text-sm"></i>
                                    </div>
                                    <span class="text-blue-100">Manager: <span class="font-semibold text-white">{{ $project->creator->name }}</span></span>
                                </div>
                            </div>
                        </div>

                        {{-- Statut du projet --}}
                        <div class="flex flex-col items-end gap-3">
                            @switch($project->status)
                                @case('active')
                                    <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>Projet Actif
                                    </span>
                                    @break
                                @case('inactive')
                                    <span class="bg-amber-500 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center">
                                        <i class="fas fa-pause-circle mr-2"></i>En Pause
                                    </span>
                                    @break
                                @case('archived')
                                    <span class="bg-gray-500 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center">
                                        <i class="fas fa-archive mr-2"></i>Archivé
                                    </span>
                                    @break
                            @endswitch
                            
                            <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-calendar mr-2"></i>Assigné le {{ ($project->pivot && $project->pivot->joined_at) ? \Carbon\Carbon::parse($project->pivot->joined_at)->format('d/m/Y') : $project->created_at->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Métriques rapides --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Scénarios de test -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Scénarios</p>
                            <p class="text-3xl font-bold text-blue-800 mt-2">{{ $project->testScenarios->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-800 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-list-check text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Modules -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Modules</p>
                            <p class="text-3xl font-bold text-blue-300 mt-2">{{ $project->modules->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-300 to-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cube text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Équipe de testeurs -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Testeurs</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">{{ $project->testers->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Campagnes -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium uppercase tracking-wide">Campagnes</p>
                            <p class="text-3xl font-bold text-purple-600 mt-2">{{ $project->campaigns->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-rocket text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                {{-- Informations du projet --}}
                <div class="lg:col-span-2 space-y-6">
                    
                    {{-- Détails du projet --}}
                    <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                        <div class="px-6 py-4 border-b border-blue-200">
                            <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                                Informations du Projet
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($project->start_date)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-play text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-blue-600">Date de début</p>
                                            <p class="font-semibold text-blue-800">{{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($project->end_date)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-flag-checkered text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-blue-600">Date de fin prévue</p>
                                            <p class="font-semibold text-blue-800">{{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-calendar-plus text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-blue-600">Créé le</p>
                                        <p class="font-semibold text-blue-800">{{ $project->created_at->format('d/m/Y à H:i') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-sync text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-blue-600">Dernière mise à jour</p>
                                        <p class="font-semibold text-blue-800">{{ $project->updated_at->format('d/m/Y à H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modules du projet --}}
                    @if($project->modules->count() > 0)
                        <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                            <div class="px-6 py-4 border-b border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                    <i class="fas fa-cubes mr-3 text-blue-600"></i>
                                    Modules ({{ $project->modules->count() }})
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($project->modules as $module)
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 hover:bg-blue-100 transition-colors duration-200">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-blue-300 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-cube text-blue-800 text-sm"></i>
                                                </div>
                                                <span class="font-medium text-blue-800">{{ $module->name }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Scénarios de test --}}
                    @if($project->testScenarios->count() > 0)
                        <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                            <div class="px-6 py-4 border-b border-blue-200 flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                    <i class="fas fa-list-check mr-3 text-blue-600"></i>
                                    Scénarios de Test ({{ $project->testScenarios->count() }})
                                </h3>
                                <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                    class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                                    <i class="fas fa-eye mr-2"></i>Voir tous
                                </a>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    @foreach($project->testScenarios->take(5) as $scenario)
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-4 hover:shadow-md transition-all duration-200">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h4 class="font-semibold text-blue-800 mb-1">{{ $scenario->name }}</h4>
                                                    @if($scenario->description)
                                                        <p class="text-blue-600 text-sm mb-2 line-clamp-2">{{ $scenario->description }}</p>
                                                    @endif
                                                    <div class="flex items-center gap-4 text-xs text-blue-500">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-layer-group mr-1"></i>
                                                            {{ $scenario->module->name ?? 'Aucun module' }}
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-list mr-1"></i>
                                                            {{ $scenario->testSteps->count() }} étapes
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    @switch($scenario->status)
                                                        @case('draft')
                                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">Brouillon</span>
                                                            @break
                                                        @case('active')
                                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Actif</span>
                                                            @break
                                                        @case('archived')
                                                            <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Archivé</span>
                                                            @break
                                                    @endswitch
                                                    <a href="{{ route('testeur.scenarios.show', $scenario->id) }}"
                                                        class="bg-blue-300 hover:bg-blue-400 text-blue-800 px-3 py-1 rounded-lg text-xs font-medium transition-colors duration-200">
                                                        <i class="fas fa-eye mr-1"></i>Voir
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    @if($project->testScenarios->count() > 5)
                                        <div class="text-center pt-4">
                                            <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                                class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                                <i class="fas fa-plus mr-2"></i>Voir {{ $project->testScenarios->count() - 5 }} scénarios de plus
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    
                    {{-- Actions rapides --}}
                    <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                        <div class="px-6 py-4 border-b border-blue-200">
                            <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                <i class="fas fa-bolt mr-3 text-blue-600"></i>
                                Actions Rapides
                            </h3>
                        </div>
                        <div class="p-6 space-y-3">
                            @if($project->testScenarios->count() > 0)
                                <a href="{{ route('testeur.scenarios.index', ['project' => $project->id]) }}"
                                    class="w-full bg-blue-800 hover:bg-blue-900 text-white px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center font-medium">
                                    <i class="fas fa-list-check mr-2"></i>
                                    Voir les Scénarios
                                </a>
                                
                                <a href="{{ route('testeur.execute.index', ['project' => $project->id]) }}"
                                    class="w-full bg-blue-300 hover:bg-blue-400 text-blue-800 px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center font-medium">
                                    <i class="fas fa-play mr-2"></i>
                                    Exécuter des Tests
                                </a>
                            @endif
                            
                            <a href="{{ route('testeur.results.index', ['project' => $project->id]) }}"
                                class="w-full bg-blue-100 hover:bg-blue-200 text-blue-800 px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center font-medium">
                                <i class="fas fa-chart-bar mr-2"></i>
                                Mes Résultats
                            </a>
                        </div>
                    </div>

                    {{-- Équipe de testeurs --}}
                    @if($project->testers->count() > 0)
                        <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                            <div class="px-6 py-4 border-b border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                    <i class="fas fa-users mr-3 text-blue-600"></i>
                                    Équipe ({{ $project->testers->count() }})
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    @foreach($project->testers as $tester)
                                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                            <div class="w-10 h-10 bg-blue-300 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user text-blue-800"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium text-blue-800">{{ $tester->name }}</p>
                                                <p class="text-xs text-blue-600">{{ $tester->email }}</p>
                                            </div>
                                            @if($tester->id === auth()->id())
                                                <span class="bg-blue-300 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Vous</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Campagnes récentes --}}
                    @if($project->campaigns->count() > 0)
                        <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                            <div class="px-6 py-4 border-b border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                    <i class="fas fa-rocket mr-3 text-blue-600"></i>
                                    Campagnes Récentes
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    @foreach($project->campaigns->take(3) as $campaign)
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                            <div class="flex justify-between items-start mb-2">
                                                <h4 class="font-medium text-blue-800 text-sm">{{ $campaign->name }}</h4>
                                                @switch($campaign->status)
                                                    @case('active')
                                                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Active</span>
                                                        @break
                                                    @case('completed')
                                                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Terminée</span>
                                                        @break
                                                    @case('paused')
                                                        <span class="bg-amber-100 text-amber-600 px-2 py-1 rounded-full text-xs">En pause</span>
                                                        @break
                                                @endswitch
                                            </div>
                                            <p class="text-xs text-blue-600">{{ $campaign->created_at->format('d/m/Y') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Statistiques personnelles --}}
                    <div class="bg-white rounded-xl shadow-lg border border-blue-200">
                        <div class="px-6 py-4 border-b border-blue-200">
                            <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                                <i class="fas fa-chart-line mr-3 text-blue-600"></i>
                                Mes Statistiques
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-blue-600 text-sm">Tests exécutés</span>
                                    <span class="font-bold text-blue-800">--</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-blue-600 text-sm">Tests réussis</span>
                                    <span class="font-bold text-green-600">--</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-blue-600 text-sm">Tests échoués</span>
                                    <span class="font-bold text-red-500">--</span>
                                </div>
                                <div class="pt-2 border-t border-blue-200">
                                    <div class="flex justify-between items-center">
                                        <span class="text-blue-600 text-sm">Taux de réussite</span>
                                        <span class="font-bold text-blue-800">--%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>