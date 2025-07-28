<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_create.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-edit me-3"></i>
                    Modifier le scénario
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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-edit me-2"></i>Modifier le scénario
                            </h5>
                            <div>
                                @if ($testScenario->validation_status === 'validated')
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
                            <form method="POST" action="{{ route('admin.scenarios.update', $testScenario) }}"
                                id="scenarioForm" novalidate>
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
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select @error('project_id') is-invalid @enderror"
                                                    id="project_id" name="project_id" required
                                                    onchange="loadModules(this.value)">
                                                    <option value="">Sélectionner un projet</option>
                                                    @foreach ($projects as $project)
                                                        <option value="{{ $project->id }}"
                                                            {{ old('project_id', $testScenario->project_id) == $project->id ? 'selected' : '' }}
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
                                                    @if ($testScenario->project->modules->count() > 0)
                                                        @foreach ($testScenario->project->modules as $module)
                                                            <option value="{{ $module->id }}"
                                                                {{ old('module_id', $testScenario->module_id) == $module->id ? 'selected' : '' }}>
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
                                                    @if ($testScenario->project->modules->isEmpty())
                                                        <i class="fas fa-exclamation-triangle me-1 text-warning"></i>Ce
                                                        projet n'a pas encore de modules définis
                                                    @else
                                                        <i
                                                            class="fas fa-check-circle me-1 text-success"></i>{{ $testScenario->project->modules->count() }}
                                                        module(s) disponible(s)
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control @error('title') is-invalid @enderror" id="title"
                                                name="title" value="{{ old('title', $testScenario->title) }}"
                                                placeholder="Titre du scénario" required maxlength="255">
                                            <label for="title" class="required">Titre du scénario</label>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                style="min-height: 120px" placeholder="Description détaillée du scénario..." maxlength="1000">{{ old('description', $testScenario->description) }}</textarea>
                                            <label for="description">Description</label>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Information administrateur --}}
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Information :</strong>
                                    @if ($testScenario->validation_status !== 'validated')
                                        En tant qu'administrateur, vos modifications valideront automatiquement ce
                                        scénario.
                                    @else
                                        Ce scénario restera validé après vos modifications.
                                    @endif
                                </div>

                                {{-- Boutons d'action --}}
                                <div class="form-actions d-flex justify-content-end gap-3 pt-4 border-top">
                                    <a href="{{ route('admin.scenarios.show', $testScenario) }}"
                                        class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <i class="fas fa-save me-2"></i>Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Sidebar avec informations complémentaires --}}
                <div class="col-lg-4">
                    {{-- Historique --}}
                    <div class="card info-card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-history me-2 text-primary"></i>
                                Historique
                            </h5>
                            <div class="help-content">
                                <div class="help-item">
                                    <h6><i class="fas fa-user-plus me-2"></i>Créé par</h6>
                                    <p class="small">
                                        {{ $testScenario->creator->name }}<br>
                                        <small
                                            class="text-muted">{{ $testScenario->created_at->format('d/m/Y à H:i') }}</small>
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-edit me-2"></i>Dernière modification</h6>
                                    <p class="small">
                                        <small
                                            class="text-muted">{{ $testScenario->updated_at->format('d/m/Y à H:i') }}</small>
                                    </p>
                                </div>

                                @if ($testScenario->validator)
                                    <div class="help-item">
                                        <h6><i class="fas fa-check-circle me-2 text-success"></i>Validé par</h6>
                                        <p class="small">
                                            {{ $testScenario->validator->name }}<br>
                                            <small
                                                class="text-muted">{{ $testScenario->validated_at->format('d/m/Y à H:i') }}</small>
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>


                    {{-- Actions rapides --}}
                    <div class="card info-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-bolt me-2 text-warning"></i>
                                Actions rapides
                            </h5>
                            <div class="d-grid gap-2">
                                @if ($testScenario->validation_status === 'pending')
                                    <form method="POST"
                                        action="{{ route('admin.scenarios.validate', $testScenario) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100"
                                            onclick="return confirm('Valider ce scénario ?')">
                                            <i class="fas fa-check me-1"></i> Valider
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Nouveau cas de test
                                </a>

                                <form method="POST" action="{{ route('admin.scenarios.destroy', $testScenario) }}"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100"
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
            // Fonction pour charger les modules d'un projet
            function loadModules(projectId) {
                const moduleSelect = document.getElementById('module_id');
                const moduleHelp = document.getElementById('module-help');

                // Réinitialiser
                moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
                moduleSelect.disabled = true;

                if (!projectId) {
                    moduleHelp.innerHTML =
                        '<i class="fas fa-info-circle me-1"></i>Sélectionnez d\'abord un projet pour voir les modules';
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

                        // Restaurer la valeur précédente si elle existe
                        const oldModuleId = "{{ old('module_id', $testScenario->module_id) }}";
                        if (oldModuleId) {
                            moduleSelect.value = oldModuleId;
                        }

                        moduleHelp.innerHTML =
                            `<i class="fas fa-check-circle me-1 text-success"></i>${modules.length} module(s) disponible(s)`;
                    } else {
                        moduleHelp.innerHTML =
                            '<i class="fas fa-exclamation-triangle me-1 text-warning"></i>Ce projet n\'a pas encore de modules définis';
                    }

                    moduleSelect.disabled = false;
                } catch (e) {
                    console.error("Erreur lors du chargement des modules", e);
                    moduleHelp.innerHTML =
                        '<i class="fas fa-exclamation-circle me-1 text-danger"></i>Erreur lors du chargement des modules';
                }
            }

            // Charger les modules au chargement de la page
            document.addEventListener('DOMContentLoaded', function() {
                const projectSelect = document.getElementById('project_id');
                if (projectSelect.value) {
                    loadModules(projectSelect.value);
                }

                // Confirmation avant soumission si changement de projet
                const originalProjectId = "{{ $testScenario->project_id }}";
                document.getElementById('scenarioForm').addEventListener('submit', function(e) {
                    const newProjectId = document.getElementById('project_id').value;
                    if (newProjectId !== originalProjectId) {
                        if (!confirm(
                                'Vous êtes sur le point de changer le projet associé. Cela peut affecter les cas de test existants. Continuer ?'
                                )) {
                            e.preventDefault();
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
