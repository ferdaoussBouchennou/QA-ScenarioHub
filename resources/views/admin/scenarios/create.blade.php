<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-plus-circle mr-3 text-blue-800"></i>
                    Créer un nouveau scénario
                </h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin.scenarios.index') }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour à la liste
                    </a>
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
                            <form action="{{ route('admin.scenarios.store') }}" method="POST" id="scenarioForm" novalidate>
                                @csrf

                                <!-- Informations générales -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                                            Informations générales
                                        </h3>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="project_id" class="block text-sm font-medium text-gray-700 mb-1">
                                                Projet <span class="text-red-500">*</span>
                                            </label>
                                            <select id="project_id" name="project_id" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('project_id') border-red-500 @enderror"
                                                onchange="loadModules(this.value)">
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
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('module_id') border-red-500 @enderror"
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
                                                    <i class="fas fa-info-circle me-1"></i>Sélectionnez d'abord un projet pour voir les modules
                                                @elseif($modules->isEmpty())
                                                    <i class="fas fa-exclamation-triangle me-1 text-yellow-500"></i>Ce projet n'a pas encore de modules définis
                                                @else
                                                    <i class="fas fa-check-circle me-1 text-green-500"></i>{{ $modules->count() }} module(s) disponible(s)
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                            Titre du scénario <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                                            placeholder="Titre du scénario" required maxlength="255">
                                        @error('title')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            Exemple: "Connexion utilisateur avec email valide"
                                        </p>
                                    </div>

                                    <div class="mb-4">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                            Description
                                        </label>
                                        <textarea id="description" name="description" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                            placeholder="Description détaillée du scénario..." 
                                            maxlength="1000">{{ old('description') }}</textarea>
                                        @error('description')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            Décrivez l'objectif et le contexte du scénario de test
                                        </p>
                                    </div>
                                </div>

                                <!-- Information administrateur -->
                                @if(Auth::user()->isAdmin())
                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                        <strong class="text-blue-800">Information :</strong>
                                    </div>
                                    <p class="text-sm text-blue-700 mt-1">
                                        En tant qu'administrateur, ce scénario sera automatiquement marqué comme <strong>validé</strong> après création.
                                    </p>
                                </div>
                                @endif

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('admin.scenarios.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-save mr-2"></i>Créer le scénario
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
                            <div class="p-3 bg-white border-l-4 border-blue-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-project-diagram mr-2 text-blue-500"></i>Projet
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Sélectionnez le projet auquel ce scénario de test appartient.
                                    La liste des modules se mettra à jour automatiquement.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-purple-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-cube mr-2 text-purple-500"></i>Module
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
                                    Utilisez un titre clair et descriptif. Exemple: "Connexion utilisateur avec email valide".
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-clipboard-list mr-2 text-indigo-500"></i>Description
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Décrivez en détail l'objectif du scénario et le contexte d'utilisation.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fonction pour charger les modules d'un projet
        function loadModules(projectId) {
            const moduleSelect = document.getElementById('module_id');
            const moduleHelp = document.getElementById('module-help');
            
            // Réinitialiser
            moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
            moduleSelect.disabled = true;
            
            if (!projectId) {
                moduleHelp.innerHTML = '<i class="fas fa-info-circle me-1"></i>Sélectionnez d\'abord un projet pour voir les modules';
                return;
            }
            
            // Trouver le projet sélectionné
            const projectOption = document.querySelector(`#project_id option[value="${projectId}"]`);
            if (!projectOption) return;
            
            try {
                const modules = JSON.parse(projectOption.dataset.modules || '[]');
                
                if (modules.length > 0) {
                    modules.forEach(module => {
                        const option = new Option(module.name, module.id);
                        moduleSelect.add(option);
                    });
                    moduleHelp.innerHTML = `<i class="fas fa-check-circle me-1 text-green-500"></i>${modules.length} module(s) disponible(s)`;
                } else {
                    moduleHelp.innerHTML = '<i class="fas fa-exclamation-triangle me-1 text-yellow-500"></i>Ce projet n\'a pas encore de modules définis';
                }
                
                moduleSelect.disabled = false;
            } catch (e) {
                console.error("Erreur lors du chargement des modules", e);
                moduleHelp.innerHTML = '<i class="fas fa-exclamation-circle me-1 text-red-500"></i>Erreur lors du chargement des modules';
            }
        }
        
        // Charger les modules au chargement de la page si un projet est déjà sélectionné
        document.addEventListener('DOMContentLoaded', function() {
            const projectSelect = document.getElementById('project_id');
            if (projectSelect.value) {
                loadModules(projectSelect.value);
            }
        });
    </script>
</x-app-layout>