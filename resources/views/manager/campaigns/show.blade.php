<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">

            {{-- Header avec informations de la campagne --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white flex-1">
                            <div class="flex items-center gap-4 mb-4">
                                <a href="{{ route('manager.campaigns.index') }}"
                                    class="text-blue-200 hover:text-white transition-colors">
                                    <i class="fas fa-arrow-left text-xl"></i>
                                </a>
                                <h1 class="text-3xl font-bold flex items-center">
                                    <i class="fas fa-play-circle mr-3"></i>
                                    {{ $campaign->name }}
                                </h1>

                                {{-- Statut --}}
                                @switch($campaign->status)
                                    @case('planned')
                                        <span
                                            class="bg-amber-500 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center">
                                            <i class="fas fa-calendar-alt mr-2"></i>Planifiée
                                        </span>
                                    @break

                                    @case('in_progress')
                                        <span
                                            class="bg-emerald-500 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center">
                                            <i class="fas fa-play mr-2"></i>En cours
                                        </span>
                                    @break

                                    @case('completed')
                                        <span
                                            class="bg-purple-500 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center">
                                            <i class="fas fa-check-circle mr-2"></i>Terminée
                                        </span>
                                    @break
                                @endswitch
                            </div>

                            @if ($campaign->description)
                                <p class="text-blue-100 text-lg mb-4">{{ $campaign->description }}</p>
                            @endif

                            <div class="flex flex-wrap items-center gap-6 text-blue-100">
                                <span class="flex items-center">
                                    <i class="fas fa-folder mr-2"></i>
                                    {{ $campaign->project->name }}
                                </span>

                                @if ($campaign->start_date)
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar-start mr-2"></i>
                                        {{ $campaign->start_date->format('d/m/Y') }}
                                        @if ($campaign->end_date)
                                            → {{ $campaign->end_date->format('d/m/Y') }}
                                        @endif
                                    </span>
                                @endif

                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    Créée {{ $campaign->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-wrap gap-3">
                            @if ($campaign->canBeEdited())
                                <a href="{{ route('manager.campaigns.edit', $campaign) }}"
                                    class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                    <i class="fas fa-edit mr-2"></i>Modifier
                                </a>
                            @endif

                            <a href="{{ route('manager.campaigns.export', $campaign) }}?format=pdf"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                <i class="fas fa-file-pdf mr-2"></i>Exporter
                            </a>

                            {{-- Actions de statut --}}
                            @if ($campaign->status === 'planned')
                                <button onclick="startCampaign({{ $campaign->id }})"
                                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                    <i class="fas fa-play mr-2"></i>Démarrer
                                </button>
                            @elseif($campaign->status === 'in_progress')
                                <button onclick="closeCampaign({{ $campaign->id }})"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                    <i class="fas fa-check mr-2"></i>Clôturer
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord des résultats --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                {{-- Total cas de test --}}
                <div
                    class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Total cas de test</p>
                            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $results['total_test_cases'] }}</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-vial text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                {{-- Taux de complétion --}}
                <div
                    class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Complétion</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $results['completion_rate'] }}%</p>
                            <p class="text-sm text-slate-500">
                                {{ $results['executed'] }}/{{ $results['total_test_cases'] }} exécutés</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                {{-- Taux de succès --}}
                <div
                    class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Taux de succès</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">{{ $results['success_rate'] }}%</p>
                            <p class="text-sm text-slate-500">{{ $results['passed'] }} tests réussis</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-green-500 to-lime-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                {{-- Bugs trouvés --}}
                <div
                    class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Bugs trouvés</p>
                            <p class="text-3xl font-bold text-red-600 mt-2">{{ $campaign->bugs->count() }}</p>
                            <p class="text-sm text-slate-500">
                                {{ $campaign->bugs->where('severity', 'critical')->count() }} critiques</p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-red-500 to-rose-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-bug text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Graphique de progression et répartition --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                {{-- Répartition des résultats --}}
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                    <h3 class="text-xl font-semibold text-slate-800 mb-6 flex items-center">
                        <i class="fas fa-chart-pie mr-3 text-indigo-600"></i>
                        Répartition des résultats
                    </h3>
                    <div class="space-y-4">
                        @if ($results['executed'] > 0)
                            {{-- Réussis --}}
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-slate-700 font-medium">Réussis</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-600">{{ $results['passed'] }}</span>
                                    <div class="w-24 bg-slate-200 rounded-full h-2">
                                        <div class="bg-green-500 h-2 rounded-full"
                                            style="width: {{ $results['executed'] > 0 ? ($results['passed'] / $results['executed']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Échoués --}}
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                                    <span class="text-slate-700 font-medium">Échoués</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-600">{{ $results['failed'] }}</span>
                                    <div class="w-24 bg-slate-200 rounded-full h-2">
                                        <div class="bg-red-500 h-2 rounded-full"
                                            style="width: {{ $results['executed'] > 0 ? ($results['failed'] / $results['executed']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Bloqués --}}
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-orange-500 rounded-full mr-3"></div>
                                    <span class="text-slate-700 font-medium">Bloqués</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-600">{{ $results['blocked'] }}</span>
                                    <div class="w-24 bg-slate-200 rounded-full h-2">
                                        <div class="bg-orange-500 h-2 rounded-full"
                                            style="width: {{ $results['executed'] > 0 ? ($results['blocked'] / $results['executed']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Ignorés --}}
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-gray-500 rounded-full mr-3"></div>
                                    <span class="text-slate-700 font-medium">Ignorés</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-600">{{ $results['skipped'] }}</span>
                                    <div class="w-24 bg-slate-200 rounded-full h-2">
                                        <div class="bg-gray-500 h-2 rounded-full"
                                            style="width: {{ $results['executed'] > 0 ? ($results['skipped'] / $results['executed']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-chart-pie text-slate-300 text-4xl mb-4"></i>
                                <p class="text-slate-500">Aucune exécution disponible</p>
                            </div>
                        @endif

                        {{-- Non exécutés --}}
                        @if ($results['not_executed'] > 0)
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-slate-300 rounded-full mr-3"></div>
                                    <span class="text-slate-700 font-medium">Non exécutés</span>
                                </div>
                                <span class="text-slate-600">{{ $results['not_executed'] }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Progression temporelle améliorée --}}
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                    <h3 class="text-xl font-semibold text-slate-800 mb-6 flex items-center">
                        <i class="fas fa-chart-line mr-3 text-indigo-600"></i>
                        Évolution journalière des tests
                    </h3>

                    @if (count($progressionData) > 0)
                        <div class="space-y-4">
                            {{-- En-tête explicatif --}}
                            <div class="bg-blue-50 p-4 rounded-lg mb-4">
                                <p class="text-blue-800 text-sm font-medium mb-2">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Suivi quotidien de l'activité de test
                                </p>
                                <p class="text-blue-700 text-xs">
                                    Cette section montre le nombre de tests exécutés chaque jour avec leurs résultats.
                                </p>
                            </div>

                            {{-- Timeline des jours --}}
                            <div class="space-y-3">
                                @foreach ($progressionData as $day)
                                    @php
                                        $totalDay = $day['passed'] + $day['failed'] + $day['blocked'] + $day['skipped'];
                                        $hasActivity = $totalDay > 0;
                                    @endphp

                                    <div
                                        class="flex items-center justify-between p-4 {{ $hasActivity ? 'bg-gradient-to-r from-slate-50 to-blue-50' : 'bg-slate-50' }} rounded-lg border {{ $hasActivity ? 'border-blue-200' : 'border-slate-200' }}">
                                        {{-- Date --}}
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-12 h-12 {{ $hasActivity ? 'bg-blue-100' : 'bg-slate-200' }} rounded-full flex items-center justify-center">
                                                <i
                                                    class="fas {{ $hasActivity ? 'fa-calendar-check text-blue-600' : 'fa-calendar text-slate-500' }}"></i>
                                            </div>
                                            <div>
                                                <div class="font-semibold text-slate-800">
                                                    {{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-slate-500">
                                                    {{ \Carbon\Carbon::parse($day['date'])->locale('fr')->isoFormat('dddd') }}
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Résultats du jour --}}
                                        <div class="flex items-center gap-4">
                                            @if ($hasActivity)
                                                {{-- Total exécuté --}}
                                                <div class="text-center">
                                                    <div class="text-lg font-bold text-slate-800">{{ $totalDay }}
                                                    </div>
                                                    <div class="text-xs text-slate-500">
                                                        test{{ $totalDay > 1 ? 's' : '' }}</div>
                                                </div>

                                                {{-- Détail par statut --}}
                                                <div class="flex gap-2">
                                                    @if ($day['passed'] > 0)
                                                        <div
                                                            class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-check mr-1 text-xs"></i>
                                                            {{ $day['passed'] }}
                                                        </div>
                                                    @endif

                                                    @if ($day['failed'] > 0)
                                                        <div
                                                            class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-times mr-1 text-xs"></i>
                                                            {{ $day['failed'] }}
                                                        </div>
                                                    @endif

                                                    @if ($day['blocked'] > 0)
                                                        <div
                                                            class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-pause mr-1 text-xs"></i>
                                                            {{ $day['blocked'] }}
                                                        </div>
                                                    @endif

                                                    @if ($day['skipped'] > 0)
                                                        <div
                                                            class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-forward mr-1 text-xs"></i>
                                                            {{ $day['skipped'] }}
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Taux de réussite du jour --}}
                                                @if ($day['passed'] > 0 || $day['failed'] > 0)
                                                    @php
                                                        $daySuccessRate = round(
                                                            ($day['passed'] / ($day['passed'] + $day['failed'])) * 100,
                                                        );
                                                    @endphp
                                                    <div class="text-center ml-4">
                                                        <div
                                                            class="text-lg font-bold {{ $daySuccessRate >= 75 ? 'text-green-600' : ($daySuccessRate >= 50 ? 'text-orange-600' : 'text-red-600') }}">
                                                            {{ $daySuccessRate }}%
                                                        </div>
                                                        <div class="text-xs text-slate-500">succès</div>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="text-slate-400 italic text-sm">Aucune activité</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Résumé de la semaine/période --}}
                            @php
                                $totalPeriodTests = collect($progressionData)->sum(function ($day) {
                                    return $day['passed'] + $day['failed'] + $day['blocked'] + $day['skipped'];
                                });
                                $totalPeriodPassed = collect($progressionData)->sum('passed');
                                $activeDays = collect($progressionData)
                                    ->filter(function ($day) {
                                        return $day['passed'] + $day['failed'] + $day['blocked'] + $day['skipped'] > 0;
                                    })
                                    ->count();
                            @endphp

                            @if ($totalPeriodTests > 0)
                                <div
                                    class="mt-6 p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg border border-indigo-200">
                                    <h4 class="font-semibold text-indigo-800 mb-2 flex items-center">
                                        <i class="fas fa-chart-bar mr-2"></i>
                                        Résumé de la période
                                    </h4>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                                        <div>
                                            <div class="text-2xl font-bold text-indigo-600">{{ $activeDays }}</div>
                                            <div class="text-xs text-indigo-700">jour{{ $activeDays > 1 ? 's' : '' }}
                                                actif{{ $activeDays > 1 ? 's' : '' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-slate-700">{{ $totalPeriodTests }}
                                            </div>
                                            <div class="text-xs text-slate-600">tests au total</div>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-green-600">{{ $totalPeriodPassed }}
                                            </div>
                                            <div class="text-xs text-green-700">tests réussis</div>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-purple-600">
                                                {{ $totalPeriodTests > 0 ? round(($totalPeriodPassed / $totalPeriodTests) * 100) : 0 }}%
                                            </div>
                                            <div class="text-xs text-purple-700">taux global</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-chart-line text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-500 mb-2">Aucune donnée de progression disponible</p>
                            <p class="text-slate-400 text-sm">Les données apparaîtront une fois que les tests auront
                                commencé</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Statistiques par scénario --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-8">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-sitemap mr-3 text-indigo-600"></i>
                        Statistiques par scénario
                    </h2>
                </div>

                <div class="p-6">
                    @if (count($scenarioStats) > 0)
                        <div class="grid gap-6">
                            @foreach ($scenarioStats as $stat)
                                <div
                                    class="border border-slate-200 rounded-xl p-6 hover:shadow-md transition-all duration-200">
                                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                        <div class="flex-1">
                                            <h4 class="text-lg font-semibold text-slate-800 mb-2">
                                                {{ $stat['scenario']->title }}</h4>
                                            @if ($stat['scenario']->description)
                                                <p class="text-slate-600 text-sm mb-4">
                                                    {{ Str::limit($stat['scenario']->description, 150) }}</p>
                                            @endif

                                            <div class="flex flex-wrap gap-4">
                                                <div class="bg-blue-50 px-3 py-2 rounded-lg">
                                                    <div class="text-sm text-blue-600 font-medium">
                                                        <i class="fas fa-vial mr-1"></i>
                                                        {{ $stat['total_test_cases'] }} cas de test
                                                    </div>
                                                </div>

                                                <div class="bg-emerald-50 px-3 py-2 rounded-lg">
                                                    <div class="text-sm text-emerald-600 font-medium">
                                                        <i class="fas fa-play mr-1"></i>
                                                        {{ $stat['executed'] }} exécutés
                                                    </div>
                                                </div>

                                                @if ($stat['passed'] > 0)
                                                    <div class="bg-green-50 px-3 py-2 rounded-lg">
                                                        <div class="text-sm text-green-600 font-medium">
                                                            <i class="fas fa-check mr-1"></i>
                                                            {{ $stat['passed'] }} réussis
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($stat['failed'] > 0)
                                                    <div class="bg-red-50 px-3 py-2 rounded-lg">
                                                        <div class="text-sm text-red-600 font-medium">
                                                            <i class="fas fa-times mr-1"></i>
                                                            {{ $stat['failed'] }} échoués
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Progress circle --}}
                                        <div class="flex items-center gap-3">
                                            @php
                                                $completionRate =
                                                    $stat['total_test_cases'] > 0
                                                        ? round(($stat['executed'] / $stat['total_test_cases']) * 100)
                                                        : 0;
                                            @endphp
                                            <div class="relative w-16 h-16">
                                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                                    <circle cx="18" cy="18" r="16" fill="none"
                                                        stroke="#e5e7eb" stroke-width="2"></circle>
                                                    <circle cx="18" cy="18" r="16" fill="none"
                                                        stroke="{{ $completionRate >= 75 ? '#10b981' : ($completionRate >= 50 ? '#f59e0b' : '#ef4444') }}"
                                                        stroke-width="2"
                                                        stroke-dasharray="{{ $completionRate * 0.01 * 100.53 }} 100.53"
                                                        stroke-linecap="round"></circle>
                                                </svg>
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                    <span
                                                        class="text-sm font-bold text-slate-700">{{ $completionRate }}%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-sitemap text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-500">Aucun scénario disponible</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Performance des testeurs --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-8">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-users mr-3 text-indigo-600"></i>
                        Performance des testeurs
                    </h2>
                </div>

                <div class="p-6">
                    @if (count($testerStats) > 0)
                        <div class="grid gap-4">
                            @foreach ($testerStats as $stat)
                                <div
                                    class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-all duration-200">
                                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 bg-gradient-to-r from-purple-100 to-indigo-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user text-purple-600"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-lg font-semibold text-slate-800">
                                                    {{ $stat['tester']->name }}</h4>
                                                <p class="text-slate-500 text-sm">{{ $stat['tester']->email }}</p>
                                                <div class="flex flex-wrap gap-2 mt-2">
                                                    @foreach ($stat['scenarios'] as $scenarioTitle)
                                                        <span
                                                            class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs">{{ $scenarioTitle }}</span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap gap-4">
                                            <div class="text-center">
                                                <div class="text-2xl font-bold text-indigo-600">
                                                    {{ $stat['total_executed'] }}</div>
                                                <div class="text-xs text-slate-500">Exécutions</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-2xl font-bold text-green-600">{{ $stat['passed'] }}
                                                </div>
                                                <div class="text-xs text-slate-500">Réussis</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-2xl font-bold text-red-600">{{ $stat['failed'] }}
                                                </div>
                                                <div class="text-xs text-slate-500">Échoués</div>
                                            </div>
                                            @if ($stat['total_executed'] > 0)
                                                <div class="text-center">
                                                    <div class="text-xl font-bold text-emerald-600">
                                                        {{ round(($stat['passed'] / $stat['total_executed']) * 100) }}%
                                                    </div>
                                                    <div class="text-xs text-slate-500">Succès</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-users text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-500">Aucune donnée de testeur disponible</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Bugs signalés --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-8">
                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-bug mr-3 text-red-600"></i>
                        Bugs signalés ({{ $campaign->bugs->count() }})
                    </h2>
                    @if ($campaign->bugs->count() > 0)
                        <div class="flex gap-2">
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $campaign->bugs->where('severity', 'critical')->count() }} critiques
                            </span>
                            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $campaign->bugs->where('severity', 'high')->count() }} hauts
                            </span>
                        </div>
                    @endif
                </div>

                <div class="p-6">
                    @if ($campaign->bugs->count() > 0)
                        <div class="space-y-4">
                            @foreach ($campaign->bugs->take(10) as $bug)
                                <div
                                    class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-all duration-200">
                                    <div class="flex justify-between items-start gap-4">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-semibold text-slate-800">{{ $bug->title }}
                                                </h4>

                                                {{-- Sévérité --}}
                                                @switch($bug->severity)
                                                    @case('critical')
                                                        <span
                                                            class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-exclamation-triangle mr-1"></i>Critique
                                                        </span>
                                                    @break

                                                    @case('high')
                                                        <span
                                                            class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-exclamation-circle mr-1"></i>Haut
                                                        </span>
                                                    @break

                                                    @case('medium')
                                                        <span
                                                            class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-minus-circle mr-1"></i>Moyen
                                                        </span>
                                                    @break

                                                    @case('low')
                                                        <span
                                                            class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-info-circle mr-1"></i>Bas
                                                        </span>
                                                    @break
                                                @endswitch

                                                {{-- Statut --}}
                                                @switch($bug->status)
                                                    @case('open')
                                                        <span
                                                            class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Ouvert</span>
                                                    @break

                                                    @case('in_progress')
                                                        <span
                                                            class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">En
                                                            cours</span>
                                                    @break

                                                    @case('resolved')
                                                        <span
                                                            class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Résolu</span>
                                                    @break

                                                    @case('closed')
                                                        <span
                                                            class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">Fermé</span>
                                                    @break

                                                    @case('rejected')
                                                        <span
                                                            class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Rejeté</span>
                                                    @break
                                                @endswitch
                                            </div>

                                            @if ($bug->description)
                                                <p class="text-slate-600 text-sm mb-3">
                                                    {{ Str::limit($bug->description, 200) }}</p>
                                            @endif

                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500">
                                                <span class="flex items-center">
                                                    <i class="fas fa-user mr-2"></i>
                                                    {{ $bug->reporter->name }}
                                                </span>

                                                @if ($bug->scenario)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-sitemap mr-2"></i>
                                                        {{ $bug->scenario->title }}
                                                    </span>
                                                @endif

                                                <span class="flex items-center">
                                                    <i class="fas fa-clock mr-2"></i>
                                                    {{ $bug->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            @if ($campaign->bugs->count() > 10)
                                <div class="text-center pt-4">
                                    <p class="text-slate-500 text-sm">
                                        Affichage de 10 bugs sur {{ $campaign->bugs->count() }}.
                                        <a href="#"
                                            class="text-indigo-600 hover:text-indigo-800 font-medium">Voir tous les
                                            bugs</a>
                                    </p>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-bug text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-500">Aucun bug signalé pour cette campagne</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Assignations des testeurs --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-8">
                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-user-check mr-3 text-indigo-600"></i>
                        Assignations des testeurs
                    </h2>
                    @if ($campaign->canBeEdited())
                        <button onclick="openAssignmentModal()"
                            class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                            <i class="fas fa-plus mr-2"></i>Gérer les assignations
                        </button>
                    @endif
                </div>

                <div class="p-6">
                    @php
                        $assignments = app('App\Http\Controllers\TestCampaignController')->getCampaignAssignments(
                            $campaign,
                        );
                    @endphp

                    @if ($assignments->count() > 0)
                        <div class="space-y-6">
                            @foreach ($assignments as $testCaseId => $testCaseAssignments)
                                @php
                                    $firstAssignment = $testCaseAssignments->first();
                                @endphp
                                <div class="border border-slate-200 rounded-xl p-4">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h4 class="text-lg font-semibold text-slate-800">
                                                {{ $firstAssignment->test_case_title }}</h4>
                                            <p class="text-slate-500 text-sm">Scénario:
                                                {{ $firstAssignment->scenario_title }}</p>
                                        </div>
                                        @if ($campaign->canBeEdited())
                                            <button onclick="editTestCaseAssignment({{ $testCaseId }})"
                                                class="text-indigo-600 hover:text-indigo-800 text-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($testCaseAssignments as $assignment)
                                            <div
                                                class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                <i class="fas fa-user mr-2"></i>
                                                {{ $assignment->user_name }}
                                                @if ($campaign->canBeEdited())
                                                    <button
                                                        onclick="removeAssignment({{ $campaign->id }}, {{ $testCaseId }}, {{ $assignment->user_id }})"
                                                        class="ml-2 text-purple-600 hover:text-purple-800">
                                                        <i class="fas fa-times text-xs"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-user-check text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-500 mb-4">Aucune assignation de testeur configurée</p>
                            @if ($campaign->canBeEdited())
                                <button onclick="openAssignmentModal()"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i>Ajouter des assignations
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Exécutions récentes --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-history mr-3 text-indigo-600"></i>
                        Exécutions récentes
                    </h2>
                </div>

                <div class="p-6">
                    @if ($campaign->executions->count() > 0)
                        <div class="space-y-4">
                            @foreach ($campaign->executions->take(15) as $execution)
                                <div
                                    class="border border-slate-200 rounded-xl p-4 hover:shadow-md transition-all duration-200">
                                    <div class="flex justify-between items-start gap-4">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-semibold text-slate-800">
                                                    {{ $execution->testCase->title }}</h4>

                                                {{-- Statut d'exécution --}}
                                                @switch($execution->status)
                                                    @case('passed')
                                                        <span
                                                            class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-check mr-1"></i>Réussi
                                                        </span>
                                                    @break

                                                    @case('failed')
                                                        <span
                                                            class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-times mr-1"></i>Échoué
                                                        </span>
                                                    @break

                                                    @case('blocked')
                                                        <span
                                                            class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-pause mr-1"></i>Bloqué
                                                        </span>
                                                    @break

                                                    @case('skipped')
                                                        <span
                                                            class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-forward mr-1"></i>Ignoré
                                                        </span>
                                                    @break
                                                @endswitch
                                            </div>

                                            <p class="text-slate-500 text-sm mb-3">Scénario:
                                                {{ $execution->testCase->scenario->title }}</p>

                                            @if ($execution->comments)
                                                <p class="text-slate-600 text-sm mb-3 bg-slate-50 p-3 rounded-lg">
                                                    {{ Str::limit($execution->comments, 150) }}</p>
                                            @endif

                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500">
                                                <span class="flex items-center">
                                                    <i class="fas fa-user mr-2"></i>
                                                    {{ $execution->executor->name }}
                                                </span>

                                                <span class="flex items-center">
                                                    <i class="fas fa-clock mr-2"></i>
                                                    {{ $execution->executed_at->format('d/m/Y H:i') }}
                                                </span>

                                                @if ($execution->execution_time)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-stopwatch mr-2"></i>
                                                        {{ $execution->execution_time }}min
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            @if ($campaign->executions->count() > 15)
                                <div class="text-center pt-4">
                                    <p class="text-slate-500 text-sm">
                                        Affichage de 15 exécutions sur {{ $campaign->executions->count() }}.
                                        <a href="#"
                                            class="text-indigo-600 hover:text-indigo-800 font-medium">Voir toutes les
                                            exécutions</a>
                                    </p>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-history text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-500">Aucune exécution disponible</p>
                            @if ($campaign->status === 'planned')
                                <p class="text-slate-400 text-sm mt-2">Démarrez la campagne pour commencer les tests
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal pour gérer les assignations --}}
    <div id="assignmentModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-slate-800">Gérer les assignations</h3>
                    <button onclick="closeAssignmentModal()" class="text-slate-400 hover:text-slate-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <form action="{{ route('manager.campaigns.updateAssignments', $campaign) }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        @foreach ($campaign->testCases as $testCase)
                            <div class="border border-slate-200 rounded-xl p-4">
                                <h4 class="text-lg font-semibold text-slate-800 mb-2">{{ $testCase->title }}</h4>
                                <p class="text-slate-500 text-sm mb-4">Scénario: {{ $testCase->scenario->title }}</p>

                                <div class="space-y-2">
                                    <label class="text-sm font-medium text-slate-700">Testeurs assignés:</label>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        @foreach ($campaign->project->testers as $tester)
                                            <label class="flex items-center">
                                                <input type="checkbox"
                                                    name="test_case_assignments[{{ $testCase->id }}][]"
                                                    value="{{ $tester->id }}"
                                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 mr-3"
                                                    @if ($assignments->get($testCase->id)?->contains('user_id', $tester->id)) checked @endif>
                                                <span class="text-slate-700">{{ $tester->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-4 mt-8">
                        <button type="button" onclick="closeAssignmentModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Sauvegarder les assignations
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        // Actions de statut
        function startCampaign(campaignId) {
            if (confirm('Êtes-vous sûr de vouloir démarrer cette campagne ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/manager/campaigns/${campaignId}/start`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        function closeCampaign(campaignId) {
            if (confirm('Êtes-vous sûr de vouloir clôturer cette campagne ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/manager/campaigns/${campaignId}/close`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Gestion des assignations
        function openAssignmentModal() {
            document.getElementById('assignmentModal').classList.remove('hidden');
        }

        function closeAssignmentModal() {
            document.getElementById('assignmentModal').classList.add('hidden');
        }

        function removeAssignment(campaignId, testCaseId, userId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette assignation ?')) {
                fetch(`/manager/campaigns/${campaignId}/assignments/${testCaseId}/users/${userId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message || 'Une erreur est survenue');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Une erreur est survenue lors de la suppression');
                    });
            }
        }

        function editTestCaseAssignment(testCaseId) {
            // Ouvrir le modal d'assignation et faire défiler vers le cas de test spécifique
            openAssignmentModal();
            // Optionnel: faire défiler vers l'élément spécifique
            setTimeout(() => {
                const element = document.querySelector(`input[name="test_case_assignments[${testCaseId}][]"]`);
                if (element) {
                    element.closest('.border').scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }, 100);
        }

        // Fermer les modaux avec Escape ou clic à l'extérieur
        document.getElementById('assignmentModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAssignmentModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAssignmentModal();
            }
        });

        // Graphique de progression simple avec Canvas
        function drawProgressionChart() {
            const canvas = document.getElementById('progressionChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const progressionData = @json($progressionData);

            if (progressionData.length === 0) return;

            // Configuration du graphique
            const width = canvas.width;
            const height = canvas.height;
            const padding = 40;
            const chartWidth = width - (padding * 2);
            const chartHeight = height - (padding * 2);

            // Nettoyer le canvas
            ctx.clearRect(0, 0, width, height);

            // Trouver les valeurs max pour l'échelle
            const maxValue = Math.max(...progressionData.map(d => d.passed + d.failed + d.blocked + d.skipped));

            if (maxValue === 0) return;

            // Dessiner les axes
            ctx.strokeStyle = '#e5e7eb';
            ctx.lineWidth = 1;

            // Axe Y
            ctx.beginPath();
            ctx.moveTo(padding, padding);
            ctx.lineTo(padding, height - padding);
            ctx.stroke();

            // Axe X
            ctx.beginPath();
            ctx.moveTo(padding, height - padding);
            ctx.lineTo(width - padding, height - padding);
            ctx.stroke();

            // Dessiner les données
            const pointSpacing = chartWidth / Math.max(1, progressionData.length - 1);

            progressionData.forEach((data, index) => {
                const x = padding + (index * pointSpacing);
                const totalTests = data.passed + data.failed + data.blocked + data.skipped;

                if (totalTests > 0) {
                    // Point pour les tests réussis
                    const y = height - padding - ((data.passed / maxValue) * chartHeight);

                    ctx.fillStyle = '#10b981';
                    ctx.beginPath();
                    ctx.arc(x, y, 4, 0, Math.PI * 2);
                    ctx.fill();

                    // Ligne de connexion
                    if (index > 0) {
                        const prevData = progressionData[index - 1];
                        const prevX = padding + ((index - 1) * pointSpacing);
                        const prevY = height - padding - ((prevData.passed / maxValue) * chartHeight);

                        ctx.strokeStyle = '#10b981';
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        ctx.moveTo(prevX, prevY);
                        ctx.lineTo(x, y);
                        ctx.stroke();
                    }
                }
            });
        }

        // Charger le graphique au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            drawProgressionChart();
        });
    </script>

    {{-- Styles additionnels --}}
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Animation pour les progress bars */
        .progress-animation {
            transition: width 1s ease-in-out;
        }

        /* Effet hover pour les cartes */
        .card-hover:hover {
            transform: translateY(-2px);
        }
    </style>
</x-app-layout>
