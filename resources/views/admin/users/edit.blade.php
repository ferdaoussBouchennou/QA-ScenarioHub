<x-app-layout>
    {{-- Slot pour inclure des styles spécifiques --}}
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
    </x-slot>

    <div class="container py-4">
        {{-- Titre et bouton retour --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user-edit me-2"></i>
                Modifier l'utilisateur
            </h2>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Retour
            </a>
        </div>

        {{-- Affichage des erreurs de validation --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire d'édition --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    {{-- Nom --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom complet</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $user->name) }}" required>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $user->email) }}" required>
                    </div>

                    {{-- Rôle --}}
                    <div class="mb-3">
                        <label for="role" class="form-label">Rôle</label>
                        @if ($user->role === 'admin')
                            <input type="text" class="form-control" value="Admin" disabled>
                            <input type="hidden" name="role" value="admin">
                        @elseif($user->role === 'manager')
                            <input type="text" class="form-control" value="Manager" disabled>
                            <input type="hidden" name="role" value="manager">
                        @else
                            <select name="role" id="role" class="form-select" required>
                                <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>
                                    Manager</option>
                                <option value="testeur_junior"
                                    {{ old('role', $user->role) === 'testeur_junior' ? 'selected' : '' }}>Testeur Junior
                                </option>
                            </select>
                        @endif

                    </div>

                    {{-- Statut --}}
                    <div class="mb-3">
                        <label for="is_active" class="form-label">Statut</label>
                        <select name="is_active" id="is_active" class="form-select" required>
                            <option value="1" {{ $user->is_active ? 'selected' : '' }}>Actif</option>
                            <option value="0" {{ !$user->is_active ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>

                    {{-- Nouveau mot de passe (facultatif) --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Nouveau mot de passe
                            <small class="text-muted">(laissez vide si inchangé)</small>
                        </label>
                        <input type="password" name="password" id="password" class="form-control"
                            autocomplete="new-password">
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
