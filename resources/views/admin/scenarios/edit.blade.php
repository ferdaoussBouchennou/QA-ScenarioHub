<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 font-weight-bold mb-0">
                    {{ __('Modifier le Scénario') }}
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.scenarios.index') }}">Scénarios</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.scenarios.show', $testScenario) }}">{{ Str::limit($testScenario->title, 20) }}</a>
                        </li>
                        <li class="breadcrumb-item active">Modifier</li>
                    </ol>
                </nav>
            </div>
            <div class="btn-group" role="group">
                <a href="{{ route('admin.scenarios.show', $testScenario) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-eye me-1"></i> Voir
                </a>
                <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-list me-1"></i> Liste
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-edit me-2"></i>Modifier les Informations
                            </h5>
                            <!-- Statut actuel -->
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
                            <form method="POST" action="{{ route('admin.scenarios.update', $testScenario) }}">
                                @csrf
                                @method('PUT')

                                <!-- Titre -->
                                <div class="mb-4">
                                    <label for="title" class="form-label">
                                        <strong>Titre du scénario <span class="text-danger">*</span></strong>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $testScenario->title) }}" 
                                           required 
                                           maxlength="255">
                                    @error('title')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Projet (Admin peut changer) -->
                                <div class="mb-4">
                                    <label for="project_id" class="form-label">
                                        <strong>Projet <span class="text-danger">*</span></strong>
                                    </label>
                                    <select class="form-select @error('project_id') is-invalid @enderror" 
                                            id="project_id" 
                                            name="project_id" 
                                            required>
                                        <option value="">Sélectionner un projet</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" 
                                                    {{ old('project_id', $testScenario->project_id) == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                                <small class="text-muted">({{ $project->creator->name }})</small>
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('project_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    @if($testScenario->project_id != old('project_id', $testScenario->project_id))
                                        <div class="form-text text-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            Changer de projet peut affecter les cas de test associés.
                                        </div>
                                    @endif
                                </div>

                                <!-- Description -->
                                <div class="mb-4">
                                    <label for="description" class="form-label">
                                        <strong>Description</strong>
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="6">{{ old('description', $testScenario->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Informations sur l'impact de la modification -->
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Information :</strong> 
                                    @if($testScenario->validation_status !== 'validated')
                                        En tant qu'administrateur, vos modifications valideront automatiquement ce scénario.
                                    @else
                                        Ce scénario restera validé après vos modifications.
                                    @endif
                                </div>

                                <!-- Boutons d'action -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Enregistrer les modifications
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-grid">
                                            <a href="{{ route('admin.scenarios.show', $testScenario) }}" 
                                               class="btn btn-outline-secondary">
                                                <i class="fas fa-times me-1"></i> Annuler
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec informations -->
                <div class="col-md-4">
                    <!-- Historique des modifications -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-history me-2"></i>Historique
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Créé par :</strong><br>
                                <span class="text-muted">{{ $testScenario->creator->name }}</span><br>
                                <small class="text-muted">{{ $testScenario->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Dernière modification :</strong><br>
                                <small class="text-muted">{{ $testScenario->updated_at->format('d/m/Y à H:i') }}</small>
                            </div>

                            @if($testScenario->validator)
                                <div class="mb-0">
                                    <strong>Statut validé par :</strong><br>
                                    <span class="text-muted">{{ $testScenario->validator->name }}</span><br>
                                    <small class="text-muted">{{ $testScenario->validated_at->format('d/m/Y à H:i') }}</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Cas de test associés -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-list me-2"></i>Cas de Test Associés
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($testScenario->testCases->count() > 0)
                                <p class="mb-2">
                                    <span class="badge bg-info">{{ $testScenario->testCases->count() }} cas de test</span>
                                </p>
                                <div class="alert alert-warning">
                                    <small>
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Modifier ce scénario peut affecter les cas de test existants.
                                    </small>
                                </div>
                                <div class="list-group list-group-flush">
                                    @foreach($testScenario->testCases->take(3) as $testCase)
                                        <div class="list-group-item px-0 py-2">
                                            <small>
                                                <a href="{{ route('admin.test-cases.show', $testCase) }}" 
                                                   class="text-decoration-none">
                                                    {{ Str::limit($testCase->title, 40) }}
                                                </a>
                                            </small>
                                        </div>
                                    @endforeach
                                    @if($testScenario->testCases->count() > 3)
                                        <div class="list-group-item px-0 py-2">
                                            <small class="text-muted">
                                                ... et {{ $testScenario->testCases->count() - 3 }} autres
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-muted mb-0">
                                    <small>Aucun cas de test associé</small>
                                </p>
                            @endif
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
                                @if($testScenario->validation_status === 'pending')
                                    <form method="POST" action="{{ route('admin.scenarios.validate', $testScenario) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100"
                                                onclick="return confirm('Valider ce scénario ?')">
                                            <i class="fas fa-check me-1"></i> Valider le scénario
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Nouveau cas de test
                                </a>
                                
                                <form method="POST" 
                                      action="{{ route('admin.scenarios.destroy', $testScenario) }}" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-outline-danger btn-sm w-100"
                                            onclick="return confirm('Supprimer définitivement ce scénario ?')">
                                        <i class="fas fa-trash me-1"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectSelect = document.getElementById('project_id');
            const originalProjectId = {{ $testScenario->project_id }};

            projectSelect.addEventListener('change', function() {
                const newProjectId = parseInt(this.value);
                const formText = this.parentElement.querySelector('.form-text');
                
                if (newProjectId !== originalProjectId && newProjectId !== 0) {
                    if (!formText) {
                        const warning = document.createElement('div');
                        warning.className = 'form-text text-warning';
                        warning.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Changer de projet peut affecter les cas de test associés.';
                        this.parentElement.appendChild(warning);
                    }
                } else {
                    if (formText) {
                        formText.remove();
                    }
                }
            });

            // Validation en temps réel
            const titleInput = document.getElementById('title');
            titleInput.addEventListener('input', function() {
                const length = this.value.length;
                const maxLength = 255;
                
                if (length > maxLength - 20) {
                    this.classList.add('border-warning');
                } else {
                    this.classList.remove('border-warning');
                }
            });

            // Confirmation avant soumission si changement de projet
            document.querySelector('form').addEventListener('submit', function(e) {
                const newProjectId = parseInt(projectSelect.value);
                if (newProjectId !== originalProjectId) {
                    if (!confirm('Vous êtes sur le point de changer le projet de ce scénario. Cela peut affecter les cas de test associés. Continuer ?')) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>