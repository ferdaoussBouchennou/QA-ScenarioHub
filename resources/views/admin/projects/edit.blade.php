<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_create.css') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-edit me-3"></i>
                    Modifier le projet : {{ $project->name }}
                </h1>
                <div class="header-actions">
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
                            <form action="{{ route('projects.update', $project) }}" method="POST" id="projectForm" novalidate>
                                @csrf
                                @method('PUT')

                                {{-- Informations générales --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Informations générales
                                        </h3>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-8">
                                            <div class="form-floating">
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    id="name" name="name" value="{{ old('name', $project->name) }}"
                                                    placeholder="Nom du projet" required maxlength="255">
                                                <label for="name" class="required">Nom du projet</label>
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">
                                                    <span id="name-counter">{{ strlen(old('name', $project->name)) }}</span>/255 caractères
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating">
                                                <input type="text"
                                                    class="form-control @error('version') is-invalid @enderror"
                                                    id="version" name="version" value="{{ old('version', $project->version ?? '1.0.0') }}"
                                                    placeholder="Version" pattern="^\d+\.\d+\.\d+$">
                                                <label for="version">Version</label>
                                                @error('version')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Format: X.Y.Z</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                style="min-height: 120px" placeholder="Description détaillée du projet..." maxlength="1000">{{ old('description', $project->description) }}</textarea>
                                            <label for="description">Description</label>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                <span id="description-counter">{{ strlen(old('description', $project->description)) }}</span>/1000 caractères
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="form-floating">
                                                <select class="form-select @error('status') is-invalid @enderror"
                                                    id="status" name="status" required>
                                                    <option value="">Choisir...</option>
                                                    <option value="active"
                                                        {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>
                                                        🟢 Actif
                                                    </option>
                                                    <option value="inactive"
                                                        {{ old('status', $project->status) == 'inactive' ? 'selected' : '' }}>
                                                        🟡 Inactif
                                                    </option>
                                                    <option value="archived"
                                                        {{ old('status', $project->status) == 'archived' ? 'selected' : '' }}>
                                                        🔴 Archivé
                                                    </option>
                                                </select>
                                                <label for="status" class="required">Statut</label>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating">
                                                <input type="date"
                                                    class="form-control @error('start_date') is-invalid @enderror"
                                                    id="start_date" name="start_date"
                                                    value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : date('Y-m-d')) }}"
                                                    min="{{ date('Y-m-d') }}">
                                                <label for="start_date">Date de début</label>
                                                @error('start_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-floating">
                                                <input type="date"
                                                    class="form-control @error('end_date') is-invalid @enderror"
                                                    id="end_date" name="end_date" 
                                                    value="{{ old('end_date', $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '') }}"
                                                    min="{{ date('Y-m-d') }}">
                                                <label for="end_date">Date de fin</label>
                                                @error('end_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Responsable du projet --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-user-tie me-2"></i>
                                            Responsable du projet
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <select class="form-select @error('created_by') is-invalid @enderror"
                                                id="created_by" name="created_by" required>
                                                <option value="">Sélectionner un manager</option>
                                                @foreach ($managers as $manager)
                                                    <option value="{{ $manager->id }}"
                                                        {{ old('created_by', $project->created_by) == $manager->id ? 'selected' : '' }}
                                                        data-email="{{ $manager->email }}">
                                                        {{ $manager->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="created_by" class="required">Manager responsable</label>
                                            @error('created_by')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text" id="manager-info">
                                                @if($project->manager)
                                                    <i class="fas fa-envelope me-1"></i>{{ $project->manager->email }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Testeurs assignés --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-users me-2"></i>
                                            Testeurs assignés
                                            <span class="badge bg-secondary ms-2" id="selected-testers-count">{{ count(old('testers', $project->testers->pluck('id')->toArray())) }}</span>
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <label class="form-label mb-0">Sélectionner les testeurs</label>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-outline-primary"
                                                    id="select-all-testers">
                                                    <i class="fas fa-check-double me-1"></i>Tout sélectionner
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary"
                                                    id="deselect-all-testers">
                                                    <i class="fas fa-times me-1"></i>Tout désélectionner
                                                </button>
                                            </div>
                                        </div>

                                        <div class="testers-search mb-3">
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-search"></i>
                                                </span>
                                                <input type="text" class="form-control" id="testers-search"
                                                    placeholder="Rechercher un testeur par nom ou email...">
                                            </div>
                                        </div>

                                        <div class="testers-grid" id="testers-grid">
                                            @php
                                                $assignedTesterIds = old('testers', $project->testers->pluck('id')->toArray());
                                            @endphp
                                            @foreach ($testeurs as $testeur)
                                                <div class="tester-item-wrapper"
                                                    data-name="{{ strtolower($testeur->name) }}"
                                                    data-email="{{ strtolower($testeur->email) }}">
                                                    <div class="form-check tester-item">
                                                        <input class="form-check-input tester-checkbox"
                                                            type="checkbox" name="testers[]"
                                                            value="{{ $testeur->id }}"
                                                            id="tester_{{ $testeur->id }}"
                                                            {{ in_array($testeur->id, $assignedTesterIds) ? 'checked' : '' }}>
                                                        <label class="form-check-label w-100"
                                                            for="tester_{{ $testeur->id }}">
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-circle me-3">
                                                                    {{ strtoupper(substr($testeur->name, 0, 1)) }}
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <div class="fw-semibold">{{ $testeur->name }}
                                                                    </div>
                                                                    <small
                                                                        class="text-muted">{{ $testeur->email }}</small>
                                                                    @if ($testeur->department)
                                                                        <small
                                                                            class="d-block text-info">{{ $testeur->department }}</small>
                                                                    @endif
                                                                </div>
                                                                <div class="tester-status">
                                                                    <i class="fas fa-check-circle text-success"
                                                                        style="{{ in_array($testeur->id, $assignedTesterIds) ? 'display: inline;' : 'display: none;' }}"></i>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div id="no-testers-found" class="text-center py-4" style="display: none;">
                                            <i class="fas fa-search fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">Aucun testeur trouvé</p>
                                        </div>

                                        @error('testers')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Modules fonctionnels --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-cubes me-2"></i>
                                            Modules fonctionnels
                                            <span class="badge bg-secondary ms-2" id="modules-count">{{ count(old('modules', $project->modules->pluck('name')->toArray())) ?: 1 }}</span>
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Modules du projet</label>
                                        <div id="modules-container">
                                            @php
                                                $modules = old('modules', $project->modules->pluck('name')->toArray());
                                            @endphp
                                            
                                            @if(count($modules) > 0)
                                                @foreach($modules as $module)
                                                    <div class="module-input-group mb-3">
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-cube"></i>
                                                            </span>
                                                            <input type="text" class="form-control module-input"
                                                                name="modules[]"
                                                                placeholder="Nom du module (ex: Authentification, Gestion des utilisateurs...)"
                                                                value="{{ $module }}"
                                                                maxlength="100">
                                                            <button type="button"
                                                                class="btn btn-outline-danger remove-module">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                        <div class="form-text">
                                                            <span class="module-counter">{{ strlen($module) }}</span>/100 caractères
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="module-input-group mb-3">
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-cube"></i>
                                                        </span>
                                                        <input type="text" class="form-control module-input"
                                                            name="modules[]"
                                                            placeholder="Nom du module (ex: Authentification, Gestion des utilisateurs...)"
                                                            maxlength="100">
                                                        <button type="button"
                                                            class="btn btn-outline-danger remove-module" disabled>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    <div class="form-text">
                                                        <span class="module-counter">0</span>/100 caractères
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" id="add-module"
                                            class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i> Ajouter un module
                                        </button>
                                    </div>
                                </div>

                                {{-- Boutons d'action --}}
                                <div class="form-actions d-flex justify-content-between pt-4 border-top">
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="fas fa-trash me-2"></i> Supprimer
                                    </button>
                                    <div class="d-flex gap-3">
                                        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="submit-btn">
                                            <span class="spinner-border spinner-border-sm me-2"
                                                style="display: none;"></span>
                                            <i class="fas fa-save me-2"></i>Enregistrer
                                        </button>
                                    </div>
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
                                    <h6><i class="fas fa-project-diagram me-2"></i>Nom du projet</h6>
                                    <p class="small text-muted">
                                        Choisissez un nom descriptif et unique. Il sera visible par tous les membres de
                                        l'équipe.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-user-tie me-2"></i>Manager responsable</h6>
                                    <p class="small text-muted">
                                        Le manager aura tous les droits sur le projet : modification, suppression,
                                        gestion des testeurs.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-users me-2"></i>Sélection des testeurs</h6>
                                    <p class="small text-muted">
                                        Utilisez la barre de recherche pour trouver rapidement les testeurs.
                                        Vous pouvez modifier cette liste après création.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-cubes me-2"></i>Organisation en modules</h6>
                                    <p class="small text-muted">
                                        Les modules permettent d'organiser vos tests par fonctionnalités.
                                        Exemple : "Connexion", "Profil utilisateur", "Paiements".
                                    </p>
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

    {{-- JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments du DOM
            const elements = {
                form: document.getElementById('projectForm'),
                nameInput: document.getElementById('name'),
                nameCounter: document.getElementById('name-counter'),
                descriptionInput: document.getElementById('description'),
                descriptionCounter: document.getElementById('description-counter'),
                statusSelect: document.getElementById('status'),
                startDateInput: document.getElementById('start_date'),
                endDateInput: document.getElementById('end_date'),
                managerSelect: document.getElementById('created_by'),
                managerInfo: document.getElementById('manager-info'),
                testersGrid: document.getElementById('testers-grid'),
                testersSearch: document.getElementById('testers-search'),
                selectedTestersCount: document.getElementById('selected-testers-count'),
                selectAllBtn: document.getElementById('select-all-testers'),
                deselectAllBtn: document.getElementById('deselect-all-testers'),
                noTestersFound: document.getElementById('no-testers-found'),
                modulesContainer: document.getElementById('modules-container'),
                addModuleBtn: document.getElementById('add-module'),
                modulesCount: document.getElementById('modules-count'),
                submitBtn: document.getElementById('submit-btn')
            };

            // Variables d'état
            let moduleCount = {{ count(old('modules', $project->modules->pluck('name')->toArray())) ?: 1 }};

            // Initialisation
            init();

            function init() {
                setupCharacterCounters();
                setupDateValidation();
                setupManagerInfo();
                setupTestersSearch();
                setupTestersSelection();
                setupModulesManagement();
                setupFormValidation();
                updateRemoveButtons();
            }

            // Compteurs de caractères
            function setupCharacterCounters() {
                if (elements.nameInput && elements.nameCounter) {
                    elements.nameInput.addEventListener('input', function() {
                        elements.nameCounter.textContent = this.value.length;
                    });
                }

                if (elements.descriptionInput && elements.descriptionCounter) {
                    elements.descriptionInput.addEventListener('input', function() {
                        elements.descriptionCounter.textContent = this.value.length;
                    });
                }

                // Initialiser les compteurs pour les modules existants
                document.querySelectorAll('.module-input').forEach(input => {
                    const counter = input.closest('.module-input-group').querySelector('.module-counter');
                    if (counter) {
                        counter.textContent = input.value.length;
                        input.addEventListener('input', function() {
                            counter.textContent = this.value.length;
                        });
                    }
                });
            }

            // Validation des dates
            function setupDateValidation() {
                if (elements.startDateInput && elements.endDateInput) {
                    elements.startDateInput.addEventListener('change', function() {
                        const startDate = this.value;
                        if (startDate) {
                            elements.endDateInput.min = startDate;

                            if (elements.endDateInput.value && elements.endDateInput.value < startDate) {
                                elements.endDateInput.value = '';
                                showToast(
                                    'La date de fin a été réinitialisée car elle était antérieure à la date de début.',
                                    'warning');
                            }
                        }
                    });
                }
            }

            // Informations du manager
            function setupManagerInfo() {
                if (elements.managerSelect && elements.managerInfo) {
                    elements.managerSelect.addEventListener('change', function() {
                        const selectedOption = this.options[this.selectedIndex];
                        if (selectedOption.value) {
                            const email = selectedOption.dataset.email;
                            elements.managerInfo.innerHTML = `<i class="fas fa-envelope me-1"></i>${email}`;
                        } else {
                            elements.managerInfo.innerHTML = '';
                        }
                    });
                }
            }

            // Recherche de testeurs
            function setupTestersSearch() {
                if (elements.testersSearch) {
                    elements.testersSearch.addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase();
                        const testerItems = document.querySelectorAll('.tester-item-wrapper');
                        let visibleCount = 0;

                        testerItems.forEach(item => {
                            const name = item.dataset.name;
                            const email = item.dataset.email;
                            const isVisible = name.includes(searchTerm) || email.includes(
                                searchTerm);

                            item.style.display = isVisible ? 'block' : 'none';
                            if (isVisible) visibleCount++;
                        });

                        elements.noTestersFound.style.display = visibleCount === 0 ? 'block' : 'none';
                    });
                }
            }

            // Sélection des testeurs
            function setupTestersSelection() {
                // Sélectionner tous
                if (elements.selectAllBtn) {
                    elements.selectAllBtn.addEventListener('click', function() {
                        const visibleCheckboxes = document.querySelectorAll(
                            '.tester-item-wrapper:not([style*="display: none"]) .tester-checkbox');
                        visibleCheckboxes.forEach(checkbox => {
                            checkbox.checked = true;
                            updateTesterStatus(checkbox);
                        });
                        updateTestersCount();
                    });
                }

                // Désélectionner tous
                if (elements.deselectAllBtn) {
                    elements.deselectAllBtn.addEventListener('click', function() {
                        const checkboxes = document.querySelectorAll('.tester-checkbox');
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = false;
                            updateTesterStatus(checkbox);
                        });
                        updateTestersCount();
                    });
                }

                // Événements sur les checkboxes
                document.addEventListener('change', function(e) {
                    if (e.target.classList.contains('tester-checkbox')) {
                        updateTesterStatus(e.target);
                        updateTestersCount();
                    }
                });
            }

            function updateTesterStatus(checkbox) {
                const statusIcon = checkbox.closest('.tester-item').querySelector('.tester-status i');
                if (statusIcon) {
                    statusIcon.style.display = checkbox.checked ? 'inline' : 'none';
                }
            }

            function updateTestersCount() {
                const selectedCount = document.querySelectorAll('.tester-checkbox:checked').length;
                if (elements.selectedTestersCount) {
                    elements.selectedTestersCount.textContent = selectedCount;
                }
            }

            // Gestion des modules
            function setupModulesManagement() {
                if (elements.addModuleBtn) {
                    elements.addModuleBtn.addEventListener('click', function() {
                        if (moduleCount < 20) { // Limite de 20 modules
                            addNewModule();
                        } else {
                            showToast('Vous ne pouvez pas ajouter plus de 20 modules.', 'warning');
                        }
                    });
                }

                // Supprimer un module
                document.addEventListener('click', function(e) {
                    if (e.target.closest('.remove-module')) {
                        e.target.closest('.module-input-group').remove();
                        moduleCount--;
                        updateModulesCount();
                        updateRemoveButtons();
                    }
                });

                // Compteurs de caractères pour les modules
                document.addEventListener('input', function(e) {
                    if (e.target.classList.contains('module-input')) {
                        const counter = e.target.closest('.module-input-group').querySelector(
                            '.module-counter');
                        if (counter) {
                            counter.textContent = e.target.value.length;
                        }
                    }
                });

                updateModulesCount();
            }

            function addNewModule() {
                moduleCount++;
                const newModule = document.createElement('div');
                newModule.className = 'module-input-group mb-3';
                newModule.innerHTML = `
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-cube"></i>
                        </span>
                        <input type="text" 
                               class="form-control module-input" 
                               name="modules[]" 
                               placeholder="Nom du module (ex: Authentification, Gestion des utilisateurs...)"
                               maxlength="100">
                        <button type="button" class="btn btn-outline-danger remove-module">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="form-text">
                        <span class="module-counter">0</span>/100 caractères
                    </div>
                `;
                elements.modulesContainer.appendChild(newModule);
                updateModulesCount();
                updateRemoveButtons();

                // Setup character counter for new module
                const newInput = newModule.querySelector('.module-input');
                const counter = newModule.querySelector('.module-counter');
                newInput.addEventListener('input', function() {
                    counter.textContent = this.value.length;
                });

                // Focus sur le nouveau champ
                newInput.focus();
            }

            function updateModulesCount() {
                if (elements.modulesCount) {
                    elements.modulesCount.textContent = moduleCount;
                }
            }

            function updateRemoveButtons() {
                const removeButtons = document.querySelectorAll('.remove-module');
                removeButtons.forEach(button => {
                    button.disabled = moduleCount <= 1; // Toujours garder au moins 1 module
                });
            }

            // Validation du formulaire
            function setupFormValidation() {
                if (elements.form) {
                    elements.form.addEventListener('submit', function(e) {
                        if (!validateForm()) {
                            e.preventDefault();
                        }
                    });
                }
            }

            function validateForm() {
                let isValid = true;
                const errors = [];

                // Validation du nom
                if (!elements.nameInput.value.trim()) {
                    errors.push('Le nom du projet est obligatoire.');
                    addFieldError(elements.nameInput);
                    isValid = false;
                } else {
                    removeFieldError(elements.nameInput);
                }

                // Validation du statut
                if (!elements.statusSelect.value) {
                    errors.push('Le statut est obligatoire.');
                    addFieldError(elements.statusSelect);
                    isValid = false;
                } else {
                    removeFieldError(elements.statusSelect);
                }

                // Validation du manager
                if (!elements.managerSelect.value) {
                    errors.push('Le manager responsable est obligatoire.');
                    addFieldError(elements.managerSelect);
                    isValid = false;
                } else {
                    removeFieldError(elements.managerSelect);
                }

                // Validation des dates
                if (elements.startDateInput.value && elements.endDateInput.value) {
                    if (new Date(elements.startDateInput.value) >= new Date(elements.endDateInput.value)) {
                        errors.push('La date de fin doit être postérieure à la date de début.');
                        addFieldError(elements.endDateInput);
                        isValid = false;
                    } else {
                        removeFieldError(elements.endDateInput);
                    }
                }

                // Validation de la version
                const versionInput = document.getElementById('version');
                if (versionInput.value) {
                    const versionPattern = /^\d+\.\d+\.\d+$/;
                    if (!versionPattern.test(versionInput.value)) {
                        errors.push('Le format de la version doit être X.Y.Z (ex: 1.0.0).');
                        addFieldError(versionInput);
                        isValid = false;
                    } else {
                        removeFieldError(versionInput);
                    }
                }

                // Afficher les erreurs
                if (!isValid) {
                    showToast(errors.join('<br>'), 'error');
                    // Scroll vers la première erreur
                    const firstError = document.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstError.focus();
                    }
                }

                return isValid;
            }

            function addFieldError(field) {
                field.classList.add('is-invalid');
            }

            function removeFieldError(field) {
                field.classList.remove('is-invalid');
            }

            // Système de notifications toast
            function showToast(message, type = 'info', duration = 5000) {
                // Créer le toast
                const toast = document.createElement('div');
                toast.className = `toast align-items-center text-white bg-${getBootstrapClass(type)} border-0`;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');

                toast.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${getIcon(type)} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                `;

                // Ajouter le toast au conteneur (ou le créer s'il n'existe pas)
                let toastContainer = document.getElementById('toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.id = 'toast-container';
                    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }

                toastContainer.appendChild(toast);

                // Initialiser et afficher le toast
                const bsToast = new bootstrap.Toast(toast, {
                    delay: duration
                });
                bsToast.show();

                // Supprimer le toast après fermeture
                toast.addEventListener('hidden.bs.toast', function() {
                    toast.remove();
                });
            }

            function getBootstrapClass(type) {
                const classes = {
                    'success': 'success',
                    'error': 'danger',
                    'warning': 'warning',
                    'info': 'info'
                };
                return classes[type] || 'info';
            }

            function getIcon(type) {
                const icons = {
                    'success': 'fa-check-circle',
                    'error': 'fa-exclamation-circle',
                    'warning': 'fa-exclamation-triangle',
                    'info': 'fa-info-circle'
                };
                return icons[type] || 'fa-info-circle';
            }
        });
    </script>
</x-app-layout>