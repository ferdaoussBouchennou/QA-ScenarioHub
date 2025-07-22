<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
        <style>
            :root {
                /* Couleurs principales */
                --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --primary-light: linear-gradient(135deg, #051897 0%, #5e017d 100%);
                --primary-color: #2563eb;
                --primary-light: #3b82f6;
                --primary-dark: #1d4ed8;

                /* Couleurs secondaires */
                --secondary-color: #64748b;
                --secondary-light: #94a3b8;
                --secondary-dark: #475569;

                /* Couleurs d'état */
                --success-color: #059669;
                --success-light: #10b981;
                --warning-color: #068fd9;
                --warning-light: #0b9ff5;
                --danger-color: #dc2626;
                --danger-light: #ef4444;
                --info-color: #1108b2;
                --info-light: #0666d4;

                /* Couleurs neutres */
                --gray-50: #f8fafc;
                --gray-100: #f1f5f9;
                --gray-200: #e2e8f0;
                --gray-300: #cbd5e1;
                --gray-400: #94a3b8;
                --gray-500: #64748b;
                --gray-600: #475569;
                --gray-700: #334155;
                --gray-800: #1e293b;
                --gray-900: #0f172a;

                /* Ombres */
                --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
                --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
                --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
                --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);

                /* Rayons de bordure */
                --radius-sm: 0.375rem;
                --radius: 0.5rem;
                --radius-lg: 0.75rem;
                --radius-xl: 1rem;
            }
            .container {
                background: var(--gray-50);
                min-height: 100vh;
                padding: 2rem 1rem;
                border-radius: 7px;
            }

            /* Layout principal */
            .container-modern {
                background: var(--gray-50);
                min-height: 100vh;
                padding: 2rem 0;
            }

            /* En-tête de page */
            .page-header {
                color: var(--gray-900);
                font-weight: 700;
                font-size: 2rem;
                margin-bottom: 0;
                display: flex;
                align-items: center;
            }

            .page-header i {
                color: var(--primary-color);
            }

            /* Cartes statistiques */
            .stats-card {
                border: 1px solid var(--gray-200);
                border-radius: var(--radius-lg);
                background: white;
                transition: all 0.2s ease-in-out;
                position: relative;
                overflow: hidden;
            }

            .stats-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--primary-color);
            }

            .stats-card.success::before {
                background: var(--info-color);
            }

            .stats-card.warning::before {
                background: var(--warning-color);
            }

            .stats-card.info::before {
                background: #5e017d;
            }

            .stats-card:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-lg);
                border-color: var(--gray-300);
            }

            .stats-card .card-body {
                padding: 1.5rem;
            }

            .stats-number {
                font-size: 2rem;
                font-weight: 700;
                color: var(--gray-900);
                margin: 0;
            }

            .stats-card.primary .stats-number {
                color: var(--primary-color);
            }

            .stats-card.success .stats-number {
                color: var(--info-color);
            }

            .stats-card.warning .stats-number {
                color: var(--warning-color);
            }

            .stats-card.info .stats-number {
                color: #5e017d;
            }

            .stats-card .icon-gradient {
                color: var(--primary-color);
                font-size: 2.5rem;
            }

            .stats-card.success .icon-gradient {
                color: var(--info-color);
            }

            .stats-card.warning .icon-gradient {
                color: var(--warning-color);
            }

            .stats-card.info .icon-gradient {
                color: #5e017d;
            }

            .stats-card h6 {
                color: var(--gray-600);
                font-size: 0.875rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                margin-bottom: 0.75rem;
            }

            /* Carte principale */
            .main-card {
                border: 1px solid var(--gray-200);
                border-radius: var(--radius-xl);
                background: white;
                box-shadow: var(--shadow);
            }

            .main-card .card-body {
                padding: 0;
            }

            .main-card .card-body .p-4 h3 {
                color: var(--gray-900);
                font-weight: 600;
                font-size: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .main-card .card-body .p-4 h3 i {
                color: var(--primary-color);
            }

            /* Tableau moderne */
            .table-modern {
                border: none;
                font-size: 0.875rem;
                margin-bottom: 0;
            }

            .table-modern thead th {
                background: var(--gray-50);
                border: none;
                border-bottom: 2px solid var(--gray-200);
                font-weight: 600;
                color: var(--gray-700);
                padding: 1rem 0.75rem;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.05em;
            }

            .table-modern thead th i {
                color: var(--gray-500);
            }

            .table-modern tbody tr {
                border: none;
                transition: all 0.15s ease-in-out;
            }

            .table-modern tbody tr:hover {
                background: var(--gray-50);
            }

            .table-modern tbody td {
                border: none;
                border-bottom: 1px solid var(--gray-100);
                padding: 1rem 0.75rem;
                vertical-align: middle;
            }

            /* Avatar */
            .avatar-circle {
                width: 32px !important;
                height: 32px !important;
                font-size: 0.9rem !important;
            }

            /* Badges modernes */
            .badge-modern {
                padding: 0.4rem 0.75rem;
                border-radius: 20px;
                font-weight: 500;
                font-size: 0.75rem;
                letter-spacing: 0.2px;
                border: 2px solid transparent;
                position: relative;
            }

            .badge-admin {
                background: var(--secondary-color);
                color: white;
            }

            .badge-manager {
                background: var(--warning-color);
                color: white;
            }

            .badge-junior {
                background: var(--info-color);
                color: white;
            }

            .badge-active {
                background: var(--success-color);
                color: white;
            }

            .badge-inactive {
                background: var(--gray-400);
                color: white;
            }

            /* Boutons modernes */
            .btn-modern {
                border-radius: var(--radius);
                padding: 0.5rem 0.75rem;
                font-weight: 500;
                font-size: 0.875rem;
                transition: all 0.15s ease-in-out;
                border: 1px solid transparent;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                text-decoration: none;
            }

            .btn-modern:hover {
                transform: translateY(-1px);
                text-decoration: none;
            }

            .btn-modern:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgb(59 130 246 / 0.1);
            }

            /* Boutons spécifiques */
            .btn-add {
                background: var(--primary-gradient);
                color: white;
                border-color: #8255ff;
                padding: 0.625rem 1.25rem;
            }

            .btn-add:hover {
                background: var(--primary-light);
                border-color: var(--primary-light);
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-view {
                background: var(--info-color);
                color: white;
                border-color: var(--info-color);
                padding: 0.375rem 0.5rem;
            }

            .btn-view:hover {
                background: var(--info-light);
                border-color: var(--info-light);
                color: white;
            }

            .btn-edit {
                background: var(--warning-color);
                color: white;
                border-color: var(--warning-color);
                padding: 0.375rem 0.5rem;
            }

            .btn-edit:hover {
                background: var(--warning-light);
                border-color: var(--warning-light);
                color: white;
            }

            .btn-toggle {
                background: var(--gray-500);
                color: white;
                border-color: var(--gray-500);
                padding: 0.375rem 0.5rem;
            }

            .btn-toggle:hover {
                background: var(--gray-600);
                border-color: var(--gray-600);
                color: white;
            }

            .btn-delete {
                background: var(--danger-color);
                color: white;
                border-color: var(--danger-color);
                padding: 0.375rem 0.5rem;
            }

            .btn-delete:hover {
                background: var(--danger-light);
                border-color: var(--danger-light);
                color: white;
            }

            /* Groupe de boutons */
            .btn-group-modern {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .btn-group-modern form {
                display: inline-block;
                margin: 0;
            }


            /* État vide */
            .empty-state {
                text-align: center;
                padding: 3rem 1rem;
                color: var(--gray-500);
            }

            .empty-state i {
                font-size: 3rem;
                margin-bottom: 1rem;
                color: var(--gray-300);
            }

            .empty-state h5 {
                color: var(--gray-600);
                font-weight: 600;
                margin-bottom: 0.5rem;
            }

            /* Utilitaires */
            .text-muted {
                color: var(--gray-500) !important;
            }

            .fw-semibold {
                font-weight: 600;
            }

            /* Responsiveness */
            @media (max-width: 768px) {
                .container-modern {
                    padding: 1rem 0;
                }

                .page-header {
                    font-size: 1.5rem;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                }

                .stats-number {
                    font-size: 1.75rem;
                }

                .btn-group-modern {
                    flex-wrap: wrap;
                    gap: 0.125rem;
                }

                .btn-modern {
                    padding: 0.25rem 0.375rem;
                    font-size: 0.75rem;
                }

                .table-responsive {
                    font-size: 0.8rem;
                }

                .avatar-circle {
                    width: 32px;
                    height: 32px;
                    font-size: 0.875rem;
                }
            }

            @media (max-width: 576px) {
                .main-card .p-4 {
                    padding: 1rem !important;
                }

                .stats-card .card-body {
                    padding: 1rem;
                }

                .table-modern thead th,
                .table-modern tbody td {
                    padding: 0.75rem 0.5rem;
                }
            }
        </style>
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
                                                        <button type="submit" class="btn btn-modern btn-toggle btn-sm"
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
