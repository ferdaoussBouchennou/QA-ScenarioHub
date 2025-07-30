<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-plus-circle mr-3 text-blue-800"></i>
                        Créer une Nouvelle Campagne
                    </h1>
                    <p class="text-gray-500 mt-1">Créez une nouvelle campagne de test pour organiser vos cas de test</p>
                </div>
                <a href="{{ route('admin.campaigns.index') }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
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

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Formulaire principal -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                                Informations de la Campagne
                            </h3>
                        </div>
                        <div class="p-6">
                            <form method="POST" action="{{ route('admin.campaigns.store') }}">
                                @csrf

                                <!-- Nom de la campagne -->
                                <div class="mb-4">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nom de la campagne <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required 
                                           placeholder="Ex: Tests de régression v2.1">
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="mb-4">
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="4" 
                                              placeholder="Décrivez l'objectif et le périmètre de cette campagne...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Projet -->
                                <div class="mb-4">
                                    <label for="project_id" class="block text-sm font-medium text-gray-700 mb-1">
                                        Projet <span class="text-red-500">*</span>
                                    </label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('project_id') border-red-500 @enderror" 
                                            id="project_id" 
                                            name="project_id" 
                                            required>
                                        <option value="">Sélectionnez un projet</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" 
                                                    {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }} 
                                                <small class="text-gray-500">({{ $project->creator->name }})</small>
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('project_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Statut -->
                                <div class="mb-6">
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                        Statut <span class="text-red-500">*</span>
                                    </label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                                            Brouillon
                                        </option>
                                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>
                                            Terminée
                                        </option>
                                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>
                                            Archivée
                                        </option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('admin.campaigns.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-save mr-2"></i>Créer la Campagne
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec informations -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                                À propos des Campagnes
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="mb-6">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-lightbulb mr-2 text-blue-500"></i>Qu'est-ce qu'une campagne ?
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Une campagne de test regroupe plusieurs cas de test à exécuter ensemble dans un contexte donné (version, sprint, etc.).
                                </p>
                            </div>

                            <div class="mb-6">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-cogs mr-2 text-blue-500"></i>Statuts disponibles
                                </h6>
                                <ul class="mt-2 space-y-2">
                                    <li class="flex items-start">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mr-2">Brouillon</span>
                                        <span class="text-sm text-gray-600">En préparation</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">Active</span>
                                        <span class="text-sm text-gray-600">En cours d'exécution</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-2">Terminée</span>
                                        <span class="text-sm text-gray-600">Tous les tests exécutés</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-800 text-gray-100 mr-2">Archivée</span>
                                        <span class="text-sm text-gray-600">Campagne archivée</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                                <div class="flex">
                                    <i class="fas fa-info-circle text-blue-500 mr-2 mt-0.5"></i>
                                    <div>
                                        <p class="text-sm text-blue-700">
                                            <strong>Conseil :</strong> Après création, vous pourrez ajouter des cas de test à votre campagne depuis la page de détails.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques rapides si un projet est sélectionné -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 mt-6" id="project-stats" style="display: none;">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-chart-bar mr-2 text-blue-600"></i>Statistiques du Projet
                            </h3>
                        </div>
                        <div class="p-6" id="project-stats-content">
                            <!-- Contenu chargé dynamiquement -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectSelect = document.getElementById('project_id');
            const statsCard = document.getElementById('project-stats');
            const statsContent = document.getElementById('project-stats-content');
            
            function loadProjectStats(projectId) {
                if (projectId) {
                    // Afficher le loading
                    statsContent.innerHTML = `
                        <div class="text-center py-4">
                            <div class="inline-flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-gray-600">Chargement des statistiques...</span>
                            </div>
                        </div>
                    `;
                    statsCard.style.display = 'block';
                    
                    // Simuler le chargement des statistiques (remplacer par un appel AJAX réel)
                    setTimeout(() => {
                        statsContent.innerHTML = `
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="p-3 border-r border-gray-200">
                                    <h4 class="text-xl font-bold text-blue-600 mb-1">24</h4>
                                    <p class="text-xs text-gray-500">Scénarios</p>
                                </div>
                                <div class="p-3">
                                    <h4 class="text-xl font-bold text-green-600 mb-1">156</h4>
                                    <p class="text-xs text-gray-500">Cas de test</p>
                                </div>
                            </div>
                            <div class="mt-4 text-center text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>
                                Ces cas de test pourront être ajoutés à votre campagne après création.
                            </div>
                        `;
                    }, 1000);
                } else {
                    statsCard.style.display = 'none';
                }
            }
            
            // Écouter les changements de sélection de projet
            projectSelect.addEventListener('change', function() {
                loadProjectStats(this.value);
            });
            
            // Charger les stats si un projet est déjà sélectionné
            if (projectSelect.value) {
                loadProjectStats(projectSelect.value);
            }
        });
    </script>
</x-app-layout>