<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header de la campagne --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-6">
                        <div class="text-white flex-1">
                            <div class="flex items-center mb-4">
                                <a href="{{ route('testeur.campaigns.index') }}" 
                                   class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-4 hover:bg-white/30 transition-colors">
                                    <i class="fas fa-arrow-left text-lg"></i>
                                </a>
                                <div class="flex items-center">
                                    @switch($campaign->status)
                                        @case('planned')
                                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                                                <i class="fas fa-calendar-alt text-xl text-white"></i>
                                            </div>
                                            @break
                                        @case('in_progress')
                                            <div class="w-12 h-12 bg-orange-600 rounded-lg flex items-center justify-center mr-4">
                                                <i class="fas fa-play-circle text-xl text-white"></i>
                                            </div>
                                            @break
                                        @case('completed')
                                            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mr-4">
                                                <i class="fas fa-check-circle text-xl text-white"></i>
                                            </div>
                                            @break
                                    @endswitch
                                    <div>
                                        <h1 class="text-2xl font-bold mb-2">{{ $campaign->name }}</h1>
                                        <div class="flex items-center gap-3">
                                            @switch($campaign->status)
                                                @case('planned')
                                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                        <i class="fas fa-calendar-alt mr-1"></i>Planifiée
                                                    </span>
                                                    @break
                                                @case('in_progress')
                                                    <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                        <i class="fas fa-play-circle mr-1"></i>En cours
                                                    </span>
                                                    @break
                                                @case('completed')
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                        <i class="fas fa-check-circle mr-1"></i>Terminée
                                                    </span>
                                                    @break
                                            @endswitch
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($campaign->description)
                                <p class="text-indigo-100 mb-4 text-lg">{{ $campaign->description }}</p>
                            @endif
                            
                            <div class="flex flex-wrap items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-folder text-sm"></i>
                                    </div>
                                    <span class="font-medium">{{ $campaign->project->name }}</span>
                                </div>
                                
                                @if($campaign->project->creator)
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-user-tie text-sm"></i>
                                    </div>
                                    <span>Manager: {{ $campaign->project->creator->name }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Actions et statistiques --}}
                        <div class="flex flex-col gap-4">
                            {{-- Statistiques rapides --}}
                            <div class="bg-white/10 rounded-lg p-4 border border-white/20">
                                <div class="grid grid-cols-2 gap-4 text-center">
                                    <div>
                                        <div class="text-2xl font-bold text-white">{{ $campaign->testCases->count() }}</div>
                                        <div class="text-indigo-100 text-sm">Cas de test</div>
                                    </div>
                                    <div>
                                        <div class="text-2xl font-bold text-white">{{ $results['executed'] ?? 0 }}</div>
                                        <div class="text-indigo-100 text-sm">Exécutés</div>
                                    </div>
                                </div>
                                <div class="mt-3 text-center">
                                    <div class="text-lg font-bold text-white">{{ $results['completion_rate'] ?? 0 }}%</div>
                                    <div class="text-indigo-100 text-xs">Taux de progression</div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-2">
                                @if($campaign->status === 'in_progress')
                                    <a href="{{ route('testeur.executions.index', ['campaign' => $campaign->id]) }}"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center justify-center shadow-sm transition-colors">
                                        <i class="fas fa-play mr-2"></i>Exécuter les tests
                                    </a>
                                @endif
                                
                                @if($campaign->testCases->count() > 0)
                                    <a href="{{ route('testeur.test-cases.index', ['campaign' => $campaign->id]) }}"
                                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center justify-center shadow-sm transition-colors">
                                        <i class="fas fa-tasks mr-2"></i>Voir les cas de test
                                    </a>
                                @endif

                                @if($results['executed'] > 0)
                                    <a href="{{ route('testeur.campaigns.export', ['campaign' => $campaign->id, 'format' => 'pdf']) }}"
                                        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center justify-center shadow-sm transition-colors">
                                        <i class="fas fa-download mr-2"></i>Exporter PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations générales --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                {{-- Informations de la campagne --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-info-circle text-white text-sm"></i>
                                </div>
                                Informations de la Campagne
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($campaign->start_date)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-calendar-plus text-green-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm text-gray-500">Date de début</div>
                                            <div class="font-medium text-gray-800">{{ $campaign->start_date->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if($campaign->end_date)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-calendar-times text-red-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm text-gray-500">Date de fin</div>
                                            <div class="font-medium text-gray-800">{{ $campaign->end_date->format('d/m/Y à H:i') }}</div>
                                            @if($campaign->end_date->isPast() && $campaign->status === 'in_progress')
                                                <div class="text-xs text-red-600 font-medium">⚠️ Échue</div>
                                            @elseif($campaign->end_date->isToday())
                                                <div class="text-xs text-orange-600 font-medium">📅 Se termine aujourd'hui</div>
                                            @elseif($campaign->end_date->isTomorrow())
                                                <div class="text-xs text-orange-600 font-medium">⏰ Se termine demain</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-clock text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Créée le</div>
                                        <div class="font-medium text-gray-800">{{ $campaign->created_at->format('d/m/Y à H:i') }}</div>
                                    </div>
                                </div>

                                @if($campaign->started_at)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-play text-orange-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm text-gray-500">Démarrée le</div>
                                            <div class="font-medium text-gray-800">{{ $campaign->started_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Progression globale --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chart-pie text-white text-sm"></i>
                            </div>
                            Progression
                        </h3>
                    </div>
                    <div class="p-6">
                        {{-- Barre de progression --}}
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-700">Taux de completion</span>
                                <span class="text-sm font-bold text-indigo-600">{{ $results['completion_rate'] ?? 0 }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-indigo-600 h-3 rounded-full transition-all duration-500" 
                                     style="width: {{ $results['completion_rate'] ?? 0 }}%"></div>
                            </div>
                        </div>

                        {{-- Statistiques détaillées --}}
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Total cas de test</span>
                                <span class="font-medium text-gray-800">{{ $results['total_test_cases'] ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Exécutés</span>
                                <span class="font-medium text-blue-600">{{ $results['executed'] ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Restants</span>
                                <span class="font-medium text-orange-600">{{ $results['not_executed'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Résultats des tests --}}
            @if($results['executed'] > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chart-bar text-white text-sm"></i>
                            </div>
                            Résultats des Tests
                        </h3>
                    </div>
                    <div class="p-6">
                        {{-- Statistiques des résultats --}}
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                            <div class="text-center p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="text-2xl font-bold text-green-600">{{ $results['passed'] ?? 0 }}</div>
                                <div class="text-sm text-green-700 font-medium">Réussis</div>
                            </div>
                            <div class="text-center p-4 bg-red-50 border border-red-200 rounded-lg">
                                <div class="text-2xl font-bold text-red-600">{{ $results['failed'] ?? 0 }}</div>
                                <div class="text-sm text-red-700 font-medium">Échoués</div>
                            </div>
                            <div class="text-center p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <div class="text-2xl font-bold text-yellow-600">{{ $results['blocked'] ?? 0 }}</div>
                                <div class="text-sm text-yellow-700 font-medium">Bloqués</div>
                            </div>
                            <div class="text-center p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="text-2xl font-bold text-blue-600">{{ $results['skipped'] ?? 0 }}</div>
                                <div class="text-sm text-blue-700 font-medium">Ignorés</div>
                            </div>
                            <div class="text-center p-4 bg-indigo-50 border border-indigo-200 rounded-lg">
                                <div class="text-2xl font-bold text-indigo-600">{{ $results['success_rate'] ?? 0 }}%</div>
                                <div class="text-sm text-indigo-700 font-medium">Taux succès</div>
                            </div>
                        </div>

                        {{-- Graphique des résultats (barre de progression) --}}
                        @if($results['executed'] > 0)
                            <div class="mb-4">
                                <div class="text-sm font-medium text-gray-700 mb-2">Répartition des résultats</div>
                                <div class="flex w-full h-4 bg-gray-200 rounded-lg overflow-hidden">
                                    @if($results['passed'] > 0)
                                        <div class="bg-green-500" style="width: {{ ($results['passed'] / $results['executed']) * 100 }}%" title="Réussis: {{ $results['passed'] }}"></div>
                                    @endif
                                    @if($results['failed'] > 0)
                                        <div class="bg-red-500" style="width: {{ ($results['failed'] / $results['executed']) * 100 }}%" title="Échoués: {{ $results['failed'] }}"></div>
                                    @endif
                                    @if($results['blocked'] > 0)
                                        <div class="bg-yellow-500" style="width: {{ ($results['blocked'] / $results['executed']) * 100 }}%" title="Bloqués: {{ $results['blocked'] }}"></div>
                                    @endif
                                    @if($results['skipped'] > 0)
                                        <div class="bg-blue-500" style="width: {{ ($results['skipped'] / $results['executed']) * 100 }}%" title="Ignorés: {{ $results['skipped'] }}"></div>
                                    @endif
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span>0%</span>
                                    <span>{{ round(($results['passed'] / $results['executed']) * 100, 1) }}% réussis</span>
                                    <span>100%</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Liste des cas de test --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-tasks text-white text-sm"></i>
                            </div>
                            Cas de Test
                            <span class="ml-2 bg-purple-100 text-purple-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $campaign->testCases->count() }}</span>
                        </h3>
                        @if($campaign->testCases->count() > 0)
                            <a href="{{ route('testeur.test-cases.index', ['campaign' => $campaign->id]) }}"
                                class="text-purple-600 hover:text-purple-700 font-medium text-sm flex items-center">
                                Voir tous <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="p-6">
                    @if($campaign->testCases->count() > 0)
                        {{-- Groupement par scénario --}}
                        @php
                            $testCasesByScenario = $campaign->testCases->groupBy('scenario.title');
                        @endphp
                        
                        <div class="space-y-6">
                            @foreach($testCasesByScenario as $scenarioTitle => $testCases)
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <h4 class="font-medium text-gray-800 flex items-center">
                                                <div class="w-6 h-6 bg-gray-600 rounded flex items-center justify-center mr-2">
                                                    <i class="fas fa-layer-group text-white text-xs"></i>
                                                </div>
                                                {{ $scenarioTitle }}
                                                <span class="ml-2 bg-gray-200 text-gray-700 px-2 py-0.5 rounded text-xs">{{ $testCases->count() }} cas</span>
                                            </h4>
                                            @php
                                                $scenarioExecuted = 0;
                                                $scenarioTotal = $testCases->count();
                                                foreach($testCases as $tc) {
                                                    if($tc->executions->where('campaign_id', $campaign->id)->count() > 0) {
                                                        $scenarioExecuted++;
                                                    }
                                                }
                                                $scenarioProgress = $scenarioTotal > 0 ? round(($scenarioExecuted / $scenarioTotal) * 100) : 0;
                                            @endphp
                                            <div class="text-sm text-gray-600">
                                                {{ $scenarioProgress }}% terminé ({{ $scenarioExecuted }}/{{ $scenarioTotal }})
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                                <div class="bg-indigo-600 h-1.5 rounded-full transition-all duration-300" style="width: {{ $scenarioProgress }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="divide-y divide-gray-200">
                                        @foreach($testCases->take(5) as $testCase)
                                            @php
                                                $latestExecution = $testCase->executions->where('campaign_id', $campaign->id)->first();
                                            @endphp
                                            <div class="p-4 hover:bg-gray-50 transition-colors">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center gap-3 flex-1 min-w-0">
                                                        @if($latestExecution)
                                                            @switch($latestExecution->status)
                                                                @case('passed')
                                                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                                        <i class="fas fa-check text-green-600 text-sm"></i>
                                                                    </div>
                                                                    @break
                                                                @case('failed')
                                                                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                                        <i class="fas fa-times text-red-600 text-sm"></i>
                                                                    </div>
                                                                    @break
                                                                @case('blocked')
                                                                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                                        <i class="fas fa-ban text-yellow-600 text-sm"></i>
                                                                    </div>
                                                                    @break
                                                                @case('skipped')
                                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                                        <i class="fas fa-forward text-blue-600 text-sm"></i>
                                                                    </div>
                                                                    @break
                                                            @endswitch
                                                        @else
                                                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                                <i class="fas fa-clock text-gray-400 text-sm"></i>
                                                            </div>
                                                        @endif
                                                        
                                                        <div class="min-w-0 flex-1">
                                                            <div class="font-medium text-gray-800 truncate">{{ $testCase->title }}</div>
                                                            @if($testCase->description)
                                                                <div class="text-sm text-gray-500 truncate">{{ Str::limit($testCase->description, 100) }}</div>
                                                            @endif
                                                            @if($latestExecution && $latestExecution->executed_at)
                                                                <div class="text-xs text-gray-400 mt-1">
                                                                    Exécuté le {{ $latestExecution->executed_at->format('d/m/Y à H:i') }}
                                                                    @if($latestExecution->executor)
                                                                        par {{ $latestExecution->executor->name }}
                                                                    @endif
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="flex items-center gap-2">
                                                        @if($latestExecution)
                                                            @switch($latestExecution->status)
                                                                @case('passed')
                                                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Réussi</span>
                                                                    @break
                                                                @case('failed')
                                                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Échoué</span>
                                                                    @break
                                                                @case('blocked')
                                                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Bloqué</span>
                                                                    @break
                                                                @case('skipped')
                                                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Ignoré</span>
                                                                    @break
                                                            @endswitch
                                                        @else
                                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">Non exécuté</span>
                                                        @endif
                                                        
                                                        @if($campaign->status === 'in_progress')
                                                            <a href="{{ route('testeur.executions.create', ['campaign' => $campaign->id, 'test_case' => $testCase->id]) }}"
                                                                class="text-indigo-600 hover:text-indigo-700 font-medium text-xs flex items-center">
                                                                <i class="fas fa-play mr-1"></i>Exécuter
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        
                                        @if($testCases->count() > 5)
                                            <div class="p-4 text-center bg-gray-50">
                                                <a href="{{ route('testeur.test-cases.index', ['campaign' => $campaign->id, 'scenario' => $testCases->first()->scenario->id]) }}"
                                                    class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                                                    Voir {{ $testCases->count() - 5 }} cas de test supplémentaires pour ce scénario
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-tasks text-2xl text-gray-400"></i>
                            </div>
                            <h4 class="text-lg font-medium text-gray-800 mb-2">Aucun cas de test</h4>
                            <p class="text-gray-500">Cette campagne ne contient pas encore de cas de test.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Bugs signalés --}}
            @if($campaign->bugs && $campaign->bugs->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-bug text-white text-sm"></i>
                                </div>
                                Bugs Signalés
                                <span class="ml-2 bg-red-100 text-red-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $campaign->bugs->count() }}</span>
                            </h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($campaign->bugs->take(5) as $bug)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start gap-3 flex-1">
                                            @switch($bug->severity)
                                                @case('critical')
                                                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                                                    </div>
                                                    @break
                                                @case('high')
                                                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-exclamation text-orange-600 text-sm"></i>
                                                    </div>
                                                    @break
                                                @case('medium')
                                                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-minus text-yellow-600 text-sm"></i>
                                                    </div>
                                                    @break
                                                @case('low')
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-info text-blue-600 text-sm"></i>
                                                    </div>
                                                    @break
                                            @endswitch
                                            
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-medium text-gray-800 mb-1">{{ $bug->title }}</h4>
                                                @if($bug->description)
                                                    <p class="text-sm text-gray-600 mb-2">{{ Str::limit($bug->description, 120) }}</p>
                                                @endif
                                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                                    @if($bug->scenario)
                                                        <span class="flex items-center">
                                                            <i class="fas fa-layer-group mr-1"></i>
                                                            {{ $bug->scenario->title }}
                                                        </span>
                                                    @endif
                                                    @if($bug->reporter)
                                                        <span class="flex items-center">
                                                            <i class="fas fa-user mr-1"></i>
                                                            {{ $bug->reporter->name }}
                                                        </span>
                                                    @endif
                                                    <span class="flex items-center">
                                                        <i class="fas fa-clock mr-1"></i>
                                                        {{ $bug->created_at->format('d/m/Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2">
                                            @switch($bug->severity)
                                                @case('critical')
                                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Critique</span>
                                                    @break
                                                @case('high')
                                                    <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">Élevé</span>
                                                    @break
                                                @case('medium')
                                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Moyen</span>
                                                    @break
                                                @case('low')
                                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Faible</span>
                                                    @break
                                            @endswitch
                                            
                                            @switch($bug->status)
                                                @case('open')
                                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Ouvert</span>
                                                    @break
                                                @case('in_progress')
                                                    <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">En cours</span>
                                                    @break
                                                @case('resolved')
                                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Résolu</span>
                                                    @break
                                                @case('closed')
                                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium">Fermé</span>
                                                    @break
                                            @endswitch
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if($campaign->bugs->count() > 5)
                                <div class="text-center pt-4">
                                    <a href="{{ route('testeur.bugs.index', ['campaign' => $campaign->id]) }}"
                                        class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                                        Voir {{ $campaign->bugs->count() - 5 }} bugs supplémentaires
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Dernières exécutions --}}
            @if($campaign->executions && $campaign->executions->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-history text-white text-sm"></i>
                                </div>
                                Dernières Exécutions
                                <span class="ml-2 bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $campaign->executions->count() }}</span>
                            </h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($campaign->executions->take(5) as $execution)
                                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3 flex-1 min-w-0">
                                            @switch($execution->status)
                                                @case('passed')
                                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-check text-green-600 text-sm"></i>
                                                    </div>
                                                    @break
                                                @case('failed')
                                                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-times text-red-600 text-sm"></i>
                                                    </div>
                                                    @break
                                                @case('blocked')
                                                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-ban text-yellow-600 text-sm"></i>
                                                    </div>
                                                    @break
                                                @case('skipped')
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-forward text-blue-600 text-sm"></i>
                                                    </div>
                                                    @break
                                            @endswitch
                                            
                                            <div class="flex-1 min-w-0">
                                                <div class="font-medium text-gray-800 truncate">{{ $execution->testCase->title }}</div>
                                                @if($execution->testCase->scenario)
                                                    <div class="text-sm text-gray-500">{{ $execution->testCase->scenario->title }}</div>
                                                @endif
                                                <div class="text-xs text-gray-400 mt-1 flex items-center gap-4">
                                                    <span class="flex items-center">
                                                        <i class="fas fa-clock mr-1"></i>
                                                        {{ $execution->executed_at->format('d/m/Y à H:i') }}
                                                    </span>
                                                    @if($execution->executor)
                                                        <span class="flex items-center">
                                                            <i class="fas fa-user mr-1"></i>
                                                            {{ $execution->executor->name }}
                                                        </span>
                                                    @endif
                                                    @if($execution->execution_time)
                                                        <span class="flex items-center">
                                                            <i class="fas fa-stopwatch mr-1"></i>
                                                            {{ $execution->execution_time }}min
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-2">
                                            @switch($execution->status)
                                                @case('passed')
                                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Réussi</span>
                                                    @break
                                                @case('failed')
                                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Échoué</span>
                                                    @break
                                                @case('blocked')
                                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Bloqué</span>
                                                    @break
                                                @case('skipped')
                                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">Ignoré</span>
                                                    @break
                                            @endswitch
                                            
                                            <a href="{{ route('testeur.executions.show', $execution->id) }}"
                                                class="text-indigo-600 hover:text-indigo-700 font-medium text-xs flex items-center">
                                                <i class="fas fa-eye mr-1"></i>Voir
                                            </a>
                                        </div>
                                    </div>
                                    
                                    @if($execution->notes)
                                        <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                            <div class="text-sm text-gray-700">
                                                <span class="font-medium">Notes:</span>
                                                {{ Str::limit($execution->notes, 200) }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                            
                            @if($campaign->executions->count() > 5)
                                <div class="text-center pt-4">
                                    <a href="{{ route('testeur.executions.index', ['campaign' => $campaign->id]) }}"
                                        class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                                        Voir {{ $campaign->executions->count() - 5 }} exécutions supplémentaires
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Actions rapides --}}
            @if($campaign->status === 'in_progress')
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-bolt text-white text-sm"></i>
                            </div>
                            Actions Rapides
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            {{-- Cas de test non exécutés --}}
                            @php
                                $unexecutedTestCases = $campaign->testCases->filter(function($testCase) use ($campaign) {
                                    return $testCase->executions->where('campaign_id', $campaign->id)->count() === 0;
                                })->take(3);
                            @endphp
                            
                            @foreach($unexecutedTestCases as $testCase)
                                <div class="p-4 border border-orange-200 rounded-lg bg-orange-50 hover:bg-orange-100 transition-colors">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-play text-white text-sm"></i>
                                        </div>
                                        <div class="font-medium text-orange-800 text-sm flex-1 min-w-0">
                                            <div class="truncate">{{ Str::limit($testCase->title, 25) }}</div>
                                        </div>
                                    </div>
                                    <div class="text-xs text-orange-700 mb-3">
                                        {{ $testCase->scenario ? $testCase->scenario->title : 'Aucun scénario' }}
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.test-cases.show', $testCase->id) }}"
                                            class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center flex-1 justify-center">
                                            <i class="fas fa-eye mr-1"></i>Voir
                                        </a>
                                        <a href="{{ route('testeur.executions.create', ['campaign' => $campaign->id, 'test_case' => $testCase->id]) }}"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center flex-1 justify-center">
                                            <i class="fas fa-play mr-1"></i>Exécuter
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if($unexecutedTestCases->count() === 0)
                                <div class="col-span-full text-center py-8">
                                    <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-check-double text-2xl text-green-600"></i>
                                    </div>
                                    <h4 class="text-lg font-medium text-gray-800 mb-2">Tous les tests sont exécutés !</h4>
                                    <p class="text-gray-500 mb-4">Excellent travail ! Vous avez terminé tous les cas de test de cette campagne.</p>
                                    @if($results['executed'] > 0)
                                        <a href="{{ route('testeur.campaigns.export', ['campaign' => $campaign->id, 'format' => 'pdf']) }}"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center">
                                            <i class="fas fa-download mr-2"></i>Télécharger le rapport
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- JavaScript pour les interactions --}}
    <script>
        // Animation de la barre de progression au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Animer les barres de progression
            const progressBars = document.querySelectorAll('[style*="width:"]');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
            
            // Tooltip pour les barres de résultats
            const resultBars = document.querySelectorAll('[title]');
            resultBars.forEach(bar => {
                bar.addEventListener('mouseenter', function(e) {
                    // Code pour afficher un tooltip personnalisé si nécessaire
                });
            });
        });
        
        // Fonction pour actualiser la page (si nécessaire)
        function refreshCampaignData() {
            window.location.reload();
        }
        
        // Auto-refresh toutes les 5 minutes pour les campagnes en cours
        @if($campaign->status === 'in_progress')
            setInterval(refreshCampaignData, 5 * 60 * 1000); // 5 minutes
        @endif
    </script>
</x-app-layout>