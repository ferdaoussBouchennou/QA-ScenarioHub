<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/user_index.css') }}">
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
            <div class="row mb-5 g-4">
                <div class="col-md-3">
                    <div class="card stats-card primary shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-users icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Total utilisateurs
                            </h6>
                            <h2 class="stats-number mb-0">{{ $totalUsers }}</h2>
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
                                Nouveaux ce mois
                            </h6>
                            <h2 class="stats-number mb-0">{{ $newUsers }}</h2>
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
                            <h2 class="stats-number mb-0">{{ $managerCount }}</h2>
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
                            <h2 class="stats-number mb-0">{{ $juniorCount }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="card search-filter-card mb-4 shadow-sm">
                <div class="card-body p-3">
                    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select name="role" class="form-select">
                                <option value="">Tous les rôles</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateur
                                </option>
                                <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager
                                </option>
                                <option value="testeur_junior"
                                    {{ request('role') == 'testeur_junior' ? 'selected' : '' }}>Testeur Junior</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                    Inactif</option>
                            </select>
                        </div>

                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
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
                                                            <i
                                                                class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                {{-- Bouton Supprimer --}}
                                                @if ($user->id !== auth()->id())
                                                    <form method="POST"
                                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                                        style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-modern btn-delete btn-sm" title="Supprimer"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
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
                                                    <p class="text-muted">Commencez par créer votre premier utilisateur</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-4">
                                {{ $users->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
