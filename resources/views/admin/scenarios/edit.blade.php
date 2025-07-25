{{-- resources/views/admin/scenarios/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Modifier le Scénario') }}
            </h2>
            <div>
                <a href="{{ route('admin.scenarios.show', $testScenario) }}" class="btn btn-secondary me-2">
                    <i class="fas fa-eye me-2"></i>Voir
                </a>
                <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Modification du scénario : {{ $testScenario->title }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.scenarios.update', $testScenario) }}">
                            @csrf
                            @method('PUT')

                            <!-- Projet (Admin peut le modifier) -->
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
                                                {{ (old('project_id', $testScenario->project_id) == $project->id) ? 'selected' : '' }}>
                                            {{ $project->name }}
                                            <small class="text-muted">({{ $project->creator->name }})</small>
                                        </option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($testScenario->project_id != old('project_id', $testScenario->project_id))
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Attention : Changer le projet peut affecter les cas de test associés.
                                    </div>
                                @endif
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
                                       value="{{ old('title', $testScenario->title) }}" 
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
                                          placeholder="Décrivez en détail ce que ce scénario doit tester, les conditions préalables, le contexte, les objectifs...">{{ old('description', $testScenario->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Décrivez le contexte, les objectifs et les conditions de ce scénario de test.
                                </div>
                            </div>

                            <!-- Informations sur le statut actuel -->
                            <div class="alert alert-info">
                                <h6 class="alert-heading">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Statut de validation actuel
                                </h6>
                                <div class="d-flex align-items-center">
                                    @if($testScenario->validation_status === 'validated')
                                        <span class="badge bg-success me-2">
                                            <i class="fas fa-check me-1"></i>Validé
                                        </span>
                                        <span>
                                            par {{ $testScenario->validator->name }} 
                                            le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                        </span>
                                    @elseif($testScenario->validation_status === 'rejected')
                                        <span class="badge bg-danger me-2">
                                            <i class="fas fa-times me-1"></i>Rejeté
                                        </span>
                                        <span>
                                            par {{ $testScenario->validator->name }} 
                                            le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark me-2">
                                            <i class="fas fa-clock me-1"></i>En attente
                                        </span>
                                        <span>de validation</span>
                                    @endif
                                </div>
                                <p class="mb-0 mt-2">
                                    <strong>En tant qu'administrateur,</strong> ce scénario restera 
                                    <span class="badge bg-success">validé</span> après modification.
                                </p>
                            </div>

                            <!-- Affichage de la raison de rejet si applicable -->
                            @if($testScenario->validation_status === 'rejected' && $testScenario->rejection_reason)
                                <div class="alert alert-danger">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Raison du rejet précédent
                                    </h6>
                                    <p class="mb-0">{{ $testScenario->rejection_reason }}</p>
                                </div>
                            @endif

                            <!-- Informations sur les cas de test associés -->
                            @if($testScenario->testCases->count() > 0)
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Cas de test associés
                                    </h6>
                                    <p class="mb-0">
                                        Ce scénario a <strong>{{ $testScenario->testCases->count() }} cas de test</strong> associés.
                                        Les modifications apportées ici n'affecteront pas directement les cas de test existants.
                                    </p>
                                </div>
                            @endif

                            <!-- Boutons d'action -->
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-warning btn-lg w-100">
                                        <i class="fas fa-save me-2"></i>
                                        Enregistrer les modifications
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('admin.scenarios.show', $testScenario) }}" 
                                       class="btn btn-outline-secondary btn-lg w-100">
                                        <i class="fas fa-times me-2"></i>
                                        Annuler
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Informations sur les dernières modifications -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-history me-2"></i>
                            Historique des modifications
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong>Créé par :</strong> {{ $testScenario->creator->name }}
                                </p>
                                <small class="text-muted">
                                    le {{ $testScenario->created_at->format('d/m/Y à H:i') }}
                                </small>
                            </div>
                            @if($testScenario->updated_at != $testScenario->created_at)
                                <div class="col-md-6">
                                    <p class="mb-1">
                                        <strong>Dernière modification :</strong>
                                    </p>
                                    <small class="text-muted">
                                        le {{ $testScenario->updated_at->format('d/m/Y à H:i') }}
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-bolt me-2"></i>
                            Actions rapides
                        </h6>
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="{{ route('test-cases.create', ['scenario_id' => $testScenario->id]) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Ajouter un cas de test
                            </a>
                            @if($testScenario->validation_status === 'pending')
                                <button type="button" 
                                        class="btn btn-success" 
                                        onclick="validateScenario({{ $testScenario->id }})">
                                    <i class="fas fa-check me-2"></i>
                                    Valider maintenant
                                </button>
                            @endif
                            <a href="{{ route('admin.scenarios.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list me-2"></i>
                                Retour à la liste
                            </a>
                        </div>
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

        // Fonction de validation rapide
        function validateScenario(scenarioId) {
            if (confirm('Êtes-vous sûr de vouloir valider ce scénario ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/scenarios/${scenarioId}/validate`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Avertissement lors du changement de projet
        document.getElementById('project_id').addEventListener('change', function() {
            const originalProjectId = '{{ $testScenario->project_id }}';
            if (this.value != originalProjectId && '{{ $testScenario->testCases->count() }}' > 0) {
                const warning = document.createElement('div');
                warning.className = 'alert alert-warning mt-2';
                warning.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>' +
                    'Attention : Changer le projet peut créer des incohérences avec les ' +
                    '{{ $testScenario->testCases->count() }} cas de test existants.';
                
                // Supprimer l'ancien avertissement s'il existe
                const existingWarning = this.parentNode.querySelector('.alert-warning');
                if (existingWarning) {
                    existingWarning.remove();
                }
                
                this.parentNode.appendChild(warning);
            }
        });
    </script>
    @endpush
</x-app-layout>