<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-user-plus mr-3 text-blue-800"></i>
                    Créer un nouvel utilisateur
                </h1>
                <div class="flex gap-2">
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
                            <form action="{{ route('admin.users.store') }}" method="POST" id="userForm" novalidate>
                                @csrf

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
                                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                                placeholder="Nom complet" required maxlength="255">
                                            @error('name')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">
                                                <span id="name-counter">0</span>/255 caractères
                                            </p>
                                        </div>

                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                                Adresse email <span class="text-red-500">*</span>
                                            </label>
                                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                                placeholder="exemple@domaine.com" required>
                                            @error('email')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">Format: exemple@domaine.com</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                                                Rôle <span class="text-red-500">*</span>
                                            </label>
                                            <select id="role" name="role" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror">
                                                <option value="">Choisir...</option>
                                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                                <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                                <option value="testeur_junior" {{ old('role') == 'testeur_junior' ? 'selected' : '' }}>Testeur Junior</option>
                                            </select>
                                            @error('role')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500" id="role-info"></p>
                                        </div>

                                        <div>
                                            <label for="department" class="block text-sm font-medium text-gray-700 mb-1">
                                                Département
                                            </label>
                                            <input type="text" id="department" name="department" value="{{ old('department') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('department') border-red-500 @enderror"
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
                                                Mot de passe <span class="text-red-500">*</span>
                                            </label>
                                            <input type="password" id="password" name="password"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                                                placeholder="Mot de passe" required minlength="8">
                                            @error('password')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500" id="password-strength"></p>
                                        </div>

                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                                Confirmer le mot de passe <span class="text-red-500">*</span>
                                            </label>
                                            <input type="password" id="password_confirmation" name="password_confirmation"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password_confirmation') border-red-500 @enderror"
                                                placeholder="Confirmer le mot de passe" required>
                                            @error('password_confirmation')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500" id="password-match"></p>
                                        </div>
                                    </div>

                                    <div class="flex items-start mb-4">
                                        <div class="flex items-center h-5">
                                            <input id="is_active" name="is_active" type="checkbox" value="1" 
                                                class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" 
                                                {{ old('is_active', true) ? 'checked' : '' }}>
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="is_active" class="font-medium text-gray-700">Compte actif</label>
                                            <p class="text-gray-500">Si décoché, l'utilisateur ne pourra pas se connecter</p>
                                        </div>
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

                                    <div>
                                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                            Notes administratives
                                        </label>
                                        <textarea id="notes" name="notes" rows="3"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror"
                                            placeholder="Notes administratives..." maxlength="500">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <span id="notes-counter">0</span>/500 caractères - Optionnel
                                        </p>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    <button type="submit" id="submit-btn" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <span class="spinner-border spinner-border-sm mr-2 hidden"></span>
                                        <i class="fas fa-save mr-2"></i>Créer l'utilisateur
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
                                    <i class="fas fa-user mr-2 text-blue-500"></i>Nom complet
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Utilisez le nom complet de l'utilisateur tel qu'il apparaîtra dans l'interface.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-purple-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-user-tag mr-2 text-purple-500"></i>Rôles disponibles
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    <strong class="text-gray-800">Admin:</strong> Accès complet au système<br>
                                    <strong class="text-gray-800">Manager:</strong> Gestion des projets et testeurs<br>
                                    <strong class="text-gray-800">Testeur Junior:</strong> Exécution des tests
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-green-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-lock mr-2 text-green-500"></i>Mot de passe sécurisé
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Minimum 8 caractères avec majuscules, minuscules, chiffres et caractères spéciaux.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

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
                    elements.nameCounter.textContent = elements.nameInput.value.length;
                }

                if (elements.notesInput && elements.notesCounter) {
                    elements.notesInput.addEventListener('input', function() {
                        elements.notesCounter.textContent = this.value.length;
                    });
                    elements.notesCounter.textContent = elements.notesInput.value.length;
                }
            }

            // Informations sur les rôles
            function setupRoleInfo() {
                if (elements.roleSelect && elements.roleInfo) {
                    elements.roleSelect.addEventListener('change', function() {
                        const roleDescriptions = {
                            'admin': '<i class="fas fa-crown mr-1 text-yellow-500"></i>Accès complet au système',
                            'manager': '<i class="fas fa-briefcase mr-1 text-blue-500"></i>Gestion des projets et équipes',
                            'testeur_junior': '<i class="fas fa-flask mr-1 text-green-500"></i>Exécution des tests'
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
                        const strength = getPasswordStrength(password);
                        displayPasswordStrength(strength);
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
                        `<span class="text-${strength.color}-600"><i class="fas fa-shield-alt mr-1"></i>${strength.text}</span>`;
                }
            }

            function validatePasswordMatch() {
                if (elements.passwordInput && elements.passwordConfirmInput && elements.passwordMatch) {
                    const password = elements.passwordInput.value;
                    const confirm = elements.passwordConfirmInput.value;
                    
                    if (confirm === '') {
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
                    elements.nameInput.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.nameInput.classList.remove('border-red-500');
                }

                // Validation de l'email
                if (!elements.emailInput.value.trim()) {
                    errors.push('L\'email est obligatoire.');
                    elements.emailInput.classList.add('border-red-500');
                    isValid = false;
                } else if (!isValidEmail(elements.emailInput.value)) {
                    errors.push('Format d\'email invalide.');
                    elements.emailInput.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.emailInput.classList.remove('border-red-500');
                }

                // Validation du rôle
                if (!elements.roleSelect.value) {
                    errors.push('Le rôle est obligatoire.');
                    elements.roleSelect.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.roleSelect.classList.remove('border-red-500');
                }

                // Validation du mot de passe
                if (!elements.passwordInput.value) {
                    errors.push('Le mot de passe est obligatoire.');
                    elements.passwordInput.classList.add('border-red-500');
                    isValid = false;
                } else if (elements.passwordInput.value.length < 8) {
                    errors.push('Le mot de passe doit contenir au moins 8 caractères.');
                    elements.passwordInput.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.passwordInput.classList.remove('border-red-500');
                }

                // Validation de la confirmation
                if (elements.passwordInput.value !== elements.passwordConfirmInput.value) {
                    errors.push('Les mots de passe ne correspondent pas.');
                    elements.passwordConfirmInput.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.passwordConfirmInput.classList.remove('border-red-500');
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

            // Système de notifications toast
            function showToast(message, type = 'info', duration = 5000) {
                const toast = document.createElement('div');
                toast.className = `flex items-center p-4 w-full max-w-xs text-white rounded-lg shadow ${type === 'error' ? 'bg-red-600' : 'bg-blue-600'}`;
                toast.setAttribute('role', 'alert');

                toast.innerHTML = `
                    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg">
                        <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} text-white"></i>
                    </div>
                    <div class="ml-3 text-sm font-normal">${message}</div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-white hover:text-gray-100 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                const toastContainer = document.getElementById('toast-container');
                toastContainer.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, duration);
            }
        });
    </script>
</x-app-layout>