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
            }

            /* Header avec gradient warning pour l'édition */
            .card-header {
                background: var(--warning-gradient) !important;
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
                background: var(--warning-gradient);
                opacity: 0.9;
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

            /* Labels avec icônes */
            .form-label {
                font-weight: 600;
                color: #495057;
                margin-bottom: 0.75rem;
                font-size: 0.95rem;
            }

            .form-label i {
                color: #6c757d;
                margin-right: 0.5rem;
            }

            .text-danger {
                color: #dc3545 !important;
            }

            /* Inputs modernes */
            .form-control,
            .form-select {
                border: 2px solid #e9ecef;
                border-radius: 12px;
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
                transition: all 0.3s ease;
                background: rgba(255, 255, 255, 0.8);
            }

            .form-control:focus,
            .form-select:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
                background: rgba(255, 255, 255, 1);
            }

            .form-control:hover,
            .form-select:hover {
                border-color: #adb5bd;
            }

            /* Placeholder styling */
            .form-control::placeholder {
                color: #adb5bd;
                font-style: italic;
            }

            /* États d'erreur */
            .form-control.is-invalid,
            .form-select.is-invalid {
                border-color: #dc3545;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
            }

            .invalid-feedback {
                display: block;
                color: #dc3545;
                font-size: 0.875rem;
                margin-top: 0.5rem;
                font-weight: 500;
            }

            /* Checkbox moderne */
            .form-check {
                padding: 1rem;
                background: var(--light-gradient);
                border-radius: 12px;
                margin-bottom: 0.5rem;
            }

            .form-check-input {
                width: 1.2em;
                height: 1.2em;
                margin-top: 0.125em;
                border: 2px solid #6c757d;
                border-radius: 4px;
            }

            .form-check-input:checked {
                background: var(--success-gradient);
                border-color: transparent;
            }

            .form-check-input:focus {
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
            }

            .form-check-input:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .form-check-label {
                font-weight: 500;
                color: #495057;
                margin-left: 0.5rem;
            }

            .form-text {
                color: #6c757d;
                font-size: 0.85rem;
                margin-top: 0.5rem;
            }

            .form-text.text-warning {
                color: #856404 !important;
                background: rgba(255, 193, 7, 0.1);
                padding: 0.5rem;
                border-radius: 6px;
                border-left: 3px solid #ffc107;
            }

            /* Card d'informations supplémentaires */
            .card.bg-light {
                background: var(--light-gradient) !important;
                border: 1px solid #e9ecef;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            .card.bg-light .card-body {
                padding: 1.25rem;
            }

            .card.bg-light .card-title {
                color: #495057;
                font-size: 1rem;
                font-weight: 600;
                margin-bottom: 1rem;
            }

            .card.bg-light .card-title i {
                color: #6c757d;
            }

            /* Boutons modernes */
            .btn {
                border-radius: 10px;
                padding: 0.6rem 1.5rem;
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

            /* Bouton Warning pour l'édition */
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

            .btn-info {
                background: var(--info-gradient);
                border: none;
                color: white;
            }

            .btn-info:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(79, 172, 254, 0.3);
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

            /* Groupe de boutons */
            .d-flex.gap-2 {
                gap: 1rem;
            }

            /* Boutons de navigation en haut */
            .d-flex.justify-content-between .btn {
                margin-left: 0.5rem;
            }

            .d-flex.justify-content-between .btn:first-of-type {
                margin-left: 0;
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
                }

                .d-flex.justify-content-between .btn {
                    align-self: flex-start;
                    margin: 0;
                }

                .d-flex.gap-2 {
                    flex-direction: column;
                    gap: 0.5rem;
                }

                .btn {
                    width: 100%;
                    text-align: center;
                }

                .row .col-md-6 {
                    margin-bottom: 0.5rem;
                }
            }

            /* États de focus améliorés */
            .form-control:focus,
            .form-select:focus,
            .form-check-input:focus {
                outline: none;
            }

            /* Amélioration de l'accessibilité */
            .form-label {
                cursor: pointer;
            }

            /* Spacing amélioré */
            .mb-3 {
                margin-bottom: 1.25rem;
            }

            .mb-4 {
                margin-bottom: 1.5rem;
            }

            /* Card header icons */
            .card-header i {
                font-size: 1.1rem;
            }

            /* Hover effects sur les inputs */
            .form-control:not(:focus):hover,
            .form-select:not(:focus):hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            }

            /* Style pour les messages d'aide */
            .form-text.text-muted {
                font-style: italic;
                background: rgba(108, 117, 125, 0.05);
                padding: 0.5rem;
                border-radius: 6px;
                border-left: 3px solid #6c757d;
            }

            /* Style spécifique pour les informations du compte */
            .card.bg-light small.text-muted {
                display: block;
                line-height: 1.5;
            }

            .card.bg-light small.text-muted strong {
                color: #495057;
            }
        </style>
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user-edit me-2"></i>
                Modifier l'utilisateur : {{ $user->name }}
            </h2>
            <div>
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info me-2">
                    <i class="fas fa-eye me-1"></i>
                    Voir les détails
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour à la liste
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Modifier les informations
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Nom --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-2"></i>
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $user->name) }}" required
                                    autocomplete="name">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>
                                    Adresse email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $user->email) }}" required
                                    autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Rôle --}}
                            <div class="mb-3">
                                <label for="role" class="form-label">
                                    <i class="fas fa-user-tag me-2"></i>
                                    Rôle <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role"
                                    name="role" required>
                                    <option value="">Sélectionnez un rôle</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                        Administrateur
                                    </option>
                                    <option value="manager"
                                        {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                                        Manager
                                    </option>
                                    <option value="testeur_junior"
                                        {{ old('role', $user->role) == 'testeur_junior' ? 'selected' : '' }}>
                                        Testeur Junior
                                    </option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Nouveau mot de passe --}}
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>
                                    Nouveau mot de passe
                                    <small class="text-muted">(Laissez vide pour ne pas changer)</small>
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" autocomplete="new-password"
                                    placeholder="Minimum 8 caractères">
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Confirmation nouveau mot de passe --}}
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-lock me-2"></i>
                                    Confirmer le nouveau mot de passe
                                </label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" autocomplete="new-password"
                                    placeholder="Confirmez le nouveau mot de passe">
                            </div>

                            {{-- Statut --}}
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                        value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        <i class="fas fa-toggle-on me-2"></i>
                                        Compte actif
                                    </label>
                                </div>
                                @if ($user->id === auth()->id())
                                    <small class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Vous ne pouvez pas modifier le statut de votre propre compte
                                    </small>
                                @else
                                    <small class="form-text text-muted">
                                        Si décoché, l'utilisateur ne pourra pas se connecter
                                    </small>
                                @endif
                            </div>

                            {{-- Informations supplémentaires --}}
                            <div class="mb-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Informations du compte
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted">
                                                    <strong>Créé le :</strong>
                                                    {{ $user->created_at->format('d/m/Y à H:i') }}
                                                </small>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted">
                                                    <strong>Dernière modification :</strong>
                                                    {{ $user->updated_at->format('d/m/Y à H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons --}}
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i>
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
