<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête du dashboard --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-2">
                        <i class="fas fa-tachometer-alt mr-2 text-blue-800"></i>
                        Dashboard Administrateur
                    </h1>
                    <p class="text-gray-600">Vue d'ensemble du système de test</p>
                </div>
            
            </div>

            {{-- Alertes système --}}
            @if(!empty($alerts))
                <div class="mb-6 space-y-2">
                    @foreach($alerts as $alert)
                        <div class="bg-white border-l-4 rounded-lg p-4 shadow-md hover:shadow-lg transition-shadow duration-200 
                            @if($alert['type'] === 'danger') border-red-500 
                            @elseif($alert['type'] === 'warning') border-yellow-500 
                            @else border-blue-500 @endif">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-{{ $alert['icon'] }} mr-3 
                                        @if($alert['type'] === 'danger') text-red-500 
                                        @elseif($alert['type'] === 'warning') text-yellow-500 
                                        @else text-blue-500 @endif"></i>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">{{ $alert['title'] }}</h4>
                                        <p class="text-sm text-gray-600">{{ $alert['message'] }}</p>
                                    </div>
                                </div>
                                <a href="{{ $alert['url'] }}" 
                                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-md text-sm transition-colors duration-200">
                                    {{ $alert['action'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Statistiques principales --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total utilisateurs -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-blue-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Utilisateurs</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        <span class="text-green-600">+{{ $userStats['new_users_this_month'] }}</span> ce mois
                    </div>
                </div>

                <!-- Projets actifs -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-purple-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Projets Actifs</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-folder-open text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['active_projects'] }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        sur {{ $stats['total_projects'] }} total
                    </div>
                </div>

                <!-- Campagnes en cours -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-cyan-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Campagnes Actives</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['active_campaigns'] }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        sur {{ $stats['total_campaigns'] }} total
                    </div>
                </div>

                <!-- Bugs ouverts -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-red-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Bugs Ouverts</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-bug text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['open_bugs'] }}</div>
                    <div class="text-xs text-gray-500 mt-1">
                        <span class="text-red-600">{{ $bugStats['critical_bugs'] }}</span> critiques
                    </div>
                </div>
            </div>

            {{-- Graphiques principaux --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Graphique des exécutions -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-chart-line mr-2 text-blue-600"></i>
                            Exécutions des tests (30 derniers jours)
                        </h3>
                    </div>
                    <div class="p-6">
                        <canvas id="executionsChart" height="200"></canvas>
                    </div>
                </div>

                <!-- Graphique des bugs -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-chart-bar mr-2 text-red-600"></i>
                            Bugs par sévérité
                        </h3>
                    </div>
                    <div class="p-6">
                        <canvas id="bugsChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            {{-- Statistiques détaillées --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- Statistiques utilisateurs -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-users mr-2 text-blue-600"></i>
                            Utilisateurs par rôle
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-user-shield mr-2 text-gray-500"></i>
                                    Administrateurs
                                </span>
                                <span class="font-semibold">{{ $userStats['admins'] }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-user-tie mr-2 text-cyan-500"></i>
                                    Managers
                                </span>
                                <span class="font-semibold">{{ $userStats['managers'] }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-user-graduate mr-2 text-indigo-500"></i>
                                    Testeurs
                                </span>
                                <span class="font-semibold">{{ $userStats['testers'] }}</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Utilisateurs actifs</span>
                                <span class="font-semibold text-green-600">{{ $userStats['active_users'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm mt-1">
                                <span class="text-gray-600">Utilisateurs inactifs</span>
                                <span class="font-semibold text-gray-500">{{ $userStats['inactive_users'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques des exécutions -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-check-circle mr-2 text-green-600"></i>
                            Exécutions de tests
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="text-center mb-4">
                            <div class="text-2xl font-bold text-gray-900">{{ $executionStats['success_rate'] }}%</div>
                            <div class="text-xs text-gray-500">Taux de réussite</div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-sm">
                                <span class="flex items-center text-gray-600">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                    Réussies
                                </span>
                                <span class="font-semibold">{{ $executionStats['passed_executions'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="flex items-center text-gray-600">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    Échouées
                                </span>
                                <span class="font-semibold">{{ $executionStats['failed_executions'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="flex items-center text-gray-600">
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                    Bloquées
                                </span>
                                <span class="font-semibold">{{ $executionStats['blocked_executions'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="flex items-center text-gray-600">
                                    <div class="w-3 h-3 bg-gray-400 rounded-full mr-2"></div>
                                    Ignorées
                                </span>
                                <span class="font-semibold">{{ $executionStats['skipped_executions'] }}</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Aujourd'hui</span>
                                <span class="font-semibold">{{ $executionStats['executions_today'] }}</span>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="text-gray-600">Cette semaine</span>
                                <span class="font-semibold">{{ $executionStats['executions_this_week'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques des bugs -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-bug mr-2 text-red-600"></i>
                            Bugs par priorité
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @foreach($bugStats['bugs_by_priority'] ?? [] as $priority => $count)
                                <div class="flex justify-between items-center">
                                    <span class="flex items-center text-sm text-gray-600">
                                        <div class="w-3 h-3 rounded-full mr-2 
                                            @if($priority === 'urgent') bg-red-500
                                            @elseif($priority === 'high') bg-orange-500
                                            @elseif($priority === 'medium') bg-yellow-500
                                            @else bg-green-500 @endif"></div>
                                        {{ ucfirst($priority) }}
                                    </span>
                                    <span class="font-semibold">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Nouveaux ce mois</span>
                                <span class="font-semibold text-red-600">{{ $bugStats['new_bugs_this_month'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm mt-1">
                                <span class="text-gray-600">Résolus ce mois</span>
                                <span class="font-semibold text-green-600">{{ $bugStats['resolved_bugs_this_month'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activité récente et éléments récents --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Activité récente -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-clock mr-2 text-purple-600"></i>
                            Activité récente
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @forelse($recentActivity as $activity)
                                <div class="flex items-start space-x-3">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center
                                        @if($activity['color'] === 'green') bg-green-100 text-green-600
                                        @elseif($activity['color'] === 'blue') bg-blue-100 text-blue-600
                                        @elseif($activity['color'] === 'purple') bg-purple-100 text-purple-600
                                        @elseif($activity['color'] === 'red') bg-red-100 text-red-600
                                        @else bg-gray-100 text-gray-600 @endif">
                                        <i class="fas fa-{{ $activity['icon'] }} text-xs"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-gray-900">{{ $activity['message'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity['date']->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">Aucune activité récente</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Projets récents -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-folder mr-2 text-blue-600"></i>
                            Projets récents
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            @forelse($recentProjects as $project)
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-900 text-sm">{{ $project['name'] }}</h4>
                                        <p class="text-xs text-gray-500">
                                            Par {{ $project['creator'] }} • {{ \Carbon\Carbon::parse($project['created_at'])->diffForHumans() }}
                                        </p>
                                        <div class="flex space-x-4 text-xs text-gray-500 mt-1">
                                            <span>{{ $project['scenarios_count'] }} scénarios</span>
                                            <span>{{ $project['campaigns_count'] }} campagnes</span>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($project['status'] === 'active') bg-green-100 text-green-800
                                        @elseif($project['status'] === 'inactive') bg-gray-100 text-gray-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($project['status']) }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 text-center py-4">Aucun projet récent</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Campagnes actives --}}
            @if(!empty($activeCampaigns))
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-play-circle mr-2 text-green-600"></i>
                            Campagnes en cours
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($activeCampaigns as $campaign)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                    <h4 class="font-medium text-gray-900 mb-2">{{ $campaign['name'] }}</h4>
                                    <p class="text-sm text-gray-600 mb-3">{{ $campaign['project_name'] }}</p>
                                    
                                    <div class="mb-3">
                                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                                            <span>Progression</span>
                                            <span>{{ $campaign['completion_rate'] }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $campaign['completion_rate'] }}%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="text-xs text-gray-500">
                                        <p>{{ $campaign['executed_test_cases'] }}/{{ $campaign['total_test_cases'] }} cas de test</p>
                                        <p class="mt-1">Fin prévue: {{ \Carbon\Carbon::parse($campaign['end_date'])->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Scripts pour les graphiques --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        // Configuration des graphiques
        const executionsData = @json($charts['executions']);
        const bugsData = @json($charts['bugs']);

        // Graphique des exécutions
        const executionsCtx = document.getElementById('executionsChart').getContext('2d');
        new Chart(executionsCtx, {
            type: 'line',
            data: {
                labels: executionsData.labels,
                datasets: [{
                    label: 'Réussies',
                    data: executionsData.data.map(d => d.passed),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.1
                }, {
                    label: 'Échouées',
                    data: executionsData.data.map(d => d.failed),
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique des bugs par sévérité
        const bugsCtx = document.getElementById('bugsChart').getContext('2d');
        const bugsByseverity = @json($bugStats['bugs_by_severity'] ?? []);
        
        new Chart(bugsCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(bugsByseverity).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                datasets: [{
                    data: Object.values(bugsByseverity),
                    backgroundColor: [
                        'rgb(239, 68, 68)', // Critical - Rouge
                        'rgb(249, 115, 22)', // High - Orange  
                        'rgb(234, 179, 8)', // Medium - Jaune
                        'rgb(34, 197, 94)'  // Low - Vert
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Fonction de rafraîchissement des stats
        function refreshStats() {
            fetch('{{ route("admin.dashboard.realtime") }}')
                .then(response => response.json())
                .then(data => {
                    // Mise à jour des compteurs en temps réel
                    console.log('Stats mises à jour:', data);
                })
                .catch(error => console.error('Erreur:', error));
        }

        // Fonction d'export
        function exportStats(format) {
            if (format) {
                window.location.href = `{{ route('admin.dashboard.export') }}?format=${format}`;
            }
        }

        // Actualisation automatique toutes les 5 minutes
        setInterval(refreshStats, 300000);
    </script>
</x-app-layout>