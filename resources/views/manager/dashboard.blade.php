<x-app-layout>
    <div class="bg-slate-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8 ">
                    <div class="flex justify-between items-center">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold">Tableau de bord Manager</h1>
                            <p class="text-blue-100">Vue d'ensemble de vos projets et équipes</p>
                        </div>
                        
                    </div>
                </div>
            </div>

            {{-- Statistiques principales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="fas fa-project-diagram text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Projets</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $generalStats['total_projects'] }}</p>
                            <p class="text-xs text-green-600">{{ $generalStats['active_projects'] }} actifs</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Testeurs</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $generalStats['total_testers'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <i class="fas fa-play text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Cas de test</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $generalStats['total_test_cases'] }}</p>
                            <p class="text-xs text-blue-600">{{ $generalStats['executed_test_cases'] }} exécutés</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-full">
                            <i class="fas fa-bug text-red-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Bugs</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $generalStats['total_bugs'] }}</p>
                            @if($generalStats['critical_bugs'] > 0)
                                <p class="text-xs text-red-600">{{ $generalStats['critical_bugs'] }} critiques</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Alertes importantes --}}
            @if(count($alerts) > 0)
            <div class="bg-white rounded-lg shadow-md mb-6">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                        Alertes importantes
                    </h2>
                    <div class="space-y-3">
                        @foreach($alerts as $alert)
                        <div class="flex items-center justify-between p-3 rounded-lg 
                            @if($alert['type'] === 'critical') bg-red-50 border border-red-200
                            @elseif($alert['type'] === 'warning') bg-yellow-50 border border-yellow-200
                            @else bg-blue-50 border border-blue-200 @endif">
                            <div class="flex items-center">
                                <i class="fas fa-circle 
                                    @if($alert['type'] === 'critical') text-red-500
                                    @elseif($alert['type'] === 'warning') text-yellow-500
                                    @else text-blue-500 @endif mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $alert['title'] }}</p>
                                    <p class="text-sm text-gray-600">{{ $alert['message'] }}</p>
                                </div>
                            </div>
                            <a href="{{ route($alert['route'], $alert['params']) }}" 
                               class="bg-white hover:bg-gray-50 px-3 py-1 rounded-md text-sm font-medium border">
                                Voir
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                {{-- Projets récents --}}
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-project-diagram text-blue-600 mr-2"></i>
                            Mes projets
                        </h2>
                        <div class="space-y-4">
                            @forelse(array_slice($projectsStats, 0, 5) as $projectStat)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-900">{{ $projectStat['project']['name'] }}</h3>
                                        <div class="flex items-center text-sm text-gray-600 mt-1">
                                            <span>{{ $projectStat['test_cases_count'] }} cas de test</span>
                                            <span class="mx-2">•</span>
                                            <span>{{ $projectStat['testers_count'] }} testeurs</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium 
                                            @if($projectStat['completion_rate'] >= 80) text-green-600
                                            @elseif($projectStat['completion_rate'] >= 50) text-yellow-600
                                            @else text-red-600 @endif">
                                            {{ $projectStat['completion_rate'] }}%
                                        </div>
                                        <div class="text-xs text-gray-500">progression</div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Aucun projet trouvé</p>
                            @endforelse
                        </div>
                        @if(count($projectsStats) > 5)
                        <div class="pt-4 border-t">
                            <a href="{{ route('manager.projects.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Voir tous les projets →
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Campagnes actives --}}
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-play-circle text-green-600 mr-2"></i>
                            Campagnes actives
                        </h2>
                        <div class="space-y-4">
                            @forelse(array_slice($activeCampaigns, 0, 5) as $campaign)
                            <div class="border rounded-lg p-3">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="font-medium text-gray-900">{{ $campaign['campaign']['name'] }}</h3>
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">
                                        {{ $campaign['completion_rate'] }}%
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">{{ $campaign['campaign']['project']['name'] }}</p>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full transition-all duration-300" 
                                         style="width: {{ $campaign['completion_rate'] }}%"></div>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span>{{ $campaign['executed_count'] }}/{{ $campaign['total_test_cases'] }} tests</span>
                                    <span>{{ $campaign['success_rate'] }}% réussite</span>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Aucune campagne active</p>
                            @endforelse
                        </div>
                        @if(count($activeCampaigns) > 5)
                        <div class="pt-4 border-t">
                            <a href="{{ route('manager.campaigns.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Voir toutes les campagnes →
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Activité des testeurs --}}
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-users text-purple-600 mr-2"></i>
                            Activité des testeurs (30 derniers jours)
                        </h2>
                        <div class="space-y-3">
                            @forelse(array_slice($testersActivity, 0, 5) as $tester)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                        <span class="text-white text-sm font-medium">
                                            {{ strtoupper(substr($tester['tester']['name'], 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium text-gray-900">{{ $tester['tester']['name'] }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ $tester['executions_count'] }} exécutions • {{ $tester['bugs_reported'] }} bugs reportés
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium 
                                        @if($tester['success_rate'] >= 80) text-green-600
                                        @elseif($tester['success_rate'] >= 60) text-yellow-600
                                        @else text-red-600 @endif">
                                        {{ $tester['success_rate'] }}%
                                    </div>
                                    <div class="text-xs text-gray-500">réussite</div>
                                </div>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Aucune activité récente</p>
                            @endforelse
                        </div>
                        @if(count($testersActivity) > 5)
                        <div class="pt-4 border-t">
                            <a href="{{ route('manager.testers.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Voir tous les testeurs →
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Bugs récents --}}
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-bug text-red-600 mr-2"></i>
                            Bugs récents
                        </h2>
                        <div class="space-y-3">
                            @forelse($bugsStats['recent_bugs']->take(5) as $bug)
                            <div class="flex items-start justify-between p-3 border rounded-lg">
                                <div class="flex-1">
                                    <div class="flex items-center mb-1">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            @if($bug->severity === 'critical') bg-red-100 text-red-800
                                            @elseif($bug->severity === 'high') bg-orange-100 text-orange-800
                                            @elseif($bug->severity === 'medium') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($bug->severity) }}
                                        </span>
                                        <span class="ml-2 text-xs text-gray-500">
                                            {{ $bug->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="font-medium text-gray-900 text-sm">{{ $bug->title }}</p>
                                    <p class="text-xs text-gray-600">
                                        {{ $bug->testCase->scenario->project->name }} - {{ $bug->reporter->name }}
                                    </p>
                                </div>
                                <a href="{{ route('manager.bugs.show', $bug) }}" 
                                   class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    Voir
                                </a>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Aucun bug récent</p>
                            @endforelse
                        </div>
                        @if($bugsStats['recent_bugs']->count() > 5)
                        <div class="pt-4 border-t">
                            <a href="{{ route('manager.bugs.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Voir tous les bugs →
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    

    <script>
        function exportReport() {
            document.getElementById('exportModal').classList.remove('hidden');
        }

        function closeExportModal() {
            document.getElementById('exportModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('exportModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeExportModal();
            }
        });

        // Fermer avec Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeExportModal();
            }
        });
    </script>
</x-app-layout>