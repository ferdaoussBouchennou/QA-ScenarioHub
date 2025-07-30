<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-edit mr-3 text-blue-800"></i>
                    Modifier le scénario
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
                        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                            <h5 class="font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-edit mr-2 text-blue-600"></i>
                                Modifier le scénario
                            </h5>
                            <div>
                                @if ($testScenario->validation_status === 'validated')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i> Validé
                                    </span>
                                @elseif($testScenario->validation_status === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times mr-1"></i> Rejeté
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i> En attente
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="p-6">
                            <form method="POST" action="{{ route('admin.scenarios.update', $testScenario) }}" id="scenarioForm" novalidate>
                                @csrf
                                @method('PUT')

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
                                                @foreach ($projects as $project)
                                                    <option value="{{ $project->id }}"
                                                        {{ old('project_id', $testScenario->project_id) == $project->id ? 'selected' : '' }}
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
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('module_id') border-red-500 @enderror">
                                                <option value="">Sélectionner un module</option>
                                                @if ($testScenario->project->modules->count() > 0)
                                                    @foreach ($testScenario->project->modules as $module)
                                                        <option value="{{ $module->id }}"
                                                            {{ old('module_id', $testScenario->module_id) == $module->id ? 'selected' : '' }}>
                                                            {{ $module->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('module_id')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500" id="module-help">
                                                @if ($testScenario->project->modules->isEmpty())
                                                    <i class="fas fa-exclamation-triangle mr-1 text-yellow-500"></i>Ce projet n'a pas encore de modules définis
                                                @else
                                                    <i class="fas fa-check-circle mr-1 text-green-500"></i>{{ $testScenario->project->modules->count() }} module(s) disponible(s)
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                            Titre du scénario <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="title" name="title" value="{{ old('title', $testScenario->title) }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                                            placeholder="Titre du scénario" required maxlength="255">
                                        @error('title')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                            Description
                                        </label>
                                        <textarea id="description" name="description" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                            placeholder="Description détaillée du scénario..." maxlength="1000">{{ old('description', $testScenario->description) }}</textarea>
                                        @error('description')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Information administrateur -->
                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-info-circle text-blue-500"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-blue-700">
                                                @if ($testScenario->validation_status !== 'validated')
                                                    En tant qu'administrateur, vos modifications valideront automatiquement ce scénario.
                                                @else
                                                    Ce scénario restera validé après vos modifications.
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('admin.scenarios.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    <button type="submit" id="submit-btn" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-save mr-2"></i>Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec informations complémentaires -->
                <div class="lg:w-1/3 space-y-4">
                    <!-- Historique -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-history mr-2 text-blue-600"></i>
                            Historique
                        </h5>
                        <div class="space-y-4">
                            <div>
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-user-plus mr-2 text-gray-500"></i>Créé par
                                </h6>
                                <p class="text-sm text-gray-600 mt-1 ml-6">
                                    {{ $testScenario->creator->name }}<br>
                                    <small class="text-gray-500">{{ $testScenario->created_at->format('d/m/Y à H:i') }}</small>
                                </p>
                            </div>

                            <div>
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-edit mr-2 text-gray-500"></i>Dernière modification
                                </h6>
                                <p class="text-sm text-gray-600 mt-1 ml-6">
                                    <small class="text-gray-500">{{ $testScenario->updated_at->format('d/m/Y à H:i') }}</small>
                                </p>
                            </div>

                            @if ($testScenario->validator)
                                <div>
                                    <h6 class="font-medium text-gray-900 flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-green-500"></i>Validé par
                                    </h6>
                                    <p class="text-sm text-gray-600 mt-1 ml-6">
                                        {{ $testScenario->validator->name }}<br>
                                        <small class="text-gray-500">{{ $testScenario->validated_at->format('d/m/Y à H:i') }}</small>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-bolt mr-2 text-yellow-500"></i>
                            Actions rapides
                        </h5>
                        <div class="space-y-2">
                            @if ($testScenario->validation_status === 'pending')
                                <form method="POST" action="{{ route('admin.scenarios.validate', $testScenario) }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                                        onclick="return confirm('Valider ce scénario ?')">
                                        <i class="fas fa-check mr-2"></i> Valider
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i> Nouveau cas de test
                            </a>

                            <!-- Bouton de suppression avec modal -->
                            <div x-data="{ openDeleteModal: false }">
                                <!-- Bouton de suppression -->
                                <button @click="openDeleteModal = true" type="button" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-trash mr-2"></i> Supprimer
                                </button>

                                <!-- Modal -->
                                <div x-show="openDeleteModal" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0 mt-12">
                                        <!-- Fond flouté -->
                                        <div x-show="openDeleteModal" 
                                             x-transition:enter="ease-out duration-300"
                                             x-transition:enter-start="opacity-0" 
                                             x-transition:enter-end="opacity-100"
                                             x-transition:leave="ease-in duration-200"
                                             x-transition:leave-start="opacity-100" 
                                             x-transition:leave-end="opacity-0"
                                             class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" 
                                             aria-hidden="true"
                                             @click="openDeleteModal = false"></div>

                                        <!-- Contenu du modal -->
                                        <div x-show="openDeleteModal"
                                             x-transition:enter="ease-out duration-300"
                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave="ease-in duration-200"
                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                             class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                <div class="sm:flex sm:items-start">
                                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                                                    </div>
                                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                            Confirmer la suppression
                                                        </h3>
                                                        <div class="mt-2">
                                                            <p class="text-sm text-gray-500">
                                                                Êtes-vous sûr de vouloir supprimer définitivement ce scénario ?
                                                            </p>
                                                            <p class="text-sm text-red-600 mt-2">
                                                                Cette action supprimera également tous les cas de test associés.
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                <form method="POST" action="{{ route('admin.scenarios.destroy', $testScenario) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                        <i class="fas fa-trash mr-2"></i> Supprimer
                                                    </button>
                                                </form>
                                                <button @click="openDeleteModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                    <i class="fas fa-times mr-2"></i> Annuler
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Fonction pour charger les modules d'un projet
            function loadModules(projectId) {
                const moduleSelect = document.getElementById('module_id');
                const moduleHelp = document.getElementById('module-help');

                // Réinitialiser
                moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
                moduleSelect.disabled = true;

                if (!projectId) {
                    moduleHelp.innerHTML =
                        '<i class="fas fa-info-circle mr-1"></i>Sélectionnez d\'abord un projet pour voir les modules';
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

                        // Restaurer la valeur précédente si elle existe
                        const oldModuleId = "{{ old('module_id', $testScenario->module_id) }}";
                        if (oldModuleId) {
                            moduleSelect.value = oldModuleId;
                        }

                        moduleHelp.innerHTML =
                            `<i class="fas fa-check-circle mr-1 text-green-500"></i>${modules.length} module(s) disponible(s)`;
                    } else {
                        moduleHelp.innerHTML =
                            '<i class="fas fa-exclamation-triangle mr-1 text-yellow-500"></i>Ce projet n\'a pas encore de modules définis';
                    }

                    moduleSelect.disabled = false;
                } catch (e) {
                    console.error("Erreur lors du chargement des modules", e);
                    moduleHelp.innerHTML =
                        '<i class="fas fa-exclamation-circle mr-1 text-red-500"></i>Erreur lors du chargement des modules';
                }
            }

            // Charger les modules au chargement de la page
            document.addEventListener('DOMContentLoaded', function() {
                const projectSelect = document.getElementById('project_id');
                if (projectSelect.value) {
                    loadModules(projectSelect.value);
                }

                // Confirmation avant soumission si changement de projet
                const originalProjectId = "{{ $testScenario->project_id }}";
                document.getElementById('scenarioForm').addEventListener('submit', function(e) {
                    const newProjectId = document.getElementById('project_id').value;
                    if (newProjectId !== originalProjectId) {
                        if (!confirm(
                                'Vous êtes sur le point de changer le projet associé. Cela peut affecter les cas de test existants. Continuer ?'
                                )) {
                            e.preventDefault();
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>