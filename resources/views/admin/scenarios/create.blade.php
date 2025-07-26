<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 font-weight-bold mb-0">
                    {{ __('Créer un Nouveau Scénario') }}
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.scenarios.index') }}">Scénarios</a>
                        </li>
                        <li class="breadcrumb-item active">Nouveau</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-plus me-2"></i>Informations du Scénario
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.scenarios.store') }}">
                                @csrf

                                <!-- Titre -->
                                <div class="mb-4">
                                    <label for="title" class="form-label">
                                        <strong>Titre du scénario <span class="text-danger">*</span></strong>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title') }}" 
                                           required 
                                           maxlength="255"
                                           placeholder="Ex: Authentification utilisateur">
                                    @error('title')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        Donnez un titre clair et descriptif à votre scénario de test.
                                    </div>
                                </div>

                                <!-- Projet -->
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
                                                    {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}>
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
                                    <div class="form-text">
                                        Sélectionnez le projet auquel ce scénario appartient.
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="mb-4">
                                    <label for="description" class="form-label">
                                        <strong>Description</strong>
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="6"
                                              placeholder="Décrivez en détail ce que ce scénario de test doit vérifier...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        Expliquez l'objectif du scénario, les fonctionnalités à tester, les conditions particulières, etc.
                                    </div>
                                </div>

                                <!-- Zone d'information pour admin -->
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Information :</strong> En tant qu'administrateur, ce scénario sera automatiquement marqué comme <strong>validé</strong> après création.
                                </div>

                                <!-- Boutons d'action -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Créer le scénario
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-grid">
                                            <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-times me-1"></i> Annuler
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec conseils -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-lightbulb me-2"></i>Conseils pour un bon scénario
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary">
                                    <i class="fas fa-check-circle me-1"></i>Titre
                                </h6>
                                <small class="text-muted">
                                    Utilisez un titre concis qui décrit clairement la fonctionnalité testée.
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary">
                                    <i class="fas fa-check-circle me-1"></i>Description
                                </h6>
                                <small class="text-muted">
                                    Incluez le contexte, l'objectif, et les critères d'acceptation. Pensez aux cas nominaux et aux cas d'erreur.
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary">
                                    <i class="fas fa-check-circle me-1"></i>Projet
                                </h6>
                                <small class="text-muted">
                                    Assurez-vous de sélectionner le bon projet pour organiser vos scénarios correctement.
                                </small>
                            </div>

                            <hr>

                            <div class="alert alert-light">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    Après création, vous pourrez ajouter des cas de test spécifiques à ce scénario.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques du projet sélectionné -->
                    <div class="card mt-4" id="projectStats" style="display: none;">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Statistiques du projet
                            </h6>
                        </div>
                        <div class="card-body" id="projectStatsContent">
                            <!-- Contenu dynamique -->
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
            const projectStats = document.getElementById('projectStats');
            const projectStatsContent = document.getElementById('projectStatsContent');

            // Données des projets (normalement viendraient du backend)
            const projectData = {
                @foreach($projects as $project)
                {{ $project->id }}: {
                    name: "{{ $project->name }}",
                    creator: "{{ $project->creator->name }}",
                    scenarios_count: {{ $project->test_scenarios_count ?? 0 }},
                    created_at: "{{ $project->created_at->format('d/m/Y') }}"
                },
                @endforeach
            };

            projectSelect.addEventListener('change', function() {
                const projectId = this.value;
                
                if (projectId && projectData[projectId]) {
                    const project = projectData[projectId];
                    projectStatsContent.innerHTML = `
                        <div class="mb-2">
                            <strong>Chef de projet :</strong><br>
                            <small class="text-muted">${project.creator}</small>
                        </div>
                        <div class="mb-2">
                            <strong>Scénarios existants :</strong><br>
                            <span class="badge bg-info">${project.scenarios_count} scénarios</span>
                        </div>
                        <div class="mb-0">
                            <strong>Créé le :</strong><br>
                            <small class="text-muted">${project.created_at}</small>
                        </div>
                    `;
                    projectStats.style.display = 'block';
                } else {
                    projectStats.style.display = 'none';
                }
            });

            // Afficher les stats si un projet est pré-sélectionné
            if (projectSelect.value) {
                projectSelect.dispatchEvent(new Event('change'));
            }

            // Validation en temps réel du titre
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
        });
    </script>
    @endpush
</x-app-layout>