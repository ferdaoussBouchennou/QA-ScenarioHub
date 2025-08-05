<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-plus-circle mr-3 text-blue-800"></i>
                        Créer un nouveau cas de test
                    </h1>
                </div>
                <a href="{{ route('manager.scenarios.index') }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour à la liste
                </a>
            </div>

            <!-- Messages d'erreur -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <strong class="text-red-800">Erreurs de validation</strong>
                    </div>
                    <ul class="text-red-700 pl-5 list-disc">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <form method="POST" action="{{ route('manager.test-cases.store') }}" id="testCaseForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Titre -->
                            <div class="md:col-span-2">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                    Titre du cas de test <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}" 
                                       required 
                                       placeholder="Ex: Connexion avec identifiants valides">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Sélection du scénario -->
                            <div class="md:col-span-2">
                                <label for="test_scenario_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Scénario <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('test_scenario_id') border-red-500 @enderror" 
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
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Description
                            </label>
                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Description détaillée du cas de test...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Préconditions -->
                        <div class="mb-6">
                            <label for="preconditions" class="block text-sm font-medium text-gray-700 mb-1">
                                Préconditions <span class="text-red-500">*</span>
                            </label>
                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('preconditions') border-red-500 @enderror" 
                                      id="preconditions" 
                                      name="preconditions" 
                                      rows="3" 
                                      required 
                                      placeholder="Conditions qui doivent être remplies avant l'exécution du test...">{{ old('preconditions') }}</textarea>
                            @error('preconditions')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Résultat attendu -->
                        <div class="mb-6">
                            <label for="expected_result" class="block text-sm font-medium text-gray-700 mb-1">
                                Résultat attendu <span class="text-red-500">*</span>
                            </label>
                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('expected_result') border-red-500 @enderror" 
                                      id="expected_result" 
                                      name="expected_result" 
                                      rows="3" 
                                      required 
                                      placeholder="Décrivez le résultat attendu de ce cas de test...">{{ old('expected_result') }}</textarea>
                            @error('expected_result')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Étapes de test -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <label class="block text-sm font-medium text-gray-700">
                                    Étapes de test
                                </label>
                                <button type="button" id="addStepBtn" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-plus mr-1"></i> Ajouter une étape
                                </button>
                            </div>
                            
                            <div id="stepsContainer" class="space-y-4">
                                @if(old('steps'))
                                    @foreach(old('steps') as $index => $step)
                                        <div class="step-item border border-gray-200 rounded-lg p-4" data-step="{{ $index }}">
                                            <div class="flex justify-between items-center mb-3">
                                                <h6 class="text-sm font-medium text-gray-700 flex items-center">
                                                    <i class="fas fa-list-ol mr-2 text-blue-500"></i>Étape {{ $index + 1 }}
                                                </h6>
                                                <button type="button" class="remove-step inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                    <i class="fas fa-trash mr-1"></i> Supprimer
                                                </button>
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Action <span class="text-red-500">*</span></label>
                                                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('steps.'.$index.'.action') border-red-500 @enderror" 
                                                              name="steps[{{ $index }}][action]" 
                                                              rows="2" 
                                                              placeholder="Décrivez l'action à effectuer..." 
                                                              required>{{ $step['action'] ?? '' }}</textarea>
                                                    @error('steps.'.$index.'.action')
                                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Résultat attendu <span class="text-red-500">*</span></label>
                                                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('steps.'.$index.'.expected_result') border-red-500 @enderror" 
                                                              name="steps[{{ $index }}][expected_result]" 
                                                              rows="2" 
                                                              placeholder="Résultat attendu pour cette étape..." 
                                                              required>{{ $step['expected_result'] ?? '' }}</textarea>
                                                    @error('steps.'.$index.'.expected_result')
                                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <!-- Étape par défaut -->
                                    <div class="step-item border border-gray-200 rounded-lg p-4" data-step="0">
                                        <div class="flex justify-between items-center mb-3">
                                            <h6 class="text-sm font-medium text-gray-700 flex items-center">
                                                <i class="fas fa-list-ol mr-2 text-blue-500"></i>Étape 1
                                            </h6>
                                            <button type="button" class="remove-step inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                <i class="fas fa-trash mr-1"></i> Supprimer
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-500 mb-1">Action <span class="text-red-500">*</span></label>
                                                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                                          name="steps[0][action]" 
                                                          rows="2" 
                                                          placeholder="Décrivez l'action à effectuer..." 
                                                          required></textarea>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-500 mb-1">Résultat attendu <span class="text-red-500">*</span></label>
                                                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                                          name="steps[0][expected_result]" 
                                                          rows="2" 
                                                          placeholder="Résultat attendu pour cette étape..." 
                                                          required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="text-center py-4" id="noStepsMessage" style="display: none;">
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Aucune étape définie. Cliquez sur "Ajouter une étape" pour commencer.
                                </p>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                            <a href="{{ route('manager.scenarios.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-times mr-2"></i>Annuler
                            </a>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i>Créer le cas de test
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let stepCounter = {{ old('steps') ? count(old('steps')) : 1 }};
            const stepsContainer = document.getElementById('stepsContainer');
            const noStepsMessage = document.getElementById('noStepsMessage');

            // Ajouter une étape
            document.getElementById('addStepBtn').addEventListener('click', function() {
                const stepHtml = `
                    <div class="step-item border border-gray-200 rounded-lg p-4" data-step="${stepCounter}">
                        <div class="flex justify-between items-center mb-3">
                            <h6 class="text-sm font-medium text-gray-700 flex items-center">
                                <i class="fas fa-list-ol mr-2 text-blue-500"></i>Étape ${stepCounter + 1}
                            </h6>
                            <button type="button" class="remove-step inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <i class="fas fa-trash mr-1"></i> Supprimer
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Action <span class="text-red-500">*</span></label>
                                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                          name="steps[${stepCounter}][action]" 
                                          rows="2" 
                                          placeholder="Décrivez l'action à effectuer..." 
                                          required></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Résultat attendu <span class="text-red-500">*</span></label>
                                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                          name="steps[${stepCounter}][expected_result]" 
                                          rows="2" 
                                          placeholder="Résultat attendu pour cette étape..." 
                                          required></textarea>
                            </div>
                        </div>
                    </div>
                `;
                
                stepsContainer.insertAdjacentHTML('beforeend', stepHtml);
                stepCounter++;
                noStepsMessage.style.display = 'none';
                updateStepNumbers();
            });

            // Supprimer une étape
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-step') || e.target.closest('.remove-step')) {
                    const stepItem = e.target.closest('.step-item');
                    stepItem.remove();
                    updateStepNumbers();
                    
                    if (stepsContainer.children.length === 0) {
                        noStepsMessage.style.display = 'block';
                    }
                }
            });

            // Mettre à jour les numéros d'étape
            function updateStepNumbers() {
                const steps = document.querySelectorAll('.step-item');
                steps.forEach((step, index) => {
                    const title = step.querySelector('h6');
                    title.innerHTML = `<i class="fas fa-list-ol mr-2 text-blue-500"></i>Étape ${index + 1}`;
                    step.dataset.step = index;
                });
            }

            // Filtrer les modules selon le scénario sélectionné
            document.getElementById('test_scenario_id').addEventListener('change', function() {
                const selectedScenario = this.value;
                const moduleSelect = document.getElementById('module_id');
                const moduleOptions = moduleSelect.querySelectorAll('option');
                
                if (selectedScenario) {
                    const selectedOption = this.querySelector(`option[value="${selectedScenario}"]`);
                    const projectName = selectedOption ? selectedOption.dataset.project : '';
                    
                    moduleOptions.forEach(option => {
                        if (option.value === '') {
                            option.style.display = 'block';
                            return;
                        }
                        
                        const moduleProject = option.dataset.project;
                        if (moduleProject && projectName) {
                            option.style.display = 'block';
                        }
                    });
                } else {
                    moduleOptions.forEach(option => {
                        option.style.display = 'block';
                    });
                }
                
                moduleSelect.value = '';
            });

            // Déclencher le filtrage au chargement si un scénario est pré-sélectionné
            if (document.getElementById('test_scenario_id').value) {
                document.getElementById('test_scenario_id').dispatchEvent(new Event('change'));
            }
        });
    </script>
</x-app-layout>