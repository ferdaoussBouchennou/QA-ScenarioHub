{{-- resources/views/admin/scenarios/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Créer un Scénario de Test') }}
            </h2>
            <a href="{{ route('admin.scenarios.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>
                            Nouveau Scénario de Test
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.scenarios.store') }}">
                            @csrf

                            <!-- Projet -->
                            <div class="mb-4">
                                <label for="project_id" class="form-label required">
                                    <i class="fas fa-project-diagram me-1"></i>
                                    Projet
                                </label>
                                <select class="form-select @error('project_id') is-invalid @enderror" 
                                        id="project_id" 
                                        name="project_id" 
                                        required>
                                    <option value="">Sélectionner un projet</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" 
                                                {{ (old('project_id', $selectedProjectId) == $project->id) ? 'selected' : '' }}>
                                            {{ $project->name }}
                                            <small class="text-muted">({{ $project->creator->name }})</small>
                                        </option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Sélectionnez le projet auquel ce scénario appartient.
                                </div>
                            </div>

                            <!-- Titre du scénario -->
                            <div class="mb-4">
                                <label for="title" class="form-label required">
                                    <i class="fas fa-heading me-1"></i>
                                    Titre du scénario
                                </label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}" 
                                       required 
                                       maxlength="255"
                                       placeholder="Ex: Création d'un compte utilisateur avec validation email">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-lightbulb me-1"></i>
                                    Donnez un titre clair et descriptif à votre scénario de test.
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left me-1"></i>
                                    Description détaillée
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="6"
                                          placeholder="Décrivez en détail ce que ce scénario doit tester, les conditions préalables, le contexte, les objectifs...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Décrivez le contexte, les objectifs et les conditions de ce scénario de test.
                                </div>
                            </div>

                            <!-- Zone d'aide -->
                            <div class="alert alert-info">
                                <h6 class="alert-heading">
                                    <i class="fas fa-question-circle me-2"></i>
                                    Conseils pour créer un bon scénario
                                </h6>
                                <ul class="mb-0">
                                    <li><strong>Titre :</strong> Utilisez un titre concis qui résume l'objectif principal</li>
                                    <li><strong>Description :</strong> Incluez le contexte, les prérequis et les critères d'acceptation</li>
                                    <li><strong>Spécificité :</strong> Focalisez-vous sur un aspect particulier de la fonctionnalité</li>
                                    <li><strong>Testabilité :</strong> Assurez-vous que le scénario peut être testé de manière reproductible</li>
                                </ul>
                            </div>

                            <!-- Informations de statut -->
                            <div class="alert alert-success">
                                <h6 class="alert-heading">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Statut de validation
                                </h6>
                                <p class="mb-0">
                                    <strong>En tant qu'administrateur,</strong> ce scénario sera automatiquement 
                                    <span class="badge bg-success">validé</span> lors de la création.
                                </p>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-save me-2"></i>
                                        Créer le scénario
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary btn-lg w-100">
                                        <i class="fas fa-times me-2"></i>
                                        Annuler
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Prochaines étapes -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-forward me-2"></i>
                            Prochaines étapes
                        </h6>
                        <p class="card-text">
                            Après avoir créé ce scénario, vous pourrez :
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Créer des cas de test détaillés pour ce scénario
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Définir les étapes de test précises
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Assigner des testeurs pour l'exécution
                            </li>
                            <li>
                                <i class="fas fa-check text-success me-2"></i>
                                Suivre les résultats d'exécution
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .required::after {
            content: " *";
            color: #dc3545;
        }
        
        .form-text {
            font-size: 0.875em;
            color: #6c757d;
        }
        
        .card {
            border: none;
            border-radius: 10px;
        }
        
        .alert {
            border-radius: 8px;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        // Auto-resize du textarea
        document.getElementById('description').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Validation côté client
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                const form = document.querySelector('form');
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            }, false);
        })();
    </script>
    @endpush
</x-app-layout>