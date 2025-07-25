{{-- resources/views/admin/scenarios/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Détails du Scénario') }}
            </h2>
            <div>
                <a href="{{ route('admin.scenarios.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
                <div class="btn-group">
                    <a href="{{ route('admin.scenarios.edit', $testScenario) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <button type="button" 
                            class="btn btn-danger" 
                            onclick="deleteScenario({{ $testScenario->id }}, '{{ addslashes($testScenario->title) }}')">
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

        <!-- Informations principales du scénario -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list-alt me-2"></i>
                        {{ $testScenario->title }}
                    </h5>
                    <div>
                        @if($testScenario->validation_status === 'validated')
                            <span class="badge bg-success">
                                <i class="fas fa-check me-1"></i>Validé
                            </span>
                        @elseif($testScenario->validation_status === 'rejected')
                            <span class="badge bg-danger">
                                <i class="fas fa-times me-1"></i>Rejeté
                            </span>
                        @else
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i>En attente
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Description -->
                        @if($testScenario->description)
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </h6>
                                <div class="bg-light p-3 rounded">
                                    {!! nl2br(e($testScenario->description)) !!}
                                </div>
                            </div>
                        @endif

                        <!-- Raison de rejet si applicable -->
                        @if($testScenario->validation_status === 'rejected' && $testScenario->rejection_reason)
                            <div class="alert alert-danger">
                                <h6 class="alert-heading">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Raison du rejet
                                </h6>
                                <p class="mb-0">{{ $testScenario->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <!-- Métadonnées -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-info-circle me-2"></i>Informations
                                </h6>
                                
                                <div class="mb-3">
                                    <strong>Projet :</strong><br>
                                    <span class="badge bg-info text-dark">
                                        {{ $testScenario->project->name }}
                                    </span>
                                </div>

                                <div class="mb-3">
                                    <strong>Créé par :</strong><br>
                                    <i class="fas fa-user me-1"></i>
                                    {{ $testScenario->creator->name }}
                                </div>

                                <div class="mb-3">
                                    <strong>Date de création :</strong><br>
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $testScenario->created_at->format('d/m/Y à H:i') }}
                                </div>

                                @if($testScenario->validated_at)
                                    <div class="mb-3">
                                        <strong>Validé par :</strong><br>
                                        <i class="fas fa-user-check me-1"></i>
                                        {{ $testScenario->validator->name }}<br>
                                        <small class="text-muted">
                                            le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                        </small>
                                    </div>
                                @endif

                                <div class="mb-0">
                                    <strong>Nombre de cas de test :</strong><br>
                                    <span class="badge bg-secondary fs-6">
                                        {{ $testScenario->testCases->count() }} cas
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions de validation pour admin -->
        @if($testScenario->validation_status === 'pending')
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Actions de validation
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('admin.scenarios.validate', $testScenario) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-check me-2"></i>
                                    Valider ce scénario
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <button type="button" 
                                    class="btn btn-danger btn-lg w-100" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#rejectModal">
                                <i class="fas fa-times me-2"></i>
                                Rejeter ce scénario
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Liste des cas de test -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        Cas de test associés ({{ $testScenario->testCases->count() }})
                    </h5>
                    <a href="{{ route('test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                       class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Nouveau cas de test
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($testScenario->testCases->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Cas de test</th>
                                    <th>Module</th>
                                    <th>Créateur</th>
                                    <th>Étapes</th>
                                    <th>Date</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($testScenario->testCases as $testCase)
                                    <tr>
                                        <td>
                                            <div>
                                                <h6 class="mb-1">
                                                    <a href="{{ route('test-cases.show', $testCase) }}" 
                                                       class="text-decoration-none">
                                                        {{ $testCase->title }}
                                                    </a>
                                                </h6>
                                                @if($testCase->description)
                                                    <small class="text-muted">
                                                        {{ Str::limit($testCase->description, 60) }}
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($testCase->module)
                                                <span class="badge bg-secondary">
                                                    {{ $testCase->module->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $testCase->creator->name }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $testCase->steps->count() }} étapes
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $testCase->created_at->format('d/m/Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('test-cases.show', $testCase) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('test-cases.edit', $testCase) }}" 
                                                   class="btn btn-outline-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="deleteTestCase({{ $testCase->id }}, '{{ addslashes($testCase->title) }}')"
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
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun cas de test</h5>
                        <p class="text-muted">Ce scénario n'a pas encore de cas de test associés.</p>
                        <a href="{{ route('test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Créer le premier cas de test
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal de rejet -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.scenarios.reject', $testScenario) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Rejeter le scénario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">
                                Raison du rejet <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" 
                                      id="rejection_reason" 
                                      name="rejection_reason" 
                                      rows="4" 
                                      required
                                      placeholder="Expliquez pourquoi ce scénario est rejeté..."></textarea>
                        </div>
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Le créateur du scénario sera notifié de ce rejet avec votre commentaire.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-2"></i>Rejeter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression du scénario -->
    <div class="modal fade" id="deleteScenarioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le scénario "<span id="scenarioTitle"></span>" ?</p>
                    <div class="alert alert-danger">
                        <strong>Attention !</strong> Cette action supprimera également tous les cas de test 
                        et étapes associés à ce scénario. Cette action est irréversible.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" id="deleteScenarioForm" class="d-inline">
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

    <!-- Modal de confirmation de suppression d'un cas de test -->
    <div class="modal fade" id="deleteTestCaseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le cas de test "<span id="testCaseTitle"></span>" ?</p>
                    <p class="text-danger"><strong>Cette action est irréversible.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" id="deleteTestCaseForm" class="d-inline">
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
        // Fonction de suppression du scénario
        function deleteScenario(id, title) {
            document.getElementById('scenarioTitle').textContent = title;
            document.getElementById('deleteScenarioForm').action = `/scenarios/${id}`;
            new bootstrap.Modal(document.getElementById('deleteScenarioModal')).show();
        }

        // Fonction de suppression d'un cas de test
        function deleteTestCase(id, title) {
            document.getElementById('testCaseTitle').textContent = title;
            document.getElementById('deleteTestCaseForm').action = `/test-cases/${id}`;
            new bootstrap.Modal(document.getElementById('deleteTestCaseModal')).show();
        }
    </script>
    @endpush
</x-app-layout>