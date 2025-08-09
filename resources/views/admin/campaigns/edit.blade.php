<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-2">
                        <i class="fas fa-edit mr-2 text-blue-800"></i>
                        Modifier la Campagne de Test
                    </h1>
                    <p class="text-gray-600">Modifiez la configuration de la campagne "{{ $campaign->name }}".</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-{{ $campaign->status === 'planned' ? 'blue' : ($campaign->status === 'in_progress' ? 'yellow' : 'green') }}-100 text-{{ $campaign->status === 'planned' ? 'blue' : ($campaign->status === 'in_progress' ? 'yellow' : 'green') }}-800">
                        {{ ucfirst($campaign->status) }}
                    </span>
                    <a href="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.show' : 'manager.campaigns.show', $campaign) }}"
                        class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour aux détails
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.update' : 'manager.campaigns.update', $campaign) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Colonne principale --}}
                    <div class="lg:col-span-2 space-y-6">
                        {{-- Informations générales --}}
                        <div class="bg-white rounded-lg shadow-md border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                                    Informations générales
                                </h3>
                            </div>
                            <div class="p-6 space-y-4">
                                {{-- Nom de la campagne --}}
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nom de la campagne <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" id="name"
                                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-300 @enderror"
                                        value="{{ old('name', $campaign->name) }}" placeholder="Ex: Tests de régression v2.1" required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                        Description
                                    </label>
                                    <textarea name="description" id="description" rows="3"
                                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Décrivez l'objectif et le périmètre de cette campagne...">{{ old('description', $campaign->description) }}</textarea>
                                    @error('description')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Projet (seulement pour admin) --}}
                                @if(auth()->user()->isAdmin())
                                <div>
                                    <label for="project_id" class="block text-sm font-medium text-gray-700 mb-1">
                                        Projet <span class="text-red-500">*</span>
                                    </label>
                                    <select name="project_id" id="project_id"
                                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('project_id') border-red-300 @enderror"
                                        required>
                                        <option value="">Sélectionnez un projet</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}"
                                                {{ old('project_id', $campaign->project_id) == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                                ({{ $project->testScenarios->count() }} scénarios,
                                                {{ $project->testScenarios->sum(fn($s) => $s->testCases->count()) }}
                                                cas de test)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('project_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                @else
                                {{-- Affichage en lecture seule pour les managers --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Projet
                                    </label>
                                    <div class="block w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-md text-gray-900">
                                        {{ $campaign->project->name }}
                                        ({{ $campaign->project->testScenarios->count() }} scénarios,
                                        {{ $campaign->project->testScenarios->sum(fn($s) => $s->testCases->count()) }}
                                        cas de test)
                                    </div>
                                </div>
                                @endif

                                {{-- Dates --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">
                                            Date de début
                                        </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            value="{{ old('start_date', $campaign->start_date ? $campaign->start_date->format('Y-m-d') : '') }}">
                                        @error('start_date')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">
                                            Date de fin prévue
                                        </label>
                                        <input type="date" name="end_date" id="end_date"
                                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            value="{{ old('end_date', $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '') }}">
                                        @error('end_date')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sélection des cas de test avec assignation --}}
                        <div class="bg-white rounded-lg shadow-md border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <i class="fas fa-tasks mr-2 text-green-600"></i>
                                    Cas de test et assignation des testeurs <span class="text-red-500">*</span>
                                </h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    Modifiez la sélection des cas de test et leurs assignations aux testeurs.
                                </p>
                            </div>
                            <div class="p-6">
                                {{-- Message par défaut --}}
                                <div id="no-project-message" class="text-center py-8 {{ $campaign->project_id ? 'hidden' : '' }}">
                                    <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
                                    <p class="text-gray-500">Sélectionnez un projet pour voir les cas de test
                                        disponibles.</p>
                                </div>

                                {{-- Conteneurs pour chaque projet --}}
                                @foreach ($projects as $project)
                                    <div id="project-{{ $project->id }}-test-cases" class="project-test-cases {{ $campaign->project_id != $project->id ? 'hidden' : '' }}">
                                        {{-- Actions globales --}}
                                        <div
                                            class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div class="flex items-center space-x-4">
                                                <button type="button"
                                                    class="select-all-project text-blue-600 hover:text-blue-800 text-sm font-medium"
                                                    data-project="{{ $project->id }}">
                                                    <i class="fas fa-check-double mr-1"></i>
                                                    Tout sélectionner
                                                </button>
                                                <button type="button"
                                                    class="deselect-all-project text-gray-600 hover:text-gray-800 text-sm font-medium"
                                                    data-project="{{ $project->id }}">
                                                    <i class="fas fa-times mr-1"></i>
                                                    Tout désélectionner
                                                </button>
                                            </div>

                                            {{-- Assignation globale --}}
                                            <div class="flex items-center space-x-2">
                                                <label class="text-sm text-gray-600">Assigner à tous :</label>
                                                <select
                                                    class="assign-all-select text-sm border border-gray-300 rounded px-2 py-1"
                                                    data-project="{{ $project->id }}">
                                                    <option value="">-- Choisir testeur --</option>
                                                    @foreach ($project->testers as $tester)
                                                        <option value="{{ $tester->id }}">{{ $tester->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="button"
                                                    class="assign-all-button text-blue-600 hover:text-blue-800 text-sm"
                                                    data-project="{{ $project->id }}">
                                                    <i class="fas fa-user-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Compteur et recherche --}}
                                        <div class="mb-4 flex flex-col sm:flex-row gap-3">
                                            <div class="flex-1 relative">
                                                <div
                                                    class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                    <i class="fas fa-search text-gray-400 text-sm"></i>
                                                </div>
                                                <input type="text"
                                                    class="search-test-cases block w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="Rechercher dans les cas de test..."
                                                    data-project="{{ $project->id }}">
                                            </div>
                                            <div class="text-sm text-gray-600 flex items-center">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                <span class="selected-count-project"
                                                    data-project="{{ $project->id }}">0</span> cas de test
                                                sélectionnés
                                            </div>
                                        </div>

                                        {{-- Liste des cas de test --}}
                                        <div class="test-cases-list space-y-4 max-h-96 overflow-y-auto border border-gray-200 rounded-lg p-4"
                                            data-project="{{ $project->id }}">
                                            @foreach ($project->testScenarios as $scenario)
                                                @if ($scenario->testCases->count() > 0)
                                                    <div class="scenario-group" data-scenario="{{ $scenario->id }}">
                                                        <div
                                                            class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-3 rounded-lg mb-3 border border-blue-200">
                                                            <div class="flex items-center justify-between">
                                                                <h4
                                                                    class="font-semibold text-gray-900 flex items-center">
                                                                    <i
                                                                        class="fas fa-layer-group mr-2 text-blue-600"></i>
                                                                    {{ $scenario->title }}
                                                                </h4>
                                                                <div class="flex items-center space-x-4">
                                                                    <span
                                                                        class="text-sm text-gray-600">{{ $scenario->testCases->count() }}
                                                                        cas de test</span>
                                                                    <button type="button"
                                                                        class="toggle-scenario text-blue-600 hover:text-blue-800"
                                                                        data-scenario="{{ $scenario->id }}">
                                                                        <i
                                                                            class="fas fa-chevron-down transition-transform"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="scenario-test-cases space-y-3"
                                                            data-scenario="{{ $scenario->id }}">
                                                            @foreach ($scenario->testCases as $testCase)
                                                                @php
                                                                    $isSelected = $campaign->testCases->contains($testCase->id);
                                                                    $currentAssignments = [];
                                                                    if ($isSelected) {
                                                                        $currentAssignments = DB::table('campaign_test_case_assignments')
                                                                            ->where('campaign_id', $campaign->id)
                                                                            ->where('test_case_id', $testCase->id)
                                                                            ->pluck('user_id')
                                                                            ->toArray();
                                                                    }
                                                                @endphp
                                                                <div class="test-case-item bg-white border border-gray-200 rounded-lg p-4 hover:shadow-sm transition-shadow"
                                                                    data-testcase-id="{{ $testCase->id }}"
                                                                    data-title="{{ strtolower($testCase->title) }}"
                                                                    data-module="{{ $testCase->module ? strtolower($testCase->module->name) : '' }}">

                                                                    <div
                                                                        class="flex flex-col lg:flex-row lg:items-start gap-4">
                                                                        {{-- Sélection et informations du cas de test --}}
                                                                        <div class="flex-1">
                                                                            <div class="flex items-start space-x-3">
                                                                                <input type="checkbox"
                                                                                    name="test_cases[]"
                                                                                    value="{{ $testCase->id }}"
                                                                                    class="test-case-checkbox mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                                                    data-project="{{ $project->id }}"
                                                                                    data-testcase="{{ $testCase->id }}"
                                                                                    {{ $isSelected ? 'checked' : '' }}>
                                                                                <div class="flex-1">
                                                                                    <h5
                                                                                        class="text-sm font-medium text-gray-900">
                                                                                        {{ $testCase->title }}</h5>
                                                                                    @if ($testCase->module)
                                                                                        <div
                                                                                            class="text-xs text-blue-600 mt-1">
                                                                                            <i
                                                                                                class="fas fa-cube mr-1"></i>
                                                                                            {{ $testCase->module->name }}
                                                                                        </div>
                                                                                    @endif
                                                                                    @if ($testCase->description)
                                                                                        <div
                                                                                            class="text-xs text-gray-500 mt-2">
                                                                                            {{ Str::limit($testCase->description, 150) }}
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        {{-- Assignation des testeurs --}}
                                                                        <div class="test-case-assignment"
                                                                            data-testcase="{{ $testCase->id }}">
                                                                            <div
                                                                                class="bg-gray-50 rounded-lg p-3 min-w-0 lg:min-w-72">
                                                                                <div
                                                                                    class="flex items-center justify-between mb-3">
                                                                                    <label
                                                                                        class="text-xs font-medium text-gray-700 flex items-center">
                                                                                        <i
                                                                                            class="fas fa-users mr-1"></i>
                                                                                        Testeurs assignés
                                                                                    </label>
                                                                                    <span
                                                                                        class="assigned-count text-xs text-gray-500"
                                                                                        data-testcase="{{ $testCase->id }}">{{ count($currentAssignments) }}
                                                                                        assigné(s)</span>
                                                                                </div>

                                                                                {{-- Liste des testeurs disponibles --}}
                                                                                <div
                                                                                    class="space-y-2 max-h-32 overflow-y-auto">
                                                                                    @forelse ($project->testers as $tester)
                                                                                        <label
                                                                                            class="flex items-center space-x-2 text-sm cursor-pointer hover:bg-white rounded px-2 py-1">
                                                                                            <input type="checkbox"
                                                                                                name="test_case_assignments[{{ $testCase->id }}][]"
                                                                                                value="{{ $tester->id }}"
                                                                                                class="tester-assignment-checkbox h-3 w-3 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                                                                data-testcase="{{ $testCase->id }}"
                                                                                                data-tester="{{ $tester->id }}"
                                                                                                {{ in_array($tester->id, $currentAssignments) ? 'checked' : '' }}>
                                                                                            <div
                                                                                                class="flex items-center min-w-0">
                                                                                                <div
                                                                                                    class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center mr-2 flex-shrink-0">
                                                                                                    <i
                                                                                                        class="fas fa-user text-indigo-600 text-xs"></i>
                                                                                                </div>
                                                                                                <span
                                                                                                    class="text-gray-700 truncate">{{ $tester->name }}</span>
                                                                                            </div>
                                                                                        </label>
                                                                                    @empty
                                                                                        <div
                                                                                            class="text-xs text-gray-500 text-center py-2">
                                                                                            <i
                                                                                                class="fas fa-user-slash mr-1"></i>
                                                                                            Aucun testeur disponible
                                                                                        </div>
                                                                                    @endforelse
                                                                                </div>

                                                                                {{-- Actions rapides --}}
                                                                                @if ($project->testers->count() > 0)
                                                                                    <div
                                                                                        class="mt-3 pt-3 border-t border-gray-200">
                                                                                        <div
                                                                                            class="flex items-center justify-between">
                                                                                            <button type="button"
                                                                                                class="assign-all-testers-to-case text-xs text-blue-600 hover:text-blue-800"
                                                                                                data-testcase="{{ $testCase->id }}">
                                                                                                <i
                                                                                                    class="fas fa-check-double mr-1"></i>
                                                                                                Tous
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                class="unassign-all-testers-from-case text-xs text-gray-600 hover:text-gray-800"
                                                                                                data-testcase="{{ $testCase->id }}">
                                                                                                <i
                                                                                                    class="fas fa-times mr-1"></i>
                                                                                                Aucun
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                @error('test_cases')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Colonne latérale --}}
                    <div class="space-y-6">
                        {{-- Informations actuelles --}}
                        <div class="bg-white rounded-lg shadow-md border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <i class="fas fa-info mr-2 text-indigo-600"></i>
                                    État actuel
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Statut :</span>
                                        <span class="text-sm font-medium px-2 py-1 rounded bg-{{ $campaign->status === 'planned' ? 'blue' : ($campaign->status === 'in_progress' ? 'yellow' : 'green') }}-100 text-{{ $campaign->status === 'planned' ? 'blue' : ($campaign->status === 'in_progress' ? 'yellow' : 'green') }}-800">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Cas de test actuels :</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $campaign->testCases->count() }}</span>
                                    </div>
                                    @if($campaign->started_at)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Démarrée le :</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $campaign->started_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @endif
                                    @if($campaign->completed_at)
                                    <div class="flex justify-between items-center py-2">
                                        <span class="text-sm text-gray-600">Terminée le :</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $campaign->completed_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Résumé --}}
                        <div class="bg-white rounded-lg shadow-md border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <i class="fas fa-chart-pie mr-2 text-purple-600"></i>
                                    Nouvelle configuration
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Projet sélectionné :</span>
                                        <span class="text-sm font-medium text-gray-900"
                                            id="selected-project-name">{{ $campaign->project->name }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Scénarios disponibles :</span>
                                        <span class="text-sm font-medium text-gray-900"
                                            id="available-scenarios">{{ $campaign->project->testScenarios->count() }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Cas de test disponibles :</span>
                                        <span class="text-sm font-medium text-gray-900"
                                            id="available-test-cases">{{ $campaign->project->testScenarios->sum(fn($s) => $s->testCases->count()) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-sm text-gray-600">Cas de test sélectionnés :</span>
                                        <span class="text-sm font-bold text-blue-600"
                                            id="selected-test-cases-count">{{ $campaign->testCases->count() }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2">
                                        <span class="text-sm text-gray-600">Assignations totales :</span>
                                        <span class="text-sm font-bold text-green-600" id="total-assignments">
                                            @php
                                                $totalAssignments = DB::table('campaign_test_case_assignments')
                                                    ->where('campaign_id', $campaign->id)
                                                    ->count();
                                            @endphp
                                            {{ $totalAssignments }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Répartition des testeurs --}}
                                <div
                                    class="mt-4 p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border border-blue-200">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-users text-blue-600 mr-2"></i>
                                        <span class="text-sm font-medium text-blue-800">Répartition des testeurs</span>
                                    </div>
                                    <div id="testers-workload" class="text-xs text-blue-700">
                                        @php
                                            $workloadData = DB::table('campaign_test_case_assignments')
                                                ->join('users', 'campaign_test_case_assignments.user_id', '=', 'users.id')
                                                ->where('campaign_id', $campaign->id)
                                                ->select('users.name', DB::raw('COUNT(*) as count'))
                                                ->groupBy('users.id', 'users.name')
                                                ->get();
                                        @endphp
                                        @if($workloadData->count() > 0)
                                            @foreach($workloadData as $workload)
                                                <div class="flex justify-between items-center">
                                                    <span>{{ $workload->name }}</span>
                                                    <span class="font-medium">{{ $workload->count }} cas</span>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center text-gray-500 py-2">
                                                <i class="fas fa-user-slash"></i>
                                                Aucune assignation
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Indicateur de charge --}}
                                <div class="mt-4 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-clock text-yellow-600 mr-2"></i>
                                        <span class="text-sm font-medium text-yellow-800">Charge estimée</span>
                                    </div>
                                    <div class="text-xs text-yellow-700">
                                        <div><span id="estimated-duration">{{ $campaign->testCases->count() ? ceil($campaign->testCases->count() * 0.5 / 8) : '--' }}</span> jours pour 1 testeur</div>
                                        <div class="mt-1">Avec assignations actuelles : <span
                                                id="distributed-duration">
                                                @php
                                                    $uniqueTesters = DB::table('campaign_test_case_assignments')
                                                        ->where('campaign_id', $campaign->id)
                                                        ->distinct('user_id')
                                                        ->count();
                                                    $estimatedHours = $campaign->testCases->count() * 0.5;
                                                    $distributedDays = $uniqueTesters > 0 ? ceil($estimatedHours / (8 * $uniqueTesters)) : '--';
                                                @endphp
                                                {{ $distributedDays }}
                                            </span> jours</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="bg-white rounded-lg shadow-md border border-gray-200">
                            <div class="p-6">
                                <div class="space-y-3">
                                    <button type="submit"
                                        class="w-full bg-gradient-to-r from-blue-800 to-purple-800 hover:from-blue-700 hover:to-purple-700 text-white font-medium px-4 py-3 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
                                        <i class="fas fa-save mr-2"></i>
                                        Mettre à jour la campagne
                                    </button>

                                    <a href="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.show' : 'manager.campaigns.show', $campaign) }}"
                                        class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                        <i class="fas fa-times mr-2"></i>
                                        Annuler
                                    </a>

                                    {{-- Bouton de suppression (si autorisé) --}}
                                    @if((auth()->user()->isAdmin()) || (auth()->user()->isManager() && $campaign->project->created_by === auth()->user()->id))
                                        <button type="button"
                                            onclick="confirmDelete()"
                                            class="w-full bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                            <i class="fas fa-trash mr-2"></i>
                                            Supprimer la campagne
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Formulaire de suppression caché --}}
            @if((auth()->user()->isAdmin()) || (auth()->user()->isManager() && $campaign->project->created_by === auth()->user()->id))
                <form id="delete-form" method="POST" action="{{ route(auth()->user()->isAdmin() ? 'admin.campaigns.destroy' : 'manager.campaigns.destroy', $campaign) }}" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </div>
    </div>

    <style>
        .test-case-assignment {
            transition: opacity 0.3s ease;
        }

        .test-case-item:has(.test-case-checkbox:not(:checked)) .test-case-assignment {
            opacity: 0.5;
            pointer-events: none;
        }

        .scenario-test-cases.collapsed {
            display: none;
        }

        .toggle-scenario.collapsed i {
            transform: rotate(-90deg);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectSelect = document.getElementById('project_id');
            const noProjectMessage = document.getElementById('no-project-message');

            // Éléments de résumé
            const selectedProjectName = document.getElementById('selected-project-name');
            const availableScenarios = document.getElementById('available-scenarios');
            const availableTestCases = document.getElementById('available-test-cases');
            const selectedTestCasesCount = document.getElementById('selected-test-cases-count');
            const totalAssignments = document.getElementById('total-assignments');
            const testersWorkload = document.getElementById('testers-workload');
            const estimatedDuration = document.getElementById('estimated-duration');
            const distributedDuration = document.getElementById('distributed-duration');

            // Données des projets
            const projectsData = {
                @foreach ($projects as $project)
                    {{ $project->id }}: {
                        name: "{{ $project->name }}",
                        scenarios_count: {{ $project->testScenarios->count() }},
                        test_cases_count: {{ $project->testScenarios->sum(fn($s) => $s->testCases->count()) }},
                        testers: [
                            @foreach ($project->testers as $tester)
                                {
                                    id: {{ $tester->id }},
                                    name: "{{ $tester->name }}"
                                },
                            @endforeach
                        ]
                    },
                @endforeach
            };

            // Gestion du changement de projet (seulement pour admin)
            if (projectSelect) {
                projectSelect.addEventListener('change', function() {
                    const projectId = this.value;

                    // Cacher tous les contenus spécifiques aux projets
                    document.querySelectorAll('.project-test-cases').forEach(el => el.classList.add('hidden'));

                    if (!projectId) {
                        noProjectMessage.classList.remove('hidden');
                        resetSummary();
                        return;
                    }

                    // Afficher les cas de test du projet sélectionné
                    noProjectMessage.classList.add('hidden');

                    const testCasesContainer = document.getElementById(`project-${projectId}-test-cases`);
                    if (testCasesContainer) {
                        testCasesContainer.classList.remove('hidden');
                    }

                    updateSummary(projectId);
                });
            }

            function updateSummary(projectId = null) {
                // Si pas d'ID projet fourni, utiliser le projet actuel de la campagne
                if (!projectId) {
                    projectId = {{ $campaign->project_id }};
                }

                if (!projectId || !projectsData[projectId]) {
                    resetSummary();
                    return;
                }

                const project = projectsData[projectId];
                selectedProjectName.textContent = project.name;
                availableScenarios.textContent = project.scenarios_count;
                availableTestCases.textContent = project.test_cases_count;

                updateCounts();
            }

            function resetSummary() {
                selectedProjectName.textContent = '--';
                availableScenarios.textContent = '--';
                availableTestCases.textContent = '--';
                selectedTestCasesCount.textContent = '0';
                totalAssignments.textContent = '0';
                estimatedDuration.textContent = '--';
                distributedDuration.textContent = '--';
                testersWorkload.innerHTML =
                    '<div class="text-center text-gray-500 py-2"><i class="fas fa-user-slash"></i> Aucune assignation</div>';
            }

            function updateCounts() {
                const checkedTestCases = document.querySelectorAll('.test-case-checkbox:checked');
                const totalAssignmentCheckboxes = document.querySelectorAll('.tester-assignment-checkbox:checked');

                const selectedCount = checkedTestCases.length;
                const assignmentsCount = totalAssignmentCheckboxes.length;

                selectedTestCasesCount.textContent = selectedCount;
                totalAssignments.textContent = assignmentsCount;

                // Mise à jour des compteurs par projet
                document.querySelectorAll('.selected-count-project').forEach(el => {
                    const projectId = el.dataset.project;
                    const projectChecked = document.querySelectorAll(
                        `.test-case-checkbox[data-project="${projectId}"]:checked`).length;
                    el.textContent = projectChecked;
                });

                // Mise à jour des compteurs d'assignation par cas de test
                document.querySelectorAll('.assigned-count').forEach(el => {
                    const testCaseId = el.dataset.testcase;
                    const assignedCount = document.querySelectorAll(
                        `.tester-assignment-checkbox[data-testcase="${testCaseId}"]:checked`).length;
                    el.textContent = `${assignedCount} assigné(s)`;
                });

                // Calcul des charges
                updateWorkloadDistribution();

                // Estimation de durée (30 min par cas de test)
                const estimatedHours = selectedCount * 0.5;
                const estimatedDays = Math.ceil(estimatedHours / 8);
                estimatedDuration.textContent = estimatedDays || '--';

                // Calcul de la durée distribuée
                const uniqueTesters = new Set();
                totalAssignmentCheckboxes.forEach(checkbox => {
                    if (document.querySelector(
                            `.test-case-checkbox[data-testcase="${checkbox.dataset.testcase}"]:checked`)) {
                        uniqueTesters.add(checkbox.dataset.tester);
                    }
                });

                if (uniqueTesters.size > 0) {
                    const distributedDays = Math.ceil(estimatedHours / (8 * uniqueTesters.size));
                    distributedDuration.textContent = distributedDays;
                } else {
                    distributedDuration.textContent = '--';
                }
            }

            function updateWorkloadDistribution() {
                const projectId = projectSelect ? projectSelect.value : {{ $campaign->project_id }};
                if (!projectId || !projectsData[projectId]) {
                    testersWorkload.innerHTML =
                        '<div class="text-center text-gray-500 py-2"><i class="fas fa-user-slash"></i> Aucune assignation</div>';
                    return;
                }

                const workload = {};
                const project = projectsData[projectId];

                // Compter les assignations par testeur
                project.testers.forEach(tester => {
                    const assignedCount = document.querySelectorAll(
                        `.tester-assignment-checkbox[data-tester="${tester.id}"]:checked`).length;
                    const selectedAssignedCount = Array.from(document.querySelectorAll(
                            `.tester-assignment-checkbox[data-tester="${tester.id}"]:checked`))
                        .filter(checkbox => document.querySelector(
                                `.test-case-checkbox[data-testcase="${checkbox.dataset.testcase}"]:checked`
                                ))
                        .length;

                    if (selectedAssignedCount > 0) {
                        workload[tester.name] = selectedAssignedCount;
                    }
                });

                if (Object.keys(workload).length === 0) {
                    testersWorkload.innerHTML =
                        '<div class="text-center text-gray-500 py-2"><i class="fas fa-user-slash"></i> Aucune assignation</div>';
                    return;
                }

                const workloadHtml = Object.entries(workload)
                    .map(([name, count]) =>
                        `<div class="flex justify-between items-center"><span>${name}</span><span class="font-medium">${count} cas</span></div>`
                        )
                    .join('');

                testersWorkload.innerHTML = workloadHtml;
            }

            // Gestion de la recherche
            document.querySelectorAll('.search-test-cases').forEach(searchInput => {
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    const projectId = this.dataset.project;
                    const testCasesList = document.querySelector(
                        `.test-cases-list[data-project="${projectId}"]`);

                    if (!testCasesList) return;

                    const testCaseItems = testCasesList.querySelectorAll('.test-case-item');
                    const scenarioGroups = testCasesList.querySelectorAll('.scenario-group');

                    testCaseItems.forEach(item => {
                        const title = item.dataset.title || '';
                        const module = item.dataset.module || '';
                        const matches = title.includes(query) || module.includes(query);

                        item.style.display = matches ? 'block' : 'none';
                    });

                    // Masquer les groupes de scénarios vides
                    scenarioGroups.forEach(group => {
                        const visibleItems = group.querySelectorAll(
                            '.test-case-item:not([style*="display: none"])');
                        group.style.display = visibleItems.length > 0 ? 'block' : 'none';
                    });
                });
            });

            // Toggle des scénarios
            document.addEventListener('click', function(e) {
                if (e.target.closest('.toggle-scenario')) {
                    const btn = e.target.closest('.toggle-scenario');
                    const scenarioId = btn.dataset.scenario;
                    const testCases = document.querySelector(
                        `.scenario-test-cases[data-scenario="${scenarioId}"]`);
                    const icon = btn.querySelector('i');

                    if (testCases) {
                        testCases.classList.toggle('collapsed');
                        btn.classList.toggle('collapsed');
                    }
                }
            });

            // Boutons de sélection/désélection globaux
            document.querySelectorAll('.select-all-project').forEach(btn => {
                btn.addEventListener('click', function() {
                    const projectId = this.dataset.project;
                    const checkboxes = document.querySelectorAll(
                        `.test-case-checkbox[data-project="${projectId}"]`);
                    checkboxes.forEach(checkbox => checkbox.checked = true);
                    updateCounts();
                });
            });

            document.querySelectorAll('.deselect-all-project').forEach(btn => {
                btn.addEventListener('click', function() {
                    const projectId = this.dataset.project;
                    const checkboxes = document.querySelectorAll(
                        `.test-case-checkbox[data-project="${projectId}"]`);
                    checkboxes.forEach(checkbox => checkbox.checked = false);
                    updateCounts();
                });
            });

            // Assignation globale
            document.querySelectorAll('.assign-all-button').forEach(btn => {
                btn.addEventListener('click', function() {
                    const projectId = this.dataset.project;
                    const select = document.querySelector(
                        `.assign-all-select[data-project="${projectId}"]`);
                    const testerId = select.value;

                    if (!testerId) {
                        alert('Veuillez sélectionner un testeur');
                        return;
                    }

                    const checkedTestCases = document.querySelectorAll(
                        `.test-case-checkbox[data-project="${projectId}"]:checked`);
                    checkedTestCases.forEach(checkbox => {
                        const testCaseId = checkbox.dataset.testcase;
                        const testerCheckbox = document.querySelector(
                            `.tester-assignment-checkbox[data-testcase="${testCaseId}"][data-tester="${testerId}"]`
                            );
                        if (testerCheckbox) {
                            testerCheckbox.checked = true;
                        }
                    });

                    updateCounts();
                });
            });

            // Boutons d'assignation par cas de test
            document.addEventListener('click', function(e) {
                if (e.target.closest('.assign-all-testers-to-case')) {
                    const btn = e.target.closest('.assign-all-testers-to-case');
                    const testCaseId = btn.dataset.testcase;
                    const checkboxes = document.querySelectorAll(
                        `.tester-assignment-checkbox[data-testcase="${testCaseId}"]`);
                    checkboxes.forEach(checkbox => checkbox.checked = true);
                    updateCounts();
                }

                if (e.target.closest('.unassign-all-testers-from-case')) {
                    const btn = e.target.closest('.unassign-all-testers-from-case');
                    const testCaseId = btn.dataset.testcase;
                    const checkboxes = document.querySelectorAll(
                        `.tester-assignment-checkbox[data-testcase="${testCaseId}"]`);
                    checkboxes.forEach(checkbox => checkbox.checked = false);
                    updateCounts();
                }
            });

            // Écouter les changements sur tous les checkboxes
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('test-case-checkbox') || e.target.classList.contains(
                        'tester-assignment-checkbox')) {
                    updateCounts();
                }
            });

            // Validation du formulaire
            document.querySelector('form').addEventListener('submit', function(e) {
                const selectedTestCases = document.querySelectorAll('.test-case-checkbox:checked');

                if (selectedTestCases.length === 0) {
                    e.preventDefault();
                    alert('Veuillez sélectionner au moins un cas de test.');
                    return;
                }

                // Vérifier que les cas de test sélectionnés ont au moins un testeur assigné
                let hasUnassignedTestCases = false;
                selectedTestCases.forEach(checkbox => {
                    const testCaseId = checkbox.dataset.testcase;
                    const assignedTesters = document.querySelectorAll(
                        `.tester-assignment-checkbox[data-testcase="${testCaseId}"]:checked`);
                    if (assignedTesters.length === 0) {
                        hasUnassignedTestCases = true;
                    }
                });

                if (hasUnassignedTestCases) {
                    const proceed = confirm(
                        'Certains cas de test sélectionnés n\'ont aucun testeur assigné. Voulez-vous continuer ?'
                        );
                    if (!proceed) {
                        e.preventDefault();
                        return;
                    }
                }
            });

            // Fonction de confirmation de suppression
            window.confirmDelete = function() {
                if (confirm('Êtes-vous sûr de vouloir supprimer cette campagne ? Cette action est irréversible et supprimera toutes les données associées.')) {
                    document.getElementById('delete-form').submit();
                }
            };

            // Initialiser l'affichage avec les données actuelles de la campagne
            updateSummary();
        });
    </script>
</x-app-layout>