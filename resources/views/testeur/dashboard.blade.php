<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-tachometer-alt text-xl"></i>
                                </div>
                                Tableau de Bord Testeur
                            </h1>
                            <p class="text-indigo-100">
                                Bienvenue sur votre espace de travail de test. Suivez vos performances et vos tâches.
                            </p>
                        </div>

                        <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div>
                                    <div class="font-medium">{{ auth()->user()->name }}</div>
                                    <div class="text-indigo-100 text-sm">Testeur Junior</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistiques principales --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Exécutions du mois -->
                <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium mb-1">Exécutions ce mois</p>
                            <p class="text-2xl font-bold text-indigo-800">{{ $stats['monthly_executions'] }}</p>
                            <p class="text-sm text-green-600 mt-1">
                                <i class="fas fa-percentage"></i> {{ $stats['monthly_success_rate'] }}% de réussite
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play-circle text-indigo-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Bugs signalés -->
                <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium mb-1">Bugs signalés</p>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['monthly_bugs'] }}</p>
                            <p class="text-sm text-orange-600 mt-1">
                                <i class="fas fa-exclamation-triangle"></i> {{ $stats['monthly_critical_bugs'] }}
                                critiques
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-bug text-red-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Projets actifs -->
                <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium mb-1">Projets actifs</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['active_projects'] }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-folder"></i> Assignés à vous
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-folder-open text-blue-600 text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Campagnes en cours -->
                <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium mb-1">Campagnes actives</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $stats['active_campaigns'] }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-rocket"></i> En cours
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-rocket text-purple-600 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions rapides --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-bolt text-white text-sm"></i>
                        </div>
                        Actions Rapides
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('testeur.campaigns.index') }}"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-lg transition-colors flex items-center">
                            <i class="fas fa-rocket text-xl mr-3"></i>
                            <div>
                                <div class="font-medium">Campagnes</div>
                                <div class="text-sm text-indigo-100">Voir les campagnes</div>
                            </div>
                        </a>

                        <a href="{{ route('testeur.executions.index') }}"
                            class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg transition-colors flex items-center">
                            <i class="fas fa-play-circle text-xl mr-3"></i>
                            <div>
                                <div class="font-medium">Exécuter Tests</div>
                                <div class="text-sm text-green-100">Lancer des tests</div>
                            </div>
                        </a>




                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Tâches en attente --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tasks text-white text-sm"></i>
                                </div>
                                Tâches en Attente
                            </div>
                            <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">
                                {{ $pendingTasks['total_pending'] }}
                            </span>
                        </h3>
                    </div>
                    <div class="p-6">
                        @if ($pendingTasks['total_pending'] > 0)
                            <div class="space-y-4">
                                @foreach ($pendingTasks['pending_test_cases']->take(5) as $testCase)
                                    <div class="flex items-center p-3 bg-orange-50 border border-orange-200 rounded-lg">
                                        <div
                                            class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-vial text-white text-sm"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-gray-800 text-sm">
                                                {{ Str::limit($testCase->test_case_title, 40) }}</p>
                                            <p class="text-xs text-gray-600">{{ $testCase->project_name }} -
                                                {{ $testCase->campaign_name }}</p>
                                            @if ($testCase->end_date)
                                                <p class="text-xs text-orange-600">
                                                    <i class="fas fa-clock"></i> Échéance:
                                                    {{ \Carbon\Carbon::parse($testCase->end_date)->format('d/m/Y') }}
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ route('testeur.executions.create', ['test_case' => $testCase->test_case_id, 'campaign' => $testCase->campaign_id]) }}"
                                            class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-xs">
                                            Exécuter
                                        </a>
                                    </div>
                                @endforeach

                                @if ($pendingTasks['pending_test_cases']->count() > 5)
                                    <div class="text-center pt-2">
                                        <a href="{{ route('testeur.tasks.index') }}"
                                            class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                                            Voir toutes les tâches
                                            ({{ $pendingTasks['pending_test_cases']->count() - 5 }} de plus)
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div
                                    class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                                </div>
                                <p class="text-gray-600 text-sm">Aucune tâche en attente</p>
                                <p class="text-gray-500 text-xs">Excellent travail!</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Activité récente --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-history text-white text-sm"></i>
                            </div>
                            Activité Récente
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse($recentExecutions->take(5) as $execution)
                                <div class="flex items-center p-3 border border-gray-200 rounded-lg">
                                    <div
                                        class="w-8 h-8 rounded-lg flex items-center justify-center mr-3
                                        {{ $execution->status === 'passed'
                                            ? 'bg-green-600'
                                            : ($execution->status === 'failed'
                                                ? 'bg-red-600'
                                                : 'bg-gray-600') }}">
                                        <i
                                            class="text-white text-sm {{ $execution->status === 'passed'
                                                ? 'fas fa-check'
                                                : ($execution->status === 'failed'
                                                    ? 'fas fa-times'
                                                    : 'fas fa-minus') }}"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-800 text-sm">
                                            {{ Str::limit($execution->testCase->title ?? 'Test sans titre', 40) }}
                                        </p>
                                        <p class="text-xs text-gray-600">
                                            {{ $execution->testCase->scenario->project->name ?? 'Projet inconnu' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $execution->executed_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <span
                                        class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $execution->status === 'passed'
                                            ? 'bg-green-100 text-green-800'
                                            : ($execution->status === 'failed'
                                                ? 'bg-red-100 text-red-800'
                                                : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($execution->status) }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <div
                                        class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-history text-gray-400 text-2xl"></i>
                                    </div>
                                    <p class="text-gray-600 text-sm">Aucune activité récente</p>
                                </div>
                            @endforelse
                        </div>

                        @if ($recentExecutions->count() > 5)
                            <div class="text-center pt-4 border-t border-gray-200 mt-4">
                                <a href="{{ route('testeur.executions.index') }}"
                                    class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    Voir toute l'activité
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Projets assignés --}}
            @if ($projects->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-folder-open text-white text-sm"></i>
                            </div>
                            Mes Projets
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($projects as $project)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <div class="flex items-start justify-between mb-3">
                                        <h4 class="font-medium text-gray-800">{{ $project->name }}</h4>
                                        <span
                                            class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Actif</span>
                                    </div>

                                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                                        <div class="flex items-center">
                                            <i class="fas fa-user-tie w-4 h-4 mr-2"></i>
                                            {{ $project->creator->name ?? 'Non assigné' }}
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-vial w-4 h-4 mr-2"></i>
                                            {{ $project->test_scenarios_count ?? 0 }} scénarios
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-rocket w-4 h-4 mr-2"></i>
                                            {{ $project->campaigns_count ?? 0 }} campagnes
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.projects.show', $project->id) }}"
                                            class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded text-xs text-center">
                                            Voir détails
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- Campagnes actives --}}
            @if ($activeCampaigns->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-rocket text-white text-sm"></i>
                            </div>
                            Campagnes Actives
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($activeCampaigns->take(4) as $campaign)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <div class="flex items-start justify-between mb-3">
                                        <h4 class="font-medium text-gray-800">{{ $campaign->name }}</h4>
                                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    </div>

                                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                                        <div class="flex items-center">
                                            <i class="fas fa-folder w-4 h-4 mr-2"></i>
                                            {{ $campaign->project->name }}
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-tasks w-4 h-4 mr-2"></i>
                                            {{ $campaign->test_cases_count ?? 0 }} cas de test
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-user w-4 h-4 mr-2"></i>
                                            {{ $campaign->my_executions ?? 0 }} mes exécutions
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.campaigns.show', $campaign->id) }}"
                                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded text-xs text-center">
                                            Voir
                                        </a>
                                        @if ($campaign->status === 'in_progress')
                                            <a href="{{ route('testeur.campaigns.show', ['campaign' => $campaign->id]) }}"
                                                class="flex-1 bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-xs text-center">
                                                Tester
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif


        </div>
    </div>
    </div>
</x-app-layout>
