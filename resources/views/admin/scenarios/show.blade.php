<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_show.css') }}">
        
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row">
                <!-- Colonne principale -->
                <div class="col-lg-8">
                    <!-- Carte d'informations principales -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Informations du Scénario
                            </h5>
                            <div>
                                @if($testScenario->validation_status === 'validated')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Validé
                                    </span>
                                @elseif($testScenario->validation_status === 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times"></i> Rejeté
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> En attente
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Titre</h6>
                                    <p>{{ $testScenario->title }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Projet</h6>
                                    <span class="badge bg-primary">
                                        <i class="fas fa-project-diagram me-1"></i>
                                        {{ $testScenario->project->name }}
                                    </span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Module fonctionnel</h6>
                                    @if($testScenario->module)
                                        <span class="badge bg-info">
                                            <i class="fas fa-cube me-1"></i>
                                            {{ $testScenario->module->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-minus me-1"></i>
                                            Non spécifié
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Statut</h6>
                                    @switch($testScenario->validation_status)
                                        @case('validated')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Validé
                                            </span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Rejeté
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i> En attente
                                            </span>
                                    @endswitch
                                </div>
                            </div>

                            @if($testScenario->description)
                            <div class="mb-3">
                                <h6 class="fw-bold">Description</h6>
                                <div class="bg-light p-3 rounded">
                                    {!! nl2br(e($testScenario->description)) !!}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Carte des cas de test -->
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-list-check me-2"></i>
                                Cas de Test Associés ({{ $testScenario->testCases->count() }})
                            </h5>
                            <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                               class="btn btn-sm btn-primary">
                                <i class="fas fa-plus me-1"></i> Nouveau cas
                            </a>
                        </div>
                        <div class="card-body p-0">
                            @if($testScenario->testCases->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Titre</th>
                                                <th>Priorité</th>
                                                <th>Module</th>
                                                <th>Étapes</th>
                                                <th>Statut</th>
                                                <th width="120">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($testScenario->testCases as $testCase)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('admin.test-cases.show', $testCase) }}" 
                                                       class="fw-bold text-decoration-none">
                                                        {{ $testCase->title }}
                                                    </a>
                                                    @if($testCase->description)
                                                        <small class="text-muted d-block">
                                                            {{ Str::limit($testCase->description, 60) }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @switch($testCase->priority)
                                                        @case('high')
                                                            <span class="badge bg-danger">Haute</span>
                                                            @break
                                                        @case('medium')
                                                            <span class="badge bg-warning">Moyenne</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary">Basse</span>
                                                    @endswitch
                                                </td>
                                                <td>
                                                    @if($testCase->module)
                                                        <span class="badge bg-info">
                                                            {{ $testCase->module->name }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ $testCase->steps->count() }} étapes
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($testCase->is_active)
                                                        <span class="badge bg-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('admin.test-cases.show', $testCase) }}" 
                                                           class="btn btn-outline-primary" 
                                                           title="Voir">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.test-cases.edit', $testCase) }}" 
                                                           class="btn btn-outline-secondary" 
                                                           title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Aucun cas de test associé</h6>
                                    <p class="text-muted mb-4">Commencez par créer votre premier cas de test pour ce scénario</p>
                                    <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i> Créer un cas de test
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Carte de validation -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-check-circle me-2"></i>Validation
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($testScenario->validation_status === 'validated')
                                <div class="alert alert-success mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle fa-2x me-3"></i>
                                        <div>
                                            <strong>Validé</strong>
                                            <div class="small">
                                                Par {{ $testScenario->validator->name }}<br>
                                                Le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($testScenario->validation_status === 'rejected')
                                <div class="alert alert-danger mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-times-circle fa-2x me-3"></i>
                                        <div>
                                            <strong>Rejeté</strong>
                                            <div class="small">
                                                Par {{ $testScenario->validator->name }}<br>
                                                Le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if($testScenario->rejection_reason)
                                    <div class="alert alert-warning">
                                        <h6 class="alert-heading">Raison du rejet :</h6>
                                        <p class="mb-0">{{ $testScenario->rejection_reason }}</p>
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-warning">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock fa-2x me-3"></i>
                                        <div>
                                            <strong>En attente de validation</strong>
                                            <div class="small">
                                                Ce scénario n'a pas encore été validé
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @can('validate', $testScenario)
                                    <div class="d-grid gap-2 mt-3">
                                        <form method="POST" action="{{ route('admin.scenarios.validate', $testScenario) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success w-100"
                                                    onclick="return confirm('Valider ce scénario ?')">
                                                <i class="fas fa-check me-1"></i> Valider
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger w-100" 
                                                data-bs-toggle="modal" data-bs-target="#rejectModal">
                                            <i class="fas fa-times me-1"></i> Rejeter
                                        </button>
                                    </div>
                                @endcan
                            @endif
                        </div>
                    </div>

                    <!-- Carte des métadonnées -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-history me-2"></i>Historique
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-icon bg-primary">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Création</h6>
                                        <p class="small text-muted mb-1">
                                            Par {{ $testScenario->creator->name }}
                                        </p>
                                        <p class="small text-muted mb-0">
                                            {{ $testScenario->created_at->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-icon bg-info">
                                        <i class="fas fa-edit"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Dernière modification</h6>
                                        <p class="small text-muted mb-0">
                                            {{ $testScenario->updated_at->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                </div>
                                
                                @if($testScenario->validated_at)
                                <div class="timeline-item">
                                    <div class="timeline-icon 
                                        {{ $testScenario->validation_status === 'validated' ? 'bg-success' : 'bg-danger' }}">
                                        <i class="fas fa-{{ $testScenario->validation_status === 'validated' ? 'check' : 'times' }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>{{ $testScenario->validation_status === 'validated' ? 'Validation' : 'Rejet' }}</h6>
                                        <p class="small text-muted mb-1">
                                            Par {{ $testScenario->validator->name }}
                                        </p>
                                        <p class="small text-muted mb-0">
                                            {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Carte des actions rapides -->
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>Actions Rapides
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-1"></i> Nouveau cas de test
                                </a>
                                <a href="{{ route('admin.scenarios.edit', $testScenario) }}" 
                                   class="btn btn-outline-secondary">
                                    <i class="fas fa-edit me-1"></i> Modifier ce scénario
                                </a>
                                <a href="{{ route('admin.projects.show', $testScenario->project) }}" 
                                   class="btn btn-outline-info">
                                    <i class="fas fa-folder me-1"></i> Voir le projet
                                </a>
                                @can('delete', $testScenario)
                                    <form method="POST" action="{{ route('admin.scenarios.destroy', $testScenario) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger"
                                                onclick="return confirm('Supprimer définitivement ce scénario ?')">
                                            <i class="fas fa-trash me-1"></i> Supprimer
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de rejet -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.scenarios.reject', $testScenario) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectModalLabel">
                            <i class="fas fa-times-circle text-danger me-2"></i>Rejeter le Scénario
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Vous êtes sur le point de rejeter le scénario <strong>"{{ $testScenario->title }}"</strong>.
                        </div>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">
                                <strong>Raison du rejet <span class="text-danger">*</span></strong>
                            </label>
                            <textarea class="form-control" 
                                      id="rejection_reason" 
                                      name="rejection_reason" 
                                      rows="4" 
                                      required
                                      placeholder="Expliquez pourquoi ce scénario est rejeté. Cette information sera visible par le créateur du scénario."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-1"></i> Rejeter le scénario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 1.5rem;
        }
        .timeline-item {
            position: relative;
            padding-bottom: 1.5rem;
            padding-left: 2rem;
            border-left: 1px solid #dee2e6;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        .timeline-icon {
            position: absolute;
            left: -1rem;
            top: 0;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .timeline-content {
            padding-left: 0.5rem;
        }
    </style>
</x-app-layout>