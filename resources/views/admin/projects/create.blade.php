<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/project_form.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-plus-circle me-3"></i>
                    Créer un nouveau projet
                </h1>
                <div>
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
                            <form action="{{ route('projects.store') }}" method="POST" id="projectForm">
                                @csrf
                                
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
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="version" class="form-label">Version</label>
                                        <input type="text" class="form-control @error('version') is-invalid @enderror" 
                                               id="version" name="version" value="{{ old('version') }}" placeholder="1.0.0">
                                        @error('version')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" 
                                              placeholder="Description détaillée du projet...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label for="status" class="form-label required">Statut</label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="">Sélectionner un statut</option>
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archivé</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="start_date" class="form-label">Date de début</label>
                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                               id="start_date" name="start_date" value="{{ old('start_date') }}">
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="end_date" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                               id="end_date" name="end_date" value="{{ old('end_date') }}">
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
                                            <option value="{{ $manager->id }}" {{ old('created_by') == $manager->id ? 'selected' : '' }}>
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
                                        @foreach($testeurs as $testeur)
                                            <div class="form-check tester-item">
                                                <input class="form-check-input" type="checkbox" name="testers[]" 
                                                       value="{{ $testeur->id }}" id="tester_{{ $testeur->id }}"
                                                       {{ in_array($testeur->id, old('testers', [])) ? 'checked' : '' }}>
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
                                        <div class="module-input-group mb-2">
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="modules[]" 
                                                       placeholder="Nom du module (ex: Authentification, Gestion des utilisateurs...)">
                                                <button type="button" class="btn btn-outline-danger remove-module" disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" id="add-module" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i> Ajouter un module
                                    </button>
                                </div>

                                {{-- Boutons d'action --}}
                                <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Créer le projet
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
                                Conseils
                            </h5>
                            <div class="help-content">
                                <div class="help-item">
                                    <h6><i class="fas fa-project-diagram me-2"></i>Nom du projet</h6>
                                    <p class="small text-muted">Choisissez un nom descriptif et unique pour votre projet.</p>
                                </div>
                                
                                <div class="help-item">
                                    <h6><i class="fas fa-user-tie me-2"></i>Manager responsable</h6>
                                    <p class="small text-muted">Le manager sera responsable de la gestion quotidienne du projet et pourra le modifier.</p>
                                </div>
                                
                                <div class="help-item">
                                    <h6><i class="fas fa-users me-2"></i>Testeurs</h6>
                                    <p class="small text-muted">Sélectionnez les testeurs qui travailleront sur ce projet. Vous pourrez modifier cette liste plus tard.</p>
                                </div>
                                
                                <div class="help-item">
                                    <h6><i class="fas fa-cubes me-2"></i>Modules</h6>
                                    <p class="small text-muted">Définissez les différents modules ou fonctionnalités de votre projet pour mieux organiser vos tests.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .required::after {
            content: " *";
            color: #dc3545;
        }

        .section-header {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 1.5rem !important;
            padding-bottom: 0.5rem;
        }

        .section-title {
            color: #2c3e50;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
        }

        .testers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            background-color: #f8f9fa;
        }

        .tester-item {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.75rem;
            margin: 0;
            transition: all 0.2s ease;
        }

        .tester-item:hover {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transform: translateY(-1px);
        }

        .tester-item .form-check-input:checked ~ .form-check-label {
            background-color: #e3f2fd;
            border-color: #2196f3;
        }

        .module-input-group {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .info-card {
            position: sticky;
            top: 2rem;
        }

        .help-item {
            margin-bottom: 1.5rem;
        }

        .help-item:last-child {
            margin-bottom: 0;
        }

        .help-item h6 {
            color: #495057;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let moduleCount = 1;
            
            // Ajouter un nouveau module
            document.getElementById('add-module').addEventListener('click', function() {
                moduleCount++;
                const container = document.getElementById('modules-container');
                const newModule = document.createElement('div');
                newModule.className = 'module-input-group mb-2';
                newModule.innerHTML = `
                    <div class="input-group">
                        <input type="text" class="form-control" name="modules[]" 
                               placeholder="Nom du module (ex: Authentification, Gestion des utilisateurs...)">
                        <button type="button" class="btn btn-outline-danger remove-module">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                container.appendChild(newModule);
                updateRemoveButtons();
            });
            
            // Supprimer un module
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-module')) {
                    e.target.closest('.module-input-group').remove();
                    moduleCount--;
                    updateRemoveButtons();
                }
            });
            
            // Mettre à jour l'état des boutons de suppression
            function updateRemoveButtons() {
                const removeButtons = document.querySelectorAll('.remove-module');
                removeButtons.forEach(button => {
                    button.disabled = removeButtons.length <= 1;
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
            
            // Validation du formulaire
            document.getElementById('projectForm').addEventListener('submit', function(e) {
                const name = document.getElementById('name').value.trim();
                const status = document.getElementById('status').value;
                const manager = document.getElementById('created_by').value;
                
                if (!name || !status || !manager) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return false;
                }
            });
        });
    </script>
</x-app-layout>