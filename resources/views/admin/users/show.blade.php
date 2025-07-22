<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
        <style>
            :root {
                /* Couleurs principales */
                --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --primary-color: #2563eb;
                --primary-light: #3b82f6;
                --primary-dark: #1d4ed8;

                /* Couleurs secondaires */
                --secondary-color: #64748b;
                --success-color: #059669;
                --warning-color: #068fd9;
                --danger-color: #dc2626;
                --info-color: #1108b2;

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
                --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
                --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);

                /* Rayons */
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

            /* En-tête de page */
            .page-header {
                color: var(--gray-900);
                font-weight: 700;
                font-size: 1.875rem;
                margin-bottom: 0;
                display: flex;
                align-items: center;
            }

            .page-header i {
                color: var(--primary-color);
            }

            /* Cartes principales */
            .profile-card {
                background: white;
                border: 1px solid var(--gray-200);
                border-radius: var(--radius-xl);
                box-shadow: var(--shadow);
                transition: all 0.2s ease-in-out;
            }

            .profile-card:hover {
                box-shadow: var(--shadow-lg);
            }

            .profile-card .card-header {
                background: var(--gray-50);
                border-bottom: 1px solid var(--gray-200);
                border-radius: var(--radius-xl) var(--radius-xl) 0 0 !important;
                padding: 1.25rem 1.5rem;
            }

            .profile-card .card-header h5 {
                color: var(--gray-800);
                font-weight: 600;
                margin: 0;
                font-size: 1.125rem;
            }

            .profile-card .card-header i {
                color: var(--primary-color);
            }

            .profile-card .card-body {
                padding: 1.5rem;
            }

            /* Avatar principal */
            .main-avatar {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: var(--primary-gradient);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: bold;
                font-size: 2rem;
                margin-bottom: 1rem;
                box-shadow: var(--shadow-md);
            }

            /* Champs d'information */
            .info-field {
                margin-bottom: 1.5rem;
            }

            .info-field label {
                font-size: 0.875rem;
                font-weight: 600;
                color: var(--gray-600);
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .info-field label i {
                color: var(--gray-500);
                margin-right: 0.5rem;
                width: 16px;
            }

            .info-field .info-value {
                font-size: 1rem;
                color: var(--gray-900);
                font-weight: 500;
                margin: 0;
            }

            .info-field .info-value a {
                color: var(--primary-color);
                text-decoration: none;
            }

            .info-field .info-value a:hover {
                text-decoration: underline;
            }

            /* Badges modernes */
            .badge-modern {
                padding: 0.5rem 1rem;
                border-radius: 20px;
                font-weight: 500;
                font-size: 0.875rem;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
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
                padding: 0.625rem 1.25rem;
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

            .btn-primary-modern {
                background: var(--primary-gradient);
                color: white;
                border-color: var(--primary-color);
            }

            .btn-primary-modern:hover {
                background: var(--primary-light);
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-secondary-modern {
                background: var(--gray-500);
                color: white;
                border-color: var(--gray-500);
            }

            .btn-secondary-modern:hover {
                background: var(--gray-600);
                color: white;
            }

            .btn-warning-modern {
                background: var(--warning-color);
                color: white;
                border-color: var(--warning-color);
            }

            .btn-warning-modern:hover {
                background: #0b9ff5;
                color: white;
            }

            .btn-outline-danger-modern {
                background: transparent;
                color: var(--danger-color);
                border-color: var(--danger-color);
            }

            .btn-outline-danger-modern:hover {
                background: var(--danger-color);
                color: white;
            }

            .btn-outline-success-modern {
                background: transparent;
                color: var(--success-color);
                border-color: var(--success-color);
            }

            .btn-outline-success-modern:hover {
                background: var(--success-color);
                color: white;
            }

            /* Carte statistiques */
            .stats-item {
                text-align: center;
                padding: 1rem;
                border-right: 1px solid var(--gray-200);
            }

            .stats-item:last-child {
                border-right: none;
            }

            .stats-item h6 {
                font-size: 0.75rem;
                font-weight: 600;
                color: var(--gray-600);
                text-transform: uppercase;
                letter-spacing: 0.05em;
                margin-bottom: 0.5rem;
            }

            .stats-item .stats-value {
                font-size: 1.125rem;
                font-weight: 700;
                color: var(--gray-900);
                margin: 0;
            }

            /* Alert moderne */
            .alert-modern {
                border-radius: var(--radius-lg);
                border: 1px solid var(--warning-color);
                background: rgba(6, 143, 217, 0.1);
                color: var(--warning-color);
                padding: 1rem;
                font-size: 0.875rem;
            }

            .alert-modern i {
                margin-right: 0.5rem;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .container {
                    padding: 1rem 0.5rem;
                }

                .page-header {
                    font-size: 1.5rem;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                }

                .main-avatar {
                    width: 60px;
                    height: 60px;
                    font-size: 1.5rem;
                }

                .btn-modern {
                    padding: 0.5rem 1rem;
                    font-size: 0.8rem;
                }

                .stats-item {
                    border-right: none;
                    border-bottom: 1px solid var(--gray-200);
                }

                .stats-item:last-child {
                    border-bottom: none;
                }
            }

            @media (max-width: 576px) {
                .profile-card .card-header,
                .profile-card .card-body {
                    padding: 1rem;
                }

                .d-flex.justify-content-between {
                    flex-direction: column;
                    gap: 1rem;
                }

                .btn-group {
                    display: flex;
                    flex-direction: column;
                    gap: 0.5rem;
                }
            }
        </style>
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="page-header">
                <i class="fas fa-user me-3"></i>
                Profil de {{ $user->name }}
            </h1>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-modern btn-warning-modern">
                    <i class="fas fa-edit"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-modern btn-secondary-modern">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>
        </div>

        <div class="row g-4">
            {{-- Informations principales --}}
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-user-circle me-2"></i>
                            Informations personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        {{-- Avatar et nom principal --}}
                        <div class="text-center mb-4">
                            <div class="main-avatar mx-auto">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <h3 class="mb-0" style="color: var(--gray-900); font-weight: 600;">{{ $user->name }}</h3>
                            <p class="text-muted mb-3">{{ $user->email }}</p>
                            
                            {{-- Rôle et statut --}}
                            <div class="d-flex justify-content-center gap-3 mb-3">
                                @switch($user->role)
                                    @case('admin')
                                        <span class="badge badge-modern badge-admin">
                                            <i class="fas fa-user-shield"></i> Administrateur
                                        </span>
                                    @break
                                    @case('manager')
                                        <span class="badge badge-modern badge-manager">
                                            <i class="fas fa-user-tie"></i> Manager
                                        </span>
                                    @break
                                    @case('testeur_junior')
                                        <span class="badge badge-modern badge-junior">
                                            <i class="fas fa-user-graduate"></i> Testeur Junior
                                        </span>
                                    @break
                                    @default
                                        <span class="badge badge-modern" style="background: var(--primary-gradient); color: white;">
                                            <i class="fas fa-user"></i> {{ ucfirst($user->role) }}
                                        </span>
                                @endswitch

                                @if ($user->is_active)
                                    <span class="badge badge-modern badge-active">
                                        <i class="fas fa-check-circle"></i> Actif
                                    </span>
                                @else
                                    <span class="badge badge-modern badge-inactive">
                                        <i class="fas fa-ban"></i> Inactif
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Détails supplémentaires --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-calendar-plus"></i>
                                        Date de création
                                    </label>
                                    <p class="info-value">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-calendar-edit"></i>
                                        Dernière modification
                                    </label>
                                    <p class="info-value">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-hashtag"></i>
                                        ID Utilisateur
                                    </label>
                                    <p class="info-value">#{{ $user->id }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-envelope"></i>
                                        Email de contact
                                    </label>
                                    <p class="info-value">
                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions et statistiques --}}
            <div class="col-lg-4">
                {{-- Actions rapides --}}
                <div class="profile-card mb-4">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-bolt me-2"></i>
                            Actions rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            {{-- Modifier --}}
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-modern btn-warning-modern">
                                <i class="fas fa-edit"></i>
                                Modifier les informations
                            </a>

                            {{-- Toggle Status --}}
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn btn-modern {{ $user->is_active ? 'btn-outline-danger-modern' : 'btn-outline-success-modern' }} w-100"
                                        onclick="return confirm('Confirmer le changement de statut ?')">
                                        <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                        {{ $user->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
                                    </button>
                                </form>
                            @endif

                            {{-- Supprimer --}}
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-modern btn-outline-danger-modern w-100"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                        <i class="fas fa-trash-alt"></i>
                                        Supprimer l'utilisateur
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- Avertissement pour son propre compte --}}
                        @if ($user->id === auth()->id())
                            <div class="alert-modern mt-3">
                                <i class="fas fa-exclamation-triangle"></i>
                                Vous consultez votre propre profil. Certaines actions sont limitées pour des raisons de sécurité.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Statistiques --}}
                <div class="profile-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-chart-bar me-2"></i>
                            Statistiques
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-12">
                                <div class="stats-item">
                                    <h6>Ancienneté</h6>
                                    <p class="stats-value">{{ $user->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="stats-item">
                                    <h6>Statut du compte</h6>
                                    <p class="stats-value" style="color: {{ $user->is_active ? 'var(--success-color)' : 'var(--gray-400)' }};">
                                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>