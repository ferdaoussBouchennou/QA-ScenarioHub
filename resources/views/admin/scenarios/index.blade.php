<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-4">
                    <i class="fas fa-project-diagram mr-2 text-blue-800"></i>
                    Gestion des Scénarios de Test
                </h1>
                <a href="{{ route('admin.scenarios.create') }}"
                    class="bg-gradient-to-r from-blue-800 to-purple-800 hover:from-blue-700 hover:to-purple-700 text-white font-medium px-4 py-2 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center text-sm">
                    <i class="fas fa-plus mr-2"></i>
                    Nouveau Scénario
                </a>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total scénarios -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-blue-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total scénarios</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-project-diagram text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $scenarios->total() }}</div>
                </div>

                <!-- En attente de validation -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-yellow-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">En attente</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $scenarios->where('validation_status', 'pending')->count() }}</div>
                </div>

                <!-- Validés -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-green-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Validés</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $scenarios->where('validation_status', 'validated')->count() }}</div>
                </div>

                <!-- Rejetés -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-red-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Rejetés</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $scenarios->where('validation_status', 'rejected')->count() }}</div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                <div class="p-4">
                    <form method="GET" action="{{ route('admin.scenarios.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-4">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Rechercher par titre, description, projet..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <select name="project_id" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les projets</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <select name="validation_status" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les statuts</option>
                                <option value="pending" {{ request('validation_status') == 'pending' ? 'selected' : '' }}>
                                    En attente
                                </option>
                                <option value="validated" {{ request('validation_status') == 'validated' ? 'selected' : '' }}>
                                    Validé
                                </option>
                                <option value="rejected" {{ request('validation_status') == 'rejected' ? 'selected' : '' }}>
                                    Rejeté
                                </option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 bg-blue-800 hover:bg-blue-700 text-white font-medium px-3 py-2 text-sm rounded-md flex items-center justify-center">
                                    <i class="fas fa-filter mr-1 text-xs"></i>
                                    Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'project_id', 'validation_status']))
                                    <a href="{{ route('admin.scenarios.index') }}"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-2 py-2 text-sm rounded-md flex items-center justify-center">
                                        <i class="fas fa-times text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Actions en lot --}}
            @if ($scenarios->count() > 0)
                <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                    <div class="p-3">
                        <form id="bulkActionForm" method="POST" action="{{ route('admin.scenarios.bulk-action') }}">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                                <div class="md:col-span-2">
                                    <div class="flex items-center">
                                        <input class="form-checkbox h-4 w-4 text-blue-600 transition duration-150 ease-in-out" 
                                               type="checkbox" id="selectAll">
                                        <label class="ml-2 block text-sm font-medium text-gray-700" for="selectAll">
                                            Tout sélectionner
                                        </label>
                                    </div>
                                </div>
                                <div class="md:col-span-3">
                                    <select name="action" id="bulkAction" 
                                            class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Choisir une action</option>
                                        <option value="validate">Valider les scénarios</option>
                                        <option value="reject">Rejeter les scénarios</option>
                                        <option value="delete">Supprimer les scénarios</option>
                                    </select>
                                </div>
                                <div class="md:col-span-4 hidden" id="rejectionReasonDiv">
                                    <textarea name="rejection_reason" id="rejection_reason" 
                                              class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                              placeholder="Raison du rejet (obligatoire)" rows="2"></textarea>
                                </div>
                                <div class="md:col-span-3">
                                    <button type="submit" id="bulkActionBtn" 
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium px-3 py-2 text-sm rounded-md flex items-center justify-center disabled:opacity-50"
                                            disabled>
                                        <i class="fas fa-play mr-1 text-xs"></i> Exécuter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Tableau des scénarios --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list-ul mr-3 text-blue-600"></i>
                        Liste des scénarios de test
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                @if ($scenarios->count() > 0)
                                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200 w-8">
                                        <input class="form-checkbox h-4 w-4 text-blue-600 transition duration-150 ease-in-out" 
                                               type="checkbox" id="selectAllHeader">
                                    </th>
                                @endif
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-file-alt mr-1"></i> Titre
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-project-diagram mr-1"></i> Projet
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-cube mr-1"></i> Module
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-toggle-on mr-1"></i> Statut
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-list-check mr-1"></i> Cas
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-calendar-alt mr-1"></i> Modifié
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-cogs mr-1"></i> Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($scenarios as $scenario)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <input class="form-checkbox h-4 w-4 text-blue-600 transition duration-150 ease-in-out scenario-checkbox" 
                                               type="checkbox" name="scenario_ids[]" value="{{ $scenario->id }}"
                                               form="bulkActionForm">
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <a href="{{ route('admin.scenarios.show', $scenario) }}"
                                                   class="font-semibold text-gray-900 hover:text-blue-600 text-sm">
                                                    {{ Str::limit($scenario->title, 25) }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ Str::limit($scenario->project->name, 15) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if ($scenario->module)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                {{ Str::limit($scenario->module->name, 15) }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @switch($scenario->validation_status)
                                            @case('validated')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle mr-1"></i> Validé
                                                </span>
                                            @break

                                            @case('rejected')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    <i class="fas fa-times-circle mr-1"></i> Rejeté
                                                </span>
                                            @break

                                            @default
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i> En attente
                                                </span>
                                        @endswitch
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $scenario->test_cases_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-gray-500 text-sm">
                                        {{ $scenario->updated_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center space-x-1">
                                            {{-- Bouton Voir --}}
                                            <a href="{{ route('admin.scenarios.show', $scenario) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Voir les détails">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>

                                            {{-- Bouton Modifier --}}
                                            <a href="{{ route('admin.scenarios.edit', $scenario) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Modifier">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            {{-- Bouton Supprimer --}}
                                            <button type="button"
                                                    class="inline-flex items-center justify-center w-7 h-7 text-xs bg-red-100 hover:bg-red-200 text-red-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                    title="Supprimer"
                                                    onclick="confirmDelete('{{ $scenario->id }}','{{ $scenario->title }}')">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-8">
                                        <div class="text-center">
                                            <i class="fas fa-project-diagram text-4xl text-gray-300 mb-3"></i>
                                            <h5 class="text-base font-semibold text-gray-600 mb-2">Aucun scénario trouvé</h5>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($scenarios->hasPages())
                        <div class="px-3 py-3 border-t border-gray-200">
                            {{ $scenarios->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression --}}
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-lg font-semibold text-red-600 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirmer la suppression
                </h5>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-4">
                <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer le scénario <strong id="scenarioTitle"></strong> ?</p>
                <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                    <div class="flex">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-0.5"></i>
                        <p class="text-sm text-yellow-700">Cette action est irréversible et supprimera également tous les cas de test associés.</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition-colors duration-200"
                        onclick="closeModal()">
                    Annuler
                </button>
                <form id="deleteForm" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-trash mr-2"></i>Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de la sélection/désélection globale
            const selectAllCheckbox = document.getElementById('selectAll');
            const selectAllHeaderCheckbox = document.getElementById('selectAllHeader');
            const scenarioCheckboxes = document.querySelectorAll('.scenario-checkbox');
            const bulkActionSelect = document.getElementById('bulkAction');
            const bulkActionBtn = document.getElementById('bulkActionBtn');
            const rejectionReasonDiv = document.getElementById('rejectionReasonDiv');
            const rejectionReasonTextarea = document.getElementById('rejection_reason');
            const bulkActionForm = document.getElementById('bulkActionForm');

            // Synchronisation des cases à cocher
            if (selectAllCheckbox && selectAllHeaderCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    const isChecked = this.checked;
                    scenarioCheckboxes.forEach(checkbox => {
                        checkbox.checked = isChecked;
                    });
                    selectAllHeaderCheckbox.checked = isChecked;
                    updateBulkActionButton();
                });

                selectAllHeaderCheckbox.addEventListener('change', function() {
                    const isChecked = this.checked;
                    scenarioCheckboxes.forEach(checkbox => {
                        checkbox.checked = isChecked;
                    });
                    selectAllCheckbox.checked = isChecked;
                    updateBulkActionButton();
                });
            }

            // Gestion des cases à cocher individuelles
            scenarioCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateSelectAllState();
                    updateBulkActionButton();
                });
            });

            // Gestion du changement d'action en lot
            if (bulkActionSelect) {
                bulkActionSelect.addEventListener('change', function() {
                    if (this.value === 'reject') {
                        rejectionReasonDiv.classList.remove('hidden');
                        rejectionReasonTextarea.required = true;
                    } else {
                        rejectionReasonDiv.classList.add('hidden');
                        rejectionReasonTextarea.required = false;
                        rejectionReasonTextarea.value = '';
                    }
                    updateBulkActionButton();
                });
            }

            // Mise à jour de l'état des cases "Tout sélectionner"
            function updateSelectAllState() {
                const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                const totalCount = scenarioCheckboxes.length;
                
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = checkedCount === totalCount;
                    selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < totalCount;
                }
                
                if (selectAllHeaderCheckbox) {
                    selectAllHeaderCheckbox.checked = checkedCount === totalCount;
                    selectAllHeaderCheckbox.indeterminate = checkedCount > 0 && checkedCount < totalCount;
                }
            }

            // Mise à jour du bouton d'action en lot
            function updateBulkActionButton() {
                const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                const hasAction = bulkActionSelect && bulkActionSelect.value !== '';
                
                if (bulkActionBtn) {
                    bulkActionBtn.disabled = checkedCount === 0 || !hasAction;
                }
            }

            // Confirmation pour les actions en lot
            if (bulkActionForm) {
                bulkActionForm.addEventListener('submit', function(e) {
                    const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                    const action = bulkActionSelect.value;
                    const rejectionReason = rejectionReasonTextarea.value;

                    if (checkedCount === 0) {
                        e.preventDefault();
                        alert('Veuillez sélectionner au moins un scénario.');
                        return;
                    }

                    if (!action) {
                        e.preventDefault();
                        alert('Veuillez sélectionner une action.');
                        return;
                    }

                    let confirmMessage = '';
                    switch (action) {
                        case 'validate':
                            confirmMessage = `Êtes-vous sûr de vouloir valider ${checkedCount} scénario(s) ?`;
                            break;
                        case 'reject':
                            if (!rejectionReason.trim()) {
                                e.preventDefault();
                                alert('Veuillez saisir une raison de rejet.');
                                return;
                            }
                            confirmMessage = `Êtes-vous sûr de vouloir rejeter ${checkedCount} scénario(s) ?`;
                            break;
                        case 'delete':
                            confirmMessage = `Êtes-vous sûr de vouloir supprimer ${checkedCount} scénario(s) ? Cette action est irréversible.`;
                            break;
                    }

                    if (!confirm(confirmMessage)) {
                        e.preventDefault();
                    }
                });
            }
        });

        function confirmDelete(scenarioId, scenarioTitle) {
            document.getElementById('scenarioTitle').textContent = scenarioTitle;
            document.getElementById('deleteForm').action = '{{ url('admin/scenarios') }}/' + scenarioId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</x-app-layout>