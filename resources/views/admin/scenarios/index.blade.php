{{-- resources/views/admin/scenarios/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Gestion des Scénarios de Test') }}
            </h2>
            <a href="{{ route('admin.scenarios.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouveau Scénario
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <!-- Filtres et Recherche -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.scenarios.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Recherche</label>
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Titre, description, projet...">
                    </div>
                    <div class="col-md-3">
                        <label for="project_id" class="form-label">Projet</label>
                        <select class="form-select" id="project_id" name="project_id">
                            <option value="">Tous les projets</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="validation_status" class="form-label">Statut</label>
                        <select class="form-select" id="validation_status" name="validation_status">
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
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                        <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Messages de succès/erreur -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Actions en lot -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.scenarios.bulk-action') }}" id="bulkActionForm">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="bulk_action" class="form-label">Actions en lot</label>
                            <select class="form-select" id="bulk_action" name="action">
                                <option value="">Sélectionner une action</option>
                                <option value="validate">Valider les scénarios</option>
                                <option value="reject">Rejeter les scénarios</option>
                                <option value="delete">Supprimer les scénarios</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="rejectionReasonDiv" style="display: none;">
                            <label for="rejection_reason" class="form-label">Raison du rejet</label>
                            <textarea class="form-control" 
                                      id="rejection_reason" 
                                      name="rejection_reason" 
                                      rows="2" 
                                      placeholder="Expliquez pourquoi ces scénarios sont rejetés..."></textarea>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-warning" id="bulkActionBtn" disabled>
                                <i class="fas fa-check"></i> Exécuter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des scénarios -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list-alt me-2"></i>
                        Liste des Scénarios ({{ $scenarios->total() }})
                    </h5>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label" for="selectAll">
                            Tout sélectionner
                        </label>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @if($scenarios->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Scénario</th>
                                    <th>Projet</th>
                                    <th>Créateur</th>
                                    <th>Statut</th>
                                    <th>Cas de test</th>
                                    <th>Date</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($scenarios as $scenario)
                                    <tr>
                                        <td>
                                            <input type="checkbox" 
                                                   class="form-check-input scenario-checkbox" 
                                                   value="{{ $scenario->id }}">
                                        </td>
                                        <td>
                                            <div>
                                                <h6 class="mb-1">
                                                    <a href="{{ route('admin.scenarios.show', $scenario) }}" 
                                                       class="text-decoration-none">
                                                        {{ $scenario->title }}
                                                    </a>
                                                </h6>
                                                @if($scenario->description)
                                                    <small class="text-muted">
                                                        {{ Str::limit($scenario->description, 80) }}
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ $scenario->project->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $scenario->creator->name }}
                                            </small>
                                        </td>
                                        <td>
                                            @if($scenario->validation_status === 'validated')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Validé
                                                </span>
                                            @elseif($scenario->validation_status === 'rejected')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times me-1"></i>Rejeté
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i>En attente
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $scenario->test_cases_count }} cas
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $scenario->created_at->format('d/m/Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.scenarios.show', $scenario) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.scenarios.edit', $scenario) }}" 
                                                   class="btn btn-outline-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="deleteScenario({{ $scenario->id }}, '{{ addslashes($scenario->title) }}')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="card-footer bg-light">
                        {{ $scenarios->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun scénario trouvé</h5>
                        <p class="text-muted">
                            @if(request()->hasAny(['search', 'project_id', 'validation_status']))
                                Aucun scénario ne correspond à vos critères de recherche.
                            @else
                                Commencez par créer votre premier scénario de test.
                            @endif
                        </p>
                        <a href="{{ route('admin.scenarios.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Créer un scénario
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le scénario "<span id="scenarioTitle"></span>" ?</p>
                    <p class="text-danger"><strong>Cette action est irréversible.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" id="deleteForm" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Gestion de la sélection multiple
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.scenario-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActionButton();
        });

        // Mise à jour du bouton d'action en lot
        document.querySelectorAll('.scenario-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActionButton);
        });

        function updateBulkActionButton() {
            const checkedBoxes = document.querySelectorAll('.scenario-checkbox:checked');
            const bulkActionBtn = document.getElementById('bulkActionBtn');
            const bulkActionSelect = document.getElementById('bulk_action');
            
            if (checkedBoxes.length > 0 && bulkActionSelect.value) {
                bulkActionBtn.disabled = false;
            } else {
                bulkActionBtn.disabled = true;
            }
        }

        // Gestion des actions en lot
        document.getElementById('bulk_action').addEventListener('change', function() {
            const rejectionDiv = document.getElementById('rejectionReasonDiv');
            if (this.value === 'reject') {
                rejectionDiv.style.display = 'block';
            } else {
                rejectionDiv.style.display = 'none';
            }
            updateBulkActionButton();
        });

        // Soumission du formulaire d'actions en lot
        document.getElementById('bulkActionForm').addEventListener('submit', function(e) {
            const checkedBoxes = document.querySelectorAll('.scenario-checkbox:checked');
            const action = document.getElementById('bulk_action').value;
            
            if (checkedBoxes.length === 0) {
                e.preventDefault();
                alert('Veuillez sélectionner au moins un scénario.');
                return;
            }

            if (!action) {
                e.preventDefault();
                alert('Veuillez sélectionner une action.');
                return;
            }

            // Ajouter les IDs sélectionnés au formulaire
            checkedBoxes.forEach(checkbox => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'scenario_ids[]';
                input.value = checkbox.value;
                this.appendChild(input);
            });

            // Confirmation pour les actions destructives
            if (action === 'delete' || action === 'reject') {
                const actionText = action === 'delete' ? 'supprimer' : 'rejeter';
                if (!confirm(`Êtes-vous sûr de vouloir ${actionText} ${checkedBoxes.length} scénario(s) ?`)) {
                    e.preventDefault();
                }
            }
        });

        // Fonction de suppression individuelle
        function deleteScenario(id, title) {
            document.getElementById('scenarioTitle').textContent = title;
            document.getElementById('deleteForm').action = `/scenarios/${id}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
    @endpush
</x-app-layout>