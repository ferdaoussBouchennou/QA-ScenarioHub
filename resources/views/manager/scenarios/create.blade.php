<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
             {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-plus-circle mr-3"></i>
                                Créer un nouveau scénario
                            </h1>
                            <p class="text-indigo-100 text-lg">
                                Définissez les caractéristiques de votre scénario de test
                            </p>
                        </div>
                        <a href="{{ route('manager.scenarios.index') }}"
                            class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Retour à la liste
                        </a>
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
                            <form action="{{ route('manager.scenarios.store') }}" method="POST" id="scenarioForm" novalidate>
                                @csrf

                                <!-- Informations générales -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-info-circle mr-2 text-indigo-500"></i>
                                            Informations générales
                                        </h3>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="project_id" class="block text-sm font-medium text-gray-700 mb-1">
                                                Projet <span class="text-red-500">*</span>
                                            </label>
                                            <select id="project_id" name="project_id" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('project_id') border-red-500 @enderror">
                                                <option value="">Sélectionner un projet</option>
                                                @foreach($projects as $project)
                                                    <option value="{{ $project->id }}"
                                                        {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}
                                                        data-modules="{{ $project->modules->toJson() }}">
                                                        {{ $project->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('project_id')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="module_id" class="block text-sm font-medium text-gray-700 mb-1">
                                                Module fonctionnel
                                            </label>
                                            <select id="module_id" name="module_id"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('module_id') border-red-500 @enderror"
                                                {{ !$selectedProjectId ? 'disabled' : '' }}>
                                                <option value="">Sélectionner un module</option>
                                                @if(isset($modules) && $modules->count() > 0)
                                                    @foreach($modules as $module)
                                                        <option value="{{ $module->id }}"
                                                            {{ old('module_id') == $module->id ? 'selected' : '' }}>
                                                            {{ $module->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('module_id')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500" id="module-help">
                                                @if(!$selectedProjectId)
                                                    <i class="fas fa-info-circle mr-1"></i>Sélectionnez d'abord un projet pour voir les modules
                                                @elseif(isset($modules) && $modules->isEmpty())
                                                    <i class="fas fa-exclamation-triangle mr-1 text-yellow-500"></i>Ce projet n'a pas encore de modules définis
                                                @elseif(isset($modules))
                                                    <i class="fas fa-check-circle mr-1 text-green-500"></i>{{ $modules->count() }} module(s) disponible(s)
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                            Titre du scénario <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="title" name="title" value="{{ old('title') }}"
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
                                            maxlength="1000">{{ old('description') }}</textarea>
                                        @error('description')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <span id="description-counter">0</span>/1000 caractères
                                        </p>
                                    </div>
                                </div>

                                <!-- Responsable du scénario (Info Manager actuel) -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-user-tie mr-2 text-indigo-500"></i>
                                            Responsable du scénario
                                        </h3>
                                    </div>

                                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 rounded-full bg-gradient-to-r from-purple-700 to-indigo-600 flex items-center justify-center text-white font-semibold text-lg mr-4">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ auth()->user()->email }}</p>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-500 text-slate-200">
                                                    Manager responsable
                                                </span>
                                            </div>
                                        </div>
                                        <p class="mt-2 text-sm text-indigo-600">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Vous serez automatiquement défini comme responsable de ce scénario.
                                        </p>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('manager.scenarios.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    
                                    <button type="submit" id="submit-btn" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-purple-700 to-indigo-600 hover:from-indigo-700 hover:to-indigo-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <span class="spinner-border spinner-border-sm mr-2 hidden"></span>
                                        <i class="fas fa-save mr-2"></i>
                                        Créer le scénario
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Aide et conseils -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                            Conseils & Aide
                        </h5>
                        <div class="space-y-4">
                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-project-diagram mr-2 text-slate-500"></i>Projet
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Sélectionnez le projet auquel ce scénario de test appartient. 
                                    La liste des modules se mettra à jour automatiquement.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-purple-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-cube mr-2 text-purple-500"></i>Module fonctionnel
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Choisissez le module fonctionnel spécifique concerné par ce scénario.
                                    Le module est optionnel mais recommandé pour une meilleure organisation.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-green-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-heading mr-2 text-green-500"></i>Titre du scénario
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Utilisez un titre clair et descriptif qui résume l'objectif du test.
                                    Exemple : "Connexion utilisateur avec email valide".
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-clipboard-list mr-2 text-indigo-500"></i>Description
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Décrivez en détail l'objectif du scénario, le contexte d'utilisation
                                    et les conditions préalables si nécessaire.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-yellow-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-user-tie mr-2 text-yellow-500"></i>Responsabilité
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    En tant que manager, vous aurez tous les droits sur ce scénario :
                                    modification, validation, et assignation aux testeurs.
                                </p>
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
                projectSelect: document.getElementById('project_id'),
                moduleSelect: document.getElementById('module_id'),
                moduleHelp: document.getElementById('module-help'),
                submitBtn: document.getElementById('submit-btn')
            };

            // Initialisation
            init();

            function init() {
                setupCharacterCounters();
                setupProjectModuleRelation();
                setupFormValidation();
                
                // Charger les modules si un projet est déjà sélectionné
                if (elements.projectSelect.value) {
                    loadModules(elements.projectSelect.value);
                }
            }

            // Compteurs de caractères
            function setupCharacterCounters() {
                if (elements.titleInput && elements.titleCounter) {
                    elements.titleInput.addEventListener('input', function() {
                        elements.titleCounter.textContent = this.value.length;
                    });
                    elements.titleCounter.textContent = elements.titleInput.value.length;
                }

                if (elements.descriptionInput && elements.descriptionCounter) {
                    elements.descriptionInput.addEventListener('input', function() {
                        elements.descriptionCounter.textContent = this.value.length;
                    });
                    elements.descriptionCounter.textContent = elements.descriptionInput.value.length;
                }
            }

            // Relation projet-module
            function setupProjectModuleRelation() {
                if (elements.projectSelect) {
                    elements.projectSelect.addEventListener('change', function() {
                        loadModules(this.value);
                    });
                }
            }

            // Fonction pour charger les modules d'un projet
            function loadModules(projectId) {
                // Réinitialiser
                elements.moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
                elements.moduleSelect.disabled = true;
                
                if (!projectId) {
                    elements.moduleHelp.innerHTML = '<i class="fas fa-info-circle mr-1"></i>Sélectionnez d\'abord un projet pour voir les modules';
                    return;
                }
                
                // Trouver le projet sélectionné
                const projectOption = elements.projectSelect.querySelector(`option[value="${projectId}"]`);
                if (!projectOption) return;
                
                try {
                    const modules = JSON.parse(projectOption.dataset.modules || '[]');
                    
                    if (modules.length > 0) {
                        modules.forEach(module => {
                            const option = new Option(module.name, module.id);
                            elements.moduleSelect.add(option);
                        });
                        elements.moduleHelp.innerHTML = `<i class="fas fa-check-circle mr-1 text-green-500"></i>${modules.length} module(s) disponible(s)`;
                    } else {
                        elements.moduleHelp.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-yellow-500"></i>Ce projet n\'a pas encore de modules définis';
                    }
                    
                    elements.moduleSelect.disabled = false;
                } catch (e) {
                    console.error("Erreur lors du chargement des modules", e);
                    elements.moduleHelp.innerHTML = '<i class="fas fa-exclamation-circle mr-1 text-red-500"></i>Erreur lors du chargement des modules';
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

                // Validation du projet
                if (!elements.projectSelect.value) {
                    errors.push('Le projet est obligatoire.');
                    elements.projectSelect.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.projectSelect.classList.remove('border-red-500');
                }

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