<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-edit mr-3"></i>
                                Modifier la Campagne de Test
                            </h1>
                            <p class="text-blue-100 text-lg">
                                {{ $campaign->name }}
                            </p>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('manager.campaigns.show', $campaign) }}"
                                class="bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                Voir la campagne
                            </a>
                            <a href="{{ route('manager.campaigns.index') }}"
                                class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Retour à mes campagnes
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statut de la campagne --}}
            @if($campaign->status !== 'planned')
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-amber-600 mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-amber-800">Campagne {{ $campaign->getStatusName() }}</h4>
                            <p class="text-amber-700 text-sm">
                                Les modifications sont limitées car la campagne n'est plus en phase de planification.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('manager.campaigns.update', $campaign) }}" class="space-y-6">
                @csrf
                @method('PUT')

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
                                        value="{{ old('name', $campaign->name) }}" 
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
                                        placeholder="Décrivez l'objectif et le périmètre de cette campagne...">{{ old('description', $campaign->description) }}</textarea>
                                    @error('description')
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Projet (lecture seule pour manager) --}}
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Projet
                                    </label>
                                    <div class="flex items-center p-4 bg-slate-50 rounded-xl border border-slate-200">
                                        <i class="fas fa-project-diagram text-indigo-600 mr-3"></i>
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $campaign->project->name }}</div>
                                            <div class="text-sm text-slate-600">
                                                {{ $campaign->project->testScenarios->count() }} scénarios, 
                                                {{ $campaign->project->testScenarios->sum(fn($s) => $s->testCases->count()) }} cas de test
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Dates --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">
                                            Date de début
                                        </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200"
                                            value="{{ old('start_date', $campaign->start_date?->format('Y-m-d')) }}">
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
                                            value="{{ old('end_date', $campaign->end_date?->format('Y-m-d')) }}">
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

                        {{-- Sélection des cas de test --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                            <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-emerald-50 to-green-50">
                                <h3 class="text-xl font-semibold text-slate-800 flex items-center">
                                    <i class="fas fa-tasks mr-3 text-emerald-600"></i>
                                    Cas de test sélectionnés <span class="text-red-500">*</span>
                                </h3>
                                <p class="text-sm text-slate-600 mt-2">
                                    Modifiez la sélection des cas de test pour cette campagne.
                                </p>
                            </div>
                            <div class="p-6">
                                {{-- Actions globales --}}
                                <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                                    <div class="flex flex-wrap items-center gap-4">
                                        <button type="button"
                                            class="select-all-button bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg transition-all duration-200 text-sm font-medium flex items-center">
                                            <i class="fas fa-check-double mr-2"></i>
                                            Tout sélectionner
                                        </button>
                                        <button type="button"
                                            class="deselect-all-button bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg transition-all duration-200 text-sm font-medium flex items-center">
                                            <i class="fas fa-times mr-2"></i>
                                            Tout désélectionner
                                        </button>
                                        <div class="text-sm text-slate-600 bg-white px-3 py-2 rounded-lg border border-slate-200">
                                            <span class="selected-count">{{ $campaign->testCases->count() }}</span> cas sélectionnés
                                        </div>
                                    </div>
                                </div>

                                {{-- Recherche --}}
                                <div class="mb-6">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-search text-slate-400"></i>
                                        </div>
                                        <input type="text" id="search-test-cases"
                                            class="block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200"
                                            placeholder="Rechercher dans les cas de test...">
                                    </div>
                                </div>

                                {{-- Liste des cas de test --}}
                                <div class="test-cases-list space-y-6 max-h-96 overflow-y-auto border border-slate-200 rounded-xl p-4 bg-slate-50">
                                    @foreach ($campaign->project->testScenarios as $scenario)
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

                                                            <div class="flex items-start gap-4">
                                                                <input type="checkbox"
                                                                    name="test_cases[]"
                                                                    value="{{ $testCase->id }}"
                                                                    class="test-case-checkbox mt-2 h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded transition-all duration-200"
                                                                    data-testcase="{{ $testCase->id }}"
                                                                    {{ in_array($testCase->id, old('test_cases', $campaign->testCases->pluck('id')->toArray())) ? 'checked' : '' }}>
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

                                                                    {{-- Afficher les assignations actuelles --}}
                                                                    @php
                                                                        $assignments = \DB::table('campaign_test_case_assignments')
                                                                            ->join('users', 'campaign_test_case_assignments.user_id', '=', 'users.id')
                                                                            ->where('campaign_id', $campaign->id)
                                                                            ->where('test_case_id', $testCase->id)
                                                                            ->pluck('users.name');
                                                                    @endphp

                                                                    @if($assignments->count() > 0)
                                                                        <div class="mt-3 flex items-center gap-2">
                                                                            <i class="fas fa-users text-emerald-600"></i>
                                                                            <span class="text-sm font-medium text-slate-600">Assigné à :</span>
                                                                            <div class="flex flex-wrap gap-2">
                                                                                @foreach($assignments as $assignedUser)
                                                                                    <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full text-xs font-medium">
                                                                                        {{ $assignedUser }}
                                                                                    </span>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    @endif

                                                                    {{-- Afficher les exécutions --}}
                                                                    @php
                                                                        $executions = $testCase->executions()
                                                                            ->where('campaign_id', $campaign->id)
                                                                            ->with('executor')
                                                                            ->latest('executed_at')
                                                                            ->limit(3)
                                                                            ->get();
                                                                    @endphp

                                                                    @if($executions->count() > 0)
                                                                        <div class="mt-3">
                                                                            <div class="flex items-center gap-2 mb-2">
                                                                                <i class="fas fa-history text-blue-600"></i>
                                                                                <span class="text-sm font-medium text-slate-600">Dernières exécutions :</span>
                                                                            </div>
                                                                            <div class="flex flex-wrap gap-2">
                                                                                @foreach($executions as $execution)
                                                                                    @php
                                                                                        $statusColors = [
                                                                                            'passed' => 'bg-emerald-100 text-emerald-700',
                                                                                            'failed' => 'bg-red-100 text-red-700',
                                                                                            'blocked' => 'bg-orange-100 text-orange-700',
                                                                                            'skipped' => 'bg-gray-100 text-gray-700'
                                                                                        ];
                                                                                        $statusIcons = [
                                                                                            'passed' => 'fa-check-circle',
                                                                                            'failed' => 'fa-times-circle',
                                                                                            'blocked' => 'fa-exclamation-circle',
                                                                                            'skipped' => 'fa-minus-circle'
                                                                                        ];
                                                                                    @endphp
                                                                                    <div class="text-xs {{ $statusColors[$execution->status] }} px-2 py-1 rounded-full flex items-center gap-1">
                                                                                        <i class="fas {{ $statusIcons[$execution->status] }}"></i>
                                                                                        {{ ucfirst($execution->status) }} - {{ $execution->executor->name }}
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                @error('test_cases')
                                    <p class="mt-4 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        {{-- Gestion des assignations --}}
                        @if($campaign->status === 'planned')
                            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                                <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-purple-50 to-indigo-50">
                                    <h3 class="text-xl font-semibold text-slate-800 flex items-center">
                                        <i class="fas fa-user-cog mr-3 text-purple-600"></i>
                                        Gestion des assignations
                                    </h3>
                                    <p class="text-sm text-slate-600 mt-2">
                                        Les assignations peuvent être modifiées séparément après la sauvegarde.
                                    </p>
                                </div>
                                <div class="p-6">
                                    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 rounded-xl p-4 border border-amber-200">
                                        <div class="flex items-center">
                                            <i class="fas fa-info-circle text-amber-600 mr-3"></i>
                                            <div>
                                                <h4 class="font-semibold text-amber-800">Information</h4>
                                                <p class="text-amber-700 text-sm">
                                                    Pour modifier les assignations des testeurs aux cas de test, 
                                                    utilisez la section "Assignations" dans la page de détail de la campagne.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Colonne latérale --}}
                    <div class="space-y-6">
                        {{-- Informations de la campagne --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200 sticky top-6">
                            <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-purple-50 to-indigo-50">
                                <h3 class="text-xl font-semibold text-slate-800 flex items-center">
                                    <i class="fas fa-chart-pie mr-3 text-purple-600"></i>
                                    Informations de la campagne
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    {{-- Statut --}}
                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Statut :</span>
                                        @php
                                            $statusColors = [
                                                'planned' => 'bg-blue-100 text-blue-700',
                                                'in_progress' => 'bg-yellow-100 text-yellow-700', 
                                                'completed' => 'bg-green-100 text-green-700'
                                            ];
                                        @endphp
                                        <span class="text-sm font-semibold px-3 py-1 rounded-full {{ $statusColors[$campaign->status] }}">
                                            {{ $campaign->getStatusName() }}
                                        </span>
                                    </div>

                                    {{-- Dates importantes --}}
                                    @if($campaign->created_at)
                                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                            <span class="text-sm font-medium text-slate-600">Créée le :</span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $campaign->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    @endif

                                    @if($campaign->started_at)
                                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                            <span class="text-sm font-medium text-slate-600">Démarrée le :</span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $campaign->started_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    @endif

                                    @if($campaign->completed_at)
                                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                            <span class="text-sm font-medium text-slate-600">Terminée le :</span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $campaign->completed_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    @endif

                                    {{-- Statistiques --}}
                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Total cas de test :</span>
                                        <span class="text-sm font-semibold text-slate-800">{{ $campaign->testCases->count() }}</span>
                                    </div>

                                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                                        <span class="text-sm font-medium text-slate-600">Cas sélectionnés :</span>
                                        <span class="text-sm font-bold text-indigo-600 selected-count">{{ $campaign->testCases->count() }}</span>
                                    </div>

                                    @php
                                        $executions = $campaign->executions;
                                        $totalAssignments = \DB::table('campaign_test_case_assignments')
                                            ->where('campaign_id', $campaign->id)
                                            ->count();
                                    @endphp

                                    <div class="flex justify-between items-center py-3">
                                        <span class="text-sm font-medium text-slate-600">Assignations totales :</span>
                                        <span class="text-sm font-bold text-emerald-600">{{ $totalAssignments }}</span>
                                    </div>
                                </div>

                                {{-- Progression --}}
                                @if($executions->count() > 0)
                                    <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                                        <div class="flex items-center mb-3">
                                            <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                                            <span class="text-sm font-semibold text-blue-800">Progression</span>
                                        </div>
                                        @php
                                            $executed = $executions->count();
                                            $total = $campaign->testCases->count();
                                            $percentage = $total > 0 ? round(($executed / $total) * 100, 1) : 0;
                                        @endphp
                                        <div class="text-sm text-blue-700">
                                            <div class="flex justify-between items-center mb-2">
                                                <span>Exécutés :</span>
                                                <span class="font-semibold">{{ $executed }}/{{ $total }} ({{ $percentage }}%)</span>
                                            </div>
                                            <div class="w-full bg-blue-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                            <div class="p-6">
                                <div class="space-y-4">
                                    <button type="submit"
                                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold px-6 py-4 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center justify-center text-lg">
                                        <i class="fas fa-save mr-3"></i>
                                        Sauvegarder les modifications
                                    </button>

                                    <a href="{{ route('manager.campaigns.show', $campaign) }}"
                                        class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-4 rounded-xl transition-all duration-200 flex items-center justify-center text-lg">
                                        <i class="fas fa-times mr-3"></i>
                                        Annuler
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Actions de la campagne --}}
                        @if($campaign->status === 'planned')
                            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                                <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-emerald-50 to-green-50">
                                    <h3 class="text-lg font-semibold text-slate-800 flex items-center">
                                        <i class="fas fa-play mr-3 text-emerald-600"></i>
                                        Actions de la campagne
                                    </h3>
                                </div>
                                <div class="p-6">
                                    <form method="POST" action="{{ route('manager.campaigns.start', $campaign) }}" class="mb-4">
                                        @csrf
                                        <button type="submit" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir démarrer cette campagne ?')"
                                            class="w-full bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white font-semibold px-4 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center justify-center">
                                            <i class="fas fa-play mr-2"></i>
                                            Démarrer la campagne
                                        </button>
                                    </form>
                                    
                                    <p class="text-xs text-slate-600 text-center">
                                        Une fois démarrée, la campagne passera en mode "En cours"
                                    </p>
                                </div>
                            </div>
                        @elseif($campaign->status === 'in_progress')
                            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                                <div class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-amber-50 to-orange-50">
                                    <h3 class="text-lg font-semibold text-slate-800 flex items-center">
                                        <i class="fas fa-stop mr-3 text-amber-600"></i>
                                        Actions de la campagne
                                    </h3>
                                </div>
                                <div class="p-6">
                                    <form method="POST" action="{{ route('manager.campaigns.close', $campaign) }}" class="mb-4">
                                        @csrf
                                        <button type="submit" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir clôturer cette campagne ?')"
                                            class="w-full bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-semibold px-4 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center justify-center">
                                            <i class="fas fa-stop mr-2"></i>
                                            Clôturer la campagne
                                        </button>
                                    </form>
                                    
                                    <p class="text-xs text-slate-600 text-center">
                                        La campagne sera marquée comme terminée
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- Actions dangereuses --}}
                        @if($campaign->status === 'planned')
                            <div class="bg-white rounded-xl shadow-lg border border-red-200">
                                <div class="px-6 py-4 border-b border-red-200 bg-gradient-to-r from-red-50 to-pink-50">
                                    <h3 class="text-lg font-semibold text-slate-800 flex items-center">
                                        <i class="fas fa-exclamation-triangle mr-3 text-red-600"></i>
                                        Zone de danger
                                    </h3>
                                </div>
                                <div class="p-6">
                                    <form method="POST" action="{{ route('manager.campaigns.destroy', $campaign) }}" 
                                        onsubmit="return confirm('Êtes-vous absolument sûr de vouloir supprimer cette campagne ? Cette action est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-semibold px-4 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center justify-center">
                                            <i class="fas fa-trash mr-2"></i>
                                            Supprimer la campagne
                                        </button>
                                    </form>
                                    
                                    <p class="text-xs text-slate-600 text-center mt-3">
                                        Cette action supprimera définitivement la campagne
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .scenario-test-cases.collapsed {
            display: none;
        }

        .toggle-scenario.collapsed i {
            transform: rotate(-90deg);
        }

        .test-case-item {
            transition: all 0.2s ease;
        }

        .test-case-item:hover {
            transform: translateY(-1px);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectedCountElements = document.querySelectorAll('.selected-count');

            // Fonction pour mettre à jour les compteurs
            function updateCounts() {
                const checkedTestCases = document.querySelectorAll('.test-case-checkbox:checked');
                const count = checkedTestCases.length;
                
                selectedCountElements.forEach(el => {
                    el.textContent = count;
                });
            }

            // Gestion de la recherche
            const searchInput = document.getElementById('search-test-cases');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    const testCaseItems = document.querySelectorAll('.test-case-item');
                    const scenarioGroups = document.querySelectorAll('.scenario-group');

                    testCaseItems.forEach(item => {
                        const title = item.dataset.title || '';
                        const module = item.dataset.module || '';
                        const matches = title.includes(query) || module.includes(query);

                        item.style.display = matches ? 'block' : 'none';
                    });

                    // Masquer les groupes de scénarios vides
                    scenarioGroups.forEach(group => {
                        const visibleItems = group.querySelectorAll('.test-case-item:not([style*="display: none"])');
                        group.style.display = visibleItems.length > 0 ? 'block' : 'none';
                    });
                });
            }

            // Toggle des scénarios
            document.addEventListener('click', function(e) {
                if (e.target.closest('.toggle-scenario')) {
                    const btn = e.target.closest('.toggle-scenario');
                    const scenarioId = btn.dataset.scenario;
                    const testCases = document.querySelector(`.scenario-test-cases[data-scenario="${scenarioId}"]`);
                    
                    if (testCases) {
                        testCases.classList.toggle('collapsed');
                        btn.classList.toggle('collapsed');
                    }
                }
            });

            // Bouton "Tout sélectionner"
            document.querySelector('.select-all-button')?.addEventListener('click', function() {
                const checkboxes = document.querySelectorAll('.test-case-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = true;
                });
                updateCounts();
                showNotification('Tous les cas de test ont été sélectionnés', 'success');
            });

            // Bouton "Tout désélectionner"
            document.querySelector('.deselect-all-button')?.addEventListener('click', function() {
                const checkboxes = document.querySelectorAll('.test-case-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                updateCounts();
                showNotification('Tous les cas de test ont été désélectionnés', 'info');
            });

            // Écouter les changements sur les checkboxes
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('test-case-checkbox')) {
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

                // Animation de soumission
                const submitBtn = e.target.querySelector('button[type="submit"]');
                if (submitBtn && submitBtn.closest('form') === e.target) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Sauvegarde en cours...';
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
                
                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-exclamation-circle', 
                    warning: 'fa-exclamation-triangle',
                    info: 'fa-info-circle'
                };
                
                notification.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas ${icons[type]} mr-3"></i>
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
                        if (document.body.contains(notification)) {
                            document.body.removeChild(notification);
                        }
                    }, 300);
                }, 5000);
            }

            // Initialiser les compteurs
            updateCounts();

            // Animation d'entrée progressive des éléments
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            // Observer les éléments avec animation
            document.querySelectorAll('.test-case-item, .scenario-group').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });

        // Gestion des formulaires de confirmation
        document.addEventListener('submit', function(e) {
            const form = e.target;
            
            // Actions de démarrage/arrêt avec animation
            if (form.action.includes('/start') || form.action.includes('/close')) {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Traitement...';
                    btn.disabled = true;
                }
            }
            
            // Action de suppression avec animation
            if (form.action.includes('/destroy') && form.method.toUpperCase() === 'POST') {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Suppression...';
                    btn.disabled = true;
                }
            }
        });
    </script>
</x-app-layout>