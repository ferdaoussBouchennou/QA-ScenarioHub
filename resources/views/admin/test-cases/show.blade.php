{{-- resources/views/admin/test-cases/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Détails du Cas de Test') }}
            </h2>
            <div>
                <a href="{{ route('test-cases.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
                <div class="btn-group">
                    <a href="{{ route('test-cases.edit', $testCase) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <button type="button" 
                            class="btn btn-danger" 
                            onclick="deleteTestCase({{ $testCase->id }}, '{{ addslashes($testCase->title) }}')">
                        <i class="fas fa-trash me-2"></i>Supprimer
                    </button>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <!-- Messages de succès/erreur -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Informations principales du cas de test -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        {{ $testCase->title }}
                    </h5>
                    <div class="d-flex gap-2">
                        @if($testCase->scenario->validation_status === 'validated')
                            <span class="badge bg-success">
                                <i class="fas fa-check me-1"></i>Scénario validé
                            </span>
                        @elseif($testCase->scenario->validation_status === 'rejected')
                            <span class="badge bg-danger">
                                <i class="fas fa-times me-1"></i>Scénario rejeté
                            </span>
                        @else
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>Scénario en attente
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Description -->
                        @if($testCase->description)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </h6>
                                <div class="bg-light p-3 rounded">
                                    {!! nl2br(e($testCase->description)) !!}
                                </div>
                            </div>
                        @endif

                        <!-- Préconditions -->
                        @if($testCase->preconditions)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-list-ul me-2"></i>Préconditions
                                </h6>
                                <div class="bg-warning bg-opacity-10 p-3 rounded border-start border-warning border-4">
                                    {!! nl2br(e($testCase->preconditions)) !!}
                                </div>
                            </div>
                        @endif

                        <!-- Résultat attendu -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-bullseye me-2"></i>Résultat attendu
                            </h6>
                            <div class="bg-success bg-opacity-10 p-3 rounded border-start border-success border-4">
                                {!! nl2br(e($testCase->expected_result)) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <!-- Métadonnées -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>Informations
                                </h6>
                                
                                <div class="mb-3">
                                    <strong>Scénario :</strong><br>
                                    <a href="{{ route('admin.scenarios.show', $testCase->scenario) }}" 
                                       class="text-decoration-none">
                                        <span class="badge bg-info text-dark">
                                            {{ $testCase->scenario->title }}
                                        </span>
                                    </a>
                                </div>

                                <div class="mb-3">
                                    <strong>Projet :</strong><br>
                                    <span class="badge bg-secondary">
                                        {{ $testCase->scenario->project->name }}
                                    </span>
                                </div>

                                @if($testCase->module)
                                    <div class="mb-3">
                                        <strong>Module :</strong><br>
                                        <span class="badge bg-warning text-dark">
                                            {{ $testCase->module->name }}
                                        </span>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <strong>Créé par :</strong><br>
                                    <i class="fas fa-user me-1"></i>
                                    {{ $testCase->creator->name }}
                                </div>

                                <div class="mb-3">
                                    <strong>Date de création :</strong><br>
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $testCase->created_at->format('d/m/Y à H:i') }}
                                </div>

                                @if($testCase->updated_at != $testCase->created_at)
                                    <div class="mb-3">
                                        <strong>Dernière modification :</strong><br>
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $testCase->updated_at->format('d/m/Y à H:i') }}
                                    </div>
                                @endif

                                <div class="mb-0">
                                    <strong>Nombre d'étapes :</strong><br>
                                    <span class="badge bg-primary fs-6">
                                        {{ $testCase->steps->count() }} étapes
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étapes du cas de test -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list-ol me-2"></i>
                        Étapes de test ({{ $testCase->steps->count() }})
                    </h5>
                    <button type="button" 
                            class="btn btn-primary btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#addStepModal">
                        <i class="fas fa-plus me-2"></i>Ajouter une étape
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @if($testCase->steps->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="80">Étape</th>
                                    <th>Action à effectuer</th>
                                    <th>Résultat attendu</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="stepsTableBody">
                                @foreach($testCase->steps as $step)
                                    <tr data-step-id="{{ $step->id }}">
                                        <td>
                                            <span class="badge bg-primary fs-6">
                                                {{ $step->step_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="step-content">
                                                {!! nl2br(e($step->action)) !!}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="step-content text-success">
                                                {!! nl2br(e($step->expected_result)) !!}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" 
                                                        class="btn btn-outline-warning" 
                                                        onclick="editStep({{ $step->id }}, '{{ addslashes($step->action) }}', '{{ addslashes($step->expected_result) }}', {{ $step->step_number }})"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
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
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-list-ol fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune étape définie</h5>
                        <p class="text-muted">Ce cas de test n'a pas encore d'étapes définies.</p>
                        <button type="button" 
                                class="btn btn-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#addStepModal">
                            <i class="fas fa-plus me-2"></i>Ajouter la première étape
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-bolt me-2"></i>Actions rapides
                </h6>
                <div class="d-grid gap-2 d-md-flex">
                    <a href="{{ route('test-cases.edit', $testCase) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>Modifier le cas de test
                    </a>
                    <a href="{{ route('admin.scenarios.show', $testCase->scenario) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye me-2"></i>Voir le scénario
                    </a>
                    <a href="{{ route('test-cases.create', ['scenario_id' => $testCase->scenario->id]) }}" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i>Nouveau cas pour ce scénario
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'ajout d'étape -->
    <div class="modal fade" id="addStepModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="addStepForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter une étape</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="step_number" class="form-label">Numéro d'étape</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="step_number" 
                                   name="step_number" 
                                   value="{{ $testCase->steps->max('step_number') + 1 }}" 
                                   min="1" 
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="action" class="form-label">Action à effectuer <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      id="action" 
                                      name="action" 
                                      rows="3" 
                                      required
                                      placeholder="Décrivez l'action que l'utilisateur doit effectuer..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="expected_result" class="form-label">Résultat attendu <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      id="expected_result" 
                                      name="expected_result" 
                                      rows="3" 
                                      required
                                      placeholder="Décrivez le résultat attendu après cette action..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Ajouter l'étape
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal d'édition d'étape -->
    <div class="modal fade" id="editStepModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editStepForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier l'étape</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_step_number" class="form-label">Numéro d'étape</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="edit_step_number" 
                                   name="step_number" 
                                   min="1" 
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_action" class="form-label">Action à effectuer <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      id="edit_action" 
                                      name="action" 
                                      rows="3" 
                                      required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_expected_result" class="form-label">Résultat attendu <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      id="edit_expected_result" 
                                      name="expected_result" 
                                      rows="3" 
                                      required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression du cas de test -->
    <div class="modal fade" id="deleteTestCaseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le cas de test "<span id="testCaseTitle"></span>" ?</p>
                    <div class="alert alert-danger">
                        <strong>Attention !</strong> Cette action supprimera également toutes les étapes 
                        associées à ce cas de test. Cette action est irréversible.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" id="deleteTestCaseForm" class="d-inline">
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

    <!-- Modal de confirmation de suppression d'étape -->
    <div class="modal fade" id="deleteStepModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer l'étape <span id="stepNumber"></span> ?</p>
                    <p class="text-danger"><strong>Cette action est irréversible.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" id="deleteStepForm" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentStepId = null;

        // Fonction de suppression du cas de test
        function deleteTestCase(id, title) {
            document.getElementById('testCaseTitle').textContent = title;
            document.getElementById('deleteTestCaseForm').action = `/test-cases/${id}`;
            new bootstrap.Modal(document.getElementById('deleteTestCaseModal')).show();
        }

        // Fonction de suppression d'une étape
        function deleteStep(stepId, stepNumber) {
            document.getElementById('stepNumber').textContent = stepNumber;
            document.getElementById('deleteStepForm').action = `/test-cases/{{ $testCase->id }}/steps/${stepId}`;
            new bootstrap.Modal(document.getElementById('deleteStepModal')).show();
        }

        // Fonction d'édition d'une étape
        function editStep(stepId, action, expectedResult, stepNumber) {
            currentStepId = stepId;
            document.getElementById('edit_step_number').value = stepNumber;
            document.getElementById('edit_action').value = action.replace(/\\n/g, '\n').replace(/\\\\/g, '\\').replace(/\\'/g, "'");
            document.getElementById('edit_expected_result').value = expectedResult.replace(/\\n/g, '\n').replace(/\\\\/g, '\\').replace(/\\'/g, "'");
            
            new bootstrap.Modal(document.getElementById('editStepModal')).show();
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