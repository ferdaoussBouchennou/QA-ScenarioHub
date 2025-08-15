<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-4xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-plus text-lg"></i>
                                </div>
                                Créer un Scénario de Test
                            </h1>
                            <p class="text-indigo-100">
                                Ajoutez un nouveau scénario de test à vos projets assignés
                            </p>
                        </div>
                        
                        <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-sm">Testeur Junior</div>
                                    <div class="text-indigo-100 text-xs">Niveau d'accès</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <div class="mb-6">
                <nav class="flex items-center space-x-1 text-sm text-gray-600">
                    <a href="{{ route('testeur.scenarios.index') }}" class="hover:text-indigo-600 transition-colors">
                        <i class="fas fa-list-check mr-1"></i>
                        Scénarios
                    </a>
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-gray-800 font-medium">Créer un scénario</span>
                </nav>
            </div>

            {{-- Formulaire de création --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-edit text-white text-sm"></i>
                        </div>
                        Informations du Scénario
                    </h2>
                    <p class="text-gray-600 text-sm mt-1">Les scénarios créés par les testeurs juniors nécessitent une validation</p>
                </div>

                <form action="{{ route('testeur.scenarios.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    {{-- Sélection du projet --}}
                    <div>
                        <label for="project_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-folder text-blue-600 mr-2"></i>
                            Projet *
                        </label>
                        <select name="project_id" id="project_id" 
                                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 @error('project_id') border-red-500 @enderror" 
                                onchange="loadModules()" required>
                            <option value="">Sélectionner un projet...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                        {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}
                                        data-modules="{{ json_encode($project->modules) }}">
                                    {{ $project->name }}
                                    @if($project->creator)
                                        - {{ $project->creator->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        @if($projects->isEmpty())
                            <div class="mt-2 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                                <div class="flex items-start gap-2">
                                    <i class="fas fa-info-circle text-amber-600 mt-0.5"></i>
                                    <div class="text-amber-800 text-sm">
                                        <strong>Aucun projet assigné</strong><br>
                                        Vous devez être assigné à au moins un projet pour créer des scénarios. Contactez votre manager pour être ajouté à un projet.
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Sélection du module (optionnel) --}}
                    <div>
                        <label for="module_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-puzzle-piece text-purple-600 mr-2"></i>
                            Module (optionnel)
                        </label>
                        <select name="module_id" id="module_id" 
                                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 @error('module_id') border-red-500 @enderror">
                            <option value="">Aucun module spécifique</option>
                            @foreach($modules as $module)
                                <option value="{{ $module->id }}" {{ old('module_id') == $module->id ? 'selected' : '' }}>
                                    {{ $module->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('module_id')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Titre du scénario --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag text-indigo-600 mr-2"></i>
                            Titre du Scénario *
                        </label>
                        <input type="text" name="title" id="title" 
                               value="{{ old('title') }}"
                               class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 @error('title') border-red-500 @enderror" 
                               placeholder="Ex: Test de connexion utilisateur"
                               maxlength="255" required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Description du scénario --}}
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left text-green-600 mr-2"></i>
                            Description (optionnel)
                        </label>
                        <textarea name="description" id="description" rows="5" 
                                  class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 resize-none @error('description') border-red-500 @enderror" 
                                  placeholder="Décrivez l'objectif et le contexte de ce scénario de test...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Une description claire aide à la validation du scénario
                        </p>
                    </div>

                    {{-- Information sur la validation --}}
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-blue-900 mb-1">Information sur la validation</h4>
                                <div class="text-blue-800 text-sm space-y-1">
                                    <p>• Votre scénario sera créé avec le statut "En attente de validation"</p>
                                    <p>• Il sera examiné par le manager du projet</p>
                                    <p>• Vous pourrez ajouter des cas de test une fois le scénario validé</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                        <button type="submit" 
                                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-lg transition-colors flex items-center justify-center shadow-sm {{ $projects->isEmpty() ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $projects->isEmpty() ? 'disabled' : '' }}>
                            <i class="fas fa-save mr-2"></i>
                            Créer le Scénario
                        </button>
                        
                        <a href="{{ route('testeur.scenarios.index') }}" 
                           class="flex-1 bg-white hover:bg-gray-50 text-gray-700 font-medium px-6 py-3 rounded-lg transition-colors flex items-center justify-center border border-gray-300 shadow-sm">
                            <i class="fas fa-times mr-2"></i>
                            Annuler
                        </a>
                    </div>
                </form>
            </div>

            {{-- Guide d'aide --}}
            <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <div class="w-6 h-6 bg-green-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-question text-white text-xs"></i>
                        </div>
                        Guide de création
                    </h3>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-blue-600 text-xs font-bold">1</span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Choisir un projet</h4>
                                    <p class="text-gray-600 text-sm">Sélectionnez un projet auquel vous êtes assigné</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-blue-600 text-xs font-bold">2</span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Module (optionnel)</h4>
                                    <p class="text-gray-600 text-sm">Associez le scénario à un module spécifique si nécessaire</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-blue-600 text-xs font-bold">3</span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Titre clair</h4>
                                    <p class="text-gray-600 text-sm">Utilisez un titre descriptif et concis</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-blue-600 text-xs font-bold">4</span>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Description détaillée</h4>
                                    <p class="text-gray-600 text-sm">Expliquez l'objectif et le contexte du test</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript pour la gestion des modules --}}
    <script>
        function loadModules() {
            const projectSelect = document.getElementById('project_id');
            const moduleSelect = document.getElementById('module_id');
            
            // Réinitialiser les modules
            moduleSelect.innerHTML = '<option value="">Aucun module spécifique</option>';
            
            if (projectSelect.value) {
                const selectedOption = projectSelect.options[projectSelect.selectedIndex];
                const modules = JSON.parse(selectedOption.dataset.modules || '[]');
                
                modules.forEach(module => {
                    const option = document.createElement('option');
                    option.value = module.id;
                    option.textContent = module.name;
                    moduleSelect.appendChild(option);
                });
            }
        }

        // Charger les modules au chargement de la page si un projet est déjà sélectionné
        document.addEventListener('DOMContentLoaded', function() {
            loadModules();
        });
    </script>
</x-app-layout>