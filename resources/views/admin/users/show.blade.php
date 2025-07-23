<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/user_show.css') }}">
    </x-slot>

    <div class="container py-4">
        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="page-header">
                <i class="fas fa-user me-3"></i>
                Profil de {{ $user->name }}
            </h1>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-modern btn-warning-modern">
                    <i class="fas fa-edit"></i>
                    Modifier
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-modern btn-secondary-modern">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>
        </div>

        <div class="row g-4">
            {{-- Informations principales --}}
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-user-circle me-2"></i>
                            Informations personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        {{-- Avatar et nom principal --}}
                        <div class="text-center mb-4">
                            <div class="main-avatar mx-auto">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <h3 class="mb-0" style="color: var(--gray-900); font-weight: 600;">{{ $user->name }}</h3>
                            <p class="text-muted mb-3">{{ $user->email }}</p>
                            
                            {{-- Rôle et statut --}}
                            <div class="d-flex justify-content-center gap-3 mb-3">
                                @switch($user->role)
                                    @case('admin')
                                        <span class="badge badge-modern badge-admin">
                                            <i class="fas fa-user-shield"></i> Administrateur
                                        </span>
                                    @break
                                    @case('manager')
                                        <span class="badge badge-modern badge-manager">
                                            <i class="fas fa-user-tie"></i> Manager
                                        </span>
                                    @break
                                    @case('testeur_junior')
                                        <span class="badge badge-modern badge-junior">
                                            <i class="fas fa-user-graduate"></i> Testeur Junior
                                        </span>
                                    @break
                                    @default
                                        <span class="badge badge-modern" style="background: var(--primary-gradient); color: white;">
                                            <i class="fas fa-user"></i> {{ ucfirst($user->role) }}
                                        </span>
                                @endswitch

                                @if ($user->is_active)
                                    <span class="badge badge-modern badge-active">
                                        <i class="fas fa-check-circle"></i> Actif
                                    </span>
                                @else
                                    <span class="badge badge-modern badge-inactive">
                                        <i class="fas fa-ban"></i> Inactif
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Détails supplémentaires --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-calendar-plus"></i>
                                        Date de création
                                    </label>
                                    <p class="info-value">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-calendar-edit"></i>
                                        Dernière modification
                                    </label>
                                    <p class="info-value">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-hashtag"></i>
                                        ID Utilisateur
                                    </label>
                                    <p class="info-value">#{{ $user->id }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-field">
                                    <label>
                                        <i class="fas fa-envelope"></i>
                                        Email de contact
                                    </label>
                                    <p class="info-value">
                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions et statistiques --}}
            <div class="col-lg-4">
                {{-- Actions rapides --}}
                <div class="profile-card mb-4">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-bolt me-2"></i>
                            Actions rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            {{-- Modifier --}}
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-modern btn-warning-modern">
                                <i class="fas fa-edit"></i>
                                Modifier les informations
                            </a>

                            {{-- Toggle Status --}}
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn btn-modern {{ $user->is_active ? 'btn-outline-danger-modern' : 'btn-outline-success-modern' }} w-100"
                                        onclick="return confirm('Confirmer le changement de statut ?')">
                                        <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                        {{ $user->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
                                    </button>
                                </form>
                            @endif

                            {{-- Supprimer --}}
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-modern btn-outline-danger-modern w-100"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                        <i class="fas fa-trash-alt"></i>
                                        Supprimer l'utilisateur
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- Avertissement pour son propre compte --}}
                        @if ($user->id === auth()->id())
                            <div class="alert-modern mt-3">
                                <i class="fas fa-exclamation-triangle"></i>
                                Vous consultez votre propre profil. Certaines actions sont limitées pour des raisons de sécurité.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Statistiques --}}
                <div class="profile-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-chart-bar me-2"></i>
                            Statistiques
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-12">
                                <div class="stats-item">
                                    <h6>Ancienneté</h6>
                                    <p class="stats-value">{{ $user->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="stats-item">
                                    <h6>Statut du compte</h6>
                                    <p class="stats-value" style="color: {{ $user->is_active ? 'var(--success-color)' : 'var(--gray-400)' }};">
                                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>