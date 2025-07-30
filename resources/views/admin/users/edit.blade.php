<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-edit mr-3 text-blue-800"></i>
                        Modifier l'utilisateur : {{ $user->name }}
                    </h1>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-eye mr-2"></i>
                        Voir les détails
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            <!-- Messages d'erreur -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <strong class="text-red-800">Erreurs de validation</strong>
                    </div>
                    <ul class="text-red-700 pl-5 list-disc">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Formulaire principal -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" id="userForm">
                                @csrf
                                @method('PUT')

                                <!-- Informations personnelles -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-user mr-2 text-blue-600"></i>
                                            Informations personnelles
                                        </h3>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                                Nom complet <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                                id="name" name="name" value="{{ old('name', $user->name) }}"
                                                placeholder="Nom complet" required maxlength="255">
                                            @error('name')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">
                                                <span id="name-counter">{{ strlen(old('name', $user->name)) }}</span>/255 caractères
                                            </p>
                                        </div>
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                                Adresse email <span class="text-red-500">*</span>
                                            </label>
                                            <input type="email"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                                id="email" name="email" value="{{ old('email', $user->email) }}"
                                                placeholder="Adresse email" required>
                                            @error('email')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">Format: exemple@domaine.com</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            @if ($user->role === 'testeur_junior')
                                                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                                                    Rôle <span class="text-red-500">*</span>
                                                </label>
                                                <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror"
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
                                                @error('role')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                                <p class="mt-1 text-xs text-gray-500" id="role-info"></p>
                                            @else
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                                                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                                    value="{{ $user->role == 'admin' ? 'Administrateur' : ($user->role == 'manager' ? 'Manager' : 'Testeur Junior') }}" 
                                                    disabled>
                                                <input type="hidden" name="role" value="{{ $user->role }}">
                                                <p class="mt-1 text-xs text-yellow-600">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Le rôle ne peut pas être modifié pour un {{ $user->role }}.
                                                </p>
                                            @endif
                                        </div>
                                        <div>
                                            <label for="department" class="block text-sm font-medium text-gray-700 mb-1">
                                                Département
                                            </label>
                                            <input type="text"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('department') border-red-500 @enderror"
                                                id="department" name="department" value="{{ old('department', $user->department) }}"
                                                placeholder="Département" maxlength="100">
                                            @error('department')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">Optionnel - Service/Équipe</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sécurité et accès -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-shield-alt mr-2 text-blue-600"></i>
                                            Sécurité et accès
                                        </h3>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                                Nouveau mot de passe
                                            </label>
                                            <input type="password"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                                                id="password" name="password"
                                                placeholder="Nouveau mot de passe" minlength="8">
                                            @error('password')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">
                                                Laissez vide pour ne pas changer le mot de passe
                                                <span id="password-strength"></span>
                                            </p>
                                        </div>
                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                                Confirmer le nouveau mot de passe
                                            </label>
                                            <input type="password"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password_confirmation') border-red-500 @enderror"
                                                id="password_confirmation" name="password_confirmation"
                                                placeholder="Confirmer le nouveau mot de passe">
                                            @error('password_confirmation')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500" id="password-match"></p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="flex items-center">
                                            <input class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" 
                                                type="checkbox" id="is_active" 
                                                name="is_active" value="1" 
                                                {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                            <label class="ml-2 block text-sm font-medium text-gray-700" for="is_active">
                                                Compte actif
                                            </label>
                                        </div>
                                        @if ($user->id === auth()->id())
                                            <p class="mt-1 text-xs text-yellow-600">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                Vous ne pouvez pas modifier le statut de votre propre compte
                                            </p>
                                        @else
                                            <p class="mt-1 text-xs text-gray-500">Si décoché, l'utilisateur ne pourra pas se connecter</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Informations supplémentaires -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                                            Informations supplémentaires
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                            Notes administratives
                                        </label>
                                        <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror" 
                                            id="notes" name="notes" rows="4"
                                            placeholder="Notes administratives..." maxlength="500">{{ old('notes', $user->notes) }}</textarea>
                                        @error('notes')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <span id="notes-counter">{{ strlen(old('notes', $user->notes ?? '')) }}</span>/500 caractères - Optionnel
                                        </p>
                                    </div>

                                    <!-- Informations du compte -->
                                    <div class="mb-4">
                                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                                            <h6 class="font-medium text-blue-800 flex items-center mb-2">
                                                <i class="fas fa-clock mr-2"></i>
                                                Informations du compte
                                            </h6>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                                <div>
                                                    <p class="text-xs text-blue-700">
                                                        <strong>Créé le :</strong>
                                                        {{ $user->created_at->format('d/m/Y à H:i') }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-blue-700">
                                                        <strong>Dernière modification :</strong>
                                                        {{ $user->updated_at->format('d/m/Y à H:i') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <span class="spinner-border spinner-border-sm mr-2 hidden"></span>
                                        <i class="fas fa-save mr-2"></i>Mettre à jour l'utilisateur
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Aide et conseils -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                            Conseils & Aide
                        </h5>
                        <div class="space-y-4">
                            <div class="p-3 bg-white border-l-4 border-blue-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-user mr-2 text-blue-500"></i>Modification du profil
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Vous pouvez modifier les informations de base de l'utilisateur. Certains champs peuvent être restreints selon votre niveau d'accès.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-purple-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-user-tag mr-2 text-purple-500"></i>Rôles disponibles
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    <strong>Admin:</strong> Accès complet au système<br>
                                    <strong>Manager:</strong> Gestion des projets et testeurs<br>
                                    <strong>Testeur Junior:</strong> Exécution des tests
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-green-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-lock mr-2 text-green-500"></i>Changement de mot de passe
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Laissez les champs vides si vous ne souhaitez pas modifier le mot de passe. Si vous le changez, assurez-vous qu'il respecte les critères de sécurité.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-shield-alt mr-2 text-indigo-500"></i>Statut du compte
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Un compte inactif ne peut pas se connecter au système. Vous ne pouvez pas désactiver votre propre compte.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

            // Validation du mot de passe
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

                if (score < 2) return { level: 'weak', text: 'Faible', color: 'red' };
                if (score < 4) return { level: 'medium', text: 'Moyen', color: 'yellow' };
                return { level: 'strong', text: 'Fort', color: 'green' };
            }

            function displayPasswordStrength(strength) {
                if (elements.passwordStrength) {
                    elements.passwordStrength.innerHTML = 
                        ` - <span class="text-${strength.color}-600"><i class="fas fa-shield-alt mr-1"></i>${strength.text}</span>`;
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
                            '<span class="text-green-600"><i class="fas fa-check mr-1"></i>Les mots de passe correspondent</span>';
                        elements.passwordConfirmInput.classList.remove('border-red-500');
                        elements.passwordConfirmInput.classList.add('border-green-500');
                    } else {
                        elements.passwordMatch.innerHTML = 
                            '<span class="text-red-600"><i class="fas fa-times mr-1"></i>Les mots de passe ne correspondent pas</span>';
                        elements.passwordConfirmInput.classList.remove('border-green-500');
                        elements.passwordConfirmInput.classList.add('border-red-500');
                    }
                }
            }

            // Validation de l'email
            function setupEmailValidation() {
                if (elements.emailInput) {
                    elements.emailInput.addEventListener('blur', function() {
                        const email = this.value;
                        if (email && !isValidEmail(email)) {
                            this.classList.add('border-red-500');
                        } else {
                            this.classList.remove('border-red-500');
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
                            elements.submitBtn.querySelector('.spinner-border').classList.remove('hidden');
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
                    const firstError = document.querySelector('.border-red-500');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                }

                return isValid;
            }

            function addFieldError(field) {
                field.classList.add('border-red-500');
            }

            function removeFieldError(field) {
                field.classList.remove('border-red-500');
            }

            // Système de notifications toast
            function showToast(message, type = 'info', duration = 5000) {
                const toast = document.createElement('div');
                toast.className = `flex items-center p-4 w-full max-w-xs text-white rounded-lg shadow ${type === 'error' ? 'bg-red-600' : type === 'warning' ? 'bg-yellow-500' : 'bg-blue-600'}`;
                toast.setAttribute('role', 'alert');

                toast.innerHTML = `
                    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg">
                        <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'} text-white"></i>
                    </div>
                    <div class="ml-3 text-sm font-normal">${message}</div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-white hover:text-gray-100 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                const toastContainer = document.getElementById('toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.id = 'toast-container';
                    toastContainer.className = 'fixed top-4 right-4 z-50 space-y-2';
                    document.body.appendChild(toastContainer);
                }

                toastContainer.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, duration);
            }
        });
    </script>
</x-app-layout>