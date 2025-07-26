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
                    <i class="fas fa-users-cog me-3"></i>
                    Gestion des utilisateurs
                </h1>
                <a href="{{ route('admin.users.create') }}" class="btn btn-modern btn-add shadow-lg">
                    <i class="fas fa-user-plus me-2"></i>
                    Nouvel utilisateur
                </a>
            </div>

            {{-- Statistiques --}}
            <div class="stats-container">
                <!-- Carte "Total utilisateurs" -->
                <div class="stats-card-user primary">
                    <div class="stats-header">
                        <h3 class="stats-title">Total utilisateurs</h3>
                        <div class="stats-icon primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $totalUsers }}</div>
                    </div>
                </div>

                <!-- Carte "Nouveaux ce mois" -->
                <div class="stats-card-user warning">
                    <div class="stats-header">
                        <h3 class="stats-title">Nouveaux ce mois</h3>
                        <div class="stats-icon warning">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $newUsers }}</div>
                    </div>
                </div>

                <!-- Carte "Managers" -->
                <div class="stats-card-user danger">
                    <div class="stats-header">
                        <h3 class="stats-title">Managers</h3>
                        <div class="stats-icon danger">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $managerCount }}</div>
                    </div>
                </div>

                <!-- Carte "Testeurs Juniors" -->
                <div class="stats-card-user info">
                    <div class="stats-header">
                        <h3 class="stats-title">Testeurs Juniors</h3>
                        <div class="stats-icon info">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-value">{{ $juniorCount }}</div>
                    </div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="card search-filter-card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <select name="role" class="form-select">
                                <option value="">Tous les rôles</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="testeur_junior" {{ request('role') == 'testeur_junior' ? 'selected' : '' }}>Testeur Junior</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                            </select>
                        </div>

                        <div class="col">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">
                                    <i class="fas fa-filter"></i> Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'role', 'status']))
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des utilisateurs --}}
            <div class="card main-card shadow-lg">
                <div class="card-body p-0">
                    <div class="p-4 pb-0">
                        <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-list-ul me-3 icon-gradient"></i>
                            Liste des utilisateurs
                        </h3>
                    </div>

                    <div class="table-responsive p-4">
                        <table class="table table-modern table-hover align-middle">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-user me-2"></i> Nom</th>
                                    <th><i class="fas fa-envelope me-2"></i> Email</th>
                                    <th><i class="fas fa-user-tag me-2"></i> Rôle</th>
                                    <th><i class="fas fa-toggle-on me-2"></i> Statut</th>
                                    <th><i class="fas fa-calendar-alt me-2"></i> Date de création</th>
                                    <th><i class="fas fa-cogs me-2"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-3"
                                                    style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.1rem;">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <span class="fw-semibold">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ $user->email }}</td>
                                        <td>
                                            @switch($user->role)
                                                @case('admin')
                                                    <span class="badge badge-modern badge-admin">
                                                        <i class="fas fa-user-shield me-1"></i> Administrateur
                                                    </span>
                                                @break

                                                @case('manager')
                                                    <span class="badge badge-modern badge-manager">
                                                        <i class="fas fa-user-tie me-1"></i> Manager
                                                    </span>
                                                @break

                                                @case('testeur_junior')
                                                    <span class="badge badge-modern badge-junior">
                                                        <i class="fas fa-user-graduate me-1"></i> Testeur Junior
                                                    </span>
                                                @break

                                                @default
                                                    <span class="badge badge-modern"
                                                        style="background: var(--primary-gradient); color: white;">
                                                        <i class="fas fa-user me-1"></i> {{ ucfirst($user->role) }}
                                                    </span>
                                            @endswitch
                                        </td>
                                        <td>
                                            @if ($user->is_active)
                                                <span class="badge badge-modern badge-active">
                                                    <i class="fas fa-check-circle me-1"></i> Actif
                                                </span>
                                            @else
                                                <span class="badge badge-modern badge-inactive">
                                                    <i class="fas fa-ban me-1"></i> Inactif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group-modern" role="group">
                                                {{-- Bouton Voir --}}
                                                <a href="{{ route('admin.users.show', $user->id) }}"
                                                    class="btn btn-modern btn-view btn-sm" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                {{-- Bouton Modifier --}}
                                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                                    class="btn btn-modern btn-edit btn-sm" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                {{-- Bouton Toggle Status --}}
                                                @if ($user->id !== auth()->id())
                                                    <form method="POST"
                                                        action="{{ route('admin.users.toggle-status', $user->id) }}"
                                                        style="display:inline-block;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="btn btn-modern btn-toggle btn-sm"
                                                            title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}"
                                                            onclick="return confirm('Confirmer le changement de statut ?')">
                                                            <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                {{-- Bouton Supprimer --}}
                                                @if ($user->id !== auth()->id())
                                                    <button type="button" class="btn btn-modern btn-delete btn-sm"
                                                        title="Supprimer l'utilisateur"
                                                        onclick="confirmDelete('{{ $user->id }}','{{ $user->name }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-users"></i>
                                                <h5 class="mt-3 mb-2">Aucun utilisateur trouvé</h5>
                                                <p class="text-muted">
                                                    @if(request()->hasAny(['search', 'role', 'status']))
                                                        Aucun utilisateur ne correspond à vos critères de recherche
                                                    @else
                                                        Commencez par créer votre premier utilisateur
                                                    @endif
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        
                        @if($users->hasPages())
                            <div class="p-4">
                                {{ $users->appends(request()->query())->links() }}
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
                    <p>Êtes-vous sûr de vouloir supprimer l'utilisateur <strong id="userName"></strong> ?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-warning me-2"></i>
                        Cette action est irréversible et supprimera également toutes les informations de l'utilisateur.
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
        function confirmDelete(userId, userName) {
            document.getElementById('userName').textContent = userName;
            document.getElementById('deleteForm').action = '{{ url('admin/users') }}/' + userId;

            var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }
    </script>
</x-app-layout>