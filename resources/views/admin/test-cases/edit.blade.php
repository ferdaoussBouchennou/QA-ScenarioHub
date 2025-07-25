{{-- resources/views/admin/test-cases/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Modifier le Cas de Test') }}
            </h2>
            <div>
                <a href="{{ route('test-cases.show', $testCase) }}" class="btn btn-secondary me-2">
                    <i class="fas fa-eye me-2"></i>Voir
                </a>
                <a href="{{ route('test-cases.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Modification du cas de test : {{ $testCase->title }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('test-cases.update', $testCase) }}" id="testCaseForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Colonne principale -->
                                <div class="col-md-8">
                                    <!-- Projet (Admin peut le modifier) -->
                                    <div class="mb-4">
                                        <label for="project_id" class="form-label">
                                            <i class="fas fa-project-diagram me-1"></i>
                                            Projet
                                        </label>
                                        <select class="form-select @error('project_id') is-invalid @enderror" 
                                                id="project_id" 
                                                name="project_id">
                                            <option value="">Sélectionner un projet</option>
                                            @foreach($projects as $project)
                                                <option value="{{ $project->id }}" 
                                                        {{ old('project_id', $testCase->scenario->project_id) == $project->id ? 'selected' : '' }}>
                                                    {{ $project->name }}
                                                    <small>({{ $project->creator->name }})</small>
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('project_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Scénario -->
                                    <div class="mb-4">
                                        <label for="test_scenario_id" class="form-label required">
                                            <i class="fas fa-list-alt me-1"></i>
                                            Scénario de test
                                        </label>
                                        <select class="form-select @error('test_scenario_id') is-invalid @enderror" 
                                                id="test_scenario_id" 
                                                name="test_scenario_id" 
                                                required>
                                            <option value="">Sélectionner un scénario</option>
                                            @foreach($scenarios as $scenario)
                                                <option value="{{ $scenario->id }}" 
                                                        data-project-id="{{ $scenario->project_id }}"
                                                        {{ old('test_scenario_id', $testCase->test_scenario_id) == $scenario->id ? 'selected' : '' }}>
                                                    {{ $scenario->title }}
                                                    <small>({{ $scenario->project->name }})</small>
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('test_scenario_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Module (optionnel) -->
                                    <div class="mb-4">
                                        <label for="module_id" class="form-label">
                                            <i class="fas fa-cube me-1"></i>
                                            Module (optionnel)
                                        </label>
                                        <select class="form-select @error('module_id') is-invalid @enderror" 
                                                id="module_id" 
                                                name="module_id">
                                            <option value="">Aucun module spécifique</option>
                                            @foreach($modules as $module)
                                                <option value="{{ $module->id }}" 
                                                        data-project-id="{{ $module->project_id }}"
                                                        {{ old('module_id', $testCase->module_id) == $module->id ? 'selected' : '' }}>
                                                    {{ $module->name }}
                                                    <small>({{ $module->project->name }})</small>
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('module_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Titre du cas de test -->
                                    <div class="mb-4">
                                        <label for="title" class="form-label required">
                                            <i class="fas fa-heading me-1"></i>
                                            Titre du cas de test
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('title') is-invalid @enderror" 
                                               id="title" 
                                               name="title" 
                                               value="{{ old('title', $testCase->title) }}" 
                                               required 
                                               maxlength="255"
                                               placeholder="Ex: Vérifier la création d'un compte avec email valide">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-4">
                                        <label for="description" class="form-label">
                                            <i class="fas fa-align-left me-1"></i>
                                            Description
                                        </label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                  id="description" 
                                                  name="description" 
                                                  rows="3"
                                                  placeholder="Description détaillée du cas de test...">{{ old('description', $testCase->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Préconditions -->
                                    <div class="mb-4">
                                        <label for="preconditions" class="form-label">
                                            <i class="fas fa-list-check me-1"></i>
                                            Préconditions
                                        </label>
                                        <textarea class="form-control @error('preconditions') is-invalid @enderror" 
                                                  id="preconditions" 
                                                  name="preconditions" 
                                                  rows="3"
                                                  placeholder="Conditions qui doivent être remplies avant d'exécuter ce test...">{{ old('preconditions', $testCase->preconditions) }}</textarea>
                                        @error('preconditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Résultat attendu global -->
                                    <div class="mb-4">
                                        <label for="expected_result" class="form-label required">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Résultat attendu global
                                        </label>
                                        <textarea class="form-control @error('expected_result') is-invalid @enderror" 
                                                  id="expected_result" 
                                                  name="expected_result" 
                                                  rows="3"
                                                  required
                                                  placeholder="Décrivez le résultat global attendu pour ce cas de test...">{{ old('expected_result', $testCase->expected_result) }}</textarea>
                                        @error('expected_result')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Colonne latérale -->
                                <div class="col-md-4">
                                    <!-- Informations actuelles -->
                                    <div class="card bg-light mb-4">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="fas fa-info-circle me-2"></i>Informations actuelles
                                            </h6>
                                            
                                            <div class="mb-3">
                                                <strong>Projet actuel :</strong><br>
                                                <span class="badge bg-info text-dark">
                                                    {{ $testCase->scenario->project->name }}
                                                </span>
                                            </div>

                                            <div class="mb-3">
                                                <strong>Scénario actuel :</strong><br>
                                                <span class="badge bg-primary">
                                                    {{ $testCase->scenario->title }}
                                                </span>
                                            </div>

                                            @if($testCase->module)
                                                <div class="mb-3">
                                                    <strong>Module actuel :</strong><br>
                                                    <span class="badge bg-secondary">
                                                        {{ $testCase->module->name }}
                                                    </span>
                                                </div>
                                            @endif

                                            <div class="mb-3">
                                                <strong>Créé par :</strong><br>
                                                <i class="fas fa-user me-1"></i>
                                                {{ $testCase->creator->name }}
                                            </div>

                                            <div class="mb-3">
                                                <strong>Date de création :</strong><br>
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $testCase->created_at->format('d/m/Y à H:i') }}
                                            </div>

                                            <div class="mb-0">
                                                <strong>Nombre d'étapes :</strong><br>
                                                <span class="badge bg-success fs-6">
                                                    {{ $testCase->steps->count() }} étapes
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions rapides -->
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="fas fa-bolt me-2"></i>Actions rapides
                                            </h6>
                                            <div class="d-grid gap-2">
                                                <a href="{{ route('test-cases.show', $testCase) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-2"></i>Prévisualiser
                                                </a>
                                                @if($testCase->steps->count() > 0)
                                                    <a href="{{ route('admin.test-steps.index', $testCase) }}" class="btn btn-outline-info btn-sm">
                                                        <i class="fas fa-list me-2"></i>Gérer les étapes
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section des étapes de test -->
                            <div class="card mt-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-list-ol me-2"></i>
                                        Étapes de test détaillées
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div id="steps-container">
                                        @if(old('steps') || $testCase->steps->count() > 0)
                                            @php
                                                $steps = old('steps') ?: $testCase->steps->map(function($step) {
                                                    return [
                                                        'action' => $step->action,
                                                        'expected_result' => $step->expected_result
                                                    ];
                                                })->toArray();
                                            @endphp
                                            @foreach($steps as $index => $step)
                                                <div class="step-item border rounded p-3 mb-3" data-step="{{ $index }}">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h6 class="mb-0">
                                                            <i class="fas fa-grip-vertical text-muted me-2"></i>
                                                            Étape {{ $index + 1 }}
                                                        </h6>
                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-step">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Action à effectuer</label>
                                                            <textarea class="form-control @error('steps.'.$index.'.action') is-invalid @enderror" 
                                                                      name="steps[{{ $index }}][action]" 
                                                                      rows="3" 
                                                                      required
                                                                      placeholder="Décrivez l'action à effectuer...">{{ $step['action'] ?? '' }}</textarea>
                                                            @error('steps.'.$index.'.action')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Résultat attendu</label>
                                                            <textarea class="form-control @error('steps.'.$index.'.expected_result') is-invalid @enderror" 
                                                                      name="steps[{{ $index }}][expected_result]" 
                                                                      rows="3" 
                                                                      required
                                                                      placeholder="Décrivez le résultat attendu...">{{ $step['expected_result'] ?? '' }}</textarea>
                                                            @error('steps.'.$index.'.expected_result')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    <div class="text-center">
                                        <button type="button" class="btn btn-outline-primary" id="add-step">
                                            <i class="fas fa-plus me-2"></i>Ajouter une étape
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Avertissements -->
                            @if($testCase->steps->count() > 0)
                                <div class="alert alert-info mt-4">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Étapes existantes
                                    </h6>
                                    <p class="mb-0">
                                        Ce cas de test possède actuellement {{ $testCase->steps->count() }} étapes.
                                        Les modifications apportées ici remplaceront complètement les étapes existantes.
                                    </p>
                                </div>
                            @endif

                            <!-- Boutons d'action -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-warning btn-lg w-100">
                                        <i class="fas fa-save me-2"></i>
                                        Enregistrer les modifications
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('test-cases.show', $testCase) }}" 
                                       class="btn btn-outline-secondary btn-lg w-100">
                                        <i class="fas fa-times me-2"></i>
                                        Annuler
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .required::after {
            content: " *";
            color: #dc3545;
        }
        
        .step-item {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6 !important;
            transition: all 0.3s ease;
        }
        
        .step-item:hover {
            border-color: #0d6efd !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .sortable-ghost {
            opacity: 0.4;
        }
        
        .sortable-chosen {
            border-color: #0d6efd !important;
        }
        
        .card {
            border: none;
            border-radius: 10px;
        }
        
        .grip-vertical {
            cursor: move;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        let stepCounter = {{ old('steps') ? count(old('steps')) : $testCase->steps->count() }};
        
        // Template pour une nouvelle étape
        function getStepTemplate(index) {
            return `
                <div class="step-item border rounded p-3 mb-3" data-step="${index}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">
                            <i class="fas fa-grip-vertical text-muted me-2"></i>
                            Étape ${index + 1}
                        </h6>
                        <button type="button" class="btn btn-outline-danger btn-sm remove-step">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Action à effectuer</label>
                            <textarea class="form-control" 
                                      name="steps[${index}][action]" 
                                      rows="3" 
                                      required
                                      placeholder="Décrivez l'action à effectuer..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Résultat attendu</label>
                            <textarea class="form-control" 
                                      name="steps[${index}][expected_result]" 
                                      rows="3" 
                                      required
                                      placeholder="Décrivez le résultat attendu..."></textarea>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Ajouter une étape
        document.getElementById('add-step').addEventListener('click', function() {
            const container = document.getElementById('steps-container');
            const stepHtml = getStepTemplate(stepCounter);
            container.insertAdjacentHTML('beforeend', stepHtml);
            stepCounter++;
            updateStepNumbers();
        });
        
        // Supprimer une étape
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-step')) {
                e.target.closest('.step-item').remove();
                updateStepNumbers();
            }
        });
        
        // Mettre à jour les numéros d'étapes
        function updateStepNumbers() {
            const steps = document.querySelectorAll('.step-item');
            steps.forEach((step, index) => {
                step.setAttribute('data-step', index);
                step.querySelector('h6').innerHTML = `
                    <i class="fas fa-grip-vertical text-muted me-2"></i>
                    Étape ${index + 1}
                `;
                
                // Mettre à jour les noms des champs
                const actionField = step.querySelector('textarea[name*="[action]"]');
                const expectedField = step.querySelector('textarea[name*="[expected_result]"]');
                
                if (actionField) {
                    actionField.name = `steps[${index}][action]`;
                }
                if (expectedField) {
                    expectedField.name = `steps[${index}][expected_result]`;
                }
            });
        }
        
        // Rendre les étapes triables
        const stepsContainer = document.getElementById('steps-container');
        if (stepsContainer) {
            Sortable.create(stepsContainer, {
                handle: '.fa-grip-vertical',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                onEnd: function() {
                    updateStepNumbers();
                }
            });
        }
        
        // Filtrage des scénarios et modules selon le projet sélectionné
        document.getElementById('project_id').addEventListener('change', function() {
            const projectId = this.value;
            const scenarioSelect = document.getElementById('test_scenario_id');
            const moduleSelect = document.getElementById('module_id');
            
            // Filtrer les scénarios
            Array.from(scenarioSelect.options).forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block';
                } else {
                    const optionProjectId = option.getAttribute('data-project-id');
                    option.style.display = (projectId === '' || optionProjectId === projectId) ? 'block' : 'none';
                }
            });
            
            // Filtrer les modules
            Array.from(moduleSelect.options).forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block';
                } else {
                    const optionProjectId = option.getAttribute('data-project-id');
                    option.style.display = (projectId === '' || optionProjectId === projectId) ? 'block' : 'none';
                }
            });
            
            // Réinitialiser les sélections si nécessaire
            if (projectId !== '') {
                const selectedScenario = scenarioSelect.value;
                const scenarioProjectId = scenarioSelect.options[scenarioSelect.selectedIndex]?.getAttribute('data-project-id');
                if (selectedScenario && scenarioProjectId !== projectId) {
                    scenarioSelect.value = '';
                }
                
                const selectedModule = moduleSelect.value;
                const moduleProjectId = moduleSelect.options[moduleSelect.selectedIndex]?.getAttribute('data-project-id');
                if (selectedModule && moduleProjectId !== projectId) {
                    moduleSelect.value = '';
                }
            }
        });
        
        // Validation côté client
        document.getElementById('testCaseForm').addEventListener('submit', function(e) {
            const steps = document.querySelectorAll('.step-item');
            let hasValidSteps = false;
            
            steps.forEach(step => {
                const action = step.querySelector('textarea[name*="[action]"]');
                const expected = step.querySelector('textarea[name*="[expected_result]"]');
                
                if (action.value.trim() && expected.value.trim()) {
                    hasValidSteps = true;
                }
            });
            
            if (steps.length > 0 && !hasValidSteps) {
                e.preventDefault();
                alert('Veuillez remplir au moins une étape complète (action + résultat attendu) ou supprimer les étapes vides.');
                return false;
            }
        });
        
        // Auto-resize des textareas
        document.addEventListener('input', function(e) {
            if (e.target.tagName === 'TEXTAREA') {
                e.target.style.height = 'auto';
                e.target.style.height = (e.target.scrollHeight) + 'px';
            }
        });
        
        // Initialiser le filtrage au chargement
        document.getElementById('project_id').dispatchEvent(new Event('change'));
    </script>
    @endpush
</x-app-layout>