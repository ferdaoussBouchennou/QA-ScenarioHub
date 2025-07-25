<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/project_form.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-edit me-3"></i>
                    Modifier le projet : {{ $project->name }}
                </h1>
                <div>
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-modern btn-secondary me-2">
                        <i class="fas fa-eye me-2"></i>
                        Voir le projet
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn btn-modern btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            {{-- Formulaire --}}
            <div class="row">
                <div class="col-lg-8">
                    <div class="card main-card shadow-lg">
                        <div class="card-body">
                            <form action="{{ route('projects.update', $project) }}" method="POST" id="projectForm">
                                @csrf
                                @method('PUT')
                                
                                {{-- Informations générales --}}
                                <div class="section-header mb-4">
                                    <h3 class="section-title">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Informations générales
                                    </h3>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-8">
                                        <label for="name" class="form-label required">Nom du projet</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name', $project->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="version" class="form-label">Version</label>
                                        <input type="text" class="form-control @error('version') is-invalid @enderror" 
                                               id="version" name="version" value="{{ old('version', $project->version) }}" placeholder="1.0.0">
                                        @error('version')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" 
                                              placeholder="Description détaillée du projet...">{{ old('description', $project->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label for="status" class="form-label required">Statut</label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="">Sélectionner un statut</option>
                                            <option value="active" {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>Actif</option>
                                            <option value="inactive" {{ old('status', $project->status) == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                            <option value="archived" {{ old('status', $project->status) == 'archived' ? 'selected' : '' }}>Archivé</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="start_date" class="form-label">Date de début</label>
                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                               id="start_date" name="start_date" value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}">
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="end_date" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                               id="end_date" name="end_date" value="{{ old('end_date', $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '') }}">
                                        @error('end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Responsable du projet --}}
                                <div class="section-header mb-4">
                                    <h3 class="section-title">
                                        <i class="fas fa-user-tie me-2"></i>
                                        Responsable du projet
                                    </h3>
                                </div>

                                <div class="mb-4">
                                    <label for="created_by" class="form-label required">Manager responsable</label>
                                    <select class="form-select @error('created_by') is-invalid @enderror" id="created_by" name="created_by" required>
                                        <option value="">Sélectionner un manager</option>
                                        @foreach($managers as $manager)
                                            <option value="{{ $manager->id }}" {{ old('created_by', $project->created_by) == $manager->id ? 'selected' : '' }}>
                                                {{ $manager->name }} - {{ $manager->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('created_by')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Testeurs assignés --}}
                                <div class="section-header mb-4">
                                    <h3 class="section-title">
                                        <i class="fas fa-users me-2"></i>
                                        Testeurs assignés
                                    </h3>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Sélectionner les testeurs</label>
                                    <div class="testers-grid">
                                        @php
                                            $assignedTesterIds = $project->testers->pluck('id')->toArray();
                                        @endphp
                                        @foreach($testeurs as $testeur)
                                            <div class="form-check tester-item">
                                                <input class="form-check-input" type="checkbox" name="testers[]" 
                                                       value="{{ $testeur->id }}" id="tester_{{ $testeur->id }}"
                                                       {{ in_array($testeur->id, old('testers', $assignedTesterIds)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="tester_{{ $testeur->id }}">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-circle me-2"
                                                            style="width: 30px; height: 30px; border-radius: 50%; background: var(--success-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.9rem;">
                                                            {{ strtoupper(substr($testeur->name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold">{{ $testeur->name }}</div>
                                                            <small class="text-muted">{{ $testeur->email }}</small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('testers')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Modules fonctionnels --}}
                                <div class="section-header mb-4">
                                    <h3 class="section-title">
                                        <i class="fas fa-cubes me-2"></i>
                                        Modules fonctionnels
                                    </h3>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Modules du projet</label>
                                    <div id="modules-container">
                                        @if($project->modules->count() > 0)
                                            @foreach($project->modules as $module)
                                                <div class="module-input-group mb-2">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" name="modules[]" 
                                                               value="{{ $module->name }}"
                                                               placeholder="Nom du module">
                                                        <button type="button" class="btn btn-outline-danger remove-module">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="module-input-group mb-2">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="modules[]" 
                                                           placeholder="Nom du module (ex: Authentification, Gestion des utilisateurs...)">
                                                    <button type="button" class="btn btn-outline-danger remove-module" disabled>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" id="add-module" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i> Ajouter un module
                                    </button>
                                </div>

                                {{-- Boutons d'action --}}
                                <div class="d-flex justify-content-between pt-4 border-top">
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="fas fa-trash me-2"></i> Supprimer
                                    </button>
                                    <div class="d-flex gap-3">
                                        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Enregistrer
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Statistiques du projet --}}
                <div class="col-lg-4">
                    <div class="card info-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-bar me-2 text-primary"></i>
                                Statistiques du projet
                            </h5>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-icon bg-primary">
                                        <i class="fas fa-scroll"></i>
                                    </div>
                                    <div class="stat-info">
                                        <span class="stat-label">Scénarios de test</span>
                                        <span class="stat-value">{{ $project->testScenarios->count() }}</span>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-icon bg-success">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-info">
                                        <span class="stat-label">Testeurs assignés</span>
                                        <span class="stat-value">{{ $project->testers->count() }}</span>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-icon bg-info">
                                        <i class="fas fa-cubes"></i>
                                    </div>
                                    <div class="stat-info">
                                        <span class="stat-label">Modules</span>
                                        <span class="stat-value">{{ $project->modules->count() }}</span>
                                    </div>
                                </div>
                                
                                <div class="stat-item">
                                    <div class="stat-icon bg-warning">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="stat-info">
                                        <span class="stat-label">Date de création</span>
                                        <span class="stat-value">{{ $project->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de suppression --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer définitivement le projet <strong>{{ $project->name }}</strong> ?</p>
                    <p class="text-danger">Cette action supprimera également tous les scénarios de test associés.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i> Annuler
                    </button>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Gestion des modules dynamiques
                const modulesContainer = document.getElementById('modules-container');
                
                // Ajouter un module
                document.getElementById('add-module').addEventListener('click', function() {
                    const newModule = document.createElement('div');
                    newModule.className = 'module-input-group mb-2';
                    newModule.innerHTML = `
                        <div class="input-group">
                            <input type="text" class="form-control" name="modules[]" 
                                   placeholder="Nom du module">
                            <button type="button" class="btn btn-outline-danger remove-module">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                    modulesContainer.appendChild(newModule);
                    updateRemoveButtons();
                });
                
                // Supprimer un module
                modulesContainer.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-module') || 
                        e.target.closest('.remove-module')) {
                        const moduleGroup = e.target.closest('.module-input-group');
                        if (moduleGroup && document.querySelectorAll('.module-input-group').length > 1) {
                            moduleGroup.remove();
                            updateRemoveButtons();
                        }
                    }
                });
                
                // Mettre à jour l'état des boutons de suppression
                function updateRemoveButtons() {
                    const moduleGroups = document.querySelectorAll('.module-input-group');
                    const removeButtons = document.querySelectorAll('.remove-module');
                    
                    removeButtons.forEach(button => {
                        button.disabled = moduleGroups.length <= 1;
                    });
                }
                
                // Validation des dates
                document.getElementById('start_date').addEventListener('change', function() {
                    const startDate = this.value;
                    const endDateInput = document.getElementById('end_date');
                    if (startDate) {
                        endDateInput.min = startDate;
                    }
                });
                
                // Initialiser les boutons de suppression
                updateRemoveButtons();
            });
        </script>
    @endpush
</x-app-layout>