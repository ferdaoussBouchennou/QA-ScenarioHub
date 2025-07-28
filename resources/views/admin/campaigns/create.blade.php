{{-- resources/views/admin/campaigns/create.blade.php --}}
<x-app-layout>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-plus-circle me-2"></i>Créer une Nouvelle Campagne
                </h1>
                <p class="text-muted mb-0">Créez une nouvelle campagne de test pour organiser vos cas de test</p>
            </div>
            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-info-circle me-2"></i>Informations de la Campagne
                        </h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.campaigns.store') }}">
                            @csrf

                            {{-- Nom de la campagne --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Nom de la campagne <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       placeholder="Ex: Tests de régression v2.1">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="4" 
                                          placeholder="Décrivez l'objectif et le périmètre de cette campagne...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Projet --}}
                            <div class="mb-3">
                                <label for="project_id" class="form-label">
                                    Projet <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('project_id') is-invalid @enderror" 
                                        id="project_id" 
                                        name="project_id" 
                                        required>
                                    <option value="">Sélectionnez un projet</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" 
                                                {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }} 
                                            <small>({{ $project->creator->name }})</small>
                                        </option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Statut --}}
                            <div class="mb-4">
                                <label for="status" class="form-label">
                                    Statut <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                                        Brouillon
                                    </option>
                                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>
                                        Terminée
                                    </option>
                                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>
                                        Archivée
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Boutons d'action --}}
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Créer la Campagne
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Sidebar avec informations --}}
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-info-circle me-2"></i>À propos des Campagnes
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-primary">
                                <i class="fas fa-lightbulb me-2"></i>Qu'est-ce qu'une campagne ?
                            </h6>
                            <p class="text-muted small">
                                Une campagne de test regroupe plusieurs cas de test à exécuter ensemble dans un contexte donné (version, sprint, etc.).
                            </p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-primary">
                                <i class="fas fa-cogs me-2"></i>Statuts disponibles
                            </h6>
                            <ul class="list-unstyled text-muted small">
                                <li><span class="badge bg-secondary me-2">Brouillon</span> En préparation</li>
                                <li><span class="badge bg-primary me-2">Active</span> En cours d'exécution</li>
                                <li><span class="badge bg-success me-2">Terminée</span> Tous les tests exécutés</li>
                                <li><span class="badge bg-dark me-2">Archivée</span> Campagne archivée</li>
                            </ul>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Conseil :</strong> Après création, vous pourrez ajouter des cas de test à votre campagne depuis la page de détails.
                        </div>
                    </div>
                </div>

                {{-- Statistiques rapides si un projet est sélectionné --}}
                <div class="card shadow mt-4" id="project-stats" style="display: none;">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-chart-bar me-2"></i>Statistiques du Projet
                        </h6>
                    </div>
                    <div class="card-body" id="project-stats-content">
                        {{-- Contenu chargé dynamiquement --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('project_id').addEventListener('change', function() {
            const projectId = this.value;
            const statsCard = document.getElementById('project-stats');
            const statsContent = document.getElementById('project-stats-content');
            
            if (projectId) {
                // Afficher le loading
                statsContent.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="text-muted mt-2">Chargement des statistiques...</p>
                    </div>
                `;
                statsCard.style.display = 'block';
                
                // Simuler le chargement des statistiques (remplacer par un appel AJAX réel)
                setTimeout(() => {
                    statsContent.innerHTML = `
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h5 class="text-primary mb-0">24</h5>
                                    <small class="text-muted">Scénarios</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h5 class="text-success mb-0">156</h5>
                                <small class="text-muted">Cas de test</small>
                            </div>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Ces cas de test pourront être ajoutés à votre campagne après création.
                        </small>
                    `;
                }, 1000);
            } else {
                statsCard.style.display = 'none';
            }
        });

        // Déclencher l'événement si un projet est déjà sélectionné
        if (document.getElementById('project_id').value) {
            document.getElementById('project_id').dispatchEvent(new Event('change'));
        }
    </script>
    @endpush
</x-app-layout>