<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_index.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-play-circle me-3"></i>
                    Gestion des Campagnes de Test
                </h1>
                <a href="{{ route('admin.campaigns.create') }}" class="btn btn-modern btn-add shadow-lg">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle Campagne
                </a>
            </div>

            {{-- Statistiques --}}
            <div class="stats-container">
                <!-- Carte "Total campagnes" -->
                <div class="stats-card-user primary">
                    <div class="stats-header">
                        <h3 class="stats-title">Total campagnes</h3>
                        <div class="stats-icon primary">
                            <i class="fas fa-play-circle"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $campaigns->total() }}</div>
                    </div>
                </div>

                <!-- Carte "Brouillons" -->
                <div class="stats-card-user secondary">
                    <div class="stats-header">
                        <h3 class="stats-title">Prévues</h3>
                        <div class="stats-icon secondary">
                            <i class="fas fa-edit"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $campaigns->where('status', 'planned')->count() }}</div>
                    </div>
                </div>

                <!-- Carte "Actives" -->
                <div class="stats-card-user success">
                    <div class="stats-header">
                        <h3 class="stats-title">Actives</h3>
                        <div class="stats-icon success">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $campaigns->where('status', 'in_progress')->count() }}</div>
                    </div>
                </div>

                <!-- Carte "Terminées" -->
                <div class="stats-card-user info">
                    <div class="stats-header">
                        <h3 class="stats-title">Terminées</h3>
                        <div class="stats-icon info">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $campaigns->where('status', 'completed')->count() }}</div>
                    </div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="card search-filter-card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('admin.campaigns.index') }}" class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Rechercher par nom, description, projet..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select name="project_id" class="form-select">
                                <option value="">Tous les projets</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminée</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivée</option>
                            </select>
                        </div>

                        <div class="col">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="fas fa-filter"></i> Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'project_id', 'status']))
                                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des campagnes --}}
            <div class="card main-card shadow-lg">
                <div class="card-body p-0">
                    <div class="p-4 pb-0">
                        <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-list-ul me-3 icon-gradient"></i>
                            Liste des campagnes de test
                        </h3>
                    </div>

                    <div class="table-responsive p-4">
                        <table class="table table-modern table-hover align-middle compact-table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-file-alt me-1"></i> Nom</th>
                                    <th><i class="fas fa-project-diagram me-1"></i> Projet</th>
                                    <th><i class="fas fa-toggle-on me-1"></i> Statut</th>
                                    <th><i class="fas fa-list-check me-1"></i> Cas de Test</th>
                                    <th><i class="fas fa-chart-line me-1"></i> Progression</th>
                                    <th><i class="fas fa-calendar-alt me-1"></i> Créée le</th>
                                    <th><i class="fas fa-cogs me-1"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($campaigns as $campaign)
                                    @php
                                        $stats = $campaign->getExecutionStats();
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'active' => 'primary',
                                            'completed' => 'success',
                                            'archived' => 'dark',
                                        ];
                                        $statusLabels = [
                                            'draft' => 'Brouillon',
                                            'active' => 'Active',
                                            'completed' => 'Terminée',
                                            'archived' => 'Archivée',
                                        ];
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <a href="{{ route('admin.campaigns.show', $campaign) }}"
                                                        class="fw-semibold text-decoration-none text-dark small">
                                                        {{ Str::limit($campaign->name, 25) }}
                                                    </a>
                                                    @if ($campaign->description)
                                                        <div class="text-muted small">
                                                            {{ Str::limit($campaign->description, 30) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-modern bg-primary small">
                                                {{ Str::limit($campaign->project->name, 15) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-modern bg-{{ $statusColors[$campaign->status] ?? 'secondary' }} small">
                                                {{ $statusLabels[$campaign->status] ?? $campaign->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-modern bg-secondary small">
                                                {{ $campaign->test_cases_count ?? 0 }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($stats['total'] > 0)
                                                <div class="progress progress-thin">
                                                    <div class="progress-bar bg-success"
                                                        style="width: {{ ($stats['passed'] / $stats['total']) * 100 }}%"
                                                        title="Passés: {{ $stats['passed'] }}"></div>
                                                    <div class="progress-bar bg-danger"
                                                        style="width: {{ ($stats['failed'] / $stats['total']) * 100 }}%"
                                                        title="Échoués: {{ $stats['failed'] }}"></div>
                                                    <div class="progress-bar bg-warning"
                                                        style="width: {{ ($stats['blocked'] / $stats['total']) * 100 }}%"
                                                        title="Bloqués: {{ $stats['blocked'] }}"></div>
                                                </div>
                                                <small class="text-muted">{{ $stats['progress'] }}% ({{ $stats['executed'] }}/{{ $stats['total'] }})</small>
                                            @else
                                                <span class="text-muted small">Aucun cas</span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">{{ $campaign->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group-modern" role="group">
                                                <a href="{{ route('admin.campaigns.show', $campaign) }}"
                                                    class="btn btn-modern btn-view btn-sm" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.campaigns.edit', $campaign) }}"
                                                    class="btn btn-modern btn-edit btn-sm" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-modern btn-delete btn-sm"
                                                    title="Supprimer"
                                                    onclick="confirmDelete('{{ $campaign->id }}','{{ $campaign->name }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state small">
                                                <i class="fas fa-play-circle"></i>
                                                <h5 class="mt-2 mb-1">Aucune campagne trouvée</h5>
                                                @if (request()->hasAny(['search', 'project_id', 'status']))
                                                    <p class="mb-0">Aucune campagne ne correspond à vos critères de recherche.</p>
                                                @else
                                                    <p class="mb-0">Commencez par créer votre première campagne de test.</p>
                                                    <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm mt-3">
                                                        <i class="fas fa-plus me-2"></i>Créer une campagne
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        @if ($campaigns->hasPages())
                            <div class="p-4">
                                {{ $campaigns->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer la campagne <strong id="campaignName"></strong> ?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-warning me-2"></i>
                        Cette action est irréversible et supprimera également toutes les données d'exécution associées.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(campaignId, campaignName) {
            document.getElementById('campaignName').textContent = campaignName;
            document.getElementById('deleteForm').action = '{{ url('admin/campaigns') }}/' + campaignId;

            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }
    </script>
</x-app-layout>