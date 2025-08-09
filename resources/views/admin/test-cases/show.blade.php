{{-- resources/views/admin/test-cases/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
       
    </x-slot>

    <div class="container mx-auto px-4 py-6">
        <!-- Messages de succès/erreur -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 text-green-700 p-4 mb-6 rounded-lg flex items-center shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                <div class="flex-1">{{ session('success') }}</div>
                <button type="button" class="ml-4 text-green-400 hover:text-green-600 transition-colors" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Informations principales du cas de test -->
        <div class="bg-white rounded-lg shadow-lg mb-8 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-xl font-bold flex items-center">
                        <i class="fas fa-tasks mr-3"></i>
                        {{ $testCase->title }}
                    </h1>
                    <div class="flex gap-2">
                        @if($testCase->scenario->validation_status === 'validated')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-2"></i>Scénario validé
                            </span>
                        @elseif($testCase->scenario->validation_status === 'rejected')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times mr-2"></i>Scénario rejeté
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-2"></i>Scénario en attente
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Description -->
                        @if($testCase->description)
                            <div class="space-y-3">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center">
                                    <i class="fas fa-align-left mr-3 text-blue-500"></i>Description
                                </h3>
                                <div class="bg-gray-50 p-4 rounded-lg border">
                                    {!! nl2br(e($testCase->description)) !!}
                                </div>
                            </div>
                        @endif

                        <!-- Préconditions -->
                        @if($testCase->preconditions)
                            <div class="space-y-3">
                                <h3 class="text-lg font-semibold text-gray-700 flex items-center">
                                    <i class="fas fa-list-ul mr-3 text-orange-500"></i>Préconditions
                                </h3>
                                <div class="bg-orange-50 p-4 rounded-lg border-l-4 border-orange-400">
                                    {!! nl2br(e($testCase->preconditions)) !!}
                                </div>
                            </div>
                        @endif

                        <!-- Résultat attendu -->
                        <div class="space-y-3">
                            <h3 class="text-lg font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-bullseye mr-3 text-green-500"></i>Résultat attendu
                            </h3>
                            <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-400">
                                {!! nl2br(e($testCase->expected_result)) !!}
                            </div>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-1">
                        <!-- Métadonnées -->
                        <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700 flex items-center border-b border-gray-200 pb-3">
                                <i class="fas fa-info-circle mr-3 text-blue-500"></i>Informations
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <span class="text-sm font-medium text-gray-600">Scénario :</span>
                                    <div class="mt-1">
                                        <a href="{{ route('admin.scenarios.show', $testCase->scenario) }}" 
                                           class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full hover:bg-blue-200 transition-colors">
                                            {{ $testCase->scenario->title }}
                                        </a>
                                    </div>
                                </div>

                                <div>
                                    <span class="text-sm font-medium text-gray-600">Projet :</span>
                                    <div class="mt-1">
                                        <span class="inline-block px-3 py-1 bg-gray-200 text-gray-800 text-sm rounded-full">
                                            {{ $testCase->scenario->project->name }}
                                        </span>
                                    </div>
                                </div>

                                @if($testCase->module)
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">Module :</span>
                                        <div class="mt-1">
                                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 text-sm rounded-full">
                                                {{ $testCase->module->name }}
                                            </span>
                                        </div>
                                    </div>
                                @endif

                                <div>
                                    <span class="text-sm font-medium text-gray-600">Créé par :</span>
                                    <div class="mt-1 flex items-center text-sm text-gray-800">
                                        <i class="fas fa-user mr-2 text-gray-500"></i>
                                        {{ $testCase->creator->name }}
                                    </div>
                                </div>

                                <div>
                                    <span class="text-sm font-medium text-gray-600">Date de création :</span>
                                    <div class="mt-1 flex items-center text-sm text-gray-800">
                                        <i class="fas fa-calendar mr-2 text-gray-500"></i>
                                        {{ $testCase->created_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>

                                @if($testCase->updated_at != $testCase->created_at)
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">Dernière modification :</span>
                                        <div class="mt-1 flex items-center text-sm text-gray-800">
                                            <i class="fas fa-clock mr-2 text-gray-500"></i>
                                            {{ $testCase->updated_at->format('d/m/Y à H:i') }}
                                        </div>
                                    </div>
                                @endif

                                <div>
                                    <span class="text-sm font-medium text-gray-600">Nombre d'étapes :</span>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-3 py-1 bg-blue-500 text-white text-sm font-medium rounded-full">
                                            {{ $testCase->steps->count() }} étapes
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étapes du cas de test -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800 flex items-center">
                        <i class="fas fa-list-ol mr-3 text-blue-500"></i>
                        Étapes de test ({{ $testCase->steps->count() }})
                    </h2>
                    <button type="button" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" 
                            onclick="openModal('addStepModal')">
                        <i class="fas fa-plus mr-2"></i>Ajouter une étape
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                @if($testCase->steps->count() > 0)
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étape</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action à effectuer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Résultat attendu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="stepsTableBody">
                            @foreach($testCase->steps as $step)
                                <tr data-step-id="{{ $step->id }}" class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $step->step_number }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-md">
                                            {!! nl2br(e($step->action)) !!}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-green-700 max-w-md">
                                            {!! nl2br(e($step->expected_result)) !!}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button type="button" 
                                                    class="text-yellow-600 hover:text-yellow-900 transition-colors p-2 hover:bg-yellow-50 rounded" 
                                                    onclick="editStep({{ $step->id }}, '{{ addslashes($step->action) }}', '{{ addslashes($step->expected_result) }}', {{ $step->step_number }})"
                                                    title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="text-red-600 hover:text-red-900 transition-colors p-2 hover:bg-red-50 rounded" 
                                                    onclick="deleteStep({{ $step->id }}, {{ $step->step_number }})"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-list-ol text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune étape définie</h3>
                        <p class="text-gray-500 mb-6">Ce cas de test n'a pas encore d'étapes définies.</p>
                        <button type="button" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" 
                                onclick="openModal('addStepModal')">
                            <i class="fas fa-plus mr-2"></i>Ajouter la première étape
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white rounded-lg shadow-lg p-6 mt-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bolt mr-3 text-yellow-500"></i>Actions rapides
            </h3>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('test-cases.edit', $testCase) }}" 
                   class="inline-flex items-center px-4 py-2 border border-yellow-300 text-yellow-700 text-sm font-medium rounded-md hover:bg-yellow-50 transition-colors focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                    <i class="fas fa-edit mr-2"></i>Modifier le cas de test
                </a>
                <a href="{{ route('admin.scenarios.show', $testCase->scenario) }}" 
                   class="inline-flex items-center px-4 py-2 border border-blue-300 text-blue-700 text-sm font-medium rounded-md hover:bg-blue-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-eye mr-2"></i>Voir le scénario
                </a>
                <a href="{{ route('test-cases.create', ['scenario_id' => $testCase->scenario->id]) }}" 
                   class="inline-flex items-center px-4 py-2 border border-green-300 text-green-700 text-sm font-medium rounded-md hover:bg-green-50 transition-colors focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    <i class="fas fa-plus mr-2"></i>Nouveau cas pour ce scénario
                </a>
            </div>
        </div>
    </div>

    <!-- Modal d'ajout d'étape -->
    <div id="addStepModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <form id="addStepForm">
                @csrf
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Ajouter une étape</h3>
                    <button type="button" 
                            class="text-gray-400 hover:text-gray-600 transition-colors" 
                            onclick="closeModal('addStepModal')">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="mt-6 space-y-4">
                    <div>
                        <label for="step_number" class="block text-sm font-medium text-gray-700 mb-2">Numéro d'étape</label>
                        <input type="number" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               id="step_number" 
                               name="step_number" 
                               value="{{ $testCase->steps->max('step_number') + 1 }}" 
                               min="1" 
                               required>
                    </div>
                    <div>
                        <label for="action" class="block text-sm font-medium text-gray-700 mb-2">
                            Action à effectuer <span class="text-red-500">*</span>
                        </label>
                        <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                  id="action" 
                                  name="action" 
                                  rows="3" 
                                  required
                                  placeholder="Décrivez l'action que l'utilisateur doit effectuer..."></textarea>
                    </div>
                    <div>
                        <label for="expected_result" class="block text-sm font-medium text-gray-700 mb-2">
                            Résultat attendu <span class="text-red-500">*</span>
                        </label>
                        <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                  id="expected_result" 
                                  name="expected_result" 
                                  rows="3" 
                                  required
                                  placeholder="Décrivez le résultat attendu après cette action..."></textarea>
                    </div>
                </div>
                <div class="flex justify-end space-x-4 mt-6 pt-4 border-t border-gray-200">
                    <button type="button" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" 
                            onclick="closeModal('addStepModal')">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-plus mr-2"></i>Ajouter l'étape
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal d'édition d'étape -->
    <div id="editStepModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <form id="editStepForm">
                @csrf
                @method('PUT')
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Modifier l'étape</h3>
                    <button type="button" 
                            class="text-gray-400 hover:text-gray-600 transition-colors" 
                            onclick="closeModal('editStepModal')">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="mt-6 space-y-4">
                    <div>
                        <label for="edit_step_number" class="block text-sm font-medium text-gray-700 mb-2">Numéro d'étape</label>
                        <input type="number" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               id="edit_step_number" 
                               name="step_number" 
                               min="1" 
                               required>
                    </div>
                    <div>
                        <label for="edit_action" class="block text-sm font-medium text-gray-700 mb-2">
                            Action à effectuer <span class="text-red-500">*</span>
                        </label>
                        <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                  id="edit_action" 
                                  name="action" 
                                  rows="3" 
                                  required></textarea>
                    </div>
                    <div>
                        <label for="edit_expected_result" class="block text-sm font-medium text-gray-700 mb-2">
                            Résultat attendu <span class="text-red-500">*</span>
                        </label>
                        <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                  id="edit_expected_result" 
                                  name="expected_result" 
                                  rows="3" 
                                  required></textarea>
                    </div>
                </div>
                <div class="flex justify-end space-x-4 mt-6 pt-4 border-t border-gray-200">
                    <button type="button" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" 
                            onclick="closeModal('editStepModal')">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition-colors focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                        <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de confirmation de suppression d'étape -->
    <div id="deleteStepModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Confirmer la suppression</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500 mb-2">
                        Êtes-vous sûr de vouloir supprimer l'étape <span id="stepNumber" class="font-medium"></span> ?
                    </p>
                    <p class="text-sm text-red-600 font-medium">Cette action est irréversible.</p>
                </div>
                <div class="flex justify-center space-x-4 mt-6">
                    <button type="button" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2" 
                            onclick="closeModal('deleteStepModal')">
                        Annuler
                    </button>
                    <form method="POST" id="deleteStepForm" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            <i class="fas fa-trash mr-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentStepId = null;

        // Fonctions pour gérer les modals
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Fermer les modals en cliquant à l'extérieur
        document.querySelectorAll('[id$="Modal"]').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id);
                }
            });
        });

        // Fonction de suppression d'une étape
        function deleteStep(stepId, stepNumber) {
            document.getElementById('stepNumber').textContent = stepNumber;
            document.getElementById('deleteStepForm').action = `/test-cases/{{ $testCase->id }}/steps/${stepId}`;
            openModal('deleteStepModal');
        }

        // Fonction d'édition d'une étape
        function editStep(stepId, action, expectedResult, stepNumber) {
            currentStepId = stepId;
            document.getElementById('edit_step_number').value = stepNumber;
            document.getElementById('edit_action').value = action.replace(/\\n/g, '\n').replace(/\\\\/g, '\\').replace(/\\'/g, "'");
            document.getElementById('edit_expected_result').value = expectedResult.replace(/\\n/g, '\n').replace(/\\\\/g, '\\').replace(/\\'/g, "'");
            
            openModal('editStepModal');
        }

        // Soumission du formulaire d'ajout d'étape
        document.getElementById('addStepForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(`/test-cases/{{ $testCase->id }}/steps`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur lors de l\'ajout de l\'étape');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de l\'ajout de l\'étape');
            });
        });

        // Soumission du formulaire d'édition d'étape
        document.getElementById('editStepForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(`/test-cases/{{ $testCase->id }}/steps/${currentStepId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur lors de la modification de l\'étape');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de la modification de l\'étape');
            });
        });

        // Auto-resize des textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        });
    </script>
    @endpush
</x-app-layout>