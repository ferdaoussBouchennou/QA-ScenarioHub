{{-- resources/views/testeur/executions/create.blade.php --}}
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
                                <span class="text-sm font-medium text-gray-500">Nouvelle Exécution</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Exécuter un Cas de Test
                        </h1>
                        <p class="mt-1 text-sm text-gray-600">
                            Exécution : {{ $testCase->title }}
                        </p>
                    </div>
                    <a href="{{ route('testeur.executions.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>
                </div>
            </div>

            <form action="{{ route('testeur.executions.store') }}" method="POST" id="executionForm">
                @csrf
                <input type="hidden" name="test_case_id" value="{{ $testCase->id }}">
                @if($campaign)
                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Formulaire principal --}}
                    <div class="lg:col-span-2 space-y-6">
                        {{-- Informations du cas de test --}}
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Cas de Test à Exécuter</h3>
                            </div>
                            <div class="px-6 py-4">
                                <div class="space-y-4">
                                    <div>
                                        <h4 class="text-lg font-medium text-gray-900">{{ $testCase->title }}</h4>
                                        @if($testCase->description)
                                        <p class="mt-2 text-sm text-gray-600">{{ $testCase->description }}</p>
                                        @endif
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gray-200">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Scénario</dt>
                                            <dd class="mt-1 text-sm text-gray-900">{{ $testCase->scenario->title }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Projet</dt>
                                            <dd class="mt-1 text-sm text-gray-900">{{ $testCase->scenario->project->name }}</dd>
                                        </div>
                                        @if($campaign)
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Campagne</dt>
                                            <dd class="mt-1 text-sm text-gray-900">{{ $campaign->name }}</dd>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Étapes du test --}}
                        @if($testCase->steps->count() > 0)
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">
                                    Étapes du Test
                                    <span class="text-sm font-normal text-gray-500">
                                        ({{ $testCase->steps->count() }} étapes)
                                    </span>
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Exécutez chaque étape et renseignez le résultat obtenu.
                                </p>
                            </div>
                            <div class="divide-y divide-gray-200">
                                @foreach($testCase->steps as $step)
                                <div class="px-6 py-6" data-step="{{ $step->step_number }}">
                                    <div class="space-y-4">
                                        {{-- En-tête de l'étape --}}
                                        <div class="flex items-center space-x-3">
                                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-800 rounded-full flex items-center justify-center text-sm font-medium">
                                                {{ $step->step_number }}
                                            </span>
                                            <h4 class="text-lg font-medium text-gray-900">Étape {{ $step->step_number }}</h4>
                                        </div>

                                        {{-- Détails de l'étape --}}
                                        <div class="ml-11 space-y-3">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Action à effectuer</label>
                                                <div class="mt-1 p-3 bg-blue-50 border border-blue-200 rounded-md">
                                                    <p class="text-sm text-gray-900">{{ $step->action }}</p>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Résultat attendu</label>
                                                <div class="mt-1 p-3 bg-green-50 border border-green-200 rounded-md">
                                                    <p class="text-sm text-gray-900">{{ $step->expected_result }}</p>
                                                </div>
                                            </div>

                                            {{-- Statut de l'étape --}}
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Statut de l'exécution <span class="text-red-500">*</span>
                                                </label>
                                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                                    <label class="relative flex items-center p-3 bg-white border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-green-500">
                                                        <input type="radio" name="step_executions[{{ $loop->index }}][status]" value="passed" 
                                                               class="sr-only peer" required>
                                                        <div class="flex items-center space-x-2">
                                                            <i class="fas fa-check-circle text-green-600"></i>
                                                            <span class="text-sm font-medium text-gray-900">Réussi</span>
                                                        </div>
                                                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-green-500 rounded-lg"></div>
                                                    </label>

                                                    <label class="relative flex items-center p-3 bg-white border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-red-500">
                                                        <input type="radio" name="step_executions[{{ $loop->index }}][status]" value="failed" 
                                                               class="sr-only peer">
                                                        <div class="flex items-center space-x-2">
                                                            <i class="fas fa-times-circle text-red-600"></i>
                                                            <span class="text-sm font-medium text-gray-900">Échoué</span>
                                                        </div>
                                                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-red-500 rounded-lg"></div>
                                                    </label>

                                                    <label class="relative flex items-center p-3 bg-white border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-yellow-500">
                                                        <input type="radio" name="step_executions[{{ $loop->index }}][status]" value="blocked" 
                                                               class="sr-only peer">
                                                        <div class="flex items-center space-x-2">
                                                            <i class="fas fa-exclamation-circle text-yellow-600"></i>
                                                            <span class="text-sm font-medium text-gray-900">Bloqué</span>
                                                        </div>
                                                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-yellow-500 rounded-lg"></div>
                                                    </label>

                                                    <label class="relative flex items-center p-3 bg-white border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-gray-500">
                                                        <input type="radio" name="step_executions[{{ $loop->index }}][status]" value="skipped" 
                                                               class="sr-only peer">
                                                        <div class="flex items-center space-x-2">
                                                            <i class="fas fa-minus-circle text-gray-600"></i>
                                                            <span class="text-sm font-medium text-gray-900">Ignoré</span>
                                                        </div>
                                                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-gray-500 rounded-lg"></div>
                                                    </label>
                                                </div>
                                            </div>

                                            {{-- Champs cachés pour les données de l'étape --}}
                                            <input type="hidden" name="step_executions[{{ $loop->index }}][step_number]" value="{{ $step->step_number }}">

                                            {{-- Résultat obtenu --}}
                                            <div>
                                                <label for="step_{{ $step->step_number }}_actual_result" class="block text-sm font-medium text-gray-700">
                                                    Résultat obtenu
                                                </label>
                                                <textarea name="step_executions[{{ $loop->index }}][actual_result]" 
                                                          id="step_{{ $step->step_number }}_actual_result" 
                                                          rows="3" 
                                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                          placeholder="Décrivez ce qui s'est réellement passé..."></textarea>
                                            </div>

                                            {{-- Notes --}}
                                            <div>
                                                <label for="step_{{ $step->step_number }}_notes" class="block text-sm font-medium text-gray-700">
                                                    Notes complémentaires
                                                </label>
                                                <textarea name="step_executions[{{ $loop->index }}][notes]" 
                                                          id="step_{{ $step->step_number }}_notes" 
                                                          rows="2" 
                                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                          placeholder="Notes additionnelles, problèmes rencontrés..."></textarea>
                                            </div>

                                            {{-- Temps d'exécution --}}
                                            <div>
                                                <label for="step_{{ $step->step_number }}_execution_time" class="block text-sm font-medium text-gray-700">
                                                    Temps d'exécution (secondes)
                                                </label>
                                                <input type="number" 
                                                       name="step_executions[{{ $loop->index }}][execution_time]" 
                                                       id="step_{{ $step->step_number }}_execution_time" 
                                                       min="0" 
                                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                       placeholder="Ex: 30">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Informations générales de l'exécution --}}
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Informations Générales</h3>
                            </div>
                            <div class="px-6 py-4 space-y-4">
                                {{-- Statut global --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Statut global de l'exécution <span class="text-red-500">*</span>
                                    </label>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                        <label class="relative flex items-center p-4 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-green-500">
                                            <input type="radio" name="status" value="passed" class="sr-only peer" required>
                                            <div class="flex flex-col items-center space-y-2">
                                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                                                <span class="text-sm font-medium text-gray-900">Réussi</span>
                                            </div>
                                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-green-500 peer-checked:bg-green-50 rounded-lg"></div>
                                        </label>

                                        <label class="relative flex items-center p-4 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-red-500">
                                            <input type="radio" name="status" value="failed" class="sr-only peer">
                                            <div class="flex flex-col items-center space-y-2">
                                                <i class="fas fa-times-circle text-2xl text-red-600"></i>
                                                <span class="text-sm font-medium text-gray-900">Échoué</span>
                                            </div>
                                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-red-500 peer-checked:bg-red-50 rounded-lg"></div>
                                        </label>

                                        <label class="relative flex items-center p-4 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-yellow-500">
                                            <input type="radio" name="status" value="blocked" class="sr-only peer">
                                            <div class="flex flex-col items-center space-y-2">
                                                <i class="fas fa-exclamation-circle text-2xl text-yellow-600"></i>
                                                <span class="text-sm font-medium text-gray-900">Bloqué</span>
                                            </div>
                                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-yellow-500 peer-checked:bg-yellow-50 rounded-lg"></div>
                                        </label>

                                        <label class="relative flex items-center p-4 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 focus-within:ring-2 focus-within:ring-gray-500">
                                            <input type="radio" name="status" value="skipped" class="sr-only peer">
                                            <div class="flex flex-col items-center space-y-2">
                                                <i class="fas fa-minus-circle text-2xl text-gray-600"></i>
                                                <span class="text-sm font-medium text-gray-900">Ignoré</span>
                                            </div>
                                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-gray-500 peer-checked:bg-gray-50 rounded-lg"></div>
                                        </label>
                                    </div>
                                </div>

                                {{-- Notes générales --}}
                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700">
                                        Notes générales
                                    </label>
                                    <textarea name="notes" id="notes" rows="4" 
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                              placeholder="Observations générales, problèmes rencontrés, suggestions..."></textarea>
                                </div>

                                {{-- Temps d'exécution global --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="execution_time" class="block text-sm font-medium text-gray-700">
                                            Temps d'exécution total (secondes)
                                        </label>
                                        <input type="number" name="execution_time" id="execution_time" min="0" 
                                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                               placeholder="Ex: 300">
                                        <p class="mt-1 text-xs text-gray-500">Temps total pour exécuter tous les tests</p>
                                    </div>

                                    <div>
                                        <label for="environment_info" class="block text-sm font-medium text-gray-700">
                                            Environnement de test
                                        </label>
                                        <input type="text" name="environment_info" id="environment_info" 
                                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                               placeholder="Ex: Chrome 120, Windows 11">
                                        <p class="mt-1 text-xs text-gray-500">Navigateur, OS, version, etc.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <div class="space-y-6">
                        {{-- Actions --}}
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Actions</h3>
                            </div>
                            <div class="px-6 py-4 space-y-3">
                                <button type="submit" 
                                        class="w-full inline-flex items-center justify-center px-4 py-3 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <i class="fas fa-save mr-2"></i>
                                    Enregistrer l'Exécution
                                </button>
                                
                                <button type="button" onclick="saveDraft()" 
                                        class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-file-alt mr-2"></i>
                                    Sauvegarder le Brouillon
                                </button>
                                
                                <a href="{{ route('testeur.executions.index') }}" 
                                   class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-times mr-2"></i>
                                    Annuler
                                </a>
                            </div>
                        </div>

                        {{-- Aide --}}
                        <div class="bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="px-6 py-4">
                                <h3 class="text-sm font-medium text-blue-900 mb-3">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Aide à l'exécution
                                </h3>
                                <div class="space-y-2 text-sm text-blue-800">
                                    <p><strong>Étapes :</strong> Exécutez chaque étape dans l'ordre et renseignez le résultat.</p>
                                    <p><strong>Statuts :</strong></p>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                        <li><span class="text-green-600">Réussi</span> : L'étape fonctionne comme attendu</li>
                                        <li><span class="text-red-600">Échoué</span> : L'étape ne fonctionne pas</li>
                                        <li><span class="text-yellow-600">Bloqué</span> : Impossible d'exécuter l'étape</li>
                                        <li><span class="text-gray-600">Ignoré</span> : Étape non exécutée</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Informations du test --}}
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Informations</h3>
                            </div>
                            <div class="px-6 py-4 space-y-3">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Cas de test</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $testCase->title }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Scénario</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $testCase->scenario->title }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Projet</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $testCase->scenario->project->name }}</dd>
                                </div>
                                @if($campaign)
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Campagne</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $campaign->name }}</dd>
                                </div>
                                @endif
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Nombre d'étapes</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $testCase->steps->count() }} étapes</dd>
                                </div>
                            </div>
                        </div>

                        {{-- Progression --}}
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">Progression</h3>
                            </div>
                            <div class="px-6 py-4">
                                <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                                    <span>Étapes complétées</span>
                                    <span id="progress-text">0 / {{ $testCase->steps->count() }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500" id="progress-percentage">0% complété</div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const totalSteps = {{ $testCase->steps->count() }};
        
        // Mise à jour de la progression
        function updateProgress() {
            const completedSteps = document.querySelectorAll('input[type="radio"]:checked').length;
            const percentage = totalSteps > 0 ? Math.round((completedSteps / totalSteps) * 100) : 0;
            
            document.getElementById('progress-text').textContent = `${completedSteps} / ${totalSteps}`;
            document.getElementById('progress-bar').style.width = `${percentage}%`;
            document.getElementById('progress-percentage').textContent = `${percentage}% complété`;
        }

        // Écouter les changements de statut
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', updateProgress);
        });

        // Calcul automatique du statut global
        function updateGlobalStatus() {
            const stepStatuses = Array.from(document.querySelectorAll('input[name^="step_executions"][name$="[status]"]:checked'))
                .map(radio => radio.value);
            
            if (stepStatuses.length === 0) return;
            
            const globalStatusRadios = document.querySelectorAll('input[name="status"]');
            
            // Logique de calcul du statut global
            if (stepStatuses.includes('failed')) {
                document.querySelector('input[name="status"][value="failed"]').checked = true;
            } else if (stepStatuses.includes('blocked')) {
                document.querySelector('input[name="status"][value="blocked"]').checked = true;
            } else if (stepStatuses.every(status => status === 'passed')) {
                document.querySelector('input[name="status"][value="passed"]').checked = true;
            } else if (stepStatuses.every(status => status === 'skipped')) {
                document.querySelector('input[name="status"][value="skipped"]').checked = true;
            } else {
                // Cas mixte, laisser à l'utilisateur le choix
            }
        }

        // Écouter les changements de statut des étapes
        document.querySelectorAll('input[name^="step_executions"][name$="[status]"]').forEach(radio => {
            radio.addEventListener('change', updateGlobalStatus);
        });

        // Sauvegarde brouillon
        function saveDraft() {
            const formData = new FormData(document.getElementById('executionForm'));
            formData.append('draft', '1');
            
            fetch('{{ route("testeur.executions.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Brouillon sauvegardé avec succès!');
                } else {
                    alert('Erreur lors de la sauvegarde: ' + (data.message || 'Erreur inconnue'));
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la sauvegarde.');
            });
        }

        // Validation du formulaire
        document.getElementById('executionForm').addEventListener('submit', function(e) {
            const globalStatus = document.querySelector('input[name="status"]:checked');
            if (!globalStatus) {
                e.preventDefault();
                alert('Veuillez sélectionner un statut global pour l\'exécution.');
                document.querySelector('input[name="status"]').focus();
                return false;
            }
        });

        // Auto-sauvegarde toutes les 5 minutes
        setInterval(() => {
            const formData = new FormData(document.getElementById('executionForm'));
            if (formData.get('status') || Array.from(formData.entries()).some(([key]) => key.includes('step_executions'))) {
                saveDraft();
            }
        }, 300000); // 5 minutes

        // Avertissement avant de quitter la page
        let formModified = false;
        document.getElementById('executionForm').addEventListener('change', () => {
            formModified = true;
        });

        window.addEventListener('beforeunload', function(e) {
            if (formModified) {
                e.preventDefault();
                e.returnValue = 'Vous avez des modifications non sauvegardées. Êtes-vous sûr de vouloir quitter?';
            }
        });

        // Marquer comme non modifié lors de la soumission
        document.getElementById('executionForm').addEventListener('submit', () => {
            formModified = false;
        });
    </script>
    @endpush
</x-app-layout>