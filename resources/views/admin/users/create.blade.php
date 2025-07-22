<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
        <style>
            /* CSS pour le formulaire de création d'utilisateur */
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

            .card-header {
                background: var(--success-gradient) !important;
                border: none;
                padding: 1.5rem;
                position: relative;
            }

            .card-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: var(--success-gradient);
                opacity: 0.9;
            }

            .card-header * {
                position: relative;
                z-index: 2;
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

            .btn-success {
                background: var(--success-gradient);
                border: none;
                color: white;
            }

            .btn-success:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(17, 153, 142, 0.3);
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

            /* Select avec icônes (simulé) */
            .form-select option {
                padding: 0.5rem;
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
                }

                .d-flex.gap-2 {
                    flex-direction: column;
                    gap: 0.5rem;
                }

                .btn {
                    width: 100%;
                    text-align: center;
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
