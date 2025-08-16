<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-800 to-indigo-800 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    @switch($execution->status)
                                        @case('passed')
                                            <i class="fas fa-check-circle text-green-400"></i>
                                        @break

                                        @case('failed')
                                            <i class="fas fa-times-circle text-red-400"></i>
                                        @break

                                        @case('blocked')
                                            <i class="fas fa-ban text-yellow-400"></i>
                                        @break

                                        @case('skipped')
                                            <i class="fas fa-forward text-blue-400"></i>
                                        @break

                                        @default
                                            <i class="fas fa-play-circle text-white"></i>
                                    @endswitch
                                </div>
                                Détails de l'Exécution (Admin)
                            </h1>
                            <p class="text-purple-100 mb-3">
                                Cas de test: {{ $execution->testCase->title }}
                            </p>

                            {{-- Badge du statut --}}
                            <div class="flex items-center gap-3">
                                @switch($execution->status)
                                    @case('passed')
                                        <span
                                            class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold flex items-center">
                                            <i class="fas fa-check-circle mr-2"></i>Réussie
                                        </span>
                                    @break

                                    @case('failed')
                                        <span
                                            class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold flex items-center">
                                            <i class="fas fa-times-circle mr-2"></i>Échouée
                                        </span>
                                    @break

                                    @case('blocked')
                                        <span
                                            class="bg-orange-500 text-white px-4 py-2 rounded-full text-sm font-bold flex items-center">
                                            <i class="fas fa-ban mr-2"></i>Bloquée
                                        </span>
                                    @break

                                    @case('skipped')
                                        <span
                                            class="bg-gray-500 text-white px-4 py-2 rounded-full text-sm font-bold flex items-center">
                                            <i class="fas fa-forward mr-2"></i>Ignorée
                                        </span>
                                    @break
                                @endswitch

                                <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs font-medium">
                                    ID #{{ $execution->id }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3">
                            <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-sm">
                                            {{ $execution->executed_at->format('d/m/Y à H:i') }}</div>
                                        <div class="text-purple-100 text-xs">Date d'exécution</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('admin.executions.index') }}"
                                    class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center border border-white/20">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Retour
                                </a>

                                <a href="{{ route('admin.executions.edit', $execution->id) }}"
                                    class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center border border-white/20">
                                    <i class="fas fa-edit mr-2"></i>
                                    Modifier
                                </a>

                                <a href="{{ route('admin.executions.create', ['test_case_id' => $execution->test_case_id, 'campaign_id' => $execution->campaign_id]) }}"
                                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
                                    <i class="fas fa-redo mr-2"></i>
                                    Ré-exécuter
                                </a>

                                <button onclick="confirmDelete({{ $execution->id }}, '{{ $execution->testCase->title }}')"
                                    class="bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
                                    <i class="fas fa-trash mr-2"></i>
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations générales --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                {{-- Informations du cas de test --}}
                <div class="lg:col-span-2 bg-white rounded-lg shadow-md border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 bg-blue-50">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-list-check text-white text-sm"></i>
                            </div>
                            Informations du Test
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center gap-4 text-gray-600 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-purple-100 rounded-md flex items-center justify-center">
                                        <i class="fas fa-folder text-purple-600 text-xs"></i>
                                    </div>
                                    <span class="font-medium">{{ $execution->testCase->scenario->project->name }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-indigo-100 rounded-md flex items-center justify-center">
                                        <i class="fas fa-bookmark text-indigo-600 text-xs"></i>
                                    </div>
                                    <span class="font-medium">{{ $execution->testCase->scenario->title }}</span>
                                </div>
                            </div>

                            @if ($execution->campaign)
                                <div class="flex items-center gap-2 text-sm">
                                    <div class="w-6 h-6 bg-green-100 rounded-md flex items-center justify-center">
                                        <i class="fas fa-rocket text-green-600 text-xs"></i>
                                    </div>
                                    <span class="text-gray-700">Campagne: <span
                                            class="font-medium">{{ $execution->campaign->name }}</span></span>
                                </div>
                            @endif

                            @if ($execution->testCase->description)
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                                        <i class="fas fa-file-alt text-blue-600 mr-2"></i>
                                        Description du cas de test
                                    </h4>
                                    <p class="text-gray-700 text-sm">{{ $execution->testCase->description }}</p>
                                </div>
                            @endif

                            @if ($execution->testCase->preconditions)
                                <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                                    <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                                        <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                                        Préconditions
                                    </h4>
                                    <p class="text-orange-800 text-sm">{{ $execution->testCase->preconditions }}</p>
                                </div>
                            @endif

                            @if ($execution->testCase->expected_result)
                                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                    <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                                        <i class="fas fa-bullseye text-green-600 mr-2"></i>
                                        Résultat attendu global
                                    </h4>
                                    <p class="text-green-800 text-sm">{{ $execution->testCase->expected_result }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Statistiques et informations d'exécution --}}
                <div class="space-y-6">
                    {{-- Statistiques --}}
                    <div class="bg-white rounded-lg shadow-md border border-gray-200">
                        <div class="px-4 py-3 border-b border-gray-200 bg-purple-50">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                                <div class="w-6 h-6 bg-purple-600 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-chart-pie text-white text-xs"></i>
                                </div>
                                Statistiques
                            </h3>
                        </div>

                        <div class="p-4">
                            @if ($execution->stepExecutions->count() > 0)
                                <div class="space-y-3">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="text-center p-2 bg-green-50 rounded border border-green-200">
                                            <div class="text-lg font-bold text-green-600">
                                                {{ $execution->stepExecutions->where('status', 'passed')->count() }}
                                            </div>
                                            <div class="text-xs text-green-700">Réussies</div>
                                        </div>
                                        <div class="text-center p-2 bg-red-50 rounded border border-red-200">
                                            <div class="text-lg font-bold text-red-600">
                                                {{ $execution->stepExecutions->where('status', 'failed')->count() }}
                                            </div>
                                            <div class="text-xs text-red-700">Échouées</div>
                                        </div>
                                        <div class="text-center p-2 bg-orange-50 rounded border border-orange-200">
                                            <div class="text-lg font-bold text-orange-600">
                                                {{ $execution->stepExecutions->where('status', 'blocked')->count() }}
                                            </div>
                                            <div class="text-xs text-orange-700">Bloquées</div>
                                        </div>
                                        <div class="text-center p-2 bg-gray-50 rounded border border-gray-200">
                                            <div class="text-lg font-bold text-gray-600">
                                                {{ $execution->stepExecutions->where('status', 'skipped')->count() }}
                                            </div>
                                            <div class="text-xs text-gray-700">Ignorées</div>
                                        </div>
                                    </div>

                                    @php
                                        $totalSteps = $execution->stepExecutions->count();
                                        $passedSteps = $execution->stepExecutions->where('status', 'passed')->count();
                                        $successRate =
                                            $totalSteps > 0 ? round(($passedSteps / $totalSteps) * 100, 1) : 0;
                                    @endphp

                                    <div class="mt-3 p-3 bg-gray-50 rounded border">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-medium text-gray-700">Taux de réussite</span>
                                            <span class="text-sm font-bold text-purple-600">{{ $successRate }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-purple-500 h-2 rounded-full transition-all duration-500"
                                                style="width: {{ $successRate }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="text-gray-500 text-sm">
                                        <i class="fas fa-info-circle mb-2"></i>
                                        <p>Aucune étape détaillée</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Informations d'exécution --}}
                    <div class="bg-white rounded-lg shadow-md border border-gray-200">
                        <div class="px-4 py-3 border-b border-gray-200 bg-indigo-50">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                                <div class="w-6 h-6 bg-indigo-600 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-info-circle text-white text-xs"></i>
                                </div>
                                Détails
                            </h3>
                        </div>

                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Exécuteur</span>
                                <span class="text-sm text-gray-900">{{ $execution->executor->name }}</span>
                            </div>

                            @if ($execution->execution_time)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                    <span class="text-sm font-medium text-gray-700">Temps total</span>
                                    <span class="text-sm text-gray-900">{{ $execution->execution_time }} min</span>
                                </div>
                            @endif

                            @if ($execution->environment_info)
                                <div class="p-2 bg-gray-50 rounded">
                                    <span class="text-sm font-medium text-gray-700 block mb-1">Environnement</span>
                                    <pre class="text-xs text-gray-600 whitespace-pre-wrap">{{ $execution->environment_info }}</pre>
                                </div>
                            @endif

                            @if ($execution->bugs && $execution->bugs->count() > 0)
                                <div class="p-2 bg-red-50 border border-red-200 rounded">
                                    <span class="text-sm font-medium text-red-700 block mb-1">Bugs signalés</span>
                                    <span class="text-sm font-bold text-red-800">{{ $execution->bugs->count() }}
                                        bug(s)</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Informations admin supplémentaires --}}
                    <div class="bg-white rounded-lg shadow-md border border-gray-200">
                        <div class="px-4 py-3 border-b border-gray-200 bg-yellow-50">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                                <div class="w-6 h-6 bg-yellow-600 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-user-cog text-white text-xs"></i>
                                </div>
                                Gestion Admin
                            </h3>
                        </div>

                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Créée le</span>
                                <span class="text-sm text-gray-900">{{ $execution->created_at->format('d/m/Y H:i') }}</span>
                            </div>

                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Modifiée le</span>
                                <span class="text-sm text-gray-900">{{ $execution->updated_at->format('d/m/Y H:i') }}</span>
                            </div>

                            @if ($execution->testCase->scenario->project->created_by)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                    <span class="text-sm font-medium text-gray-700">Manager du projet</span>
                                    <span class="text-sm text-gray-900">{{ $execution->testCase->scenario->project->creator->name ?? 'N/A' }}</span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-700">Rôle exécuteur</span>
                                <span class="text-sm text-gray-900 capitalize">
                                    @switch($execution->executor->role)
                                        @case('admin') Administrateur @break
                                        @case('manager') Manager @break  
                                        @case('testeur_junior') Testeur Junior @break
                                        @default {{ $execution->executor->role }}
                                    @endswitch
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notes globales --}}
            @if ($execution->notes)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200 bg-yellow-50">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-yellow-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-sticky-note text-white text-sm"></i>
                            </div>
                            Notes Globales
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $execution->notes }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Détails des étapes --}}
            @if ($execution->stepExecutions->count() > 0)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-tasks text-white text-sm"></i>
                            </div>
                            Résultats par Étape
                            <span class="ml-3 bg-green-200 text-green-800 px-2 py-1 rounded-full text-xs font-bold">
                                {{ $execution->stepExecutions->count() }} étapes
                            </span>
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-6">
                            @foreach ($execution->stepExecutions as $stepExecution)
                                <div
                                    class="relative border rounded-lg p-6 step-card transition-all duration-300 
                                    @switch($stepExecution->status)
                                        @case('passed') border-green-500 bg-green-50 @break
                                        @case('failed') border-red-500 bg-red-50 @break
                                        @case('blocked') border-orange-500 bg-orange-50 @break
                                        @case('skipped') border-blue-500 bg-blue-50 @break
                                        @default border-gray-200 @endswitch">

                                    <div class="absolute -top-3 left-6">
                                        <div
                                            class="w-12 h-12 rounded-lg font-bold text-lg flex items-center justify-center shadow-md
                                            @switch($stepExecution->status)
                                                @case('passed') bg-green-600 text-white @break
                                                @case('failed') bg-red-600 text-white @break
                                                @case('blocked') bg-orange-600 text-white @break
                                                @case('skipped') bg-blue-600 text-white @break
                                                @default bg-gray-600 text-white @endswitch">
                                            {{ $stepExecution->step_number }}
                                        </div>
                                    </div>

                                    <div class="ml-6 mt-6">
                                        {{-- Statut et temps --}}
                                        <div class="flex flex-wrap items-center justify-between mb-4">
                                            <div class="flex items-center gap-3">
                                                @switch($stepExecution->status)
                                                    @case('passed')
                                                        <span
                                                            class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-bold flex items-center">
                                                            <i class="fas fa-check-circle mr-1"></i>Réussie
                                                        </span>
                                                    @break

                                                    @case('failed')
                                                        <span
                                                            class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-bold flex items-center">
                                                            <i class="fas fa-times-circle mr-1"></i>Échouée
                                                        </span>
                                                    @break

                                                    @case('blocked')
                                                        <span
                                                            class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-bold flex items-center">
                                                            <i class="fas fa-ban mr-1"></i>Bloquée
                                                        </span>
                                                    @break

                                                    @case('skipped')
                                                        <span
                                                            class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold flex items-center">
                                                            <i class="fas fa-forward mr-1"></i>Ignorée
                                                        </span>
                                                    @break
                                                @endswitch
                                            </div>

                                            @if ($stepExecution->execution_time)
                                                <span
                                                    class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-medium">
                                                    <i
                                                        class="fas fa-clock mr-1"></i>{{ $stepExecution->execution_time }}
                                                    min
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Détails de l'étape du cas de test --}}
                                        @php
                                            $testStep = $execution->testCase->steps
                                                ->where('step_number', $stepExecution->step_number)
                                                ->first();
                                        @endphp

                                        @if ($testStep)
                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                                    <h4 class="text-sm font-bold text-gray-800 mb-2 flex items-center">
                                                        <i class="fas fa-play-circle text-blue-600 mr-2"></i>
                                                        Action à effectuer
                                                    </h4>
                                                    <p class="text-gray-700 text-sm">{{ $testStep->action }}</p>
                                                </div>

                                                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                                    <h4 class="text-sm font-bold text-gray-800 mb-2 flex items-center">
                                                        <i class="fas fa-bullseye text-green-600 mr-2"></i>
                                                        Résultat attendu
                                                    </h4>
                                                    <p class="text-gray-700 text-sm">{{ $testStep->expected_result }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Résultat obtenu --}}
                                        @if ($stepExecution->actual_result)
                                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                                <h4 class="text-sm font-bold text-gray-800 mb-2 flex items-center">
                                                    <i class="fas fa-clipboard-check text-purple-600 mr-2"></i>
                                                    Résultat obtenu
                                                </h4>
                                                <p class="text-gray-700 text-sm whitespace-pre-wrap">
                                                    {{ $stepExecution->actual_result }}</p>
                                            </div>
                                        @endif

                                        {{-- Problèmes rencontrés --}}
                                        @if ($stepExecution->issues && in_array($stepExecution->status, ['failed', 'blocked']))
                                            <div class="bg-red-50 p-4 rounded-lg border border-red-200 mb-4">
                                                <h4 class="text-sm font-bold text-red-800 mb-2 flex items-center">
                                                    <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                                    Problèmes rencontrés
                                                </h4>
                                                <p class="text-red-800 text-sm whitespace-pre-wrap">
                                                    {{ $stepExecution->issues }}</p>
                                            </div>
                                        @endif

                                        {{-- Notes --}}
                                        @if ($stepExecution->notes)
                                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 mb-4">
                                                <h4 class="text-sm font-bold text-gray-800 mb-2 flex items-center">
                                                    <i class="fas fa-comment text-blue-600 mr-2"></i>
                                                    Notes
                                                </h4>
                                                <p class="text-gray-700 text-sm whitespace-pre-wrap">
                                                    {{ $stepExecution->notes }}</p>
                                            </div>
                                        @endif

                                        {{-- Captures d'écran --}}
                                        @if ($stepExecution->hasAttachments())
                                            <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200">
                                                <h4 class="text-sm font-bold text-gray-800 mb-3 flex items-center">
                                                    <i class="fas fa-images text-indigo-600 mr-2"></i>
                                                    Captures d'écran ({{ $stepExecution->attachments_count }})
                                                </h4>

                                                @if (count($stepExecution->attachment_urls) > 0)
                                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                                        @foreach ($stepExecution->attachment_urls as $index => $imageUrl)
                                                            <div class="relative group cursor-pointer"
                                                                onclick="openImageModal('{{ $imageUrl }}', 'Étape {{ $stepExecution->step_number }} - Image {{ $index + 1 }}')">
                                                                <div
                                                                    class="aspect-square bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                                                    <img src="{{ $imageUrl }}"
                                                                        alt="Capture étape {{ $stepExecution->step_number }}"
                                                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                                                                        onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-gray-100 text-gray-500\'><i class=\'fas fa-image-slash\'></i><br><small>Image non trouvée</small></div>'">
                                                                </div>
                                                                <div
                                                                    class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-opacity duration-200 rounded-lg flex items-center justify-center">
                                                                    <i
                                                                        class="fas fa-expand text-white text-lg opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                                                </div>
                                                                <div
                                                                    class="absolute bottom-1 left-1 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                                                    {{ $index + 1 }}
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div
                                                        class="bg-gray-50 p-3 rounded border text-center text-sm text-gray-500">
                                                        <i
                                                            class="fas fa-exclamation-triangle text-yellow-500 mb-1"></i>
                                                        <p>Images non accessibles ou corrompues</p>
                                                        @if (config('app.debug'))
                                                            <small class="text-xs">Raw:
                                                                {{ json_encode($stepExecution->attachments) }}</small>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <div
                                                class="bg-gray-50 p-3 rounded border text-center text-sm text-gray-500">
                                                <i class="fas fa-image text-gray-400 mb-1"></i>
                                                <p>Aucune capture d'écran</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- Bugs signalés --}}
            @if ($execution->bugs && $execution->bugs->count() > 0)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200 bg-red-50">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-bug text-white text-sm"></i>
                            </div>
                            Bugs Signalés (Admin)
                            <span class="ml-3 bg-red-200 text-red-800 px-2 py-1 rounded-full text-xs font-bold">
                                {{ $execution->bugs->count() }} bug(s)
                            </span>
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse ($execution->bugs as $bug)
                                <div class="border border-red-200 rounded-lg p-4 bg-red-50">
                                    <div class="flex items-start justify-between mb-3">
                                        <div>
                                            <h4 class="text-lg font-bold text-red-800 mb-1">{{ $bug->title }}</h4>
                                            <div class="flex items-center gap-3 text-sm">
                                                <span class="flex items-center gap-1">
                                                    <i class="fas fa-flag text-red-600"></i>
                                                    <span class="font-medium">Bug #{{ $bug->id }}</span>
                                                </span>

                                                @if ($bug->severity)
                                                    <span class="flex items-center gap-1">
                                                        <i class="fas fa-exclamation-triangle text-orange-600"></i>
                                                        <span
                                                            class="font-medium capitalize 
                                                @switch($bug->severity)
                                                    @case('critical') text-red-700 @break
                                                    @case('high') text-orange-700 @break
                                                    @case('medium') text-yellow-700 @break
                                                    @case('low') text-green-700 @break
                                                @endswitch">
                                                            {{ ucfirst($bug->severity) }}
                                                        </span>
                                                    </span>
                                                @endif

                                                @if ($bug->status)
                                                    <span class="flex items-center gap-1">
                                                        <i class="fas fa-info-circle text-blue-600"></i>
                                                        <span
                                                            class="font-medium capitalize text-blue-700">{{ ucfirst(str_replace('_', ' ', $bug->status)) }}</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            @switch($bug->severity)
                                                @case('critical')
                                                    <span
                                                        class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                                        CRITIQUE
                                                    </span>
                                                @break

                                                @case('high')
                                                    <span
                                                        class="bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                                        ÉLEVÉE
                                                    </span>
                                                @break

                                                @case('medium')
                                                    <span
                                                        class="bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                                        MOYENNE
                                                    </span>
                                                @break

                                                @case('low')
                                                    <span
                                                        class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                                        FAIBLE
                                                    </span>
                                                @break
                                            @endswitch
                                        </div>
                                    </div>

                                    @if ($bug->description)
                                        <div class="bg-white p-3 rounded border border-red-200 mb-3">
                                            <h5 class="text-sm font-medium text-gray-800 mb-1">Description:</h5>
                                            <p class="text-gray-700 text-sm whitespace-pre-wrap">
                                                {{ $bug->description }}</p>
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-4 text-xs text-gray-600">
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-user text-purple-500"></i>
                                            Signalé par
                                            {{ $bug->reporter ? $bug->reporter->name : 'Utilisateur inconnu' }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-clock text-blue-500"></i>
                                            {{ $bug->created_at ? $bug->created_at->format('d/m/Y à H:i') : 'Date inconnue' }}
                                        </span>
                                        @if ($bug->assignee)
                                            <span class="flex items-center gap-1">
                                                <i class="fas fa-user-tag text-green-500"></i>
                                                Assigné à {{ $bug->assignee->name }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Actions admin sur le bug --}}
                                    <div class="mt-3 pt-3 border-t border-red-200">
                                        <div class="flex gap-2">
                                            @if(Route::has('admin.bugs.show'))
                                                <a href="{{ route('admin.bugs.show', $bug) }}" 
                                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center">
                                                    <i class="fas fa-eye mr-1"></i>Détails
                                                </a>
                                            @endif
                                            
                                            @if(Route::has('admin.bugs.edit'))
                                                <a href="{{ route('admin.bugs.edit', $bug) }}" 
                                                   class="bg-orange-600 hover:bg-orange-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center">
                                                    <i class="fas fa-edit mr-1"></i>Modifier
                                                </a>
                                            @endif

                                            @if ($bug->status === 'open')
                                                <button onclick="changeBugStatus({{ $bug->id }}, 'in_progress')"
                                                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center">
                                                    <i class="fas fa-play mr-1"></i>En cours
                                                </button>
                                            @endif

                                            @if (in_array($bug->status, ['open', 'in_progress']))
                                                <button onclick="changeBugStatus({{ $bug->id }}, 'resolved')"
                                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium flex items-center">
                                                    <i class="fas fa-check mr-1"></i>Résoudre
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-gray-500">
                                    <i class="fas fa-info-circle mb-2"></i>
                                    <p>Aucun bug signalé pour cette exécution</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        <span class="text-green-800 font-medium">Aucun bug signalé pour cette exécution</span>
                    </div>
                </div>
            @endif

            {{-- Actions rapides --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-gray-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tools text-white text-sm"></i>
                        </div>
                        Actions Admin
                    </h2>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        {{-- Ré-exécuter --}}
                        <a href="{{ route('admin.executions.create', ['test_case_id' => $execution->test_case_id, 'campaign_id' => $execution->campaign_id]) }}"
                            class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-3 rounded-lg transition-colors flex items-center justify-center shadow-sm">
                            <i class="fas fa-redo mr-2"></i>
                            Ré-exécuter
                        </a>

                        {{-- Modifier --}}
                        <a href="{{ route('admin.executions.edit', $execution->id) }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-lg transition-colors flex items-center justify-center shadow-sm">
                            <i class="fas fa-edit mr-2"></i>
                            Modifier
                        </a>

                        {{-- Voir le cas de test --}}
                        <a href="{{ route('admin.test-cases.show', $execution->test_case_id) }}"
                            class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-4 py-3 rounded-lg transition-colors flex items-center justify-center shadow-sm">
                            <i class="fas fa-list-check mr-2"></i>
                            Voir le Test
                        </a>

                        {{-- Cloner --}}
                        <a href="{{ route('executions.clone', $execution) }}"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-3 rounded-lg transition-colors flex items-center justify-center shadow-sm">
                            <i class="fas fa-copy mr-2"></i>
                            Cloner
                        </a>

                        {{-- Exporter en PDF --}}
                        <button onclick="window.print()"
                            class="bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-3 rounded-lg transition-colors flex items-center justify-center shadow-sm">
                            <i class="fas fa-file-pdf mr-2"></i>
                            Exporter PDF
                        </button>
                    </div>

                    
                </div>
            </div>

            {{-- Timeline rapide --}}
            @if ($execution->stepExecutions->count() > 0)
                <div class="bg-white rounded-lg shadow-md border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 bg-indigo-50">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-timeline text-white text-sm"></i>
                            </div>
                            Progression Visuelle
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center gap-1 flex-wrap">
                                @foreach ($execution->stepExecutions->sortBy('step_number') as $index => $stepExecution)
                                    <div class="relative group">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-sm font-bold shadow-sm
                                        @switch($stepExecution->status)
                                            @case('passed') bg-green-500 @break
                                            @case('failed') bg-red-500 @break
                                            @case('blocked') bg-orange-500 @break
                                            @case('skipped') bg-gray-400 @break
                                        @endswitch"
                                            title="Étape {{ $stepExecution->step_number }} - {{ ucfirst($stepExecution->status) }}">
                                            {{ $stepExecution->step_number }}
                                        </div>

                                        {{-- Tooltip --}}
                                        <div
                                            class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-800 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-10">
                                            Étape {{ $stepExecution->step_number }}:
                                            @switch($stepExecution->status)
                                                @case('passed')
                                                    Réussie
                                                @break

                                                @case('failed')
                                                    Échouée
                                                @break

                                                @case('blocked')
                                                    Bloquée
                                                @break

                                                @case('skipped')
                                                    Ignorée
                                                @break
                                            @endswitch
                                            @if ($stepExecution->execution_time)
                                                - {{ $stepExecution->execution_time }}min
                                            @endif
                                        </div>
                                    </div>

                                    @if (!$loop->last)
                                        <div class="w-4 h-0.5 bg-gray-300"></div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 flex justify-center">
                            <div class="flex items-center gap-6 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-green-500 rounded"></div>
                                    <span class="text-gray-700">Réussie
                                        ({{ $execution->stepExecutions->where('status', 'passed')->count() }})</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-red-500 rounded"></div>
                                    <span class="text-gray-700">Échouée
                                        ({{ $execution->stepExecutions->where('status', 'failed')->count() }})</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-orange-500 rounded"></div>
                                    <span class="text-gray-700">Bloquée
                                        ({{ $execution->stepExecutions->where('status', 'blocked')->count() }})</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-gray-400 rounded"></div>
                                    <span class="text-gray-700">Ignorée
                                        ({{ $execution->stepExecutions->where('status', 'skipped')->count() }})</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal pour afficher les images --}}
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-4xl max-h-full">
            <button onclick="closeImageModal()"
                class="absolute top-4 right-4 text-white hover:text-gray-300 text-2xl z-10 bg-black bg-opacity-50 rounded-full w-10 h-10 flex items-center justify-center">
                <i class="fas fa-times"></i>
            </button>

            <div class="bg-white rounded-lg overflow-hidden shadow-2xl">
                <div id="imageModalHeader" class="bg-gray-800 text-white px-4 py-3">
                    <h3 id="imageModalTitle" class="text-lg font-medium"></h3>
                </div>

                <div class="p-2">
                    <img id="imageModalImage" src="" alt=""
                        class="max-w-full max-h-[70vh] object-contain mx-auto">
                </div>

                <div class="bg-gray-50 px-4 py-3 flex justify-between items-center">
                    <button onclick="downloadImage()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center">
                        <i class="fas fa-download mr-2"></i>Télécharger
                    </button>

                    <button onclick="closeImageModal()"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de suppression --}}
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-lg font-semibold text-red-600 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirmer la suppression
                </h5>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-4">
                <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer l'exécution du cas de test <strong id="executionName"></strong> ?</p>
                <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                    <div class="flex">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-0.5"></i>
                        <p class="text-sm text-yellow-700">Cette action est irréversible et supprimera tous les résultats associés.</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition-colors duration-200"
                        onclick="closeDeleteModal()">
                    Annuler
                </button>
                <form id="deleteForm" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-trash mr-2"></i>Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let currentImageUrl = '';
            let currentImageName = '';

            function openImageModal(imageUrl, title) {
                currentImageUrl = imageUrl;
                currentImageName = title;

                document.getElementById('imageModalImage').src = imageUrl;
                document.getElementById('imageModalTitle').textContent = title;
                document.getElementById('imageModal').classList.remove('hidden');
                document.getElementById('imageModal').classList.add('flex');

                // Empêcher le scroll de la page
                document.body.style.overflow = 'hidden';
            }

            function closeImageModal() {
                document.getElementById('imageModal').classList.add('hidden');
                document.getElementById('imageModal').classList.remove('flex');
                document.body.style.overflow = 'auto';
            }

            function downloadImage() {
                const link = document.createElement('a');
                link.href = currentImageUrl;
                link.download = currentImageName.replace(/[^a-z0-9]/gi, '_').toLowerCase() + '.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            function confirmDelete(executionId, testCaseName) {
                document.getElementById('executionName').textContent = testCaseName;
                document.getElementById('deleteForm').action = '{{ url('admin/executions') }}/' + executionId;
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }

            function changeBugStatus(bugId, status) {
                // AJAX pour changer le statut d'un bug
                fetch(`/admin/bugs/${bugId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erreur lors de la mise à jour du statut');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur lors de la mise à jour du statut');
                });
            }

            function showAssignModal() {
                // Modal pour réassigner l'exécution
                alert('Fonctionnalité de réassignation à implémenter');
            }

            function showHistoryModal() {
                // Modal pour voir l'historique
                alert('Historique des modifications à implémenter');
            }

            function showDuplicateModal() {
                // Modal pour dupliquer vers une autre campagne
                alert('Fonctionnalité de duplication à implémenter');
            }

            // Fermer les modals avec Échap
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeImageModal();
                    closeDeleteModal();
                }
            });

            // Fermer les modals en cliquant en dehors
            document.getElementById('imageModal').addEventListener('click', function(event) {
                if (event.target === this) {
                    closeImageModal();
                }
            });

            document.getElementById('deleteModal').addEventListener('click', function(event) {
                if (event.target === this) {
                    closeDeleteModal();
                }
            });

            // Animation d'apparition pour les étapes
            document.addEventListener('DOMContentLoaded', function() {
                const stepCards = document.querySelectorAll('.step-card');
                stepCards.forEach((card, index) => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';

                    setTimeout(() => {
                        card.style.transition = 'all 0.5s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            });

            // Styles d'impression
            const printStyles = `
                <style media="print">
                    @page { size: A4; margin: 1cm; }
                    body { font-size: 12px; }
                    .no-print { display: none !important; }
                    .bg-purple-800, .bg-indigo-800 { background: #f3f4f6 !important; }
                    .step-card { break-inside: avoid; margin-bottom: 1rem; }
                    .no-print { display: none !important; }
                </style>
            `;
            document.head.insertAdjacentHTML('beforeend', printStyles);
        </script>
    @endpush

    @push('styles')
        <style>
            @media print {
                .no-print {
                    display: none !important;
                }

                .step-card {
                    break-inside: avoid;
                    margin-bottom: 1rem;
                }

                .bg-gradient-to-br {
                    background: white !important;
                }

                .shadow-md,
                .shadow-sm {
                    box-shadow: none !important;
                }
            }

            .step-card {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .step-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            }

            .image-thumbnail {
                transition: transform 0.3s ease;
            }

            .image-thumbnail:hover {
                transform: scale(1.05);
            }
        </style>
    @endpush
</x-app-layout>