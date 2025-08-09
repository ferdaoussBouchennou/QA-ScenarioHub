<x-app-layout>
    <x-slot name="header">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            .progress-ring {
                transition: stroke-dasharray 0.35s;
                transform: rotate(-90deg);
                transform-origin: 50% 50%;
            }
        </style>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6 ">
        <div class="flex gap-2 justify-end mb-6">
            <a href="{{ route('test-campaigns.index') }}"
                class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
        </div>

        {{-- En-tête de la campagne --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $campaign->name }}</h1>
                        <span
                            class="px-3 py-1 rounded-full text-sm font-semibold 
                            @if ($campaign->status === 'planned') bg-blue-100 text-blue-800
                            @elseif($campaign->status === 'in_progress') bg-yellow-100 text-yellow-800
                            @elseif($campaign->status === 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $campaign->getStatusName() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-project-diagram text-gray-400"></i>
                            <span><strong>Projet :</strong> {{ $campaign->project->name }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user text-gray-400"></i>
                            <span><strong>Créé par :</strong> {{ $campaign->creator->name }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-calendar text-gray-400"></i>
                            <span><strong>Créé le :</strong> {{ $campaign->created_at->format('d/m/Y') }}</span>
                        </div>
                        @if ($campaign->start_date)
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-play text-gray-400"></i>
                                <span><strong>Date début :</strong> {{ $campaign->start_date->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        @if ($campaign->end_date)
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-stop text-gray-400"></i>
                                <span><strong>Date fin :</strong> {{ $campaign->end_date->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        @if ($campaign->duration)
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span><strong>Durée :</strong> {{ $campaign->duration }} jours</span>
                            </div>
                        @endif
                    </div>

                    @if ($campaign->description)
                        <div class="mt-4">
                            <p class="text-gray-700">{{ $campaign->description }}</p>
                        </div>
                    @endif
                </div>

                {{-- Actions --}}
                @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                    <div class="flex space-x-2">
                        @if ($campaign->canBeStarted())
                            <form
                                action="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.start' : 'manager.campaigns.start', $campaign) }}"
                                method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                    <i class="fas fa-play mr-2"></i>Démarrer
                                </button>
                            </form>
                        @endif

                        @if ($campaign->canBeCompleted())
                            <form
                                action="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.close' : 'manager.campaigns.close', $campaign) }}"
                                method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                    <i class="fas fa-check mr-2"></i>Clôturer
                                </button>
                            </form>
                        @endif

                        @if ($campaign->canBeEdited())
                            <a href="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.edit' : 'manager.campaigns.edit', $campaign) }}"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                <i class="fas fa-edit mr-2"></i>Modifier
                            </a>
                        @endif

                        <a href="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.export' : 'manager.campaigns.export', $campaign) }}?format=pdf"
                            class="bg-gradient-to-r from-blue-800 to-purple-800 hover:from-blue-700 hover:to-purple-700 text-white font-medium px-4 py-2 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center text-sm">
                            <i class="fas fa-file-pdf mr-2"></i>Exporter PDF
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Statistiques globales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-tasks text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total cas de test</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $results['total_test_cases'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Taux de réussite</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $results['success_rate'] }}%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-percentage text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Taux d'achèvement</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $results['completion_rate'] }}%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-bug text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Bugs signalés</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $campaign->bugs->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Graphiques de progression --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Graphique en secteurs des résultats --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Répartition des résultats</h3>
                <div class="flex justify-center">
                    <canvas id="resultsChart" width="300" height="300"></canvas>
                </div>
            </div>

            {{-- Graphique de progression temporelle --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Progression dans le temps</h3>
                <div class="flex justify-center">
                    <canvas id="progressChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>

        {{-- Onglets de détails --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" x-data="{ activeTab: 'scenarios' }">
                    <button @click="activeTab = 'scenarios'"
                        :class="activeTab === 'scenarios' ? 'border-blue-500 text-blue-600' :
                            'border-transparent text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                        <i class="fas fa-list-alt mr-2"></i>Scénarios ({{ count($scenarioStats) }})
                    </button>

                    @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                        <button @click="activeTab = 'testers'"
                            :class="activeTab === 'testers' ? 'border-blue-500 text-blue-600' :
                                'border-transparent text-gray-500 hover:text-gray-700'"
                            class="py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                            <i class="fas fa-users mr-2"></i>Testeurs ({{ count($testerStats) }})
                        </button>
                    @endif

                    <button @click="activeTab = 'executions'"
                        :class="activeTab === 'executions' ? 'border-blue-500 text-blue-600' :
                            'border-transparent text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                        <i class="fas fa-play-circle mr-2"></i>Exécutions ({{ $campaign->executions->count() }})
                    </button>

                    <button @click="activeTab = 'bugs'"
                        :class="activeTab === 'bugs' ? 'border-blue-500 text-blue-600' :
                            'border-transparent text-gray-500 hover:text-gray-700'"
                        class="py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap">
                        <i class="fas fa-bug mr-2"></i>Bugs ({{ $campaign->bugs->count() }})
                    </button>
                </nav>
            </div>

            <div class="p-6">
                {{-- Onglet Scénarios --}}
                <div x-show="activeTab === 'scenarios'" x-transition>
                    <div class="space-y-4">
                        @foreach ($scenarioStats as $stat)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-center mb-3">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">{{ $stat['scenario']->title }}</h4>
                                        <p class="text-sm text-gray-600">
                                            {{ $stat['scenario']->description ?? 'Aucune description' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-600">
                                            {{ $stat['executed'] }}/{{ $stat['total_test_cases'] }} exécutés
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $stat['total_test_cases'] > 0 ? round(($stat['executed'] / $stat['total_test_cases']) * 100, 1) : 0 }}%
                                            complété
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-5 gap-4 text-center text-sm">
                                    <div class="bg-green-50 rounded p-2">
                                        <div class="font-semibold text-green-600">{{ $stat['passed'] }}</div>
                                        <div class="text-green-600">Réussis</div>
                                    </div>
                                    <div class="bg-red-50 rounded p-2">
                                        <div class="font-semibold text-red-600">{{ $stat['failed'] }}</div>
                                        <div class="text-red-600">Échoués</div>
                                    </div>
                                    <div class="bg-orange-50 rounded p-2">
                                        <div class="font-semibold text-orange-600">{{ $stat['blocked'] }}</div>
                                        <div class="text-orange-600">Bloqués</div>
                                    </div>
                                    <div class="bg-gray-50 rounded p-2">
                                        <div class="font-semibold text-gray-600">{{ $stat['skipped'] }}</div>
                                        <div class="text-gray-600">Ignorés</div>
                                    </div>
                                    <div class="bg-blue-50 rounded p-2">
                                        <div class="font-semibold text-blue-600">{{ $stat['not_executed'] }}</div>
                                        <div class="text-blue-600">Non exécutés</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Onglet Testeurs --}}
                @if (auth()->user()->isAdmin() || auth()->user()->isManager())
                    <div x-show="activeTab === 'testers'" x-transition>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Testeur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total exécuté</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Réussis</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Échoués</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Bloqués</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Ignorés</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($testerStats as $stat)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div
                                                        class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                                        <i class="fas fa-user text-gray-600 text-sm"></i>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $stat['tester']->name }}</div>
                                                        <div class="text-sm text-gray-500">
                                                            {{ $stat['tester']->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $stat['total_executed'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">
                                                {{ $stat['passed'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">
                                                {{ $stat['failed'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-600">
                                                {{ $stat['blocked'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                                {{ $stat['skipped'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Onglet Exécutions --}}
                <div x-show="activeTab === 'executions'" x-transition>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Cas de test</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Scénario</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Statut</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Exécuté par</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date d'exécution</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($campaign->executions->take(50) as $execution)
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $execution->testCase->title }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $execution->testCase->scenario->title }}</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if ($execution->status === 'passed') bg-green-100 text-green-800
                                            @elseif($execution->status === 'failed') bg-red-100 text-red-800
                                            @elseif($execution->status === 'blocked') bg-orange-100 text-orange-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($execution->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $execution->executor->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $execution->executed_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if ($campaign->executions->count() > 50)
                            <div class="px-6 py-3 bg-gray-50 text-sm text-gray-500">
                                Affichage des 50 dernières exécutions sur {{ $campaign->executions->count() }} au
                                total.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Onglet Bugs --}}
                <div x-show="activeTab === 'bugs'" x-transition>
                    @if ($campaign->bugs->count() > 0)
                        <div class="space-y-4">
                            @foreach ($campaign->bugs as $bug)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900">{{ $bug->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ $bug->description }}</p>
                                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                                <span><i
                                                        class="fas fa-user mr-1"></i>{{ $bug->reporter->name }}</span>
                                                <span><i
                                                        class="fas fa-calendar mr-1"></i>{{ $bug->created_at->format('d/m/Y H:i') }}</span>
                                                @if ($bug->scenario)
                                                    <span><i
                                                            class="fas fa-list-alt mr-1"></i>{{ $bug->scenario->title }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex flex-col space-y-2">
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if ($bug->severity === 'critical') bg-red-100 text-red-800
                                        @elseif($bug->severity === 'high') bg-orange-100 text-orange-800
                                        @elseif($bug->severity === 'medium') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($bug->severity) }}
                                            </span>
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if ($bug->status === 'open') bg-red-100 text-red-800
                                        @elseif($bug->status === 'resolved') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($bug->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-bug text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">Aucun bug signalé pour cette campagne</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Graphique en secteurs des résultats
            const resultsCtx = document.getElementById('resultsChart').getContext('2d');
            new Chart(resultsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Réussis', 'Échoués', 'Bloqués', 'Ignorés', 'Non exécutés'],
                    datasets: [{
                        data: [
                            {{ $results['passed'] }},
                            {{ $results['failed'] }},
                            {{ $results['blocked'] }},
                            {{ $results['skipped'] }},
                            {{ $results['not_executed'] }}
                        ],
                        backgroundColor: [
                            '#10B981',
                            '#EF4444',
                            '#F59E0B',
                            '#6B7280',
                            '#3B82F6'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });

            // Graphique de progression temporelle
            @if (!empty($progressionData))
                const progressCtx = document.getElementById('progressChart').getContext('2d');
                new Chart(progressCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_column($progressionData, 'date')) !!},
                        datasets: [{
                                label: 'Réussis',
                                data: {!! json_encode(array_column($progressionData, 'passed')) !!},
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                tension: 0.4
                            },
                            {
                                label: 'Échoués',
                                data: {!! json_encode(array_column($progressionData, 'failed')) !!},
                                borderColor: '#EF4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            @endif
        </script>
    @endpush
</x-app-layout>
