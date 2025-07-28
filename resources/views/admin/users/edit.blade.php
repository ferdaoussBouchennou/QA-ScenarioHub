<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_create.css') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-user-edit me-3"></i>
                    Modifier l'utilisateur : {{ $user->name }}
                </h1>
                <div class="header-actions">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-modern ">
                        <i class="fas fa-eye me-2"></i>
                        Voir les détails
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-modern btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            {{-- Messages de validation globaux --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Erreurs de validation</strong>
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Formulaire principal --}}
            <div class="row">
                <div class="col-lg-8">
                    <div class="card main-card shadow-lg">
                        <div class="card-body">
                            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" id="userForm" novalidate>
                                @csrf
                                @method('PUT')

                                {{-- Informations personnelles --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-user me-2"></i>
                                            Informations personnelles
                                        </h3>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    id="name" name="name" value="{{ old('name', $user->name) }}"
                                                    placeholder="Nom complet" required maxlength="255">
                                                <label for="name" class="required">Nom complet</label>
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">
                                                    <span id="name-counter">{{ strlen(old('name', $user->name)) }}</span>/255 caractères
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    id="email" name="email" value="{{ old('email', $user->email) }}"
                                                    placeholder="Adresse email" required>
                                                <label for="email" class="required">Adresse email</label>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Format: exemple@domaine.com</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                @if ($user->role === 'testeur_junior')
                                                    <select class="form-select @error('role') is-invalid @enderror"
                                                        id="role" name="role" required>
                                                        <option value="">Choisir...</option>
                                                        <option value="testeur_junior"
                                                            {{ old('role', $user->role) == 'testeur_junior' ? 'selected' : '' }}>
                                                            Testeur Junior
                                                        </option>
                                                        <option value="manager"
                                                            {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                                                            Manager
                                                        </option>
                                                    </select>
                                                    <label for="role" class="required">Rôle</label>
                                                    @error('role')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text" id="role-info"></div>
                                                @else
                                                    <input type="text" class="form-control" 
                                                        value="{{ $user->role == 'admin' ? 'Administrateur' : ($user->role == 'manager' ? 'Manager' : 'Testeur Junior') }}" 
                                                        disabled>
                                                    <label for="role_display">Rôle</label>
                                                    <input type="hidden" name="role" value="{{ $user->role }}">
                                                    <div class="form-text text-warning">
                                                        <i class="fas fa-info-circle me-1"></i>
                                                        Le rôle ne peut pas être modifié pour un {{ $user->role }}.
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text"
                                                    class="form-control @error('department') is-invalid @enderror"
                                                    id="department" name="department" value="{{ old('department', $user->department) }}"
                                                    placeholder="Département" maxlength="100">
                                                <label for="department">Département</label>
                                                @error('department')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Optionnel - Service/Équipe</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Sécurité et accès --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-shield-alt me-2"></i>
                                            Sécurité et accès
                                        </h3>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    id="password" name="password"
                                                    placeholder="Nouveau mot de passe" minlength="8">
                                                <label for="password">Nouveau mot de passe</label>
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">
                                                    Laissez vide pour ne pas changer le mot de passe
                                                    <span id="password-strength"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="password"
                                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                                    id="password_confirmation" name="password_confirmation"
                                                    placeholder="Confirmer le nouveau mot de passe">
                                                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                                                @error('password_confirmation')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text" id="password-match"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_active" 
                                                name="is_active" value="1" 
                                                {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                <strong>Compte actif</strong>
                                            </label>
                                            @if ($user->id === auth()->id())
                                                <div class="form-text text-warning">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    Vous ne pouvez pas modifier le statut de votre propre compte
                                                </div>
                                            @else
                                                <div class="form-text">Si décoché, l'utilisateur ne pourra pas se connecter</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Informations supplémentaires --}}
                                <div class="form-section">
                                    <div class="section-header mb-4">
                                        <h3 class="section-title">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Informations supplémentaires
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-floating">
                                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                id="notes" name="notes" style="min-height: 100px" 
                                                placeholder="Notes administratives..." maxlength="500">{{ old('notes', $user->notes) }}</textarea>
                                            <label for="notes">Notes administratives</label>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                <span id="notes-counter">{{ strlen(old('notes', $user->notes ?? '')) }}</span>/500 caractères - Optionnel
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Informations du compte --}}
                                    <div class="mb-4">
                                        <div class="alert alert-info">
                                            <h6 class="alert-heading">
                                                <i class="fas fa-clock me-2"></i>
                                                Informations du compte
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6">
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
                                </div>

                                {{-- Boutons d'action --}}
                                <div class="form-actions d-flex justify-content-end gap-3 pt-4 border-top">
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <span class="spinner-border spinner-border-sm me-2" style="display: none;"></span>
                                        <i class="fas fa-save me-2"></i>Mettre à jour l'utilisateur
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Aide et conseils --}}
                <div class="col-lg-4">
                    <div class="card info-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-lightbulb me-2 text-warning"></i>
                                Conseils & Aide
                            </h5>
                            <div class="help-content">
                                <div class="help-item">
                                    <h6><i class="fas fa-user me-2"></i>Modification du profil</h6>
                                    <p class="small text-muted">
                                        Vous pouvez modifier les informations de base de l'utilisateur. Certains champs peuvent être restreints selon votre niveau d'accès.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-user-tag me-2"></i>Rôles disponibles</h6>
                                    <p class="small text-muted">
                                        <strong>Admin:</strong> Accès complet au système<br>
                                        <strong>Manager:</strong> Gestion des projets et testeurs<br>
                                        <strong>Testeur Junior:</strong> Exécution des tests
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-lock me-2"></i>Changement de mot de passe</h6>
                                    <p class="small text-muted">
                                        Laissez les champs vides si vous ne souhaitez pas modifier le mot de passe. Si vous le changez, assurez-vous qu'il respecte les critères de sécurité.
                                    </p>
                                </div>

                                <div class="help-item">
                                    <h6><i class="fas fa-shield-alt me-2"></i>Statut du compte</h6>
                                    <p class="small text-muted">
                                        Un compte inactif ne peut pas se connecter au système. Vous ne pouvez pas désactiver votre propre compte.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript pour les fonctionnalités interactives --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments du DOM
            const elements = {
                form: document.getElementById('userForm'),
                nameInput: document.getElementById('name'),
                nameCounter: document.getElementById('name-counter'),
                emailInput: document.getElementById('email'),
                roleSelect: document.getElementById('role'),
                roleInfo: document.getElementById('role-info'),
                passwordInput: document.getElementById('password'),
                passwordConfirmInput: document.getElementById('password_confirmation'),
                passwordStrength: document.getElementById('password-strength'),
                passwordMatch: document.getElementById('password-match'),
                notesInput: document.getElementById('notes'),
                notesCounter: document.getElementById('notes-counter'),
                submitBtn: document.getElementById('submit-btn')
            };

            // Initialisation
            init();

            function init() {
                setupCharacterCounters();
                setupRoleInfo();
                setupPasswordValidation();
                setupFormValidation();
                setupEmailValidation();
            }

            // Compteurs de caractères
            function setupCharacterCounters() {
                if (elements.nameInput && elements.nameCounter) {
                    elements.nameInput.addEventListener('input', function() {
                        elements.nameCounter.textContent = this.value.length;
                    });
                }

                if (elements.notesInput && elements.notesCounter) {
                    elements.notesInput.addEventListener('input', function() {
                        elements.notesCounter.textContent = this.value.length;
                    });
                }
            }

            // Informations sur les rôles
            function setupRoleInfo() {
                if (elements.roleSelect && elements.roleInfo) {
                    elements.roleSelect.addEventListener('change', function() {
                        const roleDescriptions = {
                            'admin': 'Accès complet au système',
                            'manager': 'Gestion des projets et équipes',
                            'testeur_junior': 'Exécution des tests'
                        };
                        
                        const description = roleDescriptions[this.value] || '';
                        elements.roleInfo.innerHTML = description;
                    });
                    
                    // Trigger initial update
                    if (elements.roleSelect.value) {
                        elements.roleSelect.dispatchEvent(new Event('change'));
                    }
                }
            }

            // Validation du mot de passe (optionnel pour modification)
            function setupPasswordValidation() {
                if (elements.passwordInput && elements.passwordStrength) {
                    elements.passwordInput.addEventListener('input', function() {
                        const password = this.value;
                        if (password.length > 0) {
                            const strength = getPasswordStrength(password);
                            displayPasswordStrength(strength);
                        } else {
                            elements.passwordStrength.innerHTML = '';
                        }
                        validatePasswordMatch();
                    });
                }

                if (elements.passwordConfirmInput) {
                    elements.passwordConfirmInput.addEventListener('input', validatePasswordMatch);
                }
            }

            function getPasswordStrength(password) {
                let score = 0;
                const checks = {
                    length: password.length >= 8,
                    lowercase: /[a-z]/.test(password),
                    uppercase: /[A-Z]/.test(password),
                    numbers: /\d/.test(password),
                    special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
                };

                score = Object.values(checks).filter(Boolean).length;

                if (score < 2) return { level: 'weak', text: 'Faible', color: 'danger' };
                if (score < 4) return { level: 'medium', text: 'Moyen', color: 'warning' };
                return { level: 'strong', text: 'Fort', color: 'success' };
            }

            function displayPasswordStrength(strength) {
                if (elements.passwordStrength) {
                    elements.passwordStrength.innerHTML = 
                        ` - <span class="text-${strength.color}"><i class="fas fa-shield-alt me-1"></i>${strength.text}</span>`;
                }
            }

            function validatePasswordMatch() {
                if (elements.passwordInput && elements.passwordConfirmInput && elements.passwordMatch) {
                    const password = elements.passwordInput.value;
                    const confirm = elements.passwordConfirmInput.value;
                    
                    if (confirm === '' && password === '') {
                        elements.passwordMatch.innerHTML = '';
                        return;
                    }
                    
                    if (password === confirm) {
                        elements.passwordMatch.innerHTML = 
                            '<span class="text-success"><i class="fas fa-check me-1"></i>Les mots de passe correspondent</span>';
                        elements.passwordConfirmInput.classList.remove('is-invalid');
                        elements.passwordConfirmInput.classList.add('is-valid');
                    } else {
                        elements.passwordMatch.innerHTML = 
                            '<span class="text-danger"><i class="fas fa-times me-1"></i>Les mots de passe ne correspondent pas</span>';
                        elements.passwordConfirmInput.classList.remove('is-valid');
                        elements.passwordConfirmInput.classList.add('is-invalid');
                    }
                }
            }

            // Validation de l'email
            function setupEmailValidation() {
                if (elements.emailInput) {
                    elements.emailInput.addEventListener('blur', function() {
                        const email = this.value;
                        if (email && !isValidEmail(email)) {
                            this.classList.add('is-invalid');
                        } else {
                            this.classList.remove('is-invalid');
                        }
                    });
                }
            }

            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            // Validation du formulaire
            function setupFormValidation() {
                if (elements.form) {
                    elements.form.addEventListener('submit', function(e) {
                        if (!validateForm()) {
                            e.preventDefault();
                        } else {
                            // Show loading state
                            elements.submitBtn.disabled = true;
                            elements.submitBtn.querySelector('.spinner-border').style.display = 'inline-block';
                        }
                    });
                }
            }

            function validateForm() {
                let isValid = true;
                const errors = [];

                // Validation du nom
                if (!elements.nameInput.value.trim()) {
                    errors.push('Le nom est obligatoire.');
                    addFieldError(elements.nameInput);
                    isValid = false;
                } else {
                    removeFieldError(elements.nameInput);
                }

                // Validation de l'email
                if (!elements.emailInput.value.trim()) {
                    errors.push('L\'email est obligatoire.');
                    addFieldError(elements.emailInput);
                    isValid = false;
                } else if (!isValidEmail(elements.emailInput.value)) {
                    errors.push('Format d\'email invalide.');
                    addFieldError(elements.emailInput);
                    isValid = false;
                } else {
                    removeFieldError(elements.emailInput);
                }

                // Validation du mot de passe (seulement si rempli)
                if (elements.passwordInput.value) {
                    if (elements.passwordInput.value.length < 8) {
                        errors.push('Le mot de passe doit contenir au moins 8 caractères.');
                        addFieldError(elements.passwordInput);
                        isValid = false;
                    } else {
                        removeFieldError(elements.passwordInput);
                    }

                    // Validation de la confirmation
                    if (elements.passwordInput.value !== elements.passwordConfirmInput.value) {
                        errors.push('Les mots de passe ne correspondent pas.');
                        addFieldError(elements.passwordConfirmInput);
                        isValid = false;
                    } else {
                        removeFieldError(elements.passwordConfirmInput);
                    }
                }

                // Afficher les erreurs
                if (!isValid) {
                    showToast(errors.join('<br>'), 'error');
                    // Scroll vers la première erreur
                    const firstError = document.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                }

                return isValid;
            }

            function addFieldError(field) {
                field.classList.add('is-invalid');
            }

            function removeFieldError(field) {
                field.classList.remove('is-invalid');
            }

            // Système de notifications toast
            function showToast(message, type = 'info', duration = 5000) {
                const toast = document.createElement('div');
                toast.className = `toast align-items-center text-white bg-${getBootstrapClass(type)} border-0`;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');

                toast.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${getIcon(type)} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                `;

                let toastContainer = document.getElementById('toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.id = 'toast-container';
                    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }

                toastContainer.appendChild(toast);

                const bsToast = new bootstrap.Toast(toast, { delay: duration });
                bsToast.show();

                toast.addEventListener('hidden.bs.toast', function() {
                    toast.remove();
                });
            }

            function getBootstrapClass(type) {
                const classes = {
                    'success': 'success',
                    'error': 'danger',
                    'warning': 'warning',
                    'info': 'info'
                };
                return classes[type] || 'info';
            }

            function getIcon(type) {
                const icons = {
                    'success': 'fa-check-circle',
                    'error': 'fa-exclamation-circle',
                    'warning': 'fa-exclamation-triangle',
                    'info': 'fa-info-circle'
                };
                return icons[type] || 'fa-info-circle';
            }
        });
    </script>

    {{-- Styles additionnels --}}
    <style>
        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select~label {
            color: var(--primary-color);
            transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        }

        .form-section {
            margin-bottom: 3rem;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .form-check-input:checked {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .form-actions {
            background: linear-gradient(to right, transparent, var(--gray-50));
            margin: 0 -2rem -2rem -2rem;
            padding: 1.5rem 2rem;
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
        }

        .help-item {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .help-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .is-valid {
            border-color: #198754;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='m2.3 6.73.7-.4 1.9-2.26 1.5-1.74L9 1.05 8.2.26 6.2 2.3 5.4 3.3 3.9 5.3 2.3 6.73Z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        @media (max-width: 768px) {
            .header-actions {
                width: 100%;
                justify-content: center;
            }

            .form-actions {
                flex-direction: column;
                gap: 1rem !important;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</x-app-layout>