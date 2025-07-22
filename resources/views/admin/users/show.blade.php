<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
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
                                        <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }} me-2"></i>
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
                                    Vous consultez votre propre profil. Certaines actions sont limitées pour des raisons de sécurité.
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