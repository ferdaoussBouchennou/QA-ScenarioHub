<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-plus-circle mr-3"></i>
                                Créer une Campagne de Test
                            </h1>
                            <p class="text-blue-100 text-lg">
                                Configurez et lancez une nouvelle campagne de test pour votre projet
                            </p>
                        </div>
                        <a href="{{ route('manager.campaigns.index') }}"
                            class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Retour à mes campagnes
                        </a>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('manager.campaigns.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Colonne principale --}}
                    <div class="lg:col-span-2 space-y-6">
                        
                        {{-- Informations générales --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                            <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-indigo-50 to-blue-50">
                                <h3 class="text-xl font-semibold text-slate-800 flex items-center">
                                    <i class="fas fa-info-circle mr-3 text-indigo-600"></i>
                                    Informations générales
                                </h3>
                            </div>
                            <div class="p-6 space-y-6">
                                {{-- Nom de la campagne --}}
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Nom de la campagne <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" id="name"
                                        class="block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 @error('name') border-red-300 ring-red-200 @enderror"
                                        value="{{ old('name') }}" 
                                        placeholder="Ex: Tests de régression v2.1" 
                                        required>
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div>
                                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Description
                                    </label>
                                    <textarea name="description" id="description" rows="4"
                                        class="block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 resize-none"
                                        placeholder="Décrivez l'objectif et le périmètre de cette campagne...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Projet --}}
                                <div>
                                    <label for="project_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Projet <span class="text-red-500">*</span>
                                    </label>
                                    <select name="project_id" id="project_id"
                                        class="block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 @error('project_id') border-red-300 ring-red-200 @enderror"
                                        required>
                                        <option value="">Sélectionnez un projet</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}"
                                                {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                                ({{ $project->testScenarios->count() }} scénarios,
                                                {{ $project->testScenarios->sum(fn($s) => $s->testCases->count()) }} cas de test)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('project_id')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Dates --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                            Date de début
                                        </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200"
                                            value="{{ old('start_date') }}">
                                        @error('start_date')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                            Date de fin prévue
                                        </label>
                                        <input type="date" name="end_date" id="end_date"
                                            class="block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200"
                                            value="{{ old('end_date') }}">
                                        @error('end_date')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sélection des cas de test avec assignation --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                            <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-emerald-50 to-green-50">
                                <h3 class="text-xl font-semibold text-slate-800 flex items-center">
                                    <i class="fas fa-tasks mr-3 text-emerald-600"></i>
                                    Cas de test et assignation des testeurs <span class="text-red-500">*</span>
                                </h3>
                                <p class="text-sm text-slate-600 mt-2">
                                    Sélectionnez les cas de test et assignez-les à un ou plusieurs testeurs de votre équipe.
                                </p>
                            </div>
                            <div class="p-6">
                                {{-- Message par défaut --}}
                                <div id="no-project-message" class="text-center py-12">
                                    <div class="w-20 h-20 bg-gradient-to-r from-slate-100 to-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-clipboard-list text-3xl text-slate-400"></i>
                                    </div>
                                    <h4 class="text-lg font-medium text-slate-600 mb-2">Aucun projet sélectionné</h4>
                                    <p class="text-slate-500">Sélectionnez un projet pour voir les cas de test disponibles.</p>
                                </div>

                                {{-- Conteneurs pour chaque projet --}}
                                @foreach ($projects as $project)
                                    <div id="project-{{ $project->id }}-test-cases" class="project-test-cases hidden">
                                        {{-- Actions globales --}}
                                        <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                                            <div class="flex flex-wrap items-center gap-4">
                                                <button type="button"
                                                    class="select-all-project bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg transition-all duration-200 text-sm font-medium flex items-center"
                                                    data-project="{{ $project->id }}">
                                                    <i class="fas fa-check-double mr-2"></i>
                                                    Tout sélectionner
                                                </button>
                                                <button type="button"
                                                    class="deselect-all-project bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg transition-all duration-200 text-sm font-medium flex items-center"
                                                    data-project="{{ $project->id }}">
                                                    <i class="fas fa-times mr-2"></i>
                                                    Tout désélectionner
                                                </button>
                                            </div>

                                            {{-- Assignation globale --}}
                                            <div class="flex items-center gap-3">
                                                <label class="text-sm font-medium text-slate-700">Assigner à tous :</label>
                                                <select
                                                    class="assign-all-select px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                                    data-project="{{ $project->id }}">
                                                    <option value="">-- Choisir testeur --</option>
                                                    @foreach ($project->testers as $tester)
                                                        <option value="{{ $tester->id }}">{{ $tester->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button"
                                                    class="assign-all-button bg-emerald-100 hover:bg-emerald-200 text-emerald-700 p-2 rounded-lg transition-all duration-200"
                                                    data-project="{{ $project->id }}">
                                                    <i class="fas fa-user-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Compteur et recherche --}}
                                        <div class="mb-6 flex flex-col lg:flex-row gap-4">
                                            <div class="flex-1 relative">
                                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                                    <i class="fas fa-search text-slate-400"></i>
                                                </div>
                                                <input type="text"
                                                    class="search-test-cases block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200"
                                                    placeholder="Rechercher dans les cas de test..."
                                                    data-project="{{ $project->id }}">
                                            </div>
                                            <div class="flex items-center gap-2 text-sm font-medium text-slate-600 bg-slate-50 px-4 py-3 rounded-xl">
                                                <i class="fas fa-info-circle text-indigo-600"></i>
                                                <span class="selected-count-project" data-project="{{ $project->id }}">0</span> 
                                                cas de test sélectionnés
                                            </div>
                                        </div>

                                        {{-- Liste des cas de test --}}
                                        <div class="test-cases-list space-y-6 max-h-96 overflow-y-auto border border-slate-200 rounded-xl p-4 bg-slate-50"
                                            data-project="{{ $project->id }}">
                                            @foreach ($project->testScenarios as $scenario)
                                                @if ($scenario->testCases->count() > 0)
                                                    <div class="scenario-group bg-white rounded-lg shadow-sm border border-slate-200" data-scenario="{{ $scenario->id }}">
                                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 rounded-t-lg border-b border-blue-200">
                                                            <div class="flex items-center justify-between">
                                                                <h4 class="font-semibold text-slate-800 flex items-center text-lg">
                                                                    <i class="fas fa-layer-group mr-3 text-blue-600"></i>
                                                                    {{ $scenario->title }}
                                                                </h4>
                                                                <div class="flex items-center gap-4">
                                                                    <span class="text-sm text-slate-600 bg-blue-100 px-3 py-1 rounded-full">
                                                                        {{ $scenario->testCases->count() }} cas de test
                                                                    </span>
                                                                    <button type="button"
                                                                        class="toggle-scenario text-blue-600 hover:text-blue-800 p-2 hover:bg-blue-100 rounded-lg transition-all duration-200"
                                                                        data-scenario="{{ $scenario->id }}">
                                                                        <i class="fas fa-chevron-down transition-transform"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="scenario-test-cases p-4 space-y-4" data-scenario="{{ $scenario->id }}">
                                                            @foreach ($scenario->testCases as $testCase)
                                                                <div class="test-case-item bg-white border border-slate-200 rounded-lg p-6 hover:shadow-md transition-all duration-200"
                                                                    data-testcase-id="{{ $testCase->id }}"
                                                                    data-title="{{ strtolower($testCase->title) }}"
                                                                    data-module="{{ $testCase->module ? strtolower($testCase->module->name) : '' }}">

                                                                    <div class="flex flex-col lg:flex-row lg:items-start gap-6">
                                                                        {{-- Sélection et informations du cas de test --}}
                                                                        <div class="flex-1">
                                                                            <div class="flex items-start gap-4">
                                                                                <input type="checkbox"
                                                                                    name="test_cases[]"
                                                                                    value="{{ $testCase->id }}"
                                                                                    class="test-case-checkbox mt-2 h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded transition-all duration-200"
                                                                                    data-project="{{ $project->id }}"
                                                                                    data-testcase="{{ $testCase->id }}"
                                                                                    {{ in_array($testCase->id, old('test_cases', [])) ? 'checked' : '' }}>
                                                                                <div class="flex-1">
                                                                                    <h5 class="text-lg font-semibold text-slate-800 mb-2">
                                                                                        {{ $testCase->title }}
                                                                                    </h5>
                                                                                    @if ($testCase->module)
                                                                                        <div class="text-sm text-indigo-600 mb-2 flex items-center">
                                                                                            <i class="fas fa-cube mr-2"></i>
                                                                                            {{ $testCase->module->name }}
                                                                                        </div>
                                                                                    @endif
                                                                                    @if ($testCase->description)
                                                                                        <div class="text-sm text-slate-600 leading-relaxed">
                                                                                            {{ Str::limit($testCase->description, 200) }}
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        {{-- Assignation des testeurs --}}
                                                                        <div class="test-case-assignment" data-testcase="{{ $testCase->id }}">
                                                                            <div class="bg-gradient-to-r from-slate-50 to-gray-50 rounded-xl p-4 min-w-0 lg:min-w-80 border border-slate-200">
                                                                                <div class="flex items-center justify-between mb-4">
                                                                                    <label class="text-sm font-semibold text-slate-700 flex items-center">
                                                                                        <i class="fas fa-users mr-2 text-indigo-600"></i>
                                                                                        Testeurs assignés
                                                                                    </label>
                                                                                    <span class="assigned-count text-sm text-slate-500 bg-slate-100 px-2 py-1 rounded-full"
                                                                                        data-testcase="{{ $testCase->id }}">0 assigné(s)</span>
                                                                                </div>

                                                                                {{-- Liste des testeurs disponibles --}}
                                                                                <div class="space-y-2 max-h-32 overflow-y-auto">
                                                                                    @forelse ($project->testers as $tester)
                                                                                        <label class="flex items-center gap-3 p-3 hover:bg-white rounded-lg cursor-pointer transition-all duration-200 border border-transparent hover:border-slate-200">
                                                                                            <input type="checkbox"
                                                                                                name="test_case_assignments[{{ $testCase->id }}][]"
                                                                                                value="{{ $tester->id }}"
                                                                                                class="tester-assignment-checkbox h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded transition-all duration-200"
                                                                                                data-testcase="{{ $testCase->id }}"
                                                                                                data-tester="{{ $tester->id }}">
                                                                                            <div class="flex items-center min-w-0 flex-1">
                                                                                                <div class="w-8 h-8 bg-gradient-to-r from-indigo-100 to-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                                                                                    <i class="fas fa-user text-indigo-600 text-sm"></i>
                                                                                                </div>
                                                                                                <span class="text-slate-700 font-medium truncate">{{ $tester->name }}</span>
                                                                                            </div>
                                                                                        </label>
                                                                                    @empty
                                                                                        <div class="text-center py-4 text-slate-500">
                                                                                            <i class="fas fa-user-slash text-2xl mb-2"></i>
                                                                                            <p class="text-sm">Aucun testeur disponible</p>
                                                                                        </div>
                                                                                    @endforelse
                                                                                </div>

                                                                                {{-- Actions rapides --}}
                                                                                @if ($project->testers->count() > 0)
                                                                                    <div class="mt-4 pt-4 border-t border-slate-200">
                                                                                        <div class="flex items-center justify-between">
                                                                                            <button type="button"
                                                                                                class="assign-all-testers-to-case text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center"
                                                                                                data-testcase="{{ $testCase->id }}">
                                                                                                <i class="fas fa-check-double mr-2"></i>
                                                                                                Tous
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                class="unassign-all-testers-from-case text-sm text-slate-600 hover:text-slate-800 font-medium flex items-center"
                                                                                                data-testcase="{{ $testCase->id }}">
                                                                                                <i class="fas fa-times mr-2"></i>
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
                                    <p class="mt-4 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Colonne latérale --}}
                    <div class="space-y-6">
                        {{-- Résumé --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200 sticky top-6">
                            <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-purple-50 to-indigo-50">
                                <h3 class="text-xl font-semibold text-slate-800 flex items-center">
                                    <i class="fas fa-chart-pie mr-3 text-purple-600"></i>
                                    Résumé de la campagne
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Projet sélectionné :</span>
                                        <span class="text-sm font-semibold text-slate-800" id="selected-project-name">--</span>
                                    </div>
                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Scénarios disponibles :</span>
                                        <span class="text-sm font-semibold text-slate-800" id="available-scenarios">--</span>
                                    </div>
                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Cas de test disponibles :</span>
                                        <span class="text-sm font-semibold text-slate-800" id="available-test-cases">--</span>
                                    </div>
                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Cas de test sélectionnés :</span>
                                        <span class="text-sm font-bold text-indigo-600" id="selected-test-cases-count">0</span>
                                    </div>
                                    <div class="flex justify-between items-center py-3">
                                        <span class="text-sm font-medium text-slate-600">Assignations totales :</span>
                                        <span class="text-sm font-bold text-emerald-600" id="total-assignments">0</span>
                                    </div>
                                </div>

                                {{-- Répartition des testeurs --}}
                                <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                                    <div class="flex items-center mb-3">
                                        <i class="fas fa-users text-blue-600 mr-2"></i>
                                        <span class="text-sm font-semibold text-blue-800">Répartition des testeurs</span>
                                    </div>
                                    <div id="testers-workload" class="text-sm text-blue-700">
                                        <div class="text-center text-slate-500 py-3">
                                            <i class="fas fa-user-slash text-lg mb-1"></i>
                                            <p>Aucune assignation</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Indicateur de charge --}}
                                <div class="mt-4 p-4 bg-gradient-to-r from-amber-50 to-yellow-50 rounded-xl border border-amber-200">
                                    <div class="flex items-center mb-3">
                                        <i class="fas fa-clock text-amber-600 mr-2"></i>
                                        <span class="text-sm font-semibold text-amber-800">Charge estimée</span>
                                    </div>
                                    <div class="text-sm text-amber-700">
                                        <div class="flex justify-between items-center mb-1">
                                            <span>Pour 1 testeur :</span>
                                            <span class="font-semibold" id="estimated-duration">-- jours</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span>Avec assignations :</span>
                                            <span class="font-semibold" id="distributed-duration">-- jours</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                            <div class="p-6">
                                <div class="space-y-4">
                                    <button type="submit"
                                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center justify-center text-lg">
                                        <i class="fas fa-save mr-3"></i>
                                        Créer la campagne
                                    </button>

                                    <a href="{{ route('manager.campaigns.index') }}"
                                        class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-4 rounded-xl transition-all duration-200 flex items-center justify-center text-lg">
                                        <i class="fas fa-times mr-3"></i>
                                        Annuler
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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

            // Gestion du changement de projet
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

            function updateSummary(projectId = null) {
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
                estimatedDuration.textContent = '-- jours';
                distributedDuration.textContent = '-- jours';
                testersWorkload.innerHTML =
                    '<div class="text-center text-slate-500 py-3"><i class="fas fa-user-slash text-lg mb-1"></i><p>Aucune assignation</p></div>';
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
                estimatedDuration.textContent = estimatedDays > 0 ? `${estimatedDays} jours` : '-- jours';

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
                    distributedDuration.textContent = `${distributedDays} jours`;
                } else {
                    distributedDuration.textContent = '-- jours';
                }
            }

            function updateWorkloadDistribution() {
                const projectId = projectSelect.value;
                if (!projectId || !projectsData[projectId]) {
                    testersWorkload.innerHTML =
                        '<div class="text-center text-slate-500 py-3"><i class="fas fa-user-slash text-lg mb-1"></i><p>Aucune assignation</p></div>';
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
                        '<div class="text-center text-slate-500 py-3"><i class="fas fa-user-slash text-lg mb-1"></i><p>Aucune assignation</p></div>';
                    return;
                }

                const workloadHtml = Object.entries(workload)
                    .map(([name, count]) =>
                        `<div class="flex justify-between items-center py-1">
                            <span class="text-sm">${name}</span>
                            <span class="font-semibold text-blue-800">${count} cas</span>
                        </div>`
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
                        // Notification toast
                        showNotification('Veuillez sélectionner un testeur', 'warning');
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
                    showNotification('Assignations appliquées avec succès', 'success');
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
                    showNotification('Veuillez sélectionner au moins un cas de test.', 'error');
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

                // Animation de soumission
                const submitBtn = e.target.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Création en cours...';
                    submitBtn.disabled = true;
                }
            });

            // Notification system
            function showNotification(message, type = 'info') {
                // Créer l'élément de notification
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-xl shadow-lg transform translate-x-full transition-all duration-300`;
                
                switch(type) {
                    case 'success':
                        notification.classList.add('bg-emerald-100', 'text-emerald-800', 'border', 'border-emerald-200');
                        break;
                    case 'error':
                        notification.classList.add('bg-red-100', 'text-red-800', 'border', 'border-red-200');
                        break;
                    case 'warning':
                        notification.classList.add('bg-amber-100', 'text-amber-800', 'border', 'border-amber-200');
                        break;
                    default:
                        notification.classList.add('bg-blue-100', 'text-blue-800', 'border', 'border-blue-200');
                }
                
                notification.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} mr-3"></i>
                        <span class="font-medium">${message}</span>
                    </div>
                `;
                
                document.body.appendChild(notification);
                
                // Animer l'entrée
                setTimeout(() => {
                    notification.classList.remove('translate-x-full');
                }, 100);
                
                // Supprimer après 5 secondes
                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 5000);
            }

            // Initialiser l'affichage
            if (projectSelect.value) {
                const event = new Event('change');
                projectSelect.dispatchEvent(event);
            } else {
                updateCounts();
            }
        });
    </script>
</x-app-layout>