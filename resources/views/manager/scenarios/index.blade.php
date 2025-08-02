<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-tasks mr-3"></i>
                                Mes Scénarios de Test
                            </h1>
                            <p class="text-purple-100 text-lg">
                                Gérez vos scénarios, cas de test et étapes
                            </p>
                        </div>
                        <a href="{{ route('manager.scenarios.create') }}"
                            class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Créer un Scénario
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Scénarios -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Mes Scénarios</p>
                            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $scenarios->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-list-alt text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Scénarios Validés -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Validés</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $scenarios->where('validation_status', 'validated')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- En Attente -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">En Attente</p>
                            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $scenarios->where('validation_status', 'pending')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Cas de Test -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Cas de Test</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $scenarios->sum('test_cases_count') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-vial text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6">
                <div class="p-6">
                    <form action="{{ route('manager.scenarios.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
                        
                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-slate-900 placeholder-slate-500"
                                    placeholder="Rechercher un scénario..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par projet --}}
                        <div class="lg:w-56">
                            <select name="project_id"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-slate-900">
                                <option value="">Tous les projets</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filtre par statut de validation --}}
                        <div class="lg:w-48">
                            <select name="validation_status"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-slate-900">
                                <option value="">Tous les statuts</option>
                                <option value="pending" {{ request('validation_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="validated" {{ request('validation_status') == 'validated' ? 'selected' : '' }}>Validé</option>
                                <option value="rejected" {{ request('validation_status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-filter mr-2"></i>
                                Filtrer
                            </button>

                            @if(request()->hasAny(['search', 'project_id', 'validation_status']))
                                <a href="{{ route('manager.scenarios.index') }}"
                                    class="bg-purple-100 hover:bg-purple-200 text-slate-700 font-medium px-4 py-3 rounded-xl transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Actions en lot --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6" id="bulkActions" style="display: none;">
                <div class="p-6">
                    <form id="bulkActionForm" method="POST" action="{{ route('manager.scenarios.bulk-action') }}">
                        @csrf
                        <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium text-slate-700">
                                    <span id="selectedCount">0</span> scénario(s) sélectionné(s)
                                </span>
                            </div>
                            
                            <div class="flex gap-3">
                                <button type="button" onclick="setBulkAction('validate')"
                                    class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 flex items-center">
                                    <i class="fas fa-check mr-2"></i>Valider
                                </button>
                                
                                <button type="button" onclick="showRejectModal()"
                                    class="bg-amber-100 hover:bg-amber-200 text-amber-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 flex items-center">
                                    <i class="fas fa-times mr-2"></i>Rejeter
                                </button>
                                
                                <button type="button" onclick="setBulkAction('delete')"
                                    class="bg-red-100 hover:bg-red-200 text-red-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 flex items-center">
                                    <i class="fas fa-trash mr-2"></i>Supprimer
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="action" id="bulkActionType">
                        <input type="hidden" name="rejection_reason" id="bulkRejectionReason">
                    </form>
                </div>
            </div>

            {{-- Liste des scénarios --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                            <i class="fas fa-list mr-3 text-purple-600"></i>
                            Mes Scénarios ({{ $scenarios->total() }})
                        </h2>
                        
                        <div class="flex items-center gap-4">
                            <label class="flex items-center text-sm text-slate-600">
                                <input type="checkbox" id="selectAll" class="mr-2 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                Tout sélectionner
                            </label>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($scenarios as $scenario)
                        <div class="p-6 hover:bg-slate-50 transition-all duration-200">
                            <div class="flex items-start gap-4">
                                
                                {{-- Checkbox de sélection --}}
                                <div class="pt-2">
                                    <input type="checkbox" name="scenario_ids[]" value="{{ $scenario->id }}" 
                                        class="scenario-checkbox rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                </div>

                                {{-- Contenu principal --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                        
                                        {{-- Informations du scénario --}}
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-lg font-semibold text-slate-800">{{ $scenario->title }}</h3>
                                                
                                                {{-- Statut de validation --}}
                                                @switch($scenario->validation_status)
                                                    @case('validated')
                                                        <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-check-circle mr-1"></i>Validé
                                                        </span>
                                                        @break
                                                    @case('pending')
                                                        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-clock mr-1"></i>En attente
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-times-circle mr-1"></i>Rejeté
                                                        </span>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            @if($scenario->description)
                                                <p class="text-slate-600 mb-3 line-clamp-2">{{ $scenario->description }}</p>
                                            @endif
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 mb-3">
                                                <span class="flex items-center bg-slate-100 px-3 py-1 rounded-full">
                                                    <i class="fas fa-folder mr-2"></i>
                                                    {{ $scenario->project->name }}
                                                </span>
                                                
                                                @if($scenario->module)
                                                    <span class="flex items-center bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                                        <i class="fas fa-cube mr-2"></i>
                                                        {{ $scenario->module->name }}
                                                    </span>
                                                @endif
                                                
                                                <span class="flex items-center">
                                                    <i class="fas fa-user mr-2"></i>
                                                    Par {{ $scenario->creator->name }}
                                                </span>
                                                
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar mr-2"></i>
                                                    {{ $scenario->created_at->format('d/m/Y') }}
                                                </span>
                                            </div>

                                            {{-- Cas de test associés --}}
                                            @if($scenario->test_cases_count > 0)
                                                <div class="flex items-center gap-2 text-sm">
                                                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-medium">
                                                        <i class="fas fa-vial mr-1"></i>
                                                        {{ $scenario->test_cases_count }} cas de test
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Actions --}}
                                        <div class="flex flex-col gap-2">
                                            <div class="flex gap-2">
                                                <a href="{{ route('manager.scenarios.show', $scenario) }}"
                                                    class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-eye mr-2"></i>Voir
                                                </a>
                                                
                                                <a href="{{ route('manager.scenarios.edit', $scenario) }}"
                                                    class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-edit mr-2"></i>Modifier
                                                </a>
                                                
                                                <a href="{{ route('manager.test-cases.create', ['scenario_id' => $scenario->id]) }}"
                                                    class="bg-purple-100 hover:bg-purple-200 text-purple-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-plus mr-2"></i>Cas de test
                                                </a>
                                            </div>
                                            
                                            <div class="flex gap-2">
                                                @if($scenario->validation_status === 'pending')
                                                    <button onclick="validateScenario({{ $scenario->id }})"
                                                        class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                        <i class="fas fa-check mr-2"></i>Valider
                                                    </button>
                                                    
                                                    <button onclick="showRejectScenarioModal({{ $scenario->id }}, '{{ addslashes($scenario->title) }}')"
                                                        class="bg-amber-100 hover:bg-amber-200 text-amber-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                        <i class="fas fa-times mr-2"></i>Rejeter
                                                    </button>
                                                @endif
                                                
                                                <button onclick="confirmDelete({{ $scenario->id }}, '{{ addslashes($scenario->title) }}')"
                                                    class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-trash mr-2"></i>Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Raison de rejet si applicable --}}
                                    @if($scenario->validation_status === 'rejected' && $scenario->rejection_reason)
                                        <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                            <p class="text-sm text-red-700">
                                                <strong>Raison du rejet:</strong> {{ $scenario->rejection_reason }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- État vide --}}
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-r from-purple-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-tasks text-4xl text-purple-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Aucun scénario trouvé</h3>
                            <p class="text-slate-600 mb-6">
                                @if(request()->hasAny(['search', 'project_id', 'validation_status']))
                                    Aucun scénario ne correspond à vos critères de recherche
                                @else
                                    Vous n'avez pas encore créé de scénario de test
                                @endif
                            </p>
                            @if(!request()->hasAny(['search', 'project_id', 'validation_status']))
                                <a href="{{ route('manager.scenarios.create') }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i>Créer votre premier scénario
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($scenarios->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $scenarios->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression --}}
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Confirmer la suppression</h3>
                <p class="text-slate-600 mb-6">
                    Êtes-vous sûr de vouloir supprimer le scénario "<span id="scenarioNameToDelete" class="font-semibold"></span>" ?
                    <br><span class="text-sm text-red-600 mt-2 block">Cette action supprimera aussi tous les cas de test associés.</span>
                </p>
                <div class="flex gap-4 justify-center">
                    <button onclick="closeDeleteModal()"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                        Annuler
                    </button>
                    <form id="deleteForm" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de rejet de scénario --}}
    <div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-times-circle text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Rejeter le scénario</h3>
                <p class="text-slate-600 mb-6">
                    Scénario: "<span id="scenarioNameToReject" class="font-semibold"></span>"
                </p>
                
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="rejectionReason" class="block text-sm font-medium text-slate-700 mb-2">
                            Raison du rejet (obligatoire)
                        </label>
                        <textarea id="rejectionReason" name="rejection_reason" rows="4" required
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            placeholder="Expliquez pourquoi ce scénario est rejeté..."></textarea>
                    </div>
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeRejectModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-amber-600 hover:bg-amber-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Rejeter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal de rejet en lot --}}
    <div id="bulkRejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-times-circle text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Rejeter les scénarios sélectionnés</h3>
                
                <div class="mb-6">
                    <label for="bulkRejectionReasonInput" class="block text-sm font-medium text-slate-700 mb-2">
                        Raison du rejet (obligatoire)
                    </label>
                    <textarea id="bulkRejectionReasonInput" rows="4" required
                        class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Expliquez pourquoi ces scénarios sont rejetés..."></textarea>
                </div>
                
                <div class="flex gap-4 justify-center">
                    <button type="button" onclick="closeBulkRejectModal()"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                        Annuler
                    </button>
                    <button type="button" onclick="submitBulkReject()"
                        class="bg-amber-600 hover:bg-amber-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                        Rejeter
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        // Gestion des checkboxes
        const selectAllCheckbox = document.getElementById('selectAll');
        const scenarioCheckboxes = document.querySelectorAll('.scenario-checkbox');
        const bulkActionsDiv = document.getElementById('bulkActions');
        const selectedCountSpan = document.getElementById('selectedCount');

        selectAllCheckbox.addEventListener('change', function() {
            scenarioCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });

        scenarioCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

        function updateBulkActions() {
            const selectedBoxes = document.querySelectorAll('.scenario-checkbox:checked');
            const count = selectedBoxes.length;
            
            selectedCountSpan.textContent = count;
            
            if (count > 0) {
                bulkActionsDiv.style.display = 'block';
            } else {
                bulkActionsDiv.style.display = 'none';
            }
            
            // Mettre à jour le checkbox "Tout sélectionner"
            if (count === scenarioCheckboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else if (count > 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
        }

        // Actions en lot
        function setBulkAction(action) {
            const selectedBoxes = document.querySelectorAll('.scenario-checkbox:checked');
            if (selectedBoxes.length === 0) {
                alert('Veuillez sélectionner au moins un scénario');
                return;
            }

            document.getElementById('bulkActionType').value = action;
            
            // Ajouter les IDs sélectionnés au formulaire
            const form = document.getElementById('bulkActionForm');
            
            // Supprimer les anciens inputs
            const existingInputs = form.querySelectorAll('input[name="scenario_ids[]"]');
            existingInputs.forEach(input => input.remove());
            
            // Ajouter les nouveaux inputs
            selectedBoxes.forEach(checkbox => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'scenario_ids[]';
                input.value = checkbox.value;
                form.appendChild(input);
            });

            if (action === 'delete') {
                if (confirm(`Êtes-vous sûr de vouloir supprimer ${selectedBoxes.length} scénario(s) sélectionné(s) ?`)) {
                    form.submit();
                }
            } else {
                form.submit();
            }
        }

        function showRejectModal() {
            const selectedBoxes = document.querySelectorAll('.scenario-checkbox:checked');
            if (selectedBoxes.length === 0) {
                alert('Veuillez sélectionner au moins un scénario');
                return;
            }
            document.getElementById('bulkRejectModal').classList.remove('hidden');
        }

        function closeBulkRejectModal() {
            document.getElementById('bulkRejectModal').classList.add('hidden');
            document.getElementById('bulkRejectionReasonInput').value = '';
        }

        function submitBulkReject() {
            const reason = document.getElementById('bulkRejectionReasonInput').value.trim();
            if (!reason) {
                alert('Veuillez saisir une raison de rejet');
                return;
            }
            
            document.getElementById('bulkRejectionReason').value = reason;
            setBulkAction('reject');
            closeBulkRejectModal();
        }

        // Validation individuelle
        function validateScenario(scenarioId) {
            if (confirm('Êtes-vous sûr de vouloir valider ce scénario ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/manager/scenarios/${scenarioId}/validate`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Suppression individuelle
        function confirmDelete(scenarioId, scenarioName) {
            document.getElementById('scenarioNameToDelete').textContent = scenarioName;
            document.getElementById('deleteForm').action = `/manager/scenarios/${scenarioId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Rejet individuel
        function showRejectScenarioModal(scenarioId, scenarioName) {
            document.getElementById('scenarioNameToReject').textContent = scenarioName;
            document.getElementById('rejectForm').action = `/manager/scenarios/${scenarioId}/reject`;
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectionReason').value = '';
        }

        // Fermer les modaux en cliquant à l'extérieur
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });

        document.getElementById('bulkRejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBulkRejectModal();
            }
        });

        // Fermer les modaux avec la touche Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
                closeRejectModal();
                closeBulkRejectModal();
            }
        });
    </script>
</x-app-layout>