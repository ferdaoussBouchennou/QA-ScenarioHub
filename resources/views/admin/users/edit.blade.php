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
            .page-header {
                color: var(--gray-900);
                font-weight: 700;
                font-size: 1.7rem;
                margin-bottom: 0;
                display: flex;
                align-items: center;
            }

            .page-header i {
                color: var(--primary-color);
            }

            /* Carte principale (profile-card) */
            .profile-card {
                border: 1px solid var(--gray-200);
                border-radius: var(--radius-xl);
                background: white;
                box-shadow: var(--shadow-lg);
                overflow: hidden;
                transition: all 0.2s ease-in-out;
            }

            .profile-card:hover {
                box-shadow: var(--shadow-xl);
            }

            /* En-tête de carte */
            .profile-card .card-header {
                background: var(--primary-light) !important;
                border-bottom: none;
                padding: 1.5rem;
                position: relative;
            }

            .profile-card .card-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--primary-gradient);
            }

            .profile-card .card-header h5 {
                color: white;
                font-weight: 600;
                font-size: 1.25rem;
                margin: 0;
                display: flex;
                align-items: center;
            }

            .profile-card .card-header h5 i {
                color: rgba(255, 255, 255, 0.9);
            }

            /* Corps de carte */
            .profile-card .card-body {
                padding: 2rem;
                background: white;
            }

            /* Groupes de formulaire modernes */
            .form-group-modern {
                margin-bottom: 1.5rem;
            }

            /* Labels modernes */
            .form-label-modern {
                color: var(--gray-700);
                font-weight: 600;
                font-size: 0.875rem;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
            }

            .form-label-modern i {
                color: var(--primary-color);
                width: 16px;
                margin-right: 0.5rem;
            }

            .form-label-modern .text-danger {
                color: var(--danger-color) !important;
            }

            /* Champs de formulaire modernes */
            .form-control-modern,
            .form-select-modern {
                border: 2px solid var(--gray-200);
                border-radius: var(--radius);
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
                transition: all 0.15s ease-in-out;
                background: white;
                width: 100%;
            }

            .form-control-modern:focus,
            .form-select-modern:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgb(37 99 235 / 0.1);
                outline: none;
            }

            .form-control-modern::placeholder {
                color: var(--gray-400);
            }

            /* États de validation */
            .form-control-modern.is-invalid,
            .form-select-modern.is-invalid {
                border-color: var(--danger-color);
            }

            .form-control-modern.is-invalid:focus,
            .form-select-modern.is-invalid:focus {
                border-color: var(--danger-color);
                box-shadow: 0 0 0 3px rgb(220 38 38 / 0.1);
            }

            .invalid-feedback {
                color: var(--danger-color);
                font-size: 0.875rem;
                margin-top: 0.5rem;
                display: block;
            }

            /* Cases à cocher modernes */
            .form-check-modern {
                padding-left: 0;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
            }

            .form-check-input-modern {
                border: 2px solid var(--gray-300);
                border-radius: var(--radius-sm);
                width: 1.125rem;
                height: 1.125rem;
                margin-top: 0;
                margin-right: 0.75rem;
                transition: all 0.15s ease-in-out;
            }

            .form-check-input-modern:checked {
                background-color: var(--success-color);
                border-color: var(--success-color);
            }

            .form-check-input-modern:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgb(37 99 235 / 0.1);
            }

            .form-check-label-modern {
                color: var(--gray-700);
                font-weight: 500;
                font-size: 0.875rem;
                cursor: pointer;
                display: flex;
                align-items: center;
            }

            .form-check-label-modern i {
                color: #059669 !important;
                margin-right: 0.5rem;
            }

            /* Texte d'aide */
            .help-text {
                color: var(--gray-500) !important;
                font-size: 0.75rem;
                margin-top: 0.375rem;
            }

            /* Alerte d'avertissement */
            .warning-alert {
                background: #fef3cd;
                border: 1px solid #faebcc;
                border-radius: var(--radius);
                padding: 0.75rem;
                margin-top: 0.5rem;
                color: #856404;
                font-size: 0.875rem;
                display: flex;
                align-items: center;
            }

            .warning-alert i {
                color: #f0ad4e;
                margin-right: 0.5rem;
            }

            /* Carte d'informations */
            .info-card {
                background: var(--gray-50);
                border: 1px solid var(--gray-200);
                border-radius: var(--radius);
                padding: 1rem;
                margin-top: 0.5rem;
            }

            .info-card h6 {
                color: var(--gray-700);
                font-weight: 600;
                margin-bottom: 0.75rem;
                display: flex;
                align-items: center;
            }

            .info-card h6 i {
                color: var(--info-color);
                margin-right: 0.5rem;
            }

            .info-card small {
                color: var(--gray-600);
            }

            /* Boutons modernes */
            .btn-modern {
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

            .btn-modern:hover {
                transform: translateY(-1px);
                text-decoration: none;
            }

            .btn-modern:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgb(0 0 0 / 0.1);
            }

            /* Bouton warning (principal pour edit) */
            .btn-warning-modern {
                background: #320082;
                color: white;
                border-color: #667eea;
            }

            .btn-warning-modern:hover {
                background: #667eea;
                border-color: #667eea;
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-warning-modern:focus {
                box-shadow: 0 0 0 3px rgb(240 173 78 / 0.2);
            }

            /* Bouton secondaire */
            .btn-secondary-modern {
                background: var(--secondary-color);
                color: white;
                border-color: var(--secondary-color);
            }

            .btn-secondary-modern:hover {
                background: var(--secondary-dark);
                border-color: var(--secondary-dark);
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-secondary-modern:focus {
                box-shadow: 0 0 0 3px rgb(100 116 139 / 0.2);
            }

            /* Bouton info */
            .btn-info-modern {
                background: var(--info-color);
                color: white;
                border-color: var(--info-color);
            }

            .btn-info-modern:hover {
                background: var(--info-light);
                border-color: var(--info-light);
                color: white;
                box-shadow: var(--shadow-md);
            }

            .btn-info-modern:focus {
                box-shadow: 0 0 0 3px rgb(17 8 178 / 0.2);
            }

            /* Actions de formulaire */
            .form-actions {
                display: flex;
                justify-content: flex-end;
                gap: 0.5rem;
                margin-top: 2rem;
                padding-top: 1.5rem;
                border-top: 1px solid var(--gray-200);
            }

            /* Responsiveness */
            @media (max-width: 768px) {
                .container {
                    padding: 1rem 0.5rem;
                }

                .page-header {
                    font-size: 1.5rem;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                    margin-bottom: 1rem;
                }

                .profile-card .card-body {
                    padding: 1.5rem;
                }

                .profile-card .card-header {
                    padding: 1rem;
                }

                .btn-modern {
                    padding: 0.625rem 1.25rem;
                    font-size: 0.8125rem;
                }

                .d-flex.justify-content-between {
                    flex-direction: column;
                    gap: 1rem;
                }

                .d-flex.gap-2 {
                    gap: 0.75rem !important;
                    flex-direction: column;
                }

                .form-actions {
                    flex-direction: column;
                    gap: 0.75rem;
                }
            }

            @media (max-width: 576px) {
                .profile-card .card-body {
                    padding: 1rem;
                }

                .profile-card .card-header {
                    padding: 0.75rem;
                }

                .profile-card .card-header h5 {
                    font-size: 1rem;
                }

                .page-header {
                    font-size: 1.25rem;
                }

                .form-control-modern,
                .form-select-modern {
                    padding: 0.625rem 0.875rem;
                }
            }

            /* Animation pour les champs en focus */
            .form-control-modern:focus,
            .form-select-modern:focus {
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

            /* Animation pour la carte d'alerte */
            .warning-alert {
                animation: slideIn 0.3s ease-in-out;
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateX(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
        </style>
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="page-header">
                <i class="fas fa-user-edit me-3"></i>
                Modifier l'utilisateur : {{ $user->name }}
            </h1>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-modern btn-info-modern">
                    <i class="fas fa-eye"></i>
                    Voir les détails
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-modern btn-secondary-modern">
                    <i class="fas fa-arrow-left"></i>
                    Retour à la liste
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-edit me-2"></i>
                            Modifier les informations
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Nom --}}
                            <div class="form-group-modern">
                                <label for="name" class="form-label-modern">
                                    <i class="fas fa-user"></i>
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control-modern @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $user->name) }}" required
                                    autocomplete="name" placeholder="Entrez le nom complet">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="form-group-modern">
                                <label for="email" class="form-label-modern">
                                    <i class="fas fa-envelope"></i>
                                    Adresse email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control-modern @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $user->email) }}" required
                                    autocomplete="email" placeholder="nom@exemple.com">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Rôle --}}
                            <div class="form-group-modern">
                                <label for="role" class="form-label-modern">
                                    <i class="fas fa-user-tag"></i>
                                    Rôle <span class="text-danger">*</span>
                                </label>
                                <select class="form-select-modern @error('role') is-invalid @enderror" id="role"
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
                            <div class="form-group-modern">
                                <label for="password" class="form-label-modern">
                                    <i class="fas fa-lock"></i>
                                    Nouveau mot de passe
                                </label>
                                <input type="password"
                                    class="form-control-modern @error('password') is-invalid @enderror" id="password"
                                    name="password" autocomplete="new-password" placeholder="Minimum 8 caractères">
                                <div class="help-text">Laissez vide pour ne pas changer le mot de passe</div>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Confirmation nouveau mot de passe --}}
                            <div class="form-group-modern">
                                <label for="password_confirmation" class="form-label-modern">
                                    <i class="fas fa-lock"></i>
                                    Confirmer le nouveau mot de passe
                                </label>
                                <input type="password" class="form-control-modern" id="password_confirmation"
                                    name="password_confirmation" autocomplete="new-password"
                                    placeholder="Confirmez le nouveau mot de passe">
                            </div>

                            {{-- Statut --}}
                            <div class="form-group-modern">
                                <div class="form-check-modern">
                                    <input class="form-check-input-modern" type="checkbox" id="is_active"
                                        name="is_active" value="1"
                                        {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    <label class="form-check-label-modern" for="is_active">
                                        <i class="fas fa-toggle-on me-2"></i>
                                        Compte actif
                                    </label>
                                </div>
                                @if ($user->id === auth()->id())
                                    <div class="warning-alert">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Vous ne pouvez pas modifier le statut de votre propre compte
                                    </div>
                                @else
                                    <div class="help-text">
                                        Si décoché, l'utilisateur ne pourra pas se connecter
                                    </div>
                                @endif
                            </div>

                            {{-- Informations supplémentaires --}}
                            <div class="form-group-modern">
                                <div class="info-card">
                                    <h6>
                                        <i class="fas fa-info-circle"></i>
                                        Informations du compte
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <small>
                                                <strong>Créé le :</strong>
                                                {{ $user->created_at->format('d/m/Y à H:i') }}
                                            </small>
                                        </div>
                                        <div class="col-md-6">
                                            <small>
                                                <strong>Dernière modification :</strong>
                                                {{ $user->updated_at->format('d/m/Y à H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons d'action --}}
                            <div class="form-actions">
                                <a href="{{ route('admin.users.index') }}"
                                    class="btn btn-modern btn-secondary-modern">
                                    <i class="fas fa-times"></i>
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-modern btn-warning-modern">
                                    <i class="fas fa-save"></i>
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
