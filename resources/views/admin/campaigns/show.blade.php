{{-- resources/views/admin/campaigns/show.blade.php --}}
<x-app-layout>
    <div class="container-fluid">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-play-circle me-2"></i>{{ $campaign->name }}
                </h1>
                <p class="text-muted mb-0">
                    Projet: <strong>{{ $campaign->project->name }}</strong> • 
                    Créée le {{ $campaign->created_at->format('d/m/Y à H:i') }}
                </p>
            </div>
            <div class="btn-group" role="group">
                <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
                <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Modifier
                </a>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                    <i class="fas fa-trash me-2"></i>Supprimer
                </button>
            </div>
        </div>

        <div class="row">
            {{-- Informations générales --}}
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-info-circle me-2"></i>Détails de la Campagne
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Statut:</strong>
                                @php
                                    $statusColors = [
                                        'draft' => 'secondary',
                                        'active' => 'primary', 
                                        'completed' => 'success',
                                        'archived' => 'dark'
                                    ];
                                    $statusLabels = [
                                        'draft' => 'Brouillon',
                                        'active' => 'Active',
                                        'completed' => 'Terminée', 
                                        'archived' => 'Archivée'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$campaign->status] ?? 'secondary' }} ms-2">
                                    {{ $statusLabels[$campaign->status] ?? $campaign->status }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Projet:</strong>
                                <span class="badge bg-info ms-2">{{ $campaign->project->name }}</span>
                            </div>
                        </div>

                        @if($campaign->description)
                            <div class="mb-3">
                                <strong>Description:</strong>
                                <p class="text-muted mt-1">{{ $campaign->description }}</p>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <strong>Créée par:</strong>
                                <span class="ms-2">{{ $campaign->project->creator->name }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Dernière modification:</strong>
                                <span class="ms-2">{{ $campaign->updated_at->format('d/m/Y à H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cas de test de la campagne --}}
                <div class="card shadow">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-list-check me-2"></i>Cas de Test
                            <span class="badge bg-secondary ms-2">{{ $campaign->testCases->count() }}</span>
                        </h6>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTestCasesModal">
                            <i class="fas fa-plus me-1"></i>Ajouter des cas
                        </button>
                    </div>
                    <div class="card-body p-0">
                        @if($campaign->testCases->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Cas de Test</th>
                                            <th>Scénario</th>
                                            <th>Module</th>
                                            <th>Statut d'Exécution</th>
                                            <th>Exécuté par</th>
                                            <th>Date</th>
                                            <th width="120">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($campaign->testCases as $testCase)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong>{{ $testCase->title }}</strong>
                                                        @if($testCase->description)
                                                            <small class="text-muted d-block">{{ Str::limit($testCase->description, 60) }}</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $testCase->scenario->title }}</span>
                                                </td>
                                                <td>
                                                    @if($testCase->module)
                                                        <span class="badge bg-secondary">{{ $testCase->module->name }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($testCase->pivot->execution_status)
                                                        @php
                                                            $statusColors = [
                                                                'passed' => 'success',
                                                                'failed' => 'danger',
                                                                'blocked' => 'warning',
                                                                'skipped' => 'secondary'
                                                            ];
                                                            $statusLabels = [
                                                                'passed' => 'Passé',
                                                                'failed' => 'Échoué',
                                                                'blocked' => 'Bloqué',
                                                                'skipped' => 'Ignoré'
                                                            ];
                                                        @endphp
                                                        <span class="badge bg-{{ $statusColors[$testCase->pivot->execution_status] ?? 'secondary' }}">
                                                            {{ $statusLabels[$testCase->pivot->execution_status] ?? $testCase->pivot->execution_status }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-light text-muted">Non exécuté</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($testCase->pivot->executed_by)
                                                        <small>{{ $testCase->pivot->executedBy->name ?? 'Utilisateur supprimé' }}</small>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($testCase->pivot->executed_at)
                                                        <small>{{ \Carbon\Carbon::parse($testCase->pivot->executed_at)->format('d/m/Y H:i') }}</small>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.test-cases.show', $testCase) }}" 
                                                           class="btn btn-sm btn-outline-primary" title="Voir">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.campaigns.execute-test', [$campaign, $testCase]) }}" 
                                                           class="btn btn-sm btn-outline-success" title="Exécuter">
                                                            <i class="fas fa-play"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="removeTestCase({{ $testCase->id }}, '{{ $testCase->title }}')" 
                                                                title="Retirer">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-list-check fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucun cas de test</h5>
                                <p class="text-muted">Cette campagne ne contient encore aucun cas de test.</p>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTestCasesModal">
                                    <i class="fas fa-plus me-2"></i>Ajouter des cas de test
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Sidebar avec statistiques --}}
            <div class="col-lg-4">
                {{-- Statistiques d'exécution --}}
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-chart-pie me-2"></i>Statistiques d'Exécution
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <div class="border-end">
                                    <h4 class="text-primary mb-0">{{ $stats['total'] }}</h4>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h4 class="text-success mb-0">{{ $stats['executed'] }}</h4>
                                <small class="text-muted">Exécutés</small>
                            </div>
                        </div>

                        {{-- Barre de progression --}}
                        @if($stats['total'] > 0)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Progression</small>
                                    <small class="text-muted">{{ $stats['progress'] }}%</small>
                                </div>
                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar bg-primary" 
                                         style="width: {{ $stats['progress'] }}%"></div>
                                </div>
                            </div>

                            {{-- Détails par statut --}}
                            <div class="row text-center">
                                <div class="col-3">
                                    <div class="text-success">
                                        <strong>{{ $stats['passed'] }}</strong>
                                        <small class="d-block">Passés</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="text-danger">
                                        <strong>{{ $stats['failed'] }}</strong>
                                        <small class="d-block">Échoués</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="text-warning">
                                        <strong>{{ $stats['blocked'] }}</strong>
                                        <small class="d-block">Bloqués</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="text-secondary">
                                        <strong>{{ $stats['skipped'] }}</strong>
                                        <small class="d-block">Ignorés</small>
                                    </div>
                                </div>
                            </div>

                            @if($stats['executed'] > 0)
                                <hr>
                                <div class="text-center">
                                    <h5 class="text-primary mb-0">{{ $stats['success_rate'] }}%</h5>
                                    <small class="text-muted">Taux de réussite</small>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- Actions rapides --}}
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-bolt me-2"></i>Actions Rapides
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addTestCasesModal">
                                <i class="fas fa-plus me-2"></i>Ajouter des cas de test
                            </button>
                            <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-outline-warning">
                                <i class="fas fa-edit me-2"></i>Modifier la campagne
                            </a>
                            @if($campaign->testCases->count() > 0)
                                <button type="button" class="btn btn-outline-success">
                                    <i class="fas fa-play me-2"></i>Exécuter tous les tests
                                </button>
                                <button type="button" class="btn btn-outline-info">
                                    <i class="fas fa-download me-2"></i>Exporter les résultats
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal d'ajout de cas de test --}}
    <div class="modal fade" id="addTestCasesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i>Ajouter des Cas de Test
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.campaigns.add-test-cases', $campaign) }}">
                    @csrf
                    <div class="modal-body">
                        @if($availableTestCases->count() > 0)
                            <p class="text-muted">Sélectionnez les cas de test à ajouter à cette campagne :</p>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                    <label class="form-check-label fw-bold" for="selectAll">
                                        Tout sélectionner
                                    </label>
                                </div>
                            </div>
                            
                            <div style="max-height: 400px; overflow-y: auto;">
                                @foreach($availableTestCases->groupBy('scenario.title') as $scenarioTitle => $testCases)
                                    <div class="mb-3">
                                        <h6 class="text-primary border-bottom pb-1">
                                            <i class="fas fa-folder me-2"></i>{{ $scenarioTitle }}
                                        </h6>
                                        @foreach($testCases as $testCase)
                                            <div class="form-check ms-3 mb-2">
                                                <input class="form-check-input test-case-checkbox" 
                                                       type="checkbox" 
                                                       name="test_case_ids[]" 
                                                       value="{{ $testCase->id }}" 
                                                       id="testCase{{ $testCase->id }}">
                                                <label class="form-check-label" for="testCase{{ $testCase->id }}">
                                                    <strong>{{ $testCase->title }}</strong>
                                                    @if($testCase->module)
                                                        <span class="badge bg-secondary ms-2">{{ $testCase->module->name }}</span>
                                                    @endif
                                                    @if($testCase->description)
                                                        <br><small class="text-muted">{{ Str::limit($testCase->description, 80) }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                                <h6 class="text-muted">Aucun cas de test disponible</h6>
                                <p class="text-muted small">
                                    Tous les cas de test du projet sont déjà dans cette campagne ou aucun cas de test n'existe pour ce projet.
                                </p>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Annuler
                        </button>
                        @if($availableTestCases->count() > 0)
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Ajouter les cas sélectionnés
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression de la campagne --}}
    <div class="modal fade" id="deleteCampaignModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer la campagne <strong>{{ $campaign->name }}</strong> ?</p>
                    <p class="text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Cette action est irréversible et supprimera également toutes les données d'exécution associées.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression d'un cas de test --}}
    <div class="modal fade" id="removeTestCaseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Retirer le cas de test</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir retirer <strong id="testCaseName"></strong> de cette campagne ?</p>
                    <p class="text-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Les données d'exécution pour ce cas de test dans cette campagne seront perdues.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="removeTestCaseForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-times me-2"></i>Retirer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Confirmation de suppression de la campagne
        function confirmDelete() {
            new bootstrap.Modal(document.getElementById('deleteCampaignModal')).show();
        }

        // Confirmation de suppression d'un cas de test
        function removeTestCase(testCaseId, testCaseName) {
            document.getElementById('testCaseName').textContent = testCaseName;
            document.getElementById('removeTestCaseForm').action = 
                `{{ route('admin.campaigns.remove-test-case', [$campaign, ':testCaseId']) }}`.replace(':testCaseId', testCaseId);
            new bootstrap.Modal(document.getElementById('removeTestCaseModal')).show();
        }

        // Gestion du "Tout sélectionner"
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.test-case-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Mise à jour du "Tout sélectionner" en fonction des cases individuelles
        document.querySelectorAll('.test-case-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allCheckboxes = document.querySelectorAll('.test-case-checkbox');
                const checkedCheckboxes = document.querySelectorAll('.test-case-checkbox:checked');
                const selectAllCheckbox = document.getElementById('selectAll');
                
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allCheckboxes.length === checkedCheckboxes.length;
                    selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < allCheckboxes.length;
                }
            });
        });
    </script>
    @endpush
</x-app-layout>