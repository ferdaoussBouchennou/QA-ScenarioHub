<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-800 to-indigo-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-play-circle text-lg"></i>
                                </div>
                                Mes Exécutions de Tests
                            </h1>
                            <p class="text-purple-100">
                                Suivez l'historique de vos exécutions de cas de test et leurs résultats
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
                                        <div class="text-purple-100 text-xs">Niveau d'accès</div>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Bouton d'action rapide --}}
                            @if(request('campaign_id'))
                                <a href="{{ route('testeur.executions.create', ['test_case_id' => request('test_case_id'), 'campaign_id' => request('campaign_id')]) }}"
                                    class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center justify-center border border-white/20">
                                    <i class="fas fa-plus mr-2"></i>
                                    Nouvelle Exécution
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Exécutions -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Total Exécutions</p>
                            <p class="text-xl font-bold text-purple-800">{{ $executions->total() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play-circle text-purple-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Réussies -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Réussies</p>
                            <p class="text-xl font-bold text-green-600">
                                {{ $executions->where('status', 'passed')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Échouées -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Échouées</p>
                            <p class="text-xl font-bold text-red-600">
                                {{ $executions->where('status', 'failed')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times-circle text-red-600"></i>
                        </div>
                    </div>
                </div>

                <!-- En Attente -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">En Attente</p>
                            <p class="text-xl font-bold text-orange-600">
                                {{ $executions->whereIn('status', ['blocked', 'skipped'])->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-pause-circle text-orange-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-6 h-6 bg-purple-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-filter text-white text-xs"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Filtres & Recherche</h3>
                    </div>

                    <form action="{{ route('testeur.executions.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-1 focus:ring-purple-500 focus:border-purple-500 text-gray-900 placeholder-gray-400"
                                    placeholder="Rechercher un cas de test, scénario ou campagne..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <select name="status" 
                                class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-1 focus:ring-purple-500 focus:border-purple-500">
                                <option value="">Tous les statuts</option>
                                <option value="passed" {{ request('status') === 'passed' ? 'selected' : '' }}>Réussie</option>
                                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Échouée</option>
                                <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Bloquée</option>
                                <option value="skipped" {{ request('status') === 'skipped' ? 'selected' : '' }}>Ignorée</option>
                            </select>

                            <input type="date" name="date_from" 
                                class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-1 focus:ring-purple-500 focus:border-purple-500"
                                value="{{ request('date_from') }}" placeholder="Date début">

                            <input type="date" name="date_to" 
                                class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-1 focus:ring-purple-500 focus:border-purple-500"
                                value="{{ request('date_to') }}" placeholder="Date fin">

                            <button type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center shadow-sm">
                                <i class="fas fa-search mr-2"></i>
                                Rechercher
                            </button>

                            @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                                <a href="{{ route('testeur.executions.index') }}"
                                    class="bg-white hover:bg-gray-50 text-gray-700 font-medium px-3 py-2 rounded-lg transition-colors flex items-center border border-gray-300">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des exécutions --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-play-circle text-white text-sm"></i>
                            </div>
                            Historique des Exécutions
                            <span class="ml-2 bg-purple-100 text-purple-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $executions->total() }}</span>
                        </h2>
                        
                        @if($executions->count() > 0)
                            <div class="flex gap-2">
                                <a href="{{ route('testeur.executions.export', ['format' => 'csv'] + request()->all()) }}"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center shadow-sm">
                                    <i class="fas fa-file-csv mr-1"></i>CSV
                                </a>
                                <a href="{{ route('testeur.executions.export', ['format' => 'pdf'] + request()->all()) }}"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm font-medium flex items-center shadow-sm">
                                    <i class="fas fa-file-pdf mr-1"></i>PDF
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-6">
                    @forelse($executions as $execution)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                            <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        <div class="relative">
                                            @switch($execution->status)
                                                @case('passed')
                                                    <div class="w-12 h-12 rounded-lg bg-green-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-check-circle text-lg"></i>
                                                    </div>
                                                    @break
                                                @case('failed')
                                                    <div class="w-12 h-12 rounded-lg bg-red-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-times-circle text-lg"></i>
                                                    </div>
                                                    @break
                                                @case('blocked')
                                                    <div class="w-12 h-12 rounded-lg bg-orange-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-ban text-lg"></i>
                                                    </div>
                                                    @break
                                                @case('skipped')
                                                    <div class="w-12 h-12 rounded-lg bg-gray-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-forward text-lg"></i>
                                                    </div>
                                                    @break
                                                @default
                                                    <div class="w-12 h-12 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                        <i class="fas fa-play-circle text-lg"></i>
                                                    </div>
                                            @endswitch
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h3 class="text-lg font-bold text-gray-800">{{ $execution->testCase->title }}</h3>
                                                
                                                @switch($execution->status)
                                                    @case('passed')
                                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-check-circle mr-1"></i>Réussie
                                                        </span>
                                                        @break
                                                    @case('failed')
                                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-times-circle mr-1"></i>Échouée
                                                        </span>
                                                        @break
                                                    @case('blocked')
                                                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-ban mr-1"></i>Bloquée
                                                        </span>
                                                        @break
                                                    @case('skipped')
                                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-forward mr-1"></i>Ignorée
                                                        </span>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            <div class="flex items-center gap-4 mb-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-list-alt text-blue-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-700 text-sm font-medium">{{ $execution->testCase->scenario->title }}</span>
                                                </div>
                                                
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-folder text-purple-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-700 text-sm">{{ $execution->testCase->scenario->project->name }}</span>
                                                </div>

                                                @if($execution->campaign)
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-rocket text-indigo-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-gray-700 text-sm">{{ $execution->campaign->name }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600 mb-3">
                                                <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                    <i class="fas fa-clock mr-1 text-blue-500"></i>
                                                    {{ $execution->executed_at->format('d/m/Y à H:i') }}
                                                </span>
                                                
                                                @if($execution->execution_time)
                                                    <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                        <i class="fas fa-stopwatch mr-1 text-green-500"></i>
                                                        {{ $execution->execution_time }} min
                                                    </span>
                                                @endif

                                                <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                    <i class="fas fa-user mr-1 text-purple-500"></i>
                                                    {{ $execution->executor->name }}
                                                </span>

                                                @if($execution->bugs_count > 0)
                                                    <span class="flex items-center bg-red-50 text-red-600 rounded px-2 py-1 font-medium">
                                                        <i class="fas fa-bug mr-1"></i>
                                                        {{ $execution->bugs_count }} bug(s)
                                                    </span>
                                                @endif
                                            </div>

                                            @if($execution->notes)
                                                <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                                    <div class="flex items-start gap-2">
                                                        <i class="fas fa-sticky-note text-gray-500 text-sm mt-0.5"></i>
                                                        <div>
                                                            <div class="text-sm font-medium text-gray-700 mb-1">Notes d'exécution:</div>
                                                            <p class="text-sm text-gray-600">{{ Str::limit($execution->notes, 150) }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- Progression des étapes --}}
                                            @if($execution->stepExecutions->count() > 0)
                                                <div class="mt-4 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <span class="text-sm font-medium text-gray-700">Progression des étapes</span>
                                                        <span class="text-sm text-gray-600">
                                                            {{ $execution->stepExecutions->count() }} étapes
                                                        </span>
                                                    </div>
                                                    <div class="flex gap-1">
                                                        @foreach($execution->stepExecutions as $stepExecution)
                                                            @switch($stepExecution->status)
                                                                @case('passed')
                                                                    <div class="w-4 h-2 bg-green-500 rounded-sm" title="Étape {{ $stepExecution->step_number }} réussie"></div>
                                                                    @break
                                                                @case('failed')
                                                                    <div class="w-4 h-2 bg-red-500 rounded-sm" title="Étape {{ $stepExecution->step_number }} échouée"></div>
                                                                    @break
                                                                @case('blocked')
                                                                    <div class="w-4 h-2 bg-orange-500 rounded-sm" title="Étape {{ $stepExecution->step_number }} bloquée"></div>
                                                                    @break
                                                                @case('skipped')
                                                                    <div class="w-4 h-2 bg-gray-400 rounded-sm" title="Étape {{ $stepExecution->step_number }} ignorée"></div>
                                                                    @break
                                                            @endswitch
                                                        @endforeach
                                                    </div>
                                                    <div class="text-xs text-gray-500 mt-1">
                                                        <span class="text-green-600">{{ $execution->stepExecutions->where('status', 'passed')->count() }} réussies</span>
                                                        @if($execution->stepExecutions->where('status', 'failed')->count() > 0)
                                                            , <span class="text-red-600">{{ $execution->stepExecutions->where('status', 'failed')->count() }} échouées</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-3">
                                    <div class="flex items-center gap-6">
                                        @if($execution->stepExecutions->count() > 0)
                                            <div class="text-center">
                                                <div class="text-sm font-bold text-purple-800">{{ $execution->stepExecutions->count() }}</div>
                                                <div class="text-xs text-gray-500">Étapes</div>
                                            </div>
                                        @endif
                                        
                                        @if($execution->bugs_count > 0)
                                            <div class="text-center">
                                                <div class="text-sm font-bold text-red-600">{{ $execution->bugs_count }}</div>
                                                <div class="text-xs text-gray-500">Bugs</div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.executions.show', $execution->id) }}"
                                            class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </a>
                                        
                                        @if($execution->executed_by === auth()->id())
                                            <a href="{{ route('testeur.executions.edit', $execution->id) }}"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-edit mr-1"></i>Modifier
                                            </a>
                                        @endif
                                        
                                        <a href="{{ route('testeur.executions.create', ['test_case_id' => $execution->test_case_id, 'campaign_id' => $execution->campaign_id]) }}"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                            <i class="fas fa-redo mr-1"></i>Ré-exécuter
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Informations additionnelles pour les exécutions récentes --}}
                            @if($execution->executed_at->isToday())
                                <div class="mt-4 flex items-center gap-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-clock text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-blue-800">Exécution récente</div>
                                        <div class="text-sm text-blue-700">Exécutée aujourd'hui à {{ $execution->executed_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-play-circle text-3xl text-purple-500"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Aucune exécution trouvée</h3>
                            <p class="text-gray-600 mb-6 text-sm max-w-md mx-auto">
                                @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                                    Aucune exécution ne correspond à vos critères de recherche.
                                @else
                                    Vous n'avez pas encore d'exécutions de test.
                                @endif
                            </p>
                            @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                                <a href="{{ route('testeur.executions.index') }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-2 rounded-lg transition-colors inline-flex items-center shadow-sm">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Voir toutes les exécutions
                                </a>
                            @else
                                <a href="{{ route('testeur.campaigns.index') }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-2 rounded-lg transition-colors inline-flex items-center shadow-sm">
                                    <i class="fas fa-rocket mr-2"></i>
                                    Voir les campagnes
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                @if($executions->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $executions->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

            