<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
        <style>
            :root {
                --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
                --secondary-gradient: linear-gradient(135deg, #6c757d 0%, #adb5bd 100%);
                --light-gradient: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            }

            /* Container principal avec fond dégradé */
            .container {
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                padding: 2rem 1rem;
            }

            /* En-tête de la page */
            .container h2 {
                color: #2c3e50;
                font-weight: 700;
                font-size: 1.8rem;
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .container h2 i {
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Card moderne */
            .card {
                border: none;
                border-radius: 20px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(10px);
                background: rgba(255, 255, 255, 0.95);
                overflow: hidden;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .card:hover {
                transform: translateY(-2px);
                box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            }

            /* Headers avec différents gradients */
            .card-header {
                border: none;
                padding: 1.5rem;
                position: relative;
                color: white !important;
            }

            .card-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                opacity: 0.9;
            }

            .card-header.bg-info {
                background: var(--info-gradient) !important;
            }

            .card-header.bg-info::before {
                background: var(--info-gradient);
            }

            .card-header.bg-primary {
                background: var(--primary-gradient) !important;
            }

            .card-header.bg-primary::before {
                background: var(--primary-gradient);
            }

            .card-header.bg-success {
                background: var(--success-gradient) !important;
            }

            .card-header.bg-success::before {
                background: var(--success-gradient);
            }

            .card-header.bg-light {
                background: var(--light-gradient) !important;
                color: #495057 !important;
            }

            .card-header.bg-light::before {
                background: var(--light-gradient);
            }

            .card-header.bg-light * {
                color: #495057 !important;
            }

            .card-header * {
                position: relative;
                z-index: 2;
                color: white !important;
            }

            .card-header h5 {
                font-weight: 600;
                font-size: 1.2rem;
                margin: 0;
            }

            .card-body {
                padding: 2rem;
            }

            /* Labels avec styling spécial pour les informations */
            label.text-muted.small {
                font-weight: 600;
                color: #6c757d !important;
                font-size: 0.8rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 0.5rem;
                display: block;
            }

            label.text-muted.small i {
                color: #9ca3af;
                margin-right: 0.5rem;
            }

            /* Paragraphes d'informations */
            .card-body p {
                font-weight: 500;
                color: #374151;
                margin-bottom: 1rem;
            }

            .card-body p.fs-5 {
                font-size: 1.1rem !important;
                font-weight: 600;
            }

            .card-body p.fw-semibold {
                font-weight: 600 !important;
            }

            .card-body p.fw-bold {
                font-weight: 700 !important;
            }

            /* Liens email */
            .card-body a {
                color: #667eea;
                text-decoration: none;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .card-body a:hover {
                color: #764ba2;
                text-decoration: underline;
            }

            /* Badges modernes */
            .badge {
                padding: 0.6rem 1rem;
                border-radius: 12px;
                font-weight: 600;
                font-size: 0.85rem !important;
                position: relative;
                overflow: hidden;
            }

            .badge::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .badge:hover::before {
                left: 100%;
            }

            .badge.bg-danger {
                background: var(--danger-gradient) !important;
                border: none;
            }

            .badge.bg-warning {
                background: var(--warning-gradient) !important;
                border: none;
                color: white !important;
            }

            .badge.bg-secondary {
                background: var(--secondary-gradient) !important;
                border: none;
            }

            .badge.bg-primary {
                background: var(--primary-gradient) !important;
                border: none;
            }

            .badge.bg-success {
                background: var(--success-gradient) !important;
                border: none;
            }

            /* Boutons modernes */
            .btn {
                border-radius: 12px;
                padding: 0.7rem 1.5rem;
                font-weight: 600;
                font-size: 0.9rem;
                transition: all 0.3s ease;
                border: 2px solid transparent;
                position: relative;
                overflow: hidden;
            }

            .btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .btn:hover::before {
                left: 100%;
            }

            .btn-warning {
                background: var(--warning-gradient);
                border: none;
                color: white;
            }

            .btn-warning:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(240, 147, 251, 0.3);
                color: white;
            }

            .btn-secondary {
                background: var(--secondary-gradient);
                border: none;
                color: white;
            }

            .btn-secondary:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
                color: white;
            }

            .btn-outline-secondary {
                border: 2px solid #6c757d;
                color: #6c757d;
                background: transparent;
            }

            .btn-outline-secondary:hover {
                background: var(--secondary-gradient);
                border-color: transparent;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
            }

            .btn-outline-success {
                border: 2px solid #11998e;
                color: #11998e;
                background: transparent;
            }

            .btn-outline-success:hover {
                background: var(--success-gradient);
                border-color: transparent;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(17, 153, 142, 0.3);
            }

            .btn-outline-danger {
                border: 2px solid #fa709a;
                color: #fa709a;
                background: transparent;
            }

            .btn-outline-danger:hover {
                background: var(--danger-gradient);
                border-color: transparent;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(250, 112, 154, 0.3);
            }

            /* Grid de boutons */
            .d-grid.gap-2 {
                gap: 1rem !important;
            }

            /* Alertes modernes */
            .alert {
                border-radius: 12px;
                border: none;
                padding: 1rem;
                font-weight: 500;
            }

            .alert-warning {
                background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%);
                color: #856404;
                border-left: 4px solid #ffc107;
            }

            /* Statistiques avec bordures */
            .border-bottom {
                border-color: #e9ecef !important;
            }

            .text-center h6 {
                font-weight: 600;
                color: #6c757d;
                font-size: 0.9rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .text-center p.fw-bold {
                font-size: 1.1rem;
                color: #374151;
            }

            /* Section historique avec état vide */
            .card-body.text-center.py-5 {
                padding: 3rem 2rem !important;
            }

            .card-body.text-center.py-5 i.fa-3x {
                font-size: 3rem;
                opacity: 0.4;
            }

            .card-body.text-center.py-5 p.text-muted {
                font-size: 1rem;
                font-style: italic;
                max-width: 400px;
                margin: 0 auto;
            }

            /* Animations */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .card {
                animation: fadeInUp 0.6s ease-out;
            }

            .card:nth-child(1) {
                animation-delay: 0.1s;
            }

            .card:nth-child(2) {
                animation-delay: 0.2s;
            }

            .card:nth-child(3) {
                animation-delay: 0.3s;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .container {
                    padding: 1rem 0.5rem;
                }

                .card-body {
                    padding: 1.5rem;
                }

                .container h2 {
                    font-size: 1.4rem;
                }

                .d-flex.justify-content-between {
                    flex-direction: column;
                    gap: 1rem;
                    align-items: flex-start !important;
                }

                .d-flex.justify-content-between>div {
                    width: 100%;
                }

                .d-flex.justify-content-between .btn {
                    width: 100%;
                    margin-bottom: 0.5rem;
                }

                .row .col-md-6 {
                    margin-bottom: 1rem;
                }

                .col-md-4 .card {
                    margin-top: 1.5rem;
                }

                .badge.fs-6 {
                    font-size: 0.8rem !important;
                }

                .fs-5 {
                    font-size: 1rem !important;
                }
            }

            /* États de focus améliorés */
            .btn:focus {
                outline: none;
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            }

            /* Spacing amélioré */
            .mb-3 {
                margin-bottom: 1.25rem !important;
            }

            .mb-4 {
                margin-bottom: 1.5rem !important;
            }

            .mt-3 {
                margin-top: 1.25rem !important;
            }

            .mt-4 {
                margin-top: 1.5rem !important;
            }

            /* Card header icons */
            .card-header i {
                font-size: 1.1rem;
            }

            /* Hover effects sur les cards */
            .card-body .row:hover {
                background: rgba(102, 126, 234, 0.02);
                border-radius: 8px;
                transition: background 0.3s ease;
            }

            /* Style pour les sections d'informations */
            .card-body .row .col-md-6 {
                padding: 0.75rem;
            }

            /* Style spécial pour les badges avec icônes */
            .badge i {
                margin-right: 0.5rem;
            }

            /* Amélioration visuelle pour les formulaires inline */
            form {
                display: inline-block;
                width: 100%;
            }

            /* Couleurs des icônes dans les statistiques */
            .text-center i.fa-3x.text-muted {
                background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
        </style>
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user me-2"></i>
                Profil de {{ $user->name }}
            </h2>
            <div>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-1"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour à la liste
                </a>
            </div>
        </div>

        <div class="row">
            {{-- Informations principales --}}
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user-circle me-2"></i>
                            Informations personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small">
                                        <i class="fas fa-user me-2"></i>Nom complet
                                    </label>
                                    <p class="fs-5 fw-semibold mb-0">{{ $user->name }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small">
                                        <i class="fas fa-envelope me-2"></i>Adresse email
                                    </label>
                                    <p class="fs-5 mb-0">
                                        <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                            {{ $user->email }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small">
                                        <i class="fas fa-user-tag me-2"></i>Rôle
                                    </label>
                                    <p class="fs-5 mb-0">
                                        @switch($user->role)
                                            @case('admin')
                                                <span class="badge bg-danger fs-6">
                                                    <i class="fas fa-user-shield me-1"></i> Administrateur
                                                </span>
                                            @break

                                            @case('manager')
                                                <span class="badge bg-warning fs-6">
                                                    <i class="fas fa-user-tie me-1"></i> Manager
                                                </span>
                                            @break

                                            @case('testeur_junior')
                                                <span class="badge bg-secondary fs-6">
                                                    <i class="fas fa-user-graduate me-1"></i> Testeur Junior
                                                </span>
                                            @break

                                            @default
                                                <span class="badge bg-primary fs-6">
                                                    <i class="fas fa-user me-1"></i> {{ ucfirst($user->role) }}
                                                </span>
                                        @endswitch
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small">
                                        <i class="fas fa-toggle-on me-2"></i>Statut du compte
                                    </label>
                                    <p class="fs-5 mb-0">
                                        @if ($user->is_active)
                                            <span class="badge bg-success fs-6">
                                                <i class="fas fa-check-circle me-1"></i> Actif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary fs-6">
                                                <i class="fas fa-ban me-1"></i> Inactif
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small">
                                        <i class="fas fa-calendar-plus me-2"></i>Date de création
                                    </label>
                                    <p class="mb-0">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="text-muted small">
                                        <i class="fas fa-calendar-edit me-2"></i>Dernière modification
                                    </label>
                                    <p class="mb-0">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions rapides --}}
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Actions rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            {{-- Modifier --}}
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>
                                Modifier les informations
                            </a>

                            {{-- Toggle Status --}}
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn {{ $user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }} w-100"
                                        onclick="return confirm('Confirmer le changement de statut ?')">
                                        <i
                                            class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }} me-2"></i>
                                        {{ $user->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
                                    </button>
                                </form>
                            @endif

                            {{-- Supprimer --}}
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                        <i class="fas fa-trash-alt me-2"></i>
                                        Supprimer l'utilisateur
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- Avertissement pour son propre compte --}}
                        @if ($user->id === auth()->id())
                            <div class="alert alert-warning mt-3 mb-0">
                                <small>
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Vous consultez votre propre profil. Certaines actions sont limitées pour des raisons
                                    de sécurité.
                                </small>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Statistiques personnelles --}}
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            Statistiques
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-12 mb-3">
                                <div class="border-bottom pb-2">
                                    <h6 class="text-muted">Ancienneté</h6>
                                    <p class="mb-0 fw-bold">
                                        {{ $user->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="border-bottom pb-2">
                                    <h6 class="text-muted">Dernière activité</h6>
                                    <p class="mb-0 fw-bold">
                                        {{ $user->updated_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-12">
                                <h6 class="text-muted">ID Utilisateur</h6>
                                <p class="mb-0 fw-bold">#{{ $user->id }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Historique des activités (section future) --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            Historique des activités
                            <small class="text-muted">(Fonctionnalité à venir)</small>
                        </h5>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                        <p class="text-muted">
                            L'historique des activités de l'utilisateur sera affiché ici prochainement.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
