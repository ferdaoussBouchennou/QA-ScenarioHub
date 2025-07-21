<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-users-cog me-2"></i>
                Gestion des utilisateurs
            </h2>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-user-plus me-1"></i>
                Nouvel utilisateur
            </a>
        </div>

        {{-- Statistiques --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm border-primary border-start border-4 h-100">
                    <div class="card-body h-100 d-flex flex-column justify-content-center">
                        <h5 class="text-muted">
                            <i class="fas fa-users me-2 text-primary"></i>
                            Total utilisateurs
                        </h5>
                        <h3 class="text-primary fw-bold">{{ $totalUsers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center shadow-sm border-info border-start border-4 h-100">
                    <div class="card-body h-100 d-flex flex-column justify-content-center">
                        <h5 class="text-muted">
                            <i class="fas fa-calendar-plus me-2 text-info"></i>
                            Nouveaux ce mois
                        </h5>
                        <h3 class="text-info fw-bold">{{ $newUsers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center shadow-sm border-warning border-start border-4 h-100">
                    <div class="card-body h-100 d-flex flex-column justify-content-center">
                        <h5 class="text-muted">
                            <i class="fas fa-user-tie me-2 text-warning"></i>
                            Managers
                        </h5>
                        <h3 class="text-warning fw-bold">{{ $managerCount }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center shadow-sm border-secondary border-start border-4 h-100">
                    <div class="card-body h-100 d-flex flex-column justify-content-center">
                        <h5 class="text-muted">
                            <i class="fas fa-user-graduate me-2 text-secondary"></i>
                            Testeurs junior
                        </h5>
                        <h3 class="text-secondary fw-bold">{{ $juniorCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tableau des utilisateurs --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-4 text-dark">
                    <i class="fas fa-list-ul me-2"></i>
                    Liste des utilisateurs
                </h4>

                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-user"></i> Nom</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-user-tag"></i> Rôle</th>
                            <th><i class="fas fa-toggle-on"></i> Statut</th>
                            <th><i class="fas fa-calendar-alt"></i> Créé le</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        <i class="fas fa-user me-1"></i> {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Actif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-ban me-1"></i> Inactif
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                        class="btn btn-sm btn-outline-warning me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Confirmer la suppression ?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted">Aucun utilisateur trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
