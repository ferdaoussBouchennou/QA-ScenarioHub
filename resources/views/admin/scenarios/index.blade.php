<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_index.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-project-diagram me-3"></i>
                    Gestion des Scénarios de Test
                </h1>
                <a href="{{ route('admin.scenarios.create') }}" class="btn btn-modern btn-add shadow-lg">
                    <i class="fas fa-plus me-2"></i>
                    Nouveau Scénario
                </a>
            </div>

            {{-- Statistiques --}}
            <div class="stats-container">
                <!-- Carte "Total scénarios" -->
                <div class="stats-card-user primary">
                    <div class="stats-header">
                        <h3 class="stats-title">Total scénarios</h3>
                        <div class="stats-icon primary">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $scenarios->total() }}</div>
                    </div>
                </div>

                <!-- Carte "En attente de validation" -->
                <div class="stats-card-user warning">
                    <div class="stats-header">
                        <h3 class="stats-title">En attente</h3>
                        <div class="stats-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $scenarios->where('validation_status', 'pending')->count() }}</div>
                    </div>
                </div>

                <!-- Carte "Validés" -->
                <div class="stats-card-user success">
                    <div class="stats-header">
                        <h3 class="stats-title">Validés</h3>
                        <div class="stats-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $scenarios->where('validation_status', 'validated')->count() }}
                        </div>
                    </div>
                </div>

                <!-- Carte "Rejetés" -->
                <div class="stats-card-user danger">
                    <div class="stats-header">
                        <h3 class="stats-title">Rejetés</h3>
                        <div class="stats-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $scenarios->where('validation_status', 'rejected')->count() }}</div>
                    </div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="card search-filter-card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('admin.scenarios.index') }}"
                        class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Rechercher par titre, description, projet..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select name="project_id" class="form-select">
                                <option value="">Tous les projets</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="validation_status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="pending"
                                    {{ request('validation_status') == 'pending' ? 'selected' : '' }}>En attente
                                </option>
                                <option value="validated"
                                    {{ request('validation_status') == 'validated' ? 'selected' : '' }}>Validé</option>
                                <option value="rejected"
                                    {{ request('validation_status') == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                        </div>

                        <div class="col">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="fas fa-filter"></i> Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'project_id', 'validation_status']))
                                    <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- Actions en lot --}}
            @if ($scenarios->count() > 0)
                <div class="card mb-4 shadow-sm">
                    <div class="card-body p-3">
                        <form id="bulkActionForm" method="POST" action="{{ route('admin.scenarios.bulk-action') }}">
                            @csrf
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                        <label class="form-check-label fw-semibold" for="selectAll">
                                            Tout sélectionner
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select name="action" id="bulkAction" class="form-select">
                                        <option value="">Choisir une action</option>
                                        <option value="validate">Valider les scénarios</option>
                                        <option value="reject">Rejeter les scénarios</option>
                                        <option value="delete">Supprimer les scénarios</option>
                                    </select>
                                </div>
                                <div class="col-md-4" id="rejectionReasonDiv" style="display: none;">
                                    <textarea name="rejection_reason" id="rejection_reason" class="form-control"
                                        placeholder="Raison du rejet (obligatoire)" rows="2"></textarea>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" id="bulkActionBtn" class="btn btn-warning" disabled>
                                        <i class="fas fa-play"></i> Exécuter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Tableau des scénarios --}}
            <div class="card main-card shadow-lg">
                <div class="card-body p-0">
                    <div class="p-4 pb-0">
                        <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-list-ul me-3 icon-gradient"></i>
                            Liste des scénarios de test
                        </h3>
                    </div>

                    <div class="table-responsive p-4">
                        <table class="table table-modern table-hover align-middle compact-table">
                            <thead>
                                <tr>
                                    @if ($scenarios->count() > 0)
                                        <th width="30"></th>
                                    @endif
                                    <th><i class="fas fa-file-alt me-1"></i> Titre</th>
                                    <th><i class="fas fa-project-diagram me-1"></i> Projet</th>
                                    <th><i class="fas fa-cube me-1"></i> Module</th>
                                    <th><i class="fas fa-toggle-on me-1"></i> Statut</th>
                                    <th><i class="fas fa-list-check me-1"></i> Cas</th>
                                    <th><i class="fas fa-calendar-alt me-1"></i> Modifié</th>
                                    <th><i class="fas fa-cogs me-1"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($scenarios as $scenario)
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input scenario-checkbox" type="checkbox"
                                                    name="scenario_ids[]" value="{{ $scenario->id }}"
                                                    form="bulkActionForm">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <a href="{{ route('admin.scenarios.show', $scenario) }}"
                                                        class="fw-semibold text-decoration-none text-dark small">
                                                        {{ Str::limit($scenario->title, 25) }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-modern bg-primary small">
                                                {{ Str::limit($scenario->project->name, 15) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($scenario->module)
                                                <span class="badge badge-modern bg-info small">
                                                    {{ Str::limit($scenario->module->name, 15) }}
                                                </span>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($scenario->validation_status)
                                                @case('validated')
                                                    <span class="badge badge-modern badge-active small">
                                                        <i class="fas fa-check-circle me-1"></i> Validé
                                                    </span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge badge-modern badge-inactive small">
                                                        <i class="fas fa-times-circle me-1"></i> Rejeté
                                                    </span>
                                                @break

                                                @default
                                                    <span class="badge badge-modern bg-warning small">
                                                        <i class="fas fa-clock me-1"></i> En attente
                                                    </span>
                                            @endswitch
                                        </td>
                                        <td>
                                            <span class="badge badge-modern bg-secondary small">
                                                {{ $scenario->test_cases_count ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">{{ $scenario->updated_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group-modern" role="group">
                                                <a href="{{ route('admin.scenarios.show', $scenario) }}"
                                                    class="btn btn-modern btn-view btn-sm" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.scenarios.edit', $scenario) }}"
                                                    class="btn btn-modern btn-edit btn-sm" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-modern btn-delete btn-sm"
                                                    title="Supprimer"
                                                    onclick="confirmDelete('{{ $scenario->id }}','{{ $scenario->title }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8">
                                                <div class="empty-state small">
                                                    <i class="fas fa-project-diagram"></i>
                                                    <h5 class="mt-2 mb-1">Aucun scénario trouvé</h5>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            @if ($scenarios->hasPages())
                                <div class="p-4">
                                    {{ $scenarios->appends(request()->query())->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de confirmation de suppression --}}
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger" id="deleteModalLabel">
                            <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Êtes-vous sûr de vouloir supprimer le scénario <strong id="scenarioTitle"></strong> ?</p>
                        <div class="alert alert-warning">
                            <i class="fas fa-warning me-2"></i>
                            Cette action est irréversible et supprimera également tous les cas de test associés.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <form id="deleteForm" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Supprimer définitivement
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const bulkForm = document.getElementById('bulk-action-form');
                const bulkActionSelect = document.getElementById('bulk-action-select');
                const bulkSubmitBtn = document.getElementById('bulk-submit-btn');
                const selectAllCheckbox = document.getElementById('select-all');
                const scenarioCheckboxes = document.querySelectorAll('input[name="scenario_ids[]"]');
                const rejectionModal = document.getElementById('rejection-modal');
                const rejectionForm = document.getElementById('rejection-form');
                const rejectionTextarea = document.getElementById('rejection-reason');

                // Gestion de la sélection de tous les éléments
                if (selectAllCheckbox) {
                    selectAllCheckbox.addEventListener('change', function() {
                        scenarioCheckboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                        updateBulkSubmitButton();
                    });
                }

                // Gestion des checkboxes individuelles
                scenarioCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        updateSelectAllCheckbox();
                        updateBulkSubmitButton();
                    });
                });

                // Mise à jour du bouton de soumission
                function updateBulkSubmitButton() {
                    const checkedBoxes = document.querySelectorAll('input[name="scenario_ids[]"]:checked');
                    const hasAction = bulkActionSelect && bulkActionSelect.value !== '';

                    if (bulkSubmitBtn) {
                        bulkSubmitBtn.disabled = checkedBoxes.length === 0 || !hasAction;
                    }
                }

                // Mise à jour de la checkbox "Tout sélectionner"
                function updateSelectAllCheckbox() {
                    if (selectAllCheckbox) {
                        const checkedCount = document.querySelectorAll('input[name="scenario_ids[]"]:checked').length;
                        const totalCount = scenarioCheckboxes.length;

                        selectAllCheckbox.checked = checkedCount === totalCount;
                        selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < totalCount;
                    }
                }

                // Gestion du changement d'action
                if (bulkActionSelect) {
                    bulkActionSelect.addEventListener('change', updateBulkSubmitButton);
                }

                // Gestion de la soumission du formulaire
                if (bulkForm) {
                    bulkForm.addEventListener('submit', function(e) {
                        e.preventDefault();

                        const checkedBoxes = document.querySelectorAll('input[name="scenario_ids[]"]:checked');
                        const action = bulkActionSelect.value;

                        if (checkedBoxes.length === 0) {
                            alert('Veuillez sélectionner au moins un scénario.');
                            return;
                        }

                        if (!action) {
                            alert('Veuillez sélectionner une action.');
                            return;
                        }

                        // Si l'action est "reject", ouvrir le modal de raison
                        if (action === 'reject') {
                            openRejectionModal(checkedBoxes);
                            return;
                        }

                        // Confirmation pour les autres actions
                        const actionText = {
                            'validate': 'valider',
                            'delete': 'supprimer'
                        };

                        const confirmMessage =
                            `Êtes-vous sûr de vouloir ${actionText[action]} ${checkedBoxes.length} scénario(s) ?`;

                        if (confirm(confirmMessage)) {
                            submitBulkAction(action, getSelectedIds(checkedBoxes));
                        }
                    });
                }

                // Ouvrir le modal de rejet
                function openRejectionModal(checkedBoxes) {
                    if (rejectionModal) {
                        // Stocker les IDs sélectionnés
                        rejectionModal.dataset.selectedIds = getSelectedIds(checkedBoxes).join(',');

                        // Réinitialiser le textarea
                        if (rejectionTextarea) {
                            rejectionTextarea.value = '';
                        }

                        // Afficher le modal (Bootstrap 5)
                        const modal = new bootstrap.Modal(rejectionModal);
                        modal.show();
                    }
                }

                // Gestion de la soumission du formulaire de rejet
                if (rejectionForm) {
                    rejectionForm.addEventListener('submit', function(e) {
                        e.preventDefault();

                        const reason = rejectionTextarea.value.trim();
                        if (!reason) {
                            alert('Veuillez saisir une raison de rejet.');
                            return;
                        }

                        const selectedIds = rejectionModal.dataset.selectedIds.split(',');
                        submitBulkAction('reject', selectedIds, reason);

                        // Fermer le modal
                        const modal = bootstrap.Modal.getInstance(rejectionModal);
                        modal.hide();
                    });
                }

                // Récupérer les IDs sélectionnés
                function getSelectedIds(checkboxes) {
                    return Array.from(checkboxes).map(cb => cb.value);
                }

                // Soumettre l'action en lot
                function submitBulkAction(action, scenarioIds, rejectionReason = null) {
                    // Créer un formulaire dynamique
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = bulkForm.action;

                    // Token CSRF
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (csrfToken) {
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken.getAttribute('content');
                        form.appendChild(csrfInput);
                    }

                    // Action
                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'action';
                    actionInput.value = action;
                    form.appendChild(actionInput);

                    // IDs des scénarios
                    scenarioIds.forEach(id => {
                        const idInput = document.createElement('input');
                        idInput.type = 'hidden';
                        idInput.name = 'scenario_ids[]';
                        idInput.value = id;
                        form.appendChild(idInput);
                    });

                    // Raison de rejet si nécessaire
                    if (rejectionReason) {
                        const reasonInput = document.createElement('input');
                        reasonInput.type = 'hidden';
                        reasonInput.name = 'rejection_reason';
                        reasonInput.value = rejectionReason;
                        form.appendChild(reasonInput);
                    }

                    // Ajouter le formulaire au DOM et le soumettre
                    document.body.appendChild(form);
                    form.submit();
                }

                // Gestion des boutons d'action individuels
                document.querySelectorAll('.validate-btn').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (confirm('Êtes-vous sûr de vouloir valider ce scénario ?')) {
                            this.closest('form').submit();
                        }
                    });
                });

                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (confirm('Êtes-vous sûr de vouloir supprimer ce scénario ?')) {
                            this.closest('form').submit();
                        }
                    });
                });

                // Initialisation
                updateBulkSubmitButton();
                updateSelectAllCheckbox();
            });

            function confirmDelete(scenarioId, scenarioTitle) {
                document.getElementById('scenarioTitle').textContent = scenarioTitle;
                document.getElementById('deleteForm').action = '{{ url('admin/scenarios') }}/' + scenarioId;

                var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
            }

            document.addEventListener('DOMContentLoaded', function() {
                const selectAllCheckbox = document.getElementById('selectAll');
                const scenarioCheckboxes = document.querySelectorAll('.scenario-checkbox');
                const bulkActionSelect = document.getElementById('bulkAction');
                const bulkActionBtn = document.getElementById('bulkActionBtn');
                const rejectionReasonDiv = document.getElementById('rejectionReasonDiv');
                const rejectionReasonTextarea = document.getElementById('rejection_reason');

                // Gestion du "Tout sélectionner"
                if (selectAllCheckbox) {
                    selectAllCheckbox.addEventListener('change', function() {
                        scenarioCheckboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                        updateBulkActionButton();
                    });
                }

                // Gestion des checkboxes individuelles
                scenarioCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        updateSelectAllState();
                        updateBulkActionButton();
                    });
                });

                // Gestion du select d'action en lot
                if (bulkActionSelect) {
                    bulkActionSelect.addEventListener('change', function() {
                        if (this.value === 'reject') {
                            rejectionReasonDiv.style.display = 'block';
                            rejectionReasonTextarea.required = true;
                        } else {
                            rejectionReasonDiv.style.display = 'none';
                            rejectionReasonTextarea.required = false;
                            rejectionReasonTextarea.value = '';
                        }
                        updateBulkActionButton();
                    });
                }

                function updateSelectAllState() {
                    const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = checkedCount === scenarioCheckboxes.length;
                        selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < scenarioCheckboxes.length;
                    }
                }

                function updateBulkActionButton() {
                    const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                    const hasAction = bulkActionSelect && bulkActionSelect.value !== '';
                    if (bulkActionBtn) {
                        bulkActionBtn.disabled = checkedCount === 0 || !hasAction;
                    }
                }

                // Confirmation pour les actions en lot
                const bulkActionForm = document.getElementById('bulkActionForm');
                if (bulkActionForm) {
                    bulkActionForm.addEventListener('submit', function(e) {
                        const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                        const action = bulkActionSelect.value;

                        let confirmMessage = '';
                        switch (action) {
                            case 'validate':
                                confirmMessage =
                                    `Êtes-vous sûr de vouloir valider ${checkedCount} scénario(s) ?`;
                                break;
                            case 'reject':
                                confirmMessage =
                                    `Êtes-vous sûr de vouloir rejeter ${checkedCount} scénario(s) ?`;
                                break;
                            case 'delete':
                                confirmMessage =
                                    `Êtes-vous sûr de vouloir supprimer ${checkedCount} scénario(s) ? Cette action est irréversible.`;
                                break;
                        }

                        if (!confirm(confirmMessage)) {
                            e.preventDefault();
                        }
                    });
                }
            });
        </script>
    </x-app-layout>
