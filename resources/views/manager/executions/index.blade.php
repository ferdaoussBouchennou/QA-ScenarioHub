<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-3">
        <div class="max-w-7xl mx-auto">

            {{-- Header avec style manager --}}
            <div class="bg-white rounded-xl shadow-lg border border-indigo-200 mb-4 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-4 py-5">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-3">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-1 flex items-center">
                                <i class="fas fa-play mr-2"></i>
                                Exécutions de Tests
                            </h1>
                            <p class="text-teal-100 text-base">
                                Gérez et surveillez les exécutions de vos projets
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="exportExecutions()"
                                class="bg-white hover:bg-gray-50 text-purple-600 font-medium px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center text-sm">
                                <i class="fas fa-download mr-1"></i>
                                Exporter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                <!-- Total Exécutions -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border border-slate-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-xs font-medium uppercase tracking-wide">Total</p>
                            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $executions->total() }}</p>
                        </div>
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play text-white text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Réussies -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border border-slate-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-xs font-medium uppercase tracking-wide">Réussies</p>
                            <p class="text-2xl font-bold text-emerald-600 mt-1">
                                {{ $executions->where('status', 'passed')->count() }}</p>
                        </div>
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Échouées -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border border-slate-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-xs font-medium uppercase tracking-wide">Échouées</p>
                            <p class="text-2xl font-bold text-red-600 mt-1">
                                {{ $executions->where('status', 'failed')->count() }}</p>
                        </div>
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-red-500 to-rose-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times-circle text-white text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Bloquées -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border border-slate-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-xs font-medium uppercase tracking-wide">Bloquées</p>
                            <p class="text-2xl font-bold text-amber-600 mt-1">
                                {{ $executions->where('status', 'blocked')->count() }}</p>
                        </div>
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-exclamation-circle text-white text-lg"></i>
                        </div>
                    </div>
                </div>

                <!-- Ignorées -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border border-slate-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-xs font-medium uppercase tracking-wide">Ignorées</p>
                            <p class="text-2xl font-bold text-purple-600 mt-1">
                                {{ $executions->where('status', 'skipped')->count() }}</p>
                        </div>
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-forward text-white text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Taux de succès --}}
            @php
                $totalExecutions = $executions->count();
                $passedExecutions = $executions->where('status', 'passed')->count();
                $successRate = $totalExecutions > 0 ? round(($passedExecutions / $totalExecutions) * 100, 2) : 0;
            @endphp

            <div class="bg-white rounded-lg shadow-md border border-slate-200 mb-4 p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-chart-line mr-2 text-emerald-600"></i>
                        Taux de succès global
                    </h3>
                    <span
                        class="text-xl font-bold {{ $successRate >= 80 ? 'text-emerald-600' : ($successRate >= 60 ? 'text-amber-600' : 'text-red-600') }}">
                        {{ $successRate }}%
                    </span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-emerald-500 to-green-500 h-3 rounded-full transition-all duration-1000"
                        style="width: {{ $successRate }}%"></div>
                </div>
                <div class="flex justify-between text-xs text-slate-500 mt-1">
                    <span>{{ $passedExecutions }} réussies sur {{ $totalExecutions }} exécutions</span>
                    <span>{{ $totalExecutions - $passedExecutions }} échecs</span>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-lg shadow-md border border-slate-200 mb-4">
                <div class="p-4">
                    <form action="{{ route('manager.executions.index') }}" method="GET"
                        class="flex flex-col xl:flex-row gap-3">

                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-900 placeholder-slate-500 text-sm"
                                    placeholder="Rechercher par cas de test, scénario, exécuteur..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par campagne --}}
                        <div class="xl:w-56">
                            <select name="campaign_id"
                                class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-900 text-sm">
                                <option value="">Toutes les campagnes</option>
                                @foreach ($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}"
                                        {{ request('campaign_id') == $campaign->id ? 'selected' : '' }}>
                                        {{ $campaign->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filtre par exécuteur --}}
                        <div class="xl:w-48">
                            <select name="executed_by"
                                class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-900 text-sm">
                                <option value="">Tous les exécuteurs</option>
                                @foreach ($executors as $executor)
                                    <option value="{{ $executor->id }}"
                                        {{ request('executed_by') == $executor->id ? 'selected' : '' }}>
                                        {{ $executor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filtre par statut --}}
                        <div class="xl:w-40">
                            <select name="status"
                                class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-900 text-sm">
                                <option value="">Tous statuts</option>
                                <option value="passed" {{ request('status') == 'passed' ? 'selected' : '' }}>Réussie
                                </option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échouée
                                </option>
                                <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Bloquée
                                </option>
                                <option value="skipped" {{ request('status') == 'skipped' ? 'selected' : '' }}>Ignorée
                                </option>
                            </select>
                        </div>

                        {{-- Filtres par date --}}
                        <div class="xl:w-40">
                            <input type="date" name="date_from"
                                class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-900 text-sm"
                                value="{{ request('date_from') }}">
                        </div>

                        <div class="xl:w-40">
                            <input type="date" name="date_to"
                                class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-900 text-sm"
                                value="{{ request('date_to') }}">
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-2">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm">
                                <i class="fas fa-filter mr-1"></i>
                                Filtrer
                            </button>

                            @if (request()->hasAny(['search', 'campaign_id', 'executed_by', 'status', 'date_from', 'date_to']))
                                <a href="{{ route('manager.executions.index') }}"
                                    class="bg-emerald-100 hover:bg-emerald-200 text-slate-700 font-medium px-3 py-2 rounded-lg transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des exécutions --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                            <i class="fas fa-list mr-3 text-indigo-600"></i>
                            Exécutions ({{ $executions->total() }})
                        </h2>
                        <div class="flex items-center gap-4">
                            {{-- Sélection globale --}}
                            <label class="flex items-center">
                                <input type="checkbox" id="selectAll"
                                    class="mr-2 h-4 w-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                                <span class="text-sm text-slate-600">Tout sélectionner</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($executions as $execution)
                        <div class="p-6 hover:bg-slate-50 transition-all duration-200">
                            <div class="flex items-start gap-4">

                                {{-- Checkbox pour sélection --}}
                                <div class="flex-shrink-0 pt-1">
                                    <input type="checkbox" name="execution_ids[]" value="{{ $execution->id }}"
                                        class="h-4 w-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 execution-checkbox">
                                </div>

                                {{-- Icône de statut --}}
                                <div
                                    class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center
                                    @switch($execution->status)
                                        @case('passed') bg-gradient-to-r from-emerald-100 to-green-100 @break
                                        @case('failed') bg-gradient-to-r from-red-100 to-rose-100 @break
                                        @case('blocked') bg-gradient-to-r from-amber-100 to-orange-100 @break
                                        @case('skipped') bg-gradient-to-r from-purple-100 to-indigo-100 @break
                                        @default bg-gradient-to-r from-slate-100 to-gray-100 @break
                                    @endswitch">
                                    @switch($execution->status)
                                        @case('passed')
                                            <i class="fas fa-check-circle text-emerald-600 text-xl"></i>
                                        @break

                                        @case('failed')
                                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                        @break

                                        @case('blocked')
                                            <i class="fas fa-exclamation-circle text-amber-600 text-xl"></i>
                                        @break

                                        @case('skipped')
                                            <i class="fas fa-forward text-purple-600 text-xl"></i>
                                        @break

                                        @default
                                            <i class="fas fa-question-circle text-slate-600 text-xl"></i>
                                        @break
                                    @endswitch
                                </div>

                                {{-- Détails de l'exécution --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex-1">
                                            {{-- Titre et statut --}}
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3
                                                    class="text-xl font-semibold text-slate-800 hover:text-emerald-600 transition-colors">
                                                    <a href="{{ route('manager.executions.show', $execution) }}">
                                                        {{ $execution->testCase->title }}
                                                    </a>
                                                </h3>

                                                {{-- Badge de statut --}}
                                                @switch($execution->status)
                                                    @case('passed')
                                                        <span
                                                            class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-check mr-1"></i>Réussie
                                                        </span>
                                                    @break

                                                    @case('failed')
                                                        <span
                                                            class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-times mr-1"></i>Échouée
                                                        </span>
                                                    @break

                                                    @case('blocked')
                                                        <span
                                                            class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-exclamation-triangle mr-1"></i>Bloquée
                                                        </span>
                                                    @break

                                                    @case('skipped')
                                                        <span
                                                            class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-forward mr-1"></i>Ignorée
                                                        </span>
                                                    @break
                                                @endswitch
                                            </div>

                                            {{-- Informations du scénario et projet --}}
                                            <div class="text-slate-600 mb-3">
                                                <div class="flex items-center gap-2 text-sm">
                                                    <i class="fas fa-project-diagram text-slate-400"></i>
                                                    <span>{{ $execution->testCase->scenario->title }}</span>
                                                    <span class="text-slate-400">•</span>
                                                    <span
                                                        class="font-medium">{{ $execution->testCase->scenario->project->name }}</span>
                                                </div>
                                            </div>

                                            {{-- Notes d'exécution --}}
                                            @if ($execution->notes)
                                                <p
                                                    class="text-slate-600 mb-3 line-clamp-2 bg-slate-50 p-3 rounded-lg border-l-4 border-slate-300">
                                                    {{ $execution->notes }}
                                                </p>
                                            @endif

                                            {{-- Méta-informations --}}
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 mb-4">
                                                <span class="flex items-center bg-slate-100 px-3 py-1 rounded-full">
                                                    <i class="fas fa-user mr-2"></i>
                                                    {{ $execution->executor->name }}
                                                </span>

                                                @if ($execution->campaign)
                                                    <span class="flex items-center bg-blue-100 px-3 py-1 rounded-full">
                                                        <i class="fas fa-play-circle mr-2"></i>
                                                        {{ $execution->campaign->name }}
                                                    </span>
                                                @endif

                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar mr-2"></i>
                                                    {{ $execution->executed_at->format('d/m/Y H:i') }}
                                                </span>

                                                @if ($execution->execution_time)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-stopwatch mr-2"></i>
                                                        {{ $execution->execution_time }}s
                                                    </span>
                                                @endif

                                                @if ($execution->environment_info)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-desktop mr-2"></i>
                                                        {{ $execution->environment_info }}
                                                    </span>
                                                @endif
                                            </div>

                                            {{-- Statistiques des étapes --}}
                                            @if ($execution->stepExecutions->count() > 0)
                                                <div class="flex flex-wrap items-center gap-3">
                                                    @php
                                                        $totalSteps = $execution->stepExecutions->count();
                                                        $passedSteps = $execution->stepExecutions
                                                            ->where('status', 'passed')
                                                            ->count();
                                                        $failedSteps = $execution->stepExecutions
                                                            ->where('status', 'failed')
                                                            ->count();
                                                        $blockedSteps = $execution->stepExecutions
                                                            ->where('status', 'blocked')
                                                            ->count();
                                                        $skippedSteps = $execution->stepExecutions
                                                            ->where('status', 'skipped')
                                                            ->count();
                                                    @endphp

                                                    <div class="bg-emerald-50 px-3 py-2 rounded-lg">
                                                        <div class="text-sm text-emerald-700 font-medium">
                                                            <i class="fas fa-check mr-1"></i>
                                                            {{ $passedSteps }}/{{ $totalSteps }} étapes
                                                        </div>
                                                    </div>

                                                    @if ($failedSteps > 0)
                                                        <div class="bg-red-50 px-3 py-2 rounded-lg">
                                                            <div class="text-sm text-red-700 font-medium">
                                                                <i class="fas fa-times mr-1"></i>
                                                                {{ $failedSteps }} échecs
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($blockedSteps > 0)
                                                        <div class="bg-amber-50 px-3 py-2 rounded-lg">
                                                            <div class="text-sm text-amber-700 font-medium">
                                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                                {{ $blockedSteps }} bloquées
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($execution->bugs->count() > 0)
                                                        <div class="bg-pink-50 px-3 py-2 rounded-lg">
                                                            <div class="text-sm text-pink-700 font-medium">
                                                                <i class="fas fa-bug mr-1"></i>
                                                                {{ $execution->bugs->count() }} bug(s)
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Actions --}}
                                        <div class="flex flex-col gap-2">
                                            <div class="flex gap-2">
                                                <a href="{{ route('manager.executions.show', $execution) }}"
                                                    class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-eye mr-2"></i>Voir
                                                </a>

                                                <a href="{{ route('manager.executions.edit', $execution) }}"
                                                    class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-edit mr-2"></i>Modifier
                                                </a>

                                                <button
                                                    onclick="reExecuteTest({{ $execution->testCase->id }}, {{ $execution->campaign_id ?? 'null' }})"
                                                    class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-redo mr-2"></i>Re-exécuter
                                                </button>
                                            </div>

                                            <div class="flex gap-2">

                                                <button
                                                    onclick="confirmDelete({{ $execution->id }}, '{{ addslashes($execution->testCase->title) }}')"
                                                    class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-trash mr-2"></i>Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Barre de progression des étapes --}}
                                    @if ($execution->stepExecutions->count() > 0)
                                        <div class="mt-4 pt-4 border-t border-slate-100">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-sm font-medium text-slate-600">Progression des
                                                    étapes</span>
                                                <span class="text-sm text-slate-500">{{ $passedSteps }} /
                                                    {{ $totalSteps }} réussies</span>
                                            </div>
                                            <div class="w-full bg-slate-200 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-emerald-500 to-green-500 h-2 rounded-full transition-all duration-300"
                                                    style="width: {{ $totalSteps > 0 ? ($passedSteps / $totalSteps) * 100 : 0 }}%">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                            {{-- État vide --}}
                            <div class="text-center py-16">
                                <div
                                    class="w-24 h-24 bg-gradient-to-r from-emerald-100 to-teal-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-play text-4xl text-emerald-600"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-slate-800 mb-2">Aucune exécution trouvée</h3>
                                <p class="text-slate-600 mb-6">
                                    @if (request()->hasAny(['search', 'campaign_id', 'executed_by', 'status', 'date_from', 'date_to']))
                                        Aucune exécution ne correspond à vos critères de recherche
                                    @else
                                        Aucune exécution n'a été effectuée dans vos projets
                                    @endif
                                </p>
                            </div>
                        @endforelse
                    </div>



                    {{-- Pagination --}}
                    @if ($executions->hasPages())
                        <div class="px-6 py-4 border-t border-slate-200">
                            {{ $executions->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Modal de confirmation de suppression --}}
        <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
            <div class="bg-white rounded-xl p-6 max-w-md mx-4 transform transition-all">
                <div class="text-center">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-2">Confirmer la suppression</h3>
                    <p class="text-slate-600 text-sm mb-4">
                        Êtes-vous sûr de vouloir supprimer l'exécution du cas de test "<span id="executionNameToDelete"
                            class="font-semibold"></span>" ?
                        <br><span class="text-xs text-red-600 mt-1 block">Cette action est irréversible.</span>
                    </p>
                    <div class="flex gap-3 justify-center">
                        <button onclick="closeDeleteModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 text-sm">
                            Annuler
                        </button>
                        <form id="deleteForm" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-lg transition-all duration-200 text-sm">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal d'export --}}
        <div id="exportModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
            <div class="bg-white rounded-xl p-6 max-w-md mx-4 transform transition-all">
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-download text-blue-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-3">Exporter les exécutions</h3>
                    <form id="exportForm" action="{{ route('manager.executions.export') }}" method="POST">
                        @csrf
                        <div class="text-left space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Format d'export</label>
                                <select name="format"
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                    <option value="csv">CSV</option>
                                    <option value="excel">Excel</option>
                                    <option value="pdf">PDF</option>
                                </select>
                            </div>

                            {{-- Reprendre les filtres actuels --}}
                            @foreach (request()->query() as $key => $value)
                                @if ($key !== '_token')
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach
                        </div>

                        <div class="flex gap-3 justify-center mt-4">
                            <button type="button" onclick="closeExportModal()"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 text-sm">
                                Annuler
                            </button>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition-all duration-200 text-sm">
                                <i class="fas fa-download mr-1"></i>Exporter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>






        {{-- JavaScript --}}
        <script>
            // Gestion des checkboxes
            document.addEventListener('DOMContentLoaded', function() {
                const selectAllCheckbox = document.getElementById('selectAll');
                const executionCheckboxes = document.querySelectorAll('.execution-checkbox');
                const bulkActionsBar = document.getElementById('bulkActionsBar');
                const selectedCountSpan = document.getElementById('selectedCount');

                function updateBulkActionsVisibility() {
                    const checkedBoxes = document.querySelectorAll('.execution-checkbox:checked');
                    const count = checkedBoxes.length;

                    selectedCountSpan.textContent = count;

                    if (count > 0) {
                        bulkActionsBar.classList.remove('hidden');
                    } else {
                        bulkActionsBar.classList.add('hidden');
                    }

                    // Mettre à jour l'état du checkbox "Tout sélectionner"
                    if (count === 0) {
                        selectAllCheckbox.indeterminate = false;
                        selectAllCheckbox.checked = false;
                    } else if (count === executionCheckboxes.length) {
                        selectAllCheckbox.indeterminate = false;
                        selectAllCheckbox.checked = true;
                    } else {
                        selectAllCheckbox.indeterminate = true;
                    }
                }

                // Gestion du "Tout sélectionner"
                selectAllCheckbox.addEventListener('change', function() {
                    const isChecked = this.checked;
                    executionCheckboxes.forEach(checkbox => {
                        checkbox.checked = isChecked;
                    });
                    updateBulkActionsVisibility();
                });

                // Gestion des checkboxes individuelles
                executionCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateBulkActionsVisibility);
                });

                // Initialiser l'état
                updateBulkActionsVisibility();
            });

            // Suppression individuelle
            function confirmDelete(executionId, testCaseTitle) {
                document.getElementById('executionNameToDelete').textContent = testCaseTitle;
                document.getElementById('deleteForm').action = `/manager/executions/${executionId}`;
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }

            // Export
            function exportExecutions() {
                document.getElementById('exportModal').classList.remove('hidden');
            }

            function closeExportModal() {
                document.getElementById('exportModal').classList.add('hidden');
            }



            // Re-exécution
            function reExecuteTest(testCaseId, campaignId) {
                let url = `/manager/executions/create?test_case=${testCaseId}`;
                if (campaignId) {
                    url += `&campaign_id=${campaignId}`;
                }
                window.location.href = url;
            }





            // Fermer les modaux avec Escape et clic extérieur
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeDeleteModal();
                    closeExportModal();

                }
            });

            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) closeDeleteModal();
            });

            document.getElementById('exportModal').addEventListener('click', function(e) {
                if (e.target === this) closeExportModal();
            });
        </script>
    </x-app-layout>
