<x-app-layout>
    <x-slot name="header">
        
    </x-slot>

    <div class="py-4">
        <div class="container py-4">
             {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-project-diagram me-3"></i>
                    Gestion des Scénarios de Test
                </h1>
                <div>
                    <a href="{{ route('admin.scenarios.create') }}" class="btn btn-modern btn-add shadow-lg">
                        <i class="fas fa-plus me-2"></i>
                        Nouveau Scénario
                    </a>
                </div>
            </div>
            <!-- Filtres -->
            <div class="card mb-4">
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
                            <label for="validation_status" class="form-label">Statut de validation</label>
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

            <!-- Liste des scénarios -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        Scénarios de Test ({{ $scenarios->total() }})
                    </h5>
                    @if($scenarios->count() > 0)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label" for="selectAll">
                            Tout sélectionner
                        </label>
                    </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if($scenarios->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="40"></th>
                                        <th>Titre</th>
                                        <th>Projet</th>
                                        <th>Créateur</th>
                                        <th>Statut</th>
                                        <th>Cas de test</th>
                                        <th>Dernière modification</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($scenarios as $scenario)
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input scenario-checkbox" 
                                                       type="checkbox" 
                                                       name="scenario_ids[]" 
                                                       value="{{ $scenario->id }}"
                                                       form="bulkActionForm">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <a href="{{ route('admin.scenarios.show', $scenario) }}" 
                                                   class="fw-bold text-decoration-none">
                                                    {{ $scenario->title }}
                                                </a>
                                                @if($scenario->description)
                                                    <small class="text-muted d-block">
                                                        {{ Str::limit($scenario->description, 100) }}
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $scenario->project->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $scenario->creator->name }}
                                            </small>
                                        </td>
                                        <td>
                                            @if($scenario->validation_status == 'validated')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check"></i> Validé
                                                </span>
                                            @elseif($scenario->validation_status == 'rejected')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times"></i> Rejeté
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock"></i> En attente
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
                                                {{ $scenario->updated_at->diffForHumans() }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('admin.scenarios.show', $scenario) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.scenarios.edit', $scenario) }}" 
                                                   class="btn btn-outline-secondary" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($scenario->validation_status == 'pending')
                                                    <form method="POST" 
                                                          action="{{ route('admin.scenarios.validate', $scenario) }}" 
                                                          class="d-inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="btn btn-outline-success" 
                                                                title="Valider"
                                                                onclick="return confirm('Êtes-vous sûr de vouloir valider ce scénario ?')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form method="POST" 
                                                      action="{{ route('admin.scenarios.destroy', $scenario) }}" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger" 
                                                            title="Supprimer"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce scénario ?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $scenarios->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun scénario trouvé</h5>
                            <p class="text-muted">
                                @if(request()->hasAny(['search', 'project_id', 'validation_status']))
                                    Aucun scénario ne correspond à vos critères de recherche.
                                @else
                                    Commencez par créer votre premier scénario de test.
                                @endif
                            </p>
                            @if(!request()->hasAny(['search', 'project_id', 'validation_status']))
                                <a href="{{ route('admin.scenarios.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Créer un scénario
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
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

            function updateSelectAllState() {
                const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = checkedCount === scenarioCheckboxes.length;
                    selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < scenarioCheckboxes.length;
                }
            }

            function updateBulkActionButton() {
                const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                const hasAction = bulkActionSelect.value !== '';
                bulkActionBtn.disabled = checkedCount === 0 || !hasAction;
            }

            // Confirmation pour les actions en lot
            document.getElementById('bulkActionForm').addEventListener('submit', function(e) {
                const checkedCount = document.querySelectorAll('.scenario-checkbox:checked').length;
                const action = bulkActionSelect.value;
                
                let confirmMessage = '';
                switch(action) {
                    case 'validate':
                        confirmMessage = `Êtes-vous sûr de vouloir valider ${checkedCount} scénario(s) ?`;
                        break;
                    case 'reject':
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
        });
    </script>
    @endpush
</x-app-layout>