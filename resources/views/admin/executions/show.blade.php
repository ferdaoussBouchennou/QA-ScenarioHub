<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Détails de l\'exécution #' . $execution->id) }}
                </h2>
                <div class="text-sm text-gray-600 mt-1">
                    {{ $execution->testCase->title }} - {{ $execution->testCase->scenario->title }}
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.executions.edit', $execution) }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </a>
                <form method="POST" action="{{ route('admin.executions.destroy', $execution) }}" 
                      class="inline" 
                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette exécution ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-trash mr-2"></i>Supprimer
                    </button>
                </form>
                <a href="{{ route('admin.executions.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations générales -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="fas fa-info-circle mr-2"></i>Informations générales
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <div class="mt-1">
                                @switch($execution->status)
                                    @case('passed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>Réussi
                                        </span>
                                        @break
                                    @case('failed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i>Échoué
                                        </span>
                                        @break
                                    @case('blocked')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Bloqué
                                        </span>
                                        @break
                                    @case('skipped')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-forward mr-1"></i>Ignoré
                                        </span>
                                        @break
                                @endswitch
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700">Exécuteur</label>
                            <div class="mt-1 flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-600"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $execution->executor->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $execution->executor->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700">Date d'exécution</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <i class="fas fa-calendar mr-2"></i>
                                {{ $execution->executed_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>

                        @if($execution->campaign)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700">Campagne</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <i class="fas fa-flag mr-2"></i>
                                <a href="{{ route('admin.campaigns.show', $execution->campaign) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    {{ $execution->campaign->name }}
                                </a>
                            </p>
                        </div>
                        @endif

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700">Projet</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <i class="fas fa-project-diagram mr-2"></i>
                                <a href="{{ route('admin.projects.show', $execution->testCase->scenario->project) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    {{ $execution->testCase->scenario->project->name }}
                                </a>
                            </p>
                        </div>

                        @if($execution->execution_time)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700">Temps d'exécution</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <i class="fas fa-clock mr-2"></i>
                                {{ $execution->execution_time }} minutes
                            </p>
                        </div>
                        @endif
                    </div>

                    @if($execution->environment_info)
                    <div class="mt-4 bg-blue-50 p-4 rounded-lg">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-server mr-2"></i>Informations d'environnement
                        </label>
                        <div class="text-sm text-gray-900 whitespace-pre-wrap">{{ $execution->environment_info }}</div>
                    </div>
                    @endif

                    @if($execution->notes)
                    <div class="mt-4 bg-yellow-50 p-4 rounded-lg">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-2"></i>Notes générales
                        </label>
                        <div class="text-sm text-gray-900 whitespace-pre-wrap">{{ $execution->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Détails du cas de test -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="fas fa-clipboard-list mr-2"></i>Cas de test exécuté
                    </h3>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $execution->testCase->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    Scénario: {{ $execution->testCase->scenario->title }}
                                </p>
                            </div>
                            <a href="{{ route('admin.test-cases.show', $execution->testCase) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-external-link-alt mr-1"></i>Voir le cas de test
                            </a>
                        </div>

                        @if($execution->testCase->description)
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <div class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ $execution->testCase->description }}</div>
                        </div>
                        @endif

                        @if($execution->testCase->preconditions)
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700">Pré-conditions</label>
                            <div class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ $execution->testCase->preconditions }}</div>
                        </div>
                        @endif

                        @if($execution->testCase->expected_result)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Résultat attendu</label>
                            <div class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ $execution->testCase->expected_result }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Exécution des étapes -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="fas fa-list-ol mr-2"></i>Exécution des étapes
                    </h3>
                    
                    @if($execution->stepExecutions->count() > 0)
                        <div class="space-y-4">
                            @foreach($execution->stepExecutions->sortBy('step_number') as $stepExecution)
                                @php
                                    $testStep = $execution->testCase->steps->where('step_number', $stepExecution->step_number)->first();
                                @endphp
                                <div class="border rounded-lg p-4 
                                    @if($stepExecution->status === 'passed') border-green-200 bg-green-50
                                    @elseif($stepExecution->status === 'failed') border-red-200 bg-red-50
                                    @elseif($stepExecution->status === 'blocked') border-orange-200 bg-orange-50
                                    @else border-gray-200 bg-gray-50 @endif">
                                    
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center space-x-3">
                                            <span class="bg-white border border-gray-300 rounded-full h-8 w-8 flex items-center justify-center text-sm font-medium">
                                                {{ $stepExecution->step_number }}
                                            </span>
                                            <div>
                                                <h4 class="font-medium text-gray-900">
                                                    {{ $testStep ? $testStep->action : 'Étape ' . $stepExecution->step_number }}
                                                </h4>
                                                @if($testStep && $testStep->expected_result)
                                                    <p class="text-sm text-gray-600">Résultat attendu: {{ $testStep->expected_result }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            @switch($stepExecution->status)
                                                @case('passed')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i>Réussi
                                                    </span>
                                                    @break
                                                @case('failed')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-times-circle mr-1"></i>Échoué
                                                    </span>
                                                    @break
                                                @case('blocked')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i>Bloqué
                                                    </span>
                                                    @break
                                                @case('skipped')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        <i class="fas fa-forward mr-1"></i>Ignoré
                                                    </span>
                                                    @break
                                            @endswitch
                                            
                                            @if($stepExecution->execution_time)
                                                <span class="text-xs text-gray-500">
                                                    <i class="fas fa-clock mr-1"></i>{{ $stepExecution->execution_time }}min
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($stepExecution->actual_result)
                                        <div class="mb-3">
                                            <label class="block text-sm font-medium text-gray-700">Résultat obtenu</label>
                                            <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border whitespace-pre-wrap">{{ $stepExecution->actual_result }}</div>
                                        </div>
                                    @endif

                                    @if($stepExecution->notes)
                                        <div class="mb-3">
                                            <label class="block text-sm font-medium text-gray-700">Notes</label>
                                            <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border whitespace-pre-wrap">{{ $stepExecution->notes }}</div>
                                        </div>
                                    @endif

                                    @if($stepExecution->attachments && count($stepExecution->attachments) > 0)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                <i class="fas fa-paperclip mr-1"></i>Pièces jointes
                                            </label>
                                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                                @foreach($stepExecution->attachments as $attachment)
                                                    <div class="relative group">
                                                        <div class="aspect-w-3 aspect-h-2">
                                                            <img src="{{ Storage::url($attachment) }}" 
                                                                 alt="Pièce jointe étape {{ $stepExecution->step_number }}" 
                                                                 class="object-cover rounded-lg border border-gray-300 cursor-pointer hover:shadow-lg transition-shadow"
                                                                 onclick="openModal('{{ Storage::url($attachment) }}', 'Étape {{ $stepExecution->step_number }} - Pièce jointe')">
                                                        </div>
                                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 text-xl"></i>
                                                        </div>
                                                        <a href="{{ Storage::url($attachment) }}" 
                                                           download 
                                                           class="absolute top-2 right-2 bg-white bg-opacity-80 hover:bg-opacity-100 rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                            <i class="fas fa-download text-gray-600 text-xs"></i>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-list-ol text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Aucune exécution d'étape détaillée disponible</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bugs signalés -->
            @if($execution->bugs->count() > 0)
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="fas fa-bug mr-2 text-red-500"></i>Bugs signalés ({{ $execution->bugs->count() }})
                    </h3>
                    
                    <div class="space-y-4">
                        @foreach($execution->bugs as $bug)
                            <div class="border border-red-200 rounded-lg p-4 bg-red-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h4 class="font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-bug text-red-500 mr-2"></i>
                                            {{ $bug->title }}
                                        </h4>
                                        <div class="flex items-center space-x-4 mt-1 text-sm text-gray-600">
                                            <span>Signalé par {{ $bug->reporter->name }}</span>
                                            <span>{{ $bug->created_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-2">
                                        @php
                                            $severityColors = [
                                                'low' => 'bg-gray-100 text-gray-800',
                                                'medium' => 'bg-yellow-100 text-yellow-800',
                                                'high' => 'bg-orange-100 text-orange-800',
                                                'critical' => 'bg-red-100 text-red-800'
                                            ];
                                            $priorityColors = [
                                                'low' => 'bg-gray-100 text-gray-800',
                                                'medium' => 'bg-blue-100 text-blue-800',
                                                'high' => 'bg-orange-100 text-orange-800',
                                                'urgent' => 'bg-red-100 text-red-800'
                                            ];
                                        @endphp
                                        
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $severityColors[$bug->severity] ?? 'bg-gray-100 text-gray-800' }}">
                                            Sévérité: {{ ucfirst($bug->severity) }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $priorityColors[$bug->priority] ?? 'bg-gray-100 text-gray-800' }}">
                                            Priorité: {{ ucfirst($bug->priority) }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            @if($bug->status === 'open') bg-red-100 text-red-800
                                            @elseif($bug->status === 'in_progress') bg-yellow-100 text-yellow-800
                                            @elseif($bug->status === 'resolved') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($bug->status) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Description</label>
                                        <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border whitespace-pre-wrap">{{ $bug->description }}</div>
                                    </div>
                                    
                                    @if($bug->steps_to_reproduce)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Étapes de reproduction</label>
                                        <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border whitespace-pre-wrap">{{ $bug->steps_to_reproduce }}</div>
                                    </div>
                                    @endif
                                </div>

                                @if($bug->expected_behavior || $bug->actual_behavior)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    @if($bug->expected_behavior)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Comportement attendu</label>
                                        <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border whitespace-pre-wrap">{{ $bug->expected_behavior }}</div>
                                    </div>
                                    @endif
                                    
                                    @if($bug->actual_behavior)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Comportement actuel</label>
                                        <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border whitespace-pre-wrap">{{ $bug->actual_behavior }}</div>
                                    </div>
                                    @endif
                                </div>
                                @endif

                                <div class="mt-3 flex justify-end">
                                    <a href="{{ route('admin.bugs.show', $bug) }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-external-link-alt mr-1"></i>Voir le bug complet
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions rapides -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="fas fa-bolt mr-2"></i>Actions rapides
                    </h3>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.executions.clone', $execution) }}" 
                           class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-copy mr-2"></i>Cloner cette exécution
                        </a>
                        
                        <a href="{{ route('admin.executions.create', ['test_case_id' => $execution->testCase->id, 'campaign_id' => $execution->campaign_id]) }}" 
                           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-redo mr-2"></i>Réexécuter
                        </a>
                        
                        <button onclick="window.print()" 
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-print mr-2"></i>Imprimer
                        </button>
                        
                        <a href="{{ route('admin.executions.export', ['execution_ids' => [$execution->id], 'format' => 'pdf']) }}" 
                           class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-file-pdf mr-2"></i>Exporter PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour affichage des images -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50" onclick="closeModal()">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative max-w-4xl max-h-full">
                <button onclick="closeModal()" 
                        class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300 z-10">
                    <i class="fas fa-times"></i>
                </button>
                <img id="modalImage" src="" alt="" class="max-w-full max-h-screen object-contain">
                <div id="modalCaption" class="absolute bottom-4 left-4 right-4 text-white text-center bg-black bg-opacity-50 p-2 rounded"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function openModal(imageSrc, caption) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalCaption').textContent = caption;
            document.getElementById('imageModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Fermer le modal avec la touche Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
    @endpush

    @push('styles')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            
            .bg-green-50, .bg-red-50, .bg-orange-50, .bg-gray-50 {
                background-color: transparent !important;
            }
            
            .border-green-200, .border-red-200, .border-orange-200 {
                border-color: #d1d5db !important;
            }
        }
        
        .aspect-w-3 {
            position: relative;
            padding-bottom: 66.666667%;
        }
        
        .aspect-w-3 > * {
            position: absolute;
            height: 100%;
            width: 100%;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
        }
    </style>
    @endpush
</x-app-layout>