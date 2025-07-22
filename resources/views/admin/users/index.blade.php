<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
        <style>
            :root {
                --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
                --secondary-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
                --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            }

            .stats-card {
                border: none;
                border-radius: 12px;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .stats-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: var(--primary-gradient);
            }

            .stats-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12) !important;
            }

            .stats-card.primary::before {
                background: var(--primary-gradient);
            }

            .stats-card.success::before {
                background: var(--success-gradient);
            }

            .stats-card.warning::before {
                background: var(--warning-gradient);
            }

            .stats-card.info::before {
                background: var(--info-gradient);
            }

            .stats-number {
                font-size: 1.8rem;
                font-weight: 700;
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .stats-card.success .stats-number {
                background: var(--success-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .stats-card.warning .stats-number {
                background: var(--warning-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .stats-card.info .stats-number {
                background: var(--info-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Cards plus compactes */
            .stats-card .card-body {
                padding: 1.25rem !important;
            }

            .stats-card .mb-3 {
                margin-bottom: 0.75rem !important;
            }

            .stats-card .icon-gradient {
                font-size: 1.8rem !important;
            }

            .stats-card h6 {
                font-size: 0.75rem;
                margin-bottom: 0.5rem !important;
            }

            .main-card {
                border: none;
                border-radius: 16px;
                box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
                backdrop-filter: blur(10px);
                background: rgba(255, 255, 255, 0.95);
            }

            .table-modern {
                border-radius: 10px;
                overflow: hidden;
                border: none;
                font-size: 0.9rem;
            }

            .table-modern thead th {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border: none;
                font-weight: 600;
                color: #495057;
                padding: 0.75rem;
                text-transform: uppercase;
                font-size: 0.8rem;
                letter-spacing: 0.3px;
            }

            .table-modern tbody tr {
                border: none;
                transition: all 0.2s ease;
            }

            .table-modern tbody tr:hover {
                background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);
                transform: scale(1.005);
            }

            .table-modern tbody td {
                border: none;
                padding: 0.75rem;
                vertical-align: middle;
                line-height: 1.3;
            }

            /* Avatar plus petit */
            .avatar-circle {
                width: 32px !important;
                height: 32px !important;
                font-size: 0.9rem !important;
            }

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
                background: var(--danger-gradient);
                color: white;
            }

            .badge-manager {
                background: var(--warning-gradient);
                color: white;
            }

            .badge-junior {
                background: var(--secondary-gradient);
                color: #6c757d;
            }

            .badge-active {
                background: var(--success-gradient);
                color: white;
            }

            .badge-inactive {
                background: linear-gradient(135deg, #6c757d 0%, #adb5bd 100%);
                color: white;
            }

            /* Boutons plus petits et alignés */
            .btn-modern {
                border-radius: 8px;
                padding: 0.4rem 0.6rem;
                font-weight: 500;
                transition: all 0.3s ease;
                border: 2px solid transparent;
                position: relative;
                overflow: hidden;
                font-size: 0.8rem;
                line-height: 1;
            }

            .btn-modern::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .btn-modern:hover::before {
                left: 100%;
            }

            .btn-group-modern {
                display: flex;
                align-items: center;
                gap: 3px;
            }

            .btn-group-modern .btn-modern {
                margin: 0;
                border-radius: 6px;
                padding: 0.35rem 0.5rem;
            }

            .btn-view {
                background: var(--info-gradient);
                color: white;
                border: none;
            }

            .btn-edit {
                background: var(--warning-gradient);
                color: white;
                border: none;
            }

            .btn-toggle {
                background: var(--secondary-gradient);
                color: #6c757d;
                border: none;
            }

            .btn-delete {
                background: var(--danger-gradient);
                color: white;
                border: none;
            }

            .btn-add {
                background: var(--success-gradient);
                color: white;
                border: none;
                padding: 0.6rem 1.5rem;
            }

            .btn-modern:hover {
                transform: translateY(-1px);
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
            }

            .alert-modern {
                border: none;
                border-radius: 10px;
                padding: 0.75rem 1.25rem;
                margin-bottom: 1.5rem;
                position: relative;
                overflow: hidden;
            }

            .alert-modern::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 3px;
                height: 100%;
                background: var(--success-gradient);
            }

            .alert-success::before {
                background: var(--success-gradient);
            }

            .alert-danger::before {
                background: var(--danger-gradient);
            }

            .page-header {
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                font-weight: 700;
                font-size: 2rem;
            }

            .icon-gradient {
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                font-size: 1rem;
            }

            .container-modern {
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                padding: 1.5rem 0;
            }

            .empty-state {
                text-align: center;
                padding: 2rem 0;
                color: #6c757d;
            }

            .empty-state i {
                font-size: 3rem;
                margin-bottom: 1rem;
                opacity: 0.5;
            }

            /* Espacement réduit */
            .mb-5 {
                margin-bottom: 2rem !important;
            }

            .p-4 {
                padding: 1.5rem !important;
            }

            .py-4 {
                padding-top: 1.5rem !important;
                padding-bottom: 1.5rem !important;
            }

            /* Titre de section plus compact */
            .main-card .card-body .p-4 h3 {
                font-size: 1.4rem;
                margin-bottom: 1rem !important;
            }

            /* Alignement des actions */
            .btn-group-modern form {
                display: inline-block;
                margin: 0;
            }

            /* Responsive pour les petits écrans */
            @media (max-width: 768px) {
                .stats-number {
                    font-size: 1.5rem;
                }

                .page-header {
                    font-size: 1.5rem;
                }

                .btn-group-modern {
                    flex-wrap: nowrap;
                    justify-content: flex-start;
                }
            }
        </style>
    </x-slot>

    <div class="container-modern">
        <div class="container py-4">
            {{-- Messages de succès ou d'erreur --}}
            @if (session('success'))
                <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2 icon-gradient"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2 icon-gradient"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
