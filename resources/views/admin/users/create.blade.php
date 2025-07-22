<x-app-layout>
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

            /* En-tête de page */
            .container h2 {
                color: var(--gray-900);
                font-weight: 700;
                font-size: 1.7rem;
                margin-bottom: 0;
                margin-left: 13px;
                display: flex;
                align-items: center;
            }

            .container h2 i {
                color: var(--primary-color);
            }

            /* Carte principale */
            .card {
                border: 1px solid var(--gray-200);
                border-radius: var(--radius-xl);
                background: white;
                box-shadow: var(--shadow-lg);
                overflow: hidden;
                transition: all 0.2s ease-in-out;
            }

            .card:hover {
                box-shadow: var(--shadow-xl);
            }

            /* En-tête de carte */
            .card-header {
                background: var(--primary-light) !important;
                border-bottom: none;
                padding: 1.5rem;
                position: relative;
            }

            .card-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--primary-gradient);
            }

            .card-header h5 {
                color: white;
                font-weight: 600;
                font-size: 1.25rem;
                margin: 0;
                display: flex;
                align-items: center;
            }

            .card-header h5 i {
                color: rgba(255, 255, 255, 0.9);
            }

            /* Corps de carte */
            .card-body {
                padding: 2rem;
                background: white;
            }

            /* Formulaire */
            .form-label {
                color: var(--gray-700);
                font-weight: 600;
                font-size: 0.875rem;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
            }

            .form-label i {
                color: var(--primary-color);
                width: 16px;
            }

            .form-label .text-danger {
                color: var(--danger-color) !important;
            }

            /* Champs de formulaire */
            .form-control,
            .form-select {
                border: 2px solid var(--gray-200);
                border-radius: var(--radius);
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
                transition: all 0.15s ease-in-out;
                background: white;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgb(37 99 235 / 0.1);
                outline: none;
            }

            .form-control::placeholder {
                color: var(--gray-400);
            }

            /* États de validation */
            .form-control.is-invalid,
            .form-select.is-invalid {
                border-color: var(--danger-color);
            }

            .form-control.is-invalid:focus,
            .form-select.is-invalid:focus {
                border-color: var(--danger-color);
                box-shadow: 0 0 0 3px rgb(220 38 38 / 0.1);
            }

            .invalid-feedback {
                color: var(--danger-color);
                font-size: 0.875rem;
                margin-top: 0.5rem;
                display: block;
            }

            /* Cases à cocher */
            .form-check {
                padding-left: 0;
                margin-bottom: 0.5rem;
            }

            .form-check-input {
                border: 2px solid var(--gray-300);
                border-radius: var(--radius-sm);
                width: 1.125rem;
                height: 1.125rem;
                margin-top: 0;
                margin-right: 0.75rem;
                transition: all 0.15s ease-in-out;
            }

            .form-check-input:checked {
                background-color: var(--success-color);
                border-color: var(--success-color);
            }

            .form-check-input:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgb(37 99 235 / 0.1);
            }

            .form-check-label {
                color: var(--gray-700);
                font-weight: 500;
                font-size: 0.875rem;
                cursor: pointer;
                display: flex;
                align-items: center;
            }

            .form-check-label i {
                color: var(--success-color);
            }

            /* Texte d'aide */
            .form-text {
                color: var(--gray-500) !important;
                font-size: 0.75rem;
                margin-top: 0.375rem;
            }

            /* Boutons */
            .btn {
                border-radius: var(--radius);
                padding: 0.75rem 1.5rem;
                font-weight: 500;
                font-size: 0.875rem;
                transition: all 0.15s ease-in-out;
                border: 2px solid transparent;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                text-decoration: none;
                cursor: pointer;
            }

            .btn:hover {
                transform: translateY(-1px);
                text-decoration: none;
            }

            .btn:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgb(0 0 0 / 0.1);
            }

            /* Bouton principal (succès) */
            .btn-success {
                background: #320082 ;
                color: white;
                border-color: #667eea;
            }

            .btn-success:hover {
                background:#667eea;
                border-color: #667eea;
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-success:focus {
                box-shadow: 0 0 0 3px rgb(5 150 105 / 0.2);
            }

            /* Bouton secondaire */
            .btn-secondary {
                background: var(--secondary-color);
                color: white;
                border-color: var(--secondary-color);
            }

            .btn-secondary:hover {
                background: var(--secondary-dark);
                border-color: var(--secondary-dark);
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-secondary:focus {
                box-shadow: 0 0 0 3px rgb(100 116 139 / 0.2);
            }

            /* Groupe de boutons */
            .gap-2 {
                gap: 0.5rem !important;
            }

            /* Options de select avec icônes */
            .form-select option {
                padding: 0.5rem;
            }

            /* Responsiveness */
            @media (max-width: 768px) {
                .container {
                    padding: 1rem 0.5rem;
                }

                .container h2 {
                    font-size: 1.5rem;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                    margin-bottom: 1rem;
                }

                .card-body {
                    padding: 1.5rem;
                }

                .card-header {
                    padding: 1rem;
                }

                .btn {
                    padding: 0.625rem 1.25rem;
                    font-size: 0.8125rem;
                }

                .d-flex.justify-content-end {
                    flex-direction: column;
                }

                .gap-2 {
                    gap: 0.75rem !important;
                }
            }

            @media (max-width: 576px) {
                .card-body {
                    padding: 1rem;
                }

                .card-header {
                    padding: 0.75rem;
                }

                .card-header h5 {
                    font-size: 1rem;
                }

                .container h2 {
                    font-size: 1.25rem;
                }

                .form-control,
                .form-select {
                    padding: 0.625rem 0.875rem;
                }
            }

            /* Animation pour les champs en focus */
            .form-control:focus,
            .form-select:focus {
                animation: focusGlow 0.3s ease-in-out;
            }

            @keyframes focusGlow {
                0% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.02);
                }

                100% {
                    transform: scale(1);
                }
            }

            /* Style pour les messages de validation */
            .invalid-feedback {
                animation: slideDown 0.3s ease-in-out;
            }

            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user-plus me-2"></i>
                Créer un nouvel utilisateur
            </h2>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la liste
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>
                            Informations du nouvel utilisateur
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.users.store') }}">
                            @csrf

                            {{-- Nom --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-2"></i>
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required
                                    autocomplete="name" placeholder="Entrez le nom complet">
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
                                    id="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" placeholder="exemple@email.com">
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
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                        <i class="fas fa-user-shield"></i> Administrateur
                                    </option>
                                    <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>
                                        <i class="fas fa-user-tie"></i> Manager
                                    </option>
                                    <option value="testeur_junior"
                                        {{ old('role') == 'testeur_junior' ? 'selected' : '' }}>
                                        <i class="fas fa-user-graduate"></i> Testeur Junior
                                    </option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Mot de passe --}}
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>
                                    Mot de passe <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required autocomplete="new-password"
                                    placeholder="Minimum 8 caractères">
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Confirmation mot de passe --}}
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-lock me-2"></i>
                                    Confirmer le mot de passe <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" required autocomplete="new-password"
                                    placeholder="Confirmez le mot de passe">
                            </div>

                            {{-- Statut --}}
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                        value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        <i class="fas fa-toggle-on me-2"></i>
                                        Compte actif
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Si décoché, l'utilisateur ne pourra pas se connecter
                                </small>
                            </div>

                            {{-- Boutons --}}
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i>
                                    Créer l'utilisateur
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
