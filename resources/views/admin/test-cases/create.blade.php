<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_create.css') }}">
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-plus-circle me-2"></i>Informations du Cas de Test
                            </h5>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation :</h6>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.test-cases.store') }}" id="testCaseForm">
                                @csrf
                                
                                <div class="row">
                                    <!-- Titre -->
                                    <div class="col-md-8 mb-3">
                                        <label for="title" class="form-label">
                                            <strong>Titre du cas de test <span class="text-danger">*</span></strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('title') is-invalid @enderror" 
                                               id="title" 
                                               name="title" 
                                               value="{{ old('title') }}" 
                                               required 
                                               placeholder="Ex: Connexion avec identifiants valides">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Sélection du scénario -->
                                    <div class="col-md-4 mb-3">
                                        <label for="test_scenario_id" class="form-label">
                                            <strong>Scénario <span class="text-danger">*</span></strong>
                                        </label>
                                        <select class="form-select @error('test_scenario_id') is-invalid @enderror" 
                                                id="test_scenario_id" 
                                                name="test_scenario_id" 
                                                required>
                                            <option value="">Sélectionnez un scénario</option>
                                            @foreach($scenarios as $scenario)
                                                <option value="{{ $scenario->id }}" 
                                                        {{ old('test_scenario_id', $selectedScenarioId) == $scenario->id ? 'selected' : '' }}
                                                        data-project="{{ $scenario->project->name }}">
                                                    {{ $scenario->title }} ({{ $scenario->project->name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('test_scenario_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                               

                                <!-- Description -->
                                <div class="mb-3">
                                    <label for="description" class="form-label">
                                        <strong>Description</strong>
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3" 
                                              placeholder="Description détaillée du cas de test...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Préconditions -->
                                <div class="mb-3">
                                    <label for="preconditions" class="form-label">
                                        <strong>Préconditions<span class="text-danger">*</span></strong>
                                    </label>
                                    <textarea class="form-control @error('preconditions') is-invalid @enderror" 
                                              id="preconditions" 
                                              name="preconditions" 
                                              rows="3" 
                                              required 
                                              placeholder="Conditions qui doivent être remplies avant l'exécution du test...">{{ old('preconditions') }}</textarea>
                                    @error('preconditions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Résultat attendu -->
                                <div class="mb-4">
                                    <label for="expected_result" class="form-label">
                                        <strong>Résultat attendu <span class="text-danger">*</span></strong>
                                    </label>
                                    <textarea class="form-control @error('expected_result') is-invalid @enderror" 
                                              id="expected_result" 
                                              name="expected_result" 
                                              rows="3" 
                                              required 
                                              placeholder="Décrivez le résultat attendu de ce cas de test...">{{ old('expected_result') }}</textarea>
                                    @error('expected_result')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Étapes de test -->
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="form-label mb-0">
                                            <strong>Étapes de test</strong>
                                        </label>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="addStepBtn">
                                            <i class="fas fa-plus me-1"></i> Ajouter une étape
                                        </button>
                                    </div>
                                    
                                    <div id="stepsContainer">
                                        @if(old('steps'))
                                            @foreach(old('steps') as $index => $step)
                                                <div class="step-item border rounded p-3 mb-3" data-step="{{ $index }}">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h6 class="mb-0">
                                                            <i class="fas fa-list-ol me-2"></i>Étape {{ $index + 1 }}
                                                        </h6>
                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-step">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label">Action <span class="text-danger">*</span></label>
                                                            <textarea class="form-control @error('steps.'.$index.'.action') is-invalid @enderror" 
                                                                      name="steps[{{ $index }}][action]" 
                                                                      rows="2" 
                                                                      placeholder="Décrivez l'action à effectuer..." 
                                                                      required>{{ $step['action'] ?? '' }}</textarea>
                                                            @error('steps.'.$index.'.action')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label">Résultat attendu <span class="text-danger">*</span></label>
                                                            <textarea class="form-control @error('steps.'.$index.'.expected_result') is-invalid @enderror" 
                                                                      name="steps[{{ $index }}][expected_result]" 
                                                                      rows="2" 
                                                                      placeholder="Résultat attendu pour cette étape..." 
                                                                      required>{{ $step['expected_result'] ?? '' }}</textarea>
                                                            @error('steps.'.$index.'.expected_result')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <!-- Étape par défaut -->
                                            <div class="step-item border rounded p-3 mb-3" data-step="0">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <h6 class="mb-0">
                                                        <i class="fas fa-list-ol me-2"></i>Étape 1
                                                    </h6>
                                                    <button type="button" class="btn btn-outline-danger btn-sm remove-step">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">Action <span class="text-danger">*</span></label>
                                                        <textarea class="form-control" 
                                                                  name="steps[0][action]" 
                                                                  rows="2" 
                                                                  placeholder="Décrivez l'action à effectuer..." 
                                                                  required></textarea>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">Résultat attendu <span class="text-danger">*</span></label>
                                                        <textarea class="form-control" 
                                                                  name="steps[0][expected_result]" 
                                                                  rows="2" 
                                                                  placeholder="Résultat attendu pour cette étape..." 
                                                                  required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="text-center" id="noStepsMessage" style="display: none;">
                                        <p class="text-muted">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Aucune étape définie. Cliquez sur "Ajouter une étape" pour commencer.
                                        </p>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="d-flex justify-content-between">
                                    <a href="{{ $selectedScenarioId ? route('admin.scenarios.show', $selectedScenarioId) : route('admin.test-cases.index') }}" 
                                       class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" href="{{ $selectedScenarioId ? route('admin.scenarios.show', $selectedScenarioId) : route('admin.test-cases.index') }}">
                                        <i class="fas fa-save me-1"></i> Créer le cas de test
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let stepCounter = {{ old('steps') ? count(old('steps')) : 1 }};

        document.getElementById('addStepBtn').addEventListener('click', function() {
            const container = document.getElementById('stepsContainer');
            const noMessage = document.getElementById('noStepsMessage');
            
            const stepHtml = `
                <div class="step-item border rounded p-3 mb-3" data-step="${stepCounter}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">
                            <i class="fas fa-list-ol me-2"></i>Étape ${stepCounter + 1}
                        </h6>
                        <button type="button" class="btn btn-outline-danger btn-sm remove-step">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Action <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      name="steps[${stepCounter}][action]" 
                                      rows="2" 
                                      placeholder="Décrivez l'action à effectuer..." 
                                      required></textarea>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Résultat attendu <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      name="steps[${stepCounter}][expected_result]" 
                                      rows="2" 
                                      placeholder="Résultat attendu pour cette étape..." 
                                      required></textarea>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', stepHtml);
            stepCounter++;
            noMessage.style.display = 'none';
            updateStepNumbers();
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-step') || e.target.closest('.remove-step')) {
                const stepItem = e.target.closest('.step-item');
                const container = document.getElementById('stepsContainer');
                const noMessage = document.getElementById('noStepsMessage');
                
                stepItem.remove();
                updateStepNumbers();
                
                if (container.children.length === 0) {
                    noMessage.style.display = 'block';
                }
            }
        });

        function updateStepNumbers() {
            const steps = document.querySelectorAll('.step-item');
            steps.forEach((step, index) => {
                const title = step.querySelector('h6');
                title.innerHTML = `<i class="fas fa-list-ol me-2"></i>Étape ${index + 1}`;
            });
        }

        // Filtrer les modules selon le scénario sélectionné
        document.getElementById('test_scenario_id').addEventListener('change', function() {
            const selectedScenario = this.value;
            const moduleSelect = document.getElementById('module_id');
            const moduleOptions = moduleSelect.querySelectorAll('option');
            
            if (selectedScenario) {
                // Récupérer le projet du scénario sélectionné
                const selectedOption = this.querySelector(`option[value="${selectedScenario}"]`);
                const projectName = selectedOption ? selectedOption.dataset.project : '';
                
                moduleOptions.forEach(option => {
                    if (option.value === '') {
                        option.style.display = 'block'; // Toujours afficher l'option vide
                        return;
                    }
                    
                    const moduleProject = option.dataset.project;
                    if (moduleProject && projectName) {
                        // Ici on devrait comparer les IDs de projet, mais on n'a que les noms
                        // Dans un vrai projet, il faudrait faire un appel AJAX pour récupérer les modules
                        option.style.display = 'block';
                    }
                });
            } else {
                moduleOptions.forEach(option => {
                    option.style.display = 'block';
                });
            }
            
            moduleSelect.value = ''; // Reset la sélection
        });

        // Déclencher le filtrage au chargement si un scénario est pré-sélectionné
        if (document.getElementById('test_scenario_id').value) {
            document.getElementById('test_scenario_id').dispatchEvent(new Event('change'));
        }
    </script>
</x-app-layout>