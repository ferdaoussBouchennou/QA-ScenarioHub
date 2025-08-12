<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-800 to-indigo-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-play text-lg"></i>
                                </div>
                                Exécuter un Cas de Test
                            </h1>
                            <p class="text-purple-100">
                                Exécutez le cas de test étape par étape et signalez les éventuels bugs
                            </p>
                        </div>
                        
                        <div class="flex gap-3">
                            <a href="{{ route('testeur.executions.index') }}"
                                class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center border border-white/20">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Retour
                            </a>
                            
                            @if($campaign)
                                <a href="{{ route('testeur.campaigns.show', $campaign->id) }}"
                                    class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center border border-white/20">
                                    <i class="fas fa-rocket mr-2"></i>
                                    Voir Campagne
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations du cas de test --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-list-alt text-white text-sm"></i>
                            </div>
                            Informations du Cas de Test
                        </h2>
                        
                        <div class="flex items-center gap-3">
                            @switch($testCase->priority)
                                @case('high')
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Priorité Élevée
                                    </span>
                                    @break
                                @case('medium')
                                    <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Priorité Moyenne
                                    </span>
                                    @break
                                @case('low')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                        <i class="fas fa-check-circle mr-1"></i>Priorité Faible
                                    </span>
                                    @break
                            @endswitch
                            
                            @if($campaign)
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                    <i class="fas fa-rocket mr-1"></i>{{ $campaign->name }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $testCase->title }}</h3>
                            
                            <div class="flex items-center gap-4 mb-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center">
                                        <i class="fas fa-folder text-blue-600 text-xs"></i>
                                    </div>
                                    <span class="text-gray-700 text-sm">{{ $testCase->scenario->project->name }}</span>
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-purple-100 rounded flex items-center justify-center">
                                        <i class="fas fa-bookmark text-purple-600 text-xs"></i>
                                    </div>
                                    <span class="text-gray-700 text-sm">{{ $testCase->scenario->title }}</span>
                                </div>
                            </div>

                            @if($testCase->description)
                                <div class="mb-4">
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-600">{{ $testCase->description }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($testCase->preconditions)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">Préconditions</h4>
                                    <div class="p-3 bg-blue-50 rounded-lg border border-blue-200">
                                        <p class="text-sm text-blue-800">{{ $testCase->preconditions }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-info-circle text-gray-500 mr-2"></i>
                                Informations Complémentaires
                            </h4>
                            
                            <div class="space-y-3">
                                @if($testCase->test_data)
                                    <div>
                                        <span class="text-xs font-medium text-gray-500">Données de test :</span>
                                        <p class="text-sm text-gray-700">{{ $testCase->test_data }}</p>
                                    </div>
                                @endif

                                @if($testCase->expected_result)
                                    <div>
                                        <span class="text-xs font-medium text-gray-500">Résultat attendu :</span>
                                        <p class="text-sm text-gray-700">{{ $testCase->expected_result }}</p>
                                    </div>
                                @endif

                                <div>
                                    <span class="text-xs font-medium text-gray-500">Nombre d'étapes :</span>
                                    <span class="text-sm font-semibold text-gray-700">{{ $testCase->steps->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulaire d'exécution --}}
            <form action="{{ route('testeur.executions.store') }}" method="POST" enctype="multipart/form-data" x-data="executionForm()">
                @csrf
                <input type="hidden" name="test_case_id" value="{{ $testCase->id }}">
                @if($campaign)
                    <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                @endif

                {{-- Étapes d'exécution --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-tasks text-white text-sm"></i>
                            </div>
                            Exécution des Étapes
                            <span class="ml-2 bg-green-100 text-green-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $testCase->steps->count() }} étapes</span>
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-6" id="steps-container">
                            @foreach($testCase->steps as $step)
                                <div class="border border-gray-200 rounded-lg p-6 step-card" data-step="{{ $step->step_number }}">
                                    <div class="flex items-start gap-4">
                                        {{-- Numéro d'étape --}}
                                        <div class="flex-shrink-0">
                                            <div class="w-12 h-12 rounded-lg bg-blue-600 text-white font-bold text-lg flex items-center justify-center shadow-sm">
                                                {{ $step->step_number }}
                                            </div>
                                        </div>

                                        {{-- Contenu de l'étape --}}
                                        <div class="flex-1">
                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                                                <div>
                                                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Action à effectuer</h4>
                                                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                                        <p class="text-sm text-blue-900">{{ $step->action }}</p>
                                                    </div>
                                                </div>

                                                <div>
                                                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Résultat attendu</h4>
                                                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                                                        <p class="text-sm text-green-900">{{ $step->expected_result }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Résultat de l'exécution --}}
                                            <div class="border-t pt-6">
                                                <h5 class="text-md font-semibold text-gray-800 mb-4 flex items-center">
                                                    <i class="fas fa-clipboard-check text-gray-600 mr-2"></i>
                                                    Résultat de l'exécution
                                                </h5>

                                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">Statut de l'étape</label>
                                                        <select name="step_executions[{{ $loop->index }}][status]" 
                                                                class="step-status w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                                                x-on:change="updateStepStatus($event.target.closest('.step-card'), $event.target.value)">
                                                            <option value="">-- Sélectionner le statut --</option>
                                                            <option value="passed">🟢 Réussie - L'étape s'est déroulée comme prévu</option>
                                                            <option value="failed">🔴 Échouée - L'étape a échoué ou produit un résultat incorrect</option>
                                                            <option value="blocked">🟡 Bloquée - Impossible d'exécuter l'étape (dépendance manquante)</option>
                                                            <option value="skipped">⚪ Ignorée - L'étape n'a pas été exécutée volontairement</option>
                                                            <option value="not_applicable">⚫ Non applicable - L'étape ne s'applique pas dans ce contexte</option>
                                                        </select>
                                                        <input type="hidden" name="step_executions[{{ $loop->index }}][step_number]" value="{{ $step->step_number }}">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">Temps d'exécution (minutes)</label>
                                                        <input type="number" name="step_executions[{{ $loop->index }}][execution_time]" 
                                                               class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                                               placeholder="Ex: 5" min="0" step="0.5">
                                                    </div>
                                                </div>

                                                <div class="mt-4">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Résultat obtenu</label>
                                                    <textarea name="step_executions[{{ $loop->index }}][actual_result]" 
                                                              class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                                              rows="3" placeholder="Décrivez ce qui s'est réellement passé..."></textarea>
                                                </div>

                                                <div class="mt-4">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes additionnelles</label>
                                                    <textarea name="step_executions[{{ $loop->index }}][notes]" 
                                                              class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                                              rows="2" placeholder="Commentaires, observations..."></textarea>
                                                </div>

                                                {{-- Section de signalement de bug pour cette étape --}}
                                                <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg bug-section" style="display: none;">
                                                    <h6 class="text-sm font-semibold text-red-800 mb-3 flex items-center">
                                                        <i class="fas fa-bug text-red-600 mr-2"></i>
                                                        Signaler un bug pour cette étape
                                                    </h6>
                                                    
                                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                                                        <div>
                                                            <label class="block text-sm font-medium text-red-700 mb-1">Sévérité du bug</label>
                                                            <select name="bugs[{{ $loop->index }}][severity]" 
                                                                    class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                                                <option value="">-- Sélectionner --</option>
                                                                <option value="low">🟢 Faible</option>
                                                                <option value="medium">🟡 Moyenne</option>
                                                                <option value="high">🟠 Élevée</option>
                                                                <option value="critical">🔴 Critique</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <div>
                                                            <label class="block text-sm font-medium text-red-700 mb-1">Priorité</label>
                                                            <select name="bugs[{{ $loop->index }}][priority]" 
                                                                    class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                                                <option value="">-- Sélectionner --</option>
                                                                <option value="low">Faible</option>
                                                                <option value="medium">Moyenne</option>
                                                                <option value="high">Élevée</option>
                                                                <option value="urgent">Urgente</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="block text-sm font-medium text-red-700 mb-1">Titre du bug</label>
                                                        <input type="text" name="bugs[{{ $loop->index }}][title]" 
                                                               class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                                               placeholder="Titre court et descriptif du bug">
                                                        <input type="hidden" name="bugs[{{ $loop->index }}][step_number]" value="{{ $step->step_number }}">
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="block text-sm font-medium text-red-700 mb-1">Description du bug</label>
                                                        <textarea name="bugs[{{ $loop->index }}][description]" 
                                                                  class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                                                  rows="3" placeholder="Décrivez le problème en détail..."></textarea>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="block text-sm font-medium text-red-700 mb-1">Captures d'écran</label>
                                                        <input type="file" name="bugs[{{ $loop->index }}][attachments][]" 
                                                               class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                                               multiple accept="image/*,.pdf,.doc,.docx">
                                                        <p class="text-xs text-red-600 mt-1">Formats acceptés : images, PDF, documents Word (max 10MB par fichier)</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Résumé de l'exécution --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-clipboard-list text-white text-sm"></i>
                            </div>
                            Résumé de l'Exécution
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Statut global de l'exécution *</label>
                                <select name="status" id="status" required 
                                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                        x-model="overallStatus">
                                    <option value="">-- Sélectionner le statut global --</option>
                                    <option value="passed">🟢 Réussie - Toutes les étapes critiques ont réussi</option>
                                    <option value="failed">🔴 Échouée - Une ou plusieurs étapes importantes ont échoué</option>
                                    <option value="blocked">🟡 Bloquée - L'exécution ne peut pas être complétée</option>
                                    <option value="skipped">⚪ Ignorée - L'exécution n'a pas été complètement effectuée</option>

                                </select>
                            </div>

                            <div>
                                <label for="execution_time" class="block text-sm font-medium text-gray-700 mb-2">Temps d'exécution total (minutes)</label>
                                <input type="number" name="execution_time" id="execution_time" 
                                       class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                       placeholder="Ex: 15" min="0" step="0.5" x-model="totalExecutionTime">
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes globales de l'exécution</label>
                            <textarea name="notes" id="notes" 
                                      class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                                      rows="4" placeholder="Commentaires généraux, observations, recommandations..."></textarea>
                        </div>

                        <div class="mt-6">
                            <label for="environment_info" class="block text-sm font-medium text-gray-700 mb-2">Informations d'environnement</label>
                            <textarea name="environment_info" id="environment_info" 
                                      class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                                      rows="3" placeholder="Navigateur, OS, version, configuration particulière..."></textarea>
                        </div>

                        {{-- Statistiques en temps réel --}}
                        <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Statistiques de l'exécution</h4>
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4" id="execution-stats">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-green-500" x-text="stats.passed">0</div>
                                    <div class="text-xs text-gray-500">🟢 Réussies</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-red-500" x-text="stats.failed">0</div>
                                    <div class="text-xs text-gray-500">🔴 Échouées</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-yellow-500" x-text="stats.blocked">0</div>
                                    <div class="text-xs text-gray-500">🟡 Bloquées</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-gray-400" x-text="stats.skipped">0</div>
                                    <div class="text-xs text-gray-500">⚪ Ignorées</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        <span class="text-sm text-gray-600">
                            Assurez-vous d'avoir rempli tous les champs obligatoires avant de soumettre.
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('testeur.executions.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-6 py-2 rounded-lg transition-colors flex items-center">
                            <i class="fas fa-times mr-2"></i>
                            Annuler
                        </a>
                        
                        <button type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-2 rounded-lg transition-colors flex items-center shadow-md">
                            <i class="fas fa-check mr-2"></i>
                            Enregistrer l'Exécution
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Scripts Alpine.js --}}
    <script>
        function executionForm() {
            return {
                overallStatus: '',
                totalExecutionTime: 0,
                stats: {
                    passed: 0,
                    failed: 0,
                    blocked: 0,
                    skipped: 0,
                    not_applicable: 0
                },

                updateStepStatus(stepCard, status) {
                    // Afficher/masquer la section bug si l'étape a échoué
                    const bugSection = stepCard.querySelector('.bug-section');
                    if (status === 'failed') {
                        bugSection.style.display = 'block';
                    } else {
                        bugSection.style.display = 'none';
                        // Réinitialiser les champs du bug
                        bugSection.querySelectorAll('input, select, textarea').forEach(field => {
                            field.value = '';
                        });
                    }

                    // Mettre à jour les couleurs de l'étape
                    const stepNumber = stepCard.querySelector('.w-12.h-12');
                    stepNumber.className = 'w-12 h-12 rounded-lg text-white font-bold text-lg flex items-center justify-center shadow-sm ';
                    
                    switch(status) {
                        case 'passed':
                            stepNumber.className += 'bg-green-500';
                            break;
                        case 'failed':
                            stepNumber.className += 'bg-red-500';
                            break;
                        case 'blocked':
                            stepNumber.className += 'bg-yellow-500';
                            break;
                        case 'skipped':
                            stepNumber.className += 'bg-gray-400';
                            break;
                        case 'not_applicable':
                            stepNumber.className += 'bg-gray-800';
                            break;
                        default:
                            stepNumber.className += 'bg-blue-600';
                    }

                    // Recalculer les statistiques
                    this.updateStats();
                    
                    // Suggérer un statut global
                    this.suggestOverallStatus();
                },

                updateStats() {
                    const statuses = document.querySelectorAll('.step-status');
                    this.stats = { passed: 0, failed: 0, blocked: 0, skipped: 0, not_applicable: 0 };
                    
                    statuses.forEach(select => {
                        if (select.value && this.stats.hasOwnProperty(select.value)) {
                            this.stats[select.value]++;
                        }
                    });
                },

                suggestOverallStatus() {
                    const total = this.stats.passed + this.stats.failed + this.stats.blocked + this.stats.skipped + this.stats.not_applicable;
                    
                    if (total === 0) {
                        this.overallStatus = '';
                        return;
                    }

                    // Logique améliorée pour suggérer le statut global
                    if (this.stats.failed > 0) {
                        // S'il y a des échecs, le statut global est généralement "failed"
                        this.overallStatus = 'failed';
                    } else if (this.stats.blocked > 0) {
                        // S'il y a des blocages sans échecs, le statut est "blocked"
                        this.overallStatus = 'blocked';
                    } else if (this.stats.passed > 0 && this.stats.skipped + this.stats.not_applicable < total) {
                        // Si il y a des réussites et que toutes les étapes ne sont pas skipped/not_applicable
                        this.overallStatus = 'passed';
                    } else if (this.stats.not_applicable === total) {
                        // Si toutes les étapes sont non applicables
                        this.overallStatus = 'not_applicable';
                    } else if (this.stats.skipped > 0) {
                        // Si il y a principalement des étapes ignorées
                        this.overallStatus = 'skipped';
                    } else {
                        // Par défaut, si il y a au moins une étape réussie
                        this.overallStatus = 'passed';
                    }

                    // Calculer le temps total
                    const executionTimes = document.querySelectorAll('input[name*="execution_time"]');
                    let total = 0;
                    executionTimes.forEach(input => {
                        if (input.value && input.name.includes('step_executions')) {
                            total += parseFloat(input.value) || 0;
                        }
                    });
                    this.totalExecutionTime = total;
                }
            }
        }

        function saveDraft() {
            const formData = new FormData(document.querySelector('form'));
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
                    showNotification('Brouillon sauvegardé avec succès!', 'success');
                } else {
                    showNotification('Erreur lors de la sauvegarde du brouillon', 'error');
                }
            })
            .catch(error => {
                showNotification('Erreur lors de la sauvegarde du brouillon', 'error');
            });
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Auto-save des données toutes les 2 minutes
        setInterval(() => {
            const hasData = document.querySelectorAll('input[value], select[value], textarea[value]').length > 0;
            if (hasData) {
                saveDraft();
            }
        }, 120000);

        // Avertir avant de quitter la page s'il y a des données non sauvegardées
        window.addEventListener('beforeunload', function(e) {
            const hasUnsavedData = document.querySelectorAll('input:not([type="hidden"]), select, textarea').some(
                field => field.value && field.value.trim() !== ''
            );
            
            if (hasUnsavedData) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // Prévisualisation des images uploadées
        document.addEventListener('change', function(e) {
            if (e.target.type === 'file' && e.target.accept.includes('image')) {
                const files = e.target.files;
                const previewContainer = e.target.nextElementSibling;
                
                if (files.length > 0) {
                    let previewHTML = '<div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-2">';
                    
                    Array.from(files).forEach((file, index) => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                previewHTML += `
                                    <div class="relative">
                                        <img src="${event.target.result}" alt="Preview ${index + 1}" 
                                             class="w-full h-20 object-cover rounded border">
                                        <span class="absolute top-1 right-1 bg-black bg-opacity-50 text-white text-xs px-1 rounded">
                                            ${index + 1}
                                        </span>
                                    </div>
                                `;
                                
                                if (index === files.length - 1) {
                                    previewHTML += '</div>';
                                    if (!e.target.nextElementSibling.querySelector('.preview-images')) {
                                        const previewDiv = document.createElement('div');
                                        previewDiv.className = 'preview-images';
                                        previewDiv.innerHTML = previewHTML;
                                        e.target.parentNode.appendChild(previewDiv);
                                    }
                                }
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }
            }
        });

        // Validation côté client avant soumission
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = document.querySelectorAll('[required]');
            let isValid = true;
            let firstInvalidField = null;

            requiredFields.forEach(field => {
                if (!field.value || field.value.trim() === '') {
                    isValid = false;
                    field.classList.add('border-red-500');
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            // Vérifier qu'au moins une étape a un statut
            const stepStatuses = document.querySelectorAll('.step-status');
            const hasStepStatus = Array.from(stepStatuses).some(select => select.value !== '');
            
            if (!hasStepStatus) {
                isValid = false;
                showNotification('Veuillez définir le statut d\'au moins une étape', 'error');
                stepStatuses[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // Vérifier la cohérence des bugs signalés
            const failedSteps = Array.from(stepStatuses).filter(select => select.value === 'failed');
            failedSteps.forEach((stepSelect, index) => {
                const stepCard = stepSelect.closest('.step-card');
                const bugSection = stepCard.querySelector('.bug-section');
                const bugTitle = bugSection.querySelector('input[name*="[title]"]');
                const bugDescription = bugSection.querySelector('textarea[name*="[description]"]');
                const bugSeverity = bugSection.querySelector('select[name*="[severity]"]');
                
                if (!bugTitle.value || !bugDescription.value || !bugSeverity.value) {
                    isValid = false;
                    showNotification(`Veuillez remplir les informations du bug pour l'étape ${stepCard.dataset.step}`, 'error');
                    bugSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            if (!isValid) {
                e.preventDefault();
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }
                return false;
            }

            // Confirmation avant soumission
            const confirmMessage = `Êtes-vous sûr de vouloir enregistrer cette exécution avec le statut "${document.getElementById('status').selectedOptions[0].text}" ?`;
            if (!confirm(confirmMessage)) {
                e.preventDefault();
                return false;
            }

            // Afficher un indicateur de chargement
            const submitButton = document.querySelector('button[type="submit"]');
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
            submitButton.disabled = true;
        });

        // Raccourcis clavier
        document.addEventListener('keydown', function(e) {
            // Ctrl+S pour sauvegarder brouillon
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                saveDraft();
            }
            
            // Ctrl+Enter pour soumettre
            if (e.ctrlKey && e.key === 'Enter') {
                e.preventDefault();
                document.querySelector('button[type="submit"]').click();
            }
        });
    </script>

    

    {{-- Ajout de meta pour CSRF --}}
    @push('head')
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endpush
</x-app-layout>