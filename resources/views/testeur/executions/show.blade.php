{{-- resources/views/testeur/executions/show.blade.php --}}
<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header avec navigation --}}
            <div class="mb-6">
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('testeur.executions.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                                <i class="fas fa-play-circle mr-2"></i>
                                Mes Exécutions
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <span class="text-sm font-medium text-gray-500">Exécution #{{ $execution->id }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <div class="md:flex md:items-center md:justify-between">
                    <div class="flex-1 min-w-0">
                        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                            Exécution #{{ $execution->id }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $execution->testCase->title }}
                        </p>
                    </div>
                    <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
                        <a href="{{ route('testeur.executions.edit', $execution) }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-edit mr-2"></i>
                            Modifier
                        </a>
                        <a href="{{ route('testeur.executions.create', ['test_case_id' => $execution->test_case_id, 'campaign_id' => $execution->campaign_id]) }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-redo mr-2"></i>
                            Réexécuter
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Informations principales --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Statut et informations générales --}}
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Informations Générales</h3>
                        </div>
                        <div class="px-6 py-4">
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Statut</dt>
                                    <dd class="mt-1">
                                        @php
                                            $statusConfig = match($execution->status) {
                                                'passed' => ['icon' => 'check-circle', 'color' => 'text-green-600', 'bg' => 'bg-green-100'],
                                                'failed' => ['icon' => 'times-circle', 'color' => 'text-red-600', 'bg' => 'bg-red-100'],
                                                'blocked' => ['icon' => 'exclamation-circle', 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-100'],
                                                'skipped' => ['icon' => 'minus-circle', 'color' => 'text-gray-600', 'bg' => 'bg-gray-100'],
                                                default => ['icon' => 'question-circle', 'color' => 'text-gray-600', 'bg' => 'bg-gray-100']
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusConfig['bg'] }} {{ $statusConfig['color'] }}">
                                            <i class="fas fa-{{ $statusConfig['icon'] }} mr-2"></i>
                                            {{ $execution->status_name }}
                                        </span>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Date d'exécution</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $execution->executed_at->format('d/m/Y à H:i') }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Exécuteur</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <i class="fas fa-user mr-2 text-gray-400"></i>
                                            {{ $execution->executor->name }}
                                        </div>
                                    </dd>
                                </div>

                                @if($execution->execution_time)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Temps d'exécution</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <i class="fas fa-stopwatch mr-2 text-gray-400"></i>
                                            {{ $execution->execution_time_formatted }}
                                        </div>
                                    </dd>
                                </div>
                                @endif

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Cas de test</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <i class="fas fa-clipboard-check mr-2 text-gray-400"></i>
                                            {{ $execution->testCase->title }}
                                        </div>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Scénario</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <i class="fas fa-project-diagram mr-2 text-gray-400"></i>
                                            {{ $execution->testCase->scenario->title }}
                                        </div>
                                    </dd>
                                </div>

                                @if($execution->campaign)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Campagne</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <i class="fas fa-flag mr-2 text-gray-400"></i>
                                            {{ $execution->campaign->name }}
                                        </div>
                                    </dd>
                                </div>
                                @endif

                                @if($execution->environment_info)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Environnement</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <i class="fas fa-server mr-2 text-gray-400"></i>
                                            {{ $execution->environment_info }}
                                        </div>
                                    </dd>
                                </div>
                                @endif
                            </dl>

                            @if($execution->notes)
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <dt class="text-sm font-medium text-gray-500 mb-2">Notes</dt>
                                <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md">
                                    {{ $execution->notes }}
                                </dd>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Exécution des étapes --}}
                    @if($execution->hasStepExecutions())
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium text-gray-900">Exécution des Étapes</h3>
                                <div class="text-sm text-gray-500">
                                    {{ $execution->stepExecutions->count() }} étapes
                                </div>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @foreach($execution->stepExecutions as $stepExecution)
                                @php
                                    $stepStatusConfig = match($stepExecution->status) {
                                        'passed' => ['icon' => 'check', 'color' => 'text-green-600', 'bg' => 'bg-green-100'],
                                        'failed' => ['icon' => 'times', 'color' => 'text-red-600', 'bg' => 'bg-red-100'],
                                        'blocked' => ['icon' => 'exclamation', 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-100'],
                                        'skipped' => ['icon' => 'minus', 'color' => 'text-gray-600', 'bg' => 'bg-gray-100'],
                                        default => ['icon' => 'question', 'color' => 'text-gray-600', 'bg' => 'bg-gray-100']
                                    };
                                    $testStep = $stepExecution->getTestStep();
                                @endphp
                                <div class="px-6 py-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 rounded-full {{ $stepStatusConfig['bg'] }} flex items-center justify-center">
                                                <i class="fas fa-{{ $stepStatusConfig['icon'] }} text-sm {{ $stepStatusConfig['color'] }}"></i>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <h4 class="text-sm font-medium text-gray-900">
                                                    Étape {{ $stepExecution->step_number }}
                                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $stepStatusConfig['bg'] }} {{ $stepStatusConfig['color'] }}">
                                                        {{ $stepExecution->status_name }}
                                                    </span>
                                                </h4>
                                                @if($stepExecution->execution_time)
                                                <span class="text-xs text-gray-500">
                                                    <i class="fas fa-stopwatch mr-1"></i>
                                                    {{ $stepExecution->execution_time_formatted }}
                                                </span>
                                                @endif
                                            </div>
                                            
                                            @if($testStep)
                                            <div class="mt-2 text-sm text-gray-600">
                                                <p class="font-medium">Action :</p>
                                                <p class="mt-1 text-gray-700">{{ $testStep->action }}</p>
                                                <p class="font-medium mt-2">Résultat attendu :</p>
                                                <p class="mt-1 text-gray-700">{{ $testStep->expected_result }}</p>
                                            </div>
                                            @endif

                                            @if($stepExecution->actual_result)
                                            <div class="mt-3 text-sm">
                                                <p class="font-medium text-gray-900">Résultat obtenu :</p>
                                                <p class="mt-1 text-gray-700 bg-gray-50 p-2 rounded">{{ $stepExecution->actual_result }}</p>
                                            </div>
                                            @endif

                                            @if($stepExecution->notes)
                                            <div class="mt-3 text-sm">
                                                <p class="font-medium text-gray-900">Notes :</p>
                                                <p class="mt-1 text-gray-700 bg-yellow-50 p-2 rounded">{{ $stepExecution->notes }}</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Bugs associés --}}
                    @if($execution->bugs->count() > 0)
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium text-gray-900">Bugs Associés</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    {{ $execution->bugs->count() }} bug(s)
                                </span>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @foreach($execution->bugs as $bug)
                            <div class="px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $bug->title }}</h4>
                                        <p class="mt-1 text-sm text-gray-600">{{ Str::limit($bug->description, 100) }}</p>
                                        <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500">
                                            <span class="flex items-center">
                                                <i class="fas fa-flag mr-1"></i>
                                                Priorité: {{ ucfirst($bug->priority) }}
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-circle mr-1"></i>
                                                {{ ucfirst($bug->status) }}
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-user mr-1"></i>
                                                {{ $bug->reporter->name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Actions rapides --}}
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Actions</h3>
                        </div>
                        <div class="px-6 py-4 space-y-3">
                            <a href="{{ route('testeur.executions.edit', $execution) }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-edit mr-2"></i>
                                Modifier cette exécution
                            </a>
                            
                            <a href="{{ route('testeur.executions.create', ['test_case_id' => $execution->test_case_id, 'campaign_id' => $execution->campaign_id]) }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-redo mr-2"></i>
                                Réexécuter le cas de test
                            </a>

                            @if($execution->isFailed())
                            <button type="button" 
                                    onclick="showReportBugModal()" 
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <i class="fas fa-bug mr-2"></i>
                                Signaler un bug
                            </button>
                            @endif
                        </div>
                    </div>

                    {{-- Informations du projet --}}
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Informations du Projet</h3>
                        </div>
                        <div class="px-6 py-4">
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Projet</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $execution->testCase->scenario->project->name }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Créateur du projet</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $execution->testCase->scenario->project->creator->name }}
                                    </dd>
                                </div>
                                @if($execution->testCase->scenario->project->description)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ Str::limit($execution->testCase->scenario->project->description, 100) }}
                                    </dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    {{-- Statistiques rapides --}}
                    @if($execution->hasStepExecutions())
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Statistiques des Étapes</h3>
                        </div>
                        <div class="px-6 py-4">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">Réussies</span>
                                    <span class="text-sm font-medium text-green-600">
                                        {{ $execution->getStepPassedCount() }} / {{ $execution->stepExecutions->count() }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">Échouées</span>
                                    <span class="text-sm font-medium text-red-600">
                                        {{ $execution->getStepFailedCount() }} / {{ $execution->stepExecutions->count() }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">Taux de réussite</span>
                                    <span class="text-sm font-medium text-gray-900">
                                        @php
                                            $stepSuccessRate = $execution->stepExecutions->count() > 0 
                                                ? round(($execution->getStepPassedCount() / $execution->stepExecutions->count()) * 100, 1) 
                                                : 0;
                                        @endphp
                                        {{ $stepSuccessRate }}%
                                    </span>
                                </div>
                            </div>

                            {{-- Barre de progression --}}
                            <div class="mt-4">
                                <div class="flex items-center justify-between text-sm text-gray-500 mb-1">
                                    <span>Progression</span>
                                    <span>{{ $stepSuccessRate }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-{{ $stepSuccessRate >= 80 ? 'green' : ($stepSuccessRate >= 60 ? 'yellow' : 'red') }}-600 h-2 rounded-full transition-all duration-300" 
                                         style="width: {{ $stepSuccessRate }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal pour signaler un bug --}}
    @if($execution->isFailed())
    <div id="reportBugModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="hideReportBugModal()"></div>
            
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <i class="fas fa-bug text-red-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-5">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Signaler un Bug
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Signalez un bug détecté lors de cette exécution de test.
                            </p>
                        </div>
                    </div>
                </div>
                
                <form id="reportBugForm" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="test_execution_id" value="{{ $execution->id }}">
                    
                    <div>
                        <label for="bug_title" class="block text-sm font-medium text-gray-700">Titre du bug</label>
                        <input type="text" name="title" id="bug_title" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                               placeholder="Décrivez brièvement le bug...">
                    </div>
                    
                    <div>
                        <label for="bug_description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="bug_description" rows="4" required
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                  placeholder="Décrivez en détail le problème rencontré..."></textarea>
                    </div>
                    
                    <div>
                        <label for="bug_priority" class="block text-sm font-medium text-gray-700">Priorité</label>
                        <select name="priority" id="bug_priority" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm">
                            <option value="low">Basse</option>
                            <option value="medium" selected>Moyenne</option>
                            <option value="high">Haute</option>
                            <option value="critical">Critique</option>
                        </select>
                    </div>
                </form>
                
                <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                    <button type="submit" form="reportBugForm"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:col-start-2 sm:text-sm">
                        <i class="fas fa-bug mr-2"></i>
                        Signaler le Bug
                    </button>
                    <button type="button" onclick="hideReportBugModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <script>
        function showReportBugModal() {
            document.getElementById('reportBugModal').classList.remove('hidden');
        }

        function hideReportBugModal() {
            document.getElementById('reportBugModal').classList.add('hidden');
            document.getElementById('reportBugForm').reset();
        }

        
    </script>
    @endpush
</x-app-layout>