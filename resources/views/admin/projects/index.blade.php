<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/project_index.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-project-diagram me-3"></i>
                    Gestion des projets
                </h1>
                <div>
                    <a href="{{ route('projects.create') }}" class="btn btn-modern btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Nouveau projet
                    </a>
                </div>
            </div>

            {{-- Messages de succès/erreur --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Statistiques --}}
            <div class="row mb-5 g-4">
                <div class="col-md-3">
                    <div class="card stats-card primary shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-project-diagram icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Total projets
                            </h6>
                            <h2 class="stats-number mb-0">{{ $projects->total() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stats-card info shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-calendar-plus icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Projets actifs
                            </h6>
                            <h2 class="stats-number mb-0">{{ $projects->where('status', 'active')->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stats-card warning shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-user-tie icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Managers
                            </h6>
                            <h2 class="stats-number mb-0">{{ App\Models\User::where('role', 'manager')->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stats-card success shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-user-graduate icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Testeurs junior
                            </h6>
                            <h2 class="stats-number mb-0">
                                {{ App\Models\User::where('role', 'testeur_junior')->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Barre de recherche et filtres --}}
            <div class="card search-filter-card mb-4 shadow-sm">
                <div class="card-body p-3">
                    <form action="{{ route('projects.index') }}" method="GET" class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Rechercher par nom, description..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif
                                </option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>
                                    Archivé</option>
                            </select>
                        </div>

                        @if (isset($managers) && $managers->count())
                            <div class="col-md-3">
                                <select name="manager" class="form-select">
                                    <option value="">Tous les managers</option>
                                    @foreach ($managers as $manager)
                                        <option value="{{ $manager->id }}"
                                            {{ request('manager') == $manager->id ? 'selected' : '' }}>
                                            {{ $manager->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="fas fa-filter"></i> Filtrer
                                </button>

                                @if (request()->hasAny(['search', 'status', 'manager']))
                                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des projets --}}
            <div class="card main-card shadow-lg">
                <div class="card-body p-0">
                    <div class="p-4 pb-0">
                        <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-list-ul me-3 icon-gradient"></i>
                            Liste des projets ({{ $projects->total() }} projets)
                        </h3>
                    </div>

                    <div class="table-responsive p-4">
                        <table class="table table-modern table-hover align-middle">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-project-diagram me-2"></i> Nom</th>
                                    <th><i class="fas fa-user-tie me-2"></i> Manager</th>
                                    <th><i class="fas fa-tasks me-2"></i> Scénarios</th>
                                    <th><i class="fas fa-users me-2"></i> Testeurs</th>
                                    <th><i class="fas fa-toggle-on me-2"></i> Statut</th>
                                    <th><i class="fas fa-calendar-alt me-2"></i> Date création</th>
                                    <th><i class="fas fa-cogs me-2"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($projects as $project)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-3"
                                                    style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.1rem;">
                                                    {{ strtoupper(substr($project->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $project->name }}</div>
                                                    @if($project->version)
                                                        <small class="text-muted">v{{ $project->version }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2"
                                                    style="width: 30px; height: 30px; border-radius: 50%; background: var(--warning-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.9rem;">
                                                    {{ strtoupper(substr($project->creator->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div>{{ $project->creator->name }}</div>
                                                    <small class="text-muted">{{ $project->creator->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $project->test_scenarios_count ?? $project->testScenarios->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $project->testers_count ?? $project->testers->count() }}</span>
                                        </td>
                                        <td>
                                            @switch($project->status)
                                                @case('active')
                                                    <span class="badge badge-modern badge-active">
                                                        <i class="fas fa-check-circle me-1"></i> Actif
                                                    </span>
                                                @break

                                                @case('inactive')
                                                    <span class="badge badge-modern badge-warning">
                                                        <i class="fas fa-pause-circle me-1"></i> En pause
                                                    </span>
                                                @break

                                                @case('archived')
                                                    <span class="badge badge-modern badge-secondary">
                                                        <i class="fas fa-archive me-1"></i> Archivé
                                                    </span>
                                                @break
                                            @endswitch
                                        </td>
                                        <td class="text-muted">{{ $project->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group-modern" role="group">
                                                {{-- Bouton Voir --}}
                                                <a href="{{ route('projects.show', $project->id) }}"
                                                    class="btn btn-modern btn-view btn-sm" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                {{-- Bouton Modifier --}}
                                                <a href="{{ route('projects.edit', $project->id) }}"
                                                    class="btn btn-modern btn-edit btn-sm" title="Modifier le projet">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                {{-- Bouton Supprimer --}}
                                                <button type="button" class="btn btn-modern btn-delete btn-sm" 
                                                    title="Supprimer le projet" 
                                                    onclick="confirmDelete('{{ $project->id }}', '{{ $project->name }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7">
                                                <div class="empty-state">
                                                    <i class="fas fa-project-diagram"></i>
                                                    <h5 class="mt-3 mb-2">Aucun projet trouvé</h5>
                                                    <p class="text-muted">
                                                        @if(request()->hasAny(['search', 'status', 'manager']))
                                                            Aucun projet ne correspond à vos critères de recherche
                                                        @else
                                                            Commencez par créer votre premier projet
                                                        @endif
                                                    </p>
                                                    @if(!request()->hasAny(['search', 'status', 'manager']))
                                                        <a href="{{ route('projects.create') }}" class="btn btn-primary mt-3">
                                                            <i class="fas fa-plus me-2"></i>Créer un projet
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            
                            @if($projects->hasPages())
                                <div class="p-4">
                                    {{ $projects->appends(request()->query())->links() }}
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
                    <p>Êtes-vous sûr de vouloir supprimer le projet <strong id="projectName"></strong> ?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-warning me-2"></i>
                        Cette action est irréversible et supprimera également tous les scénarios, cas de test et campagnes associés.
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
        function confirmDelete(projectId, projectName) {
            document.getElementById('projectName').textContent = projectName;
            document.getElementById('deleteForm').action = `/projects/${projectId}`;
            
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }

        // Auto-hide alerts après 5 secondes
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</x-app-layout>