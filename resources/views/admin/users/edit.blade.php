<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/user_edit.css') }}">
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
                                @if ($user->role === 'testeur_junior')
                                    <select class="form-select-modern @error('role') is-invalid @enderror"
                                        id="role" name="role" required>
                                        <option value="">Sélectionnez un rôle</option>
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
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                @else
                                    <input type="text" class="form-control-modern"
                                        value="{{ ucfirst($user->role) }}" disabled>
                                    <input type="hidden" name="role" value="{{ $user->role }}">
                                    <div class="help-text">
                                        Le rôle ne peut pas être modifié pour un {{ $user->role }}.
                                    </div>
                                @endif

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
