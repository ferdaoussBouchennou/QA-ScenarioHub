<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
             {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-edit mr-3"></i>
                                Modifier le scénario
                            </h1>
                            <p class="text-indigo-100 text-lg">
                                Modifiez les caractéristiques de votre scénario de test
                            </p>
                            <div class="mt-3 text-sm bg-white/20 rounded-lg px-3 py-2 inline-block">
                                <i class="fas fa-project-diagram mr-2"></i>
                                Projet: {{ $testScenario->project->name }}
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('manager.scenarios.show', $testScenario) }}"
                                class="bg-white/20 hover:bg-white/30 text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                Voir le scénario
                            </a>
                            <a href="{{ route('manager.scenarios.index') }}"
                                class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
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

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Formulaire principal -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <form action="{{ route('manager.scenarios.update', $testScenario) }}" method="POST" id="scenarioForm" novalidate>
                                @csrf
                                @method('PUT')

                                <!-- Informations générales -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-info-circle mr-2 text-indigo-500"></i>
                                            Informations générales
                                        </h3>
                                    </div>

                                    <!-- Affichage du projet (non modifiable pour manager) -->
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Projet
                                        </label>
                                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 rounded-lg bg-gradient-to-r from-purple-700 to-indigo-600 flex items-center justify-center text-white font-semibold mr-3">
                                                    <i class="fas fa-project-diagram"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-lg font-semibold text-gray-900">{{ $testScenario->project->name }}</h4>
                                                    <p class="text-sm text-gray-600">
                                                        Créé par {{ $testScenario->project->creator->name }}
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="mt-2 text-sm text-gray-500">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Le projet ne peut pas être modifié lors de l'édition
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Module fonctionnel -->
                                    <div class="mb-4">
                                        <label for="module_id" class="block text-sm font-medium text-gray-700 mb-1">
                                            Module fonctionnel
                                        </label>
                                        <select id="module_id" name="module_id"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('module_id') border-red-500 @enderror">
                                            <option value="">Sélectionner un module</option>
                                            @foreach($testScenario->project->modules as $module)
                                                <option value="{{ $module->id }}"
                                                    {{ old('module_id', $testScenario->module_id) == $module->id ? 'selected' : '' }}>
                                                    {{ $module->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('module_id')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <i class="fas fa-check-circle mr-1 text-green-500"></i>
                                            {{ $testScenario->project->modules->count() }} module(s) disponible(s)
                                        </p>
                                    </div>

                                    <div class="mb-4">
                                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                            Titre du scénario <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="title" name="title" value="{{ old('title', $testScenario->title) }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror"
                                            placeholder="Titre du scénario" required maxlength="255">
                                        @error('title')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <span id="title-counter">0</span>/255 caractères
                                        </p>
                                    </div>

                                    <div class="mb-4">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                            Description
                                        </label>
                                        <textarea id="description" name="description" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror"
                                            placeholder="Description détaillée du scénario..." 
                                            maxlength="1000">{{ old('description', $testScenario->description) }}</textarea>
                                        @error('description')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <span id="description-counter">0</span>/1000 caractères
                                        </p>
                                    </div>
                                </div>

                                <!-- Informations de création et validation -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-history mr-2 text-indigo-500"></i>
                                            Informations de suivi
                                        </h3>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Créateur -->
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <i class="fas fa-user-plus text-blue-500 mr-2"></i>
                                                <h4 class="font-semibold text-gray-900">Créé par</h4>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold text-sm mr-2">
                                                    {{ strtoupper(substr($testScenario->creator->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">{{ $testScenario->creator->name }}</p>
                                                    <p class="text-xs text-gray-600">{{ $testScenario->created_at->format('d/m/Y à H:i') }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Statut de validation -->
                                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <i class="fas fa-check-circle text-gray-500 mr-2"></i>
                                                <h4 class="font-semibold text-gray-900">Statut de validation</h4>
                                            </div>
                                            <div class="flex items-center">
                                                @php
                                                    $statusConfig = [
                                                        'pending' => ['class' => 'bg-yellow-100 text-yellow-800', 'icon' => 'fa-clock', 'text' => 'En attente'],
                                                        'validated' => ['class' => 'bg-green-100 text-green-800', 'icon' => 'fa-check-circle', 'text' => 'Validé'],
                                                        'rejected' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'fa-times-circle', 'text' => 'Rejeté']
                                                    ];
                                                    $currentStatus = $statusConfig[$testScenario->validation_status] ?? $statusConfig['pending'];
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $currentStatus['class'] }}">
                                                    <i class="fas {{ $currentStatus['icon'] }} mr-1"></i>
                                                    {{ $currentStatus['text'] }}
                                                </span>
                                            </div>
                                            @if($testScenario->validated_at)
                                                <p class="mt-1 text-xs text-gray-600">
                                                    {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                                    @if($testScenario->validator)
                                                        par {{ $testScenario->validator->name }}
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($testScenario->validation_status === 'rejected' && $testScenario->rejection_reason)
                                        <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4">
                                            <div class="flex items-center mb-2">
                                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                                <h4 class="font-semibold text-red-800">Raison du rejet</h4>
                                            </div>
                                            <p class="text-sm text-red-700">{{ $testScenario->rejection_reason }}</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('manager.scenarios.show', $testScenario) }}" 
                                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    
                                    <button type="submit" id="submit-btn" 
                                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-purple-700 to-indigo-600 hover:from-indigo-700 hover:to-indigo-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <span class="spinner-border spinner-border-sm mr-2 hidden"></span>
                                        <i class="fas fa-save mr-2"></i>
                                        Enregistrer les modifications
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Aide et conseils -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6 mb-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                            Conseils & Aide
                        </h5>
                        <div class="space-y-4">
                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-edit mr-2 text-indigo-500"></i>Modification
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Vous pouvez modifier le titre, la description et le module fonctionnel. 
                                    Le projet ne peut pas être changé après création.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-purple-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-cube mr-2 text-purple-500"></i>Module fonctionnel
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Le module fonctionnel peut être modifié pour mieux organiser vos scénarios.
                                    Il doit appartenir au projet sélectionné.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-green-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-check-double mr-2 text-green-500"></i>Validation automatique
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    En tant que manager, vos modifications sont automatiquement validées.
                                    Les testeurs verront immédiatement les changements.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-yellow-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-history mr-2 text-yellow-500"></i>Historique
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    L'historique de création et de validation est conservé.
                                    La date de dernière modification sera mise à jour.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques du scénario -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-bar mr-2 text-indigo-500"></i>
                            Statistiques
                        </h5>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-clipboard-list text-blue-500 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-700">Cas de test</span>
                                </div>
                                <span class="text-lg font-bold text-gray-900">{{ $testScenario->testCases()->count() }}</span>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-plus text-green-500 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-700">Créé le</span>
                                </div>
                                <span class="text-sm text-gray-900">{{ $testScenario->created_at->format('d/m/Y') }}</span>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-orange-500 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-700">Modifié le</span>
                                </div>
                                <span class="text-sm text-gray-900">{{ $testScenario->updated_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments du DOM
            const elements = {
                form: document.getElementById('scenarioForm'),
                titleInput: document.getElementById('title'),
                titleCounter: document.getElementById('title-counter'),
                descriptionInput: document.getElementById('description'),
                descriptionCounter: document.getElementById('description-counter'),
                submitBtn: document.getElementById('submit-btn')
            };

            // Initialisation
            init();

            function init() {
                setupCharacterCounters();
                setupFormValidation();
            }

            // Compteurs de caractères
            function setupCharacterCounters() {
                if (elements.titleInput && elements.titleCounter) {
                    elements.titleInput.addEventListener('input', function() {
                        elements.titleCounter.textContent = this.value.length;
                    });
                    // Initialiser le compteur avec la valeur existante
                    elements.titleCounter.textContent = elements.titleInput.value.length;
                }

                if (elements.descriptionInput && elements.descriptionCounter) {
                    elements.descriptionInput.addEventListener('input', function() {
                        elements.descriptionCounter.textContent = this.value.length;
                    });
                    // Initialiser le compteur avec la valeur existante
                    elements.descriptionCounter.textContent = elements.descriptionInput.value.length;
                }
            }

            // Validation du formulaire
            function setupFormValidation() {
                if (elements.form) {
                    elements.form.addEventListener('submit', function(e) {
                        if (!validateForm()) {
                            e.preventDefault();
                        } else {
                            // Show loading state
                            elements.submitBtn.disabled = true;
                            elements.submitBtn.querySelector('.spinner-border').classList.remove('hidden');
                        }
                    });
                }
            }

            function validateForm() {
                let isValid = true;
                const errors = [];

                // Validation du titre
                if (!elements.titleInput.value.trim()) {
                    errors.push('Le titre du scénario est obligatoire.');
                    elements.titleInput.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.titleInput.classList.remove('border-red-500');
                }

                // Afficher les erreurs
                if (!isValid) {
                    showToast(errors.join('<br>'), 'error');
                    // Scroll vers la première erreur
                    const firstError = document.querySelector('.border-red-500');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstError.focus();
                    }
                }

                return isValid;
            }

            // Système de notifications toast
            function showToast(message, type = 'info', duration = 5000) {
                const toast = document.createElement('div');
                toast.className = `flex items-center p-4 w-full max-w-xs text-white rounded-lg shadow ${type === 'error' ? 'bg-red-600' : type === 'warning' ? 'bg-yellow-500' : 'bg-indigo-600'}`;
                toast.setAttribute('role', 'alert');

                toast.innerHTML = `
                    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg">
                        <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'} text-white"></i>
                    </div>
                    <div class="ml-3 text-sm font-normal">${message}</div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-white hover:text-gray-100 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                const toastContainer = document.getElementById('toast-container');
                toastContainer.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, duration);
            }
        });
    </script>
</x-app-layout>