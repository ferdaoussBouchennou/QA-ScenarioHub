<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_create.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-plus-circle me-3"></i>
                    Créer un nouveau scénario
                </h1>
                <div class="header-actions">
                    <a href="{{ route('admin.scenarios.index') }}" class="btn btn-modern btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            {{-- Messages de validation globaux --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Erreurs de validation</strong>
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Formulaire principal --}}
            <div class="row">
                <div class="col-lg-8">
                    <div class="card main-card shadow-lg">
                        <div class="card-body">
                            <form action="{{ route('admin.scenarios.store') }}" method="POST" id="scenarioForm" novalidate>
                                @csrf

                                {{-- Informations générales --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Informations générales
                                        </h3>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select @error('project_id') is-invalid @enderror"
                                                    id="project_id" name="project_id" required
                                                    onchange="loadModules(this.value)">
                                                    <option value="">Sélectionner un projet</option>
                                                    @foreach($projects as $project)
                                                        <option value="{{ $project->id }}"
                                                            {{ old('project_id', $selectedProjectId) == $project->id ? 'selected' : '' }}
                                                            data-modules="{{ $project->modules->toJson() }}">
                                                            {{ $project->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="project_id" class="required">Projet</label>
                                                @error('project_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select @error('module_id') is-invalid @enderror"
                                                    id="module_id" name="module_id">
                                                    <option value="">Sélectionner un module</option>
                                                    @if(isset($modules) && $modules->count() > 0)
                                                        @foreach($modules as $module)
                                                            <option value="{{ $module->id }}"
                                                                {{ old('module_id') == $module->id ? 'selected' : '' }}>
                                                                {{ $module->name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <label for="module_id">Module fonctionnel</label>
                                                @error('module_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text" id="module-help">
                                                    @if(!$selectedProjectId)
                                                        <i class="fas fa-info-circle me-1"></i>Sélectionnez d'abord un projet pour voir les modules
                                                    @elseif($modules->isEmpty())
                                                        <i class="fas fa-exclamation-triangle me-1 text-warning"></i>Ce projet n'a pas encore de modules définis
                                                    @else
                                                        <i class="fas fa-check-circle me-1 text-success"></i>{{ $modules->count() }} module(s) disponible(s)
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('title') is-invalid @enderror"
                                                id="title" name="title" value="{{ old('title') }}"
                                                placeholder="Titre du scénario" required maxlength="255">
                                            <label for="title" class="required">Titre du scénario</label>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Exemple: "Connexion utilisateur avec email valide"
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                id="description" name="description"
                                                style="min-height: 120px" 
                                                placeholder="Description détaillée du scénario..." 
                                                maxlength="1000">{{ old('description') }}</textarea>
                                            <label for="description">Description</label>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Décrivez l'objectif et le contexte du scénario de test
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Information administrateur --}}
                                @if(Auth::user()->isAdmin())
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Information :</strong> En tant qu'administrateur, ce scénario sera automatiquement marqué comme <strong>validé</strong> après création.
                                </div>
                                @endif

                                {{-- Boutons d'action --}}
                                <div class="form-actions d-flex justify-content-end gap-3 pt-4 border-top">
                                    <a href="{{ route('admin.scenarios.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <i class="fas fa-save me-2"></i>Créer le scénario
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Aide et conseils --}}
                <div class="col-lg-4">
                    <div class="card info-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-lightbulb me-2 text-warning"></i>
                                Conseils & Aide
                            </h5>
                            <div class="help-content">
                                <div class="help-item">
                                    <h6><i class="fas fa-project-diagram me-2"></i>Projet</h6>
                                    <p class="small text-muted">
                                        Sélectionnez le projet auquel ce scénario de test appartient.
                                        La liste des modules se mettra à jour automatiquement.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-cube me-2"></i>Module</h6>
                                    <p class="small text-muted">
                                        Choisissez le module fonctionnel spécifique concerné par ce scénario.
                                        Le module est optionnel mais recommandé pour une meilleure organisation.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-heading me-2"></i>Titre du scénario</h6>
                                    <p class="small text-muted">
                                        Utilisez un titre clair et descriptif. Exemple: "Connexion utilisateur avec email valide".
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-clipboard-list me-2"></i>Description</h6>
                                    <p class="small text-muted">
                                        Décrivez en détail l'objectif du scénario et le contexte d'utilisation.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                   
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts JavaScript --}}
    <script>
        // Fonction pour charger les modules d'un projet
        function loadModules(projectId) {
    const moduleSelect = document.getElementById('module_id');
    const moduleHelp = document.getElementById('module-help');
    
    // Réinitialiser
    moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
    moduleSelect.disabled = true;
    
    if (!projectId) {
        moduleHelp.innerHTML = '<i class="fas fa-info-circle me-1"></i>Sélectionnez d\'abord un projet pour voir les modules';
        return;
    }
    
    // Trouver le projet sélectionné
    const projectOption = document.querySelector(`#project_id option[value="${projectId}"]`);
    if (!projectOption) return;
    
    try {
        const modules = JSON.parse(projectOption.dataset.modules || '[]');
        
        if (modules.length > 0) {
            modules.forEach(module => {
                const option = new Option(module.name, module.id);
                moduleSelect.add(option);
            });
            moduleHelp.innerHTML = `<i class="fas fa-check-circle me-1 text-success"></i>${modules.length} module(s) disponible(s)`;
        } else {
            moduleHelp.innerHTML = '<i class="fas fa-exclamation-triangle me-1 text-warning"></i>Ce projet n\'a pas encore de modules définis';
        }
        
        moduleSelect.disabled = false;
    } catch (e) {
        console.error("Erreur lors du chargement des modules", e);
        moduleHelp.innerHTML = '<i class="fas fa-exclamation-circle me-1 text-danger"></i>Erreur lors du chargement des modules';
    }
}
        
        // Charger les modules au chargement de la page si un projet est déjà sélectionné
        document.addEventListener('DOMContentLoaded', function() {
            const projectSelect = document.getElementById('project_id');
            if (projectSelect.value) {
                loadModules(projectSelect.value);
            }
        });
    </script>

    {{-- Styles personnalisés --}}
    <style>
        .form-section {
            margin-bottom: 3rem;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select ~ label {
            color: var(--primary-color);
            transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        }

        .help-item {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .help-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .help-item h6 {
            color: var(--primary-color);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .form-actions {
            background: linear-gradient(to right, transparent, var(--gray-50));
            margin: 0 -2rem -2rem -2rem;
            padding: 1.5rem 2rem;
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
        }

        @media (max-width: 768px) {
            .form-actions {
                flex-direction: column;
                gap: 1rem !important;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</x-app-layout>