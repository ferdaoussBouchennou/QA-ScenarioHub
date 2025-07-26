<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 font-weight-bold mb-0">
                    {{ $testScenario->title }}
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.scenarios.index') }}">Scénarios</a>
                        </li>
                        <li class="breadcrumb-item">
                            {{ $testScenario->project->name }}
                        </li>
                        <li class="breadcrumb-item active">
                            {{ Str::limit($testScenario->title, 30) }}
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="btn-group" role="group">
                <a href="{{ route('admin.scenarios.edit', $testScenario) }}" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-1"></i> Modifier
                </a>
                @if($testScenario->validation_status === 'pending')
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-check me-1"></i> Valider
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <form method="POST" action="{{ route('admin.scenarios.validate', $testScenario) }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir valider ce scénario ?')">
                                        <i class="fas fa-check text-success me-2"></i> Valider le scénario
                                    </button>
                                </form>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="fas fa-times text-danger me-2"></i> Rejeter le scénario
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.scenarios.destroy', $testScenario) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce scénario ? Cette action est irréversible.')">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row">
                <!-- Informations principales -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Informations du Scénario
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Titre</h6>
                                    <p class="text-muted">{{ $testScenario->title }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Projet</h6>
                                    <span class="badge bg-info">{{ $testScenario->project->name }}</span>
                                </div>
                            </div>
                            
                            @if($testScenario->description)
                            <div class="mt-3">
                                <h6 class="fw-bold">Description</h6>
                                <div class="bg-light p-3 rounded">
                                    {!! nl2br(e($testScenario->description)) !!}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Cas de test associés -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>Cas de Test ({{ $testScenario->testCases->count() }})
                            </h5>
                            <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-plus me-1"></i> Nouveau cas de test
                            </a>
                        </div>
                        <div class="card-body p-0">
                            @if($testScenario->testCases->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Titre</th>
                                                <th>Module</th>
                                                <th>Créateur</th>
                                                <th>Étapes</th>
                                                <th>Créé le</th>
                                                <th width="100">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($testScenario->testCases as $testCase)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <a href="{{ route('admin.test-cases.show', $testCase) }}" 
                                                           class="fw-bold text-decoration-none">
                                                            {{ $testCase->title }}
                                                        </a>
                                                        @if($testCase->description)
                                                            <small class="text-muted d-block">
                                                                {{ Str::limit($testCase->description, 80) }}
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
                                    <h6 class="text-muted">Aucun cas de test</h6>
                                    <p class="text-muted">Ce scénario n'a pas encore de cas de test associés.</p>
                                    <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i> Créer le premier cas de test
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec métadonnées -->
                <div class="col-md-4">
                    <!-- Statut de validation -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-check-circle me-2"></i>Statut de Validation
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($testScenario->validation_status === 'validated')
                                <div class="alert alert-success mb-3">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>Scénario Validé</strong>
                                </div>
                                <p class="mb-1"><strong>Validé par :</strong> {{ $testScenario->validator->name }}</p>
                                <p class="mb-0"><strong>Le :</strong> {{ $testScenario->validated_at->format('d/m/Y à H:i') }}</p>
                            @elseif($testScenario->validation_status === 'rejected')
                                <div class="alert alert-danger mb-3">
                                    <i class="fas fa-times-circle me-2"></i>
                                    <strong>Scénario Rejeté</strong>
                                </div>
                                <p class="mb-1"><strong>Rejeté par :</strong> {{ $testScenario->validator->name }}</p>
                                <p class="mb-2"><strong>Le :</strong> {{ $testScenario->validated_at->format('d/m/Y à H:i') }}</p>
                                @if($testScenario->rejection_reason)
                                    <div class="bg-light p-2 rounded">
                                        <small><strong>Raison :</strong></small><br>
                                        <small>{{ $testScenario->rejection_reason }}</small>
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    <strong>En attente de validation</strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Métadonnées -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-info me-2"></i>Métadonnées
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Créateur :</strong><br>
                                <span class="text-muted">{{ $testScenario->creator->name }}</span><br>
                                <small class="text-muted">{{ $testScenario->creator->email }}</small>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Chef de projet :</strong><br>
                                <span class="text-muted">{{ $testScenario->project->creator->name }}</span><br>
                                <small class="text-muted">{{ $testScenario->project->creator->email }}</small>
                            </div>

                            <hr>

                            <div class="mb-2">
                                <strong>Créé le :</strong><br>
                                <small class="text-muted">{{ $testScenario->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                            
                            <div class="mb-0">
                                <strong>Modifié le :</strong><br>
                                <small class="text-muted">{{ $testScenario->updated_at->format('d/m/Y à H:i') }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>Actions Rapides
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Nouveau cas de test
                                </a>
                                <a href="#" 
                                   class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-play me-1"></i> Créer une campagne
                                </a>
                                <a href="{{ route('admin.projects.show', $testScenario->project) }}" 
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-folder me-1"></i> Voir le projet
                                </a>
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
</x-app-layout>