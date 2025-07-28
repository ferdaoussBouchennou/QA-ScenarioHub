<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/common_create.css') }}">
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-project-diagram me-3"></i>
                    Détails du projet
                </h1>
                <div>
                    <a href="{{ route('projects.index') }}" class="btn btn-modern btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour
                    </a>
                    @if(auth()->user()->isManager() && $project->created_by == auth()->id())
                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-modern btn-edit">
                            <i class="fas fa-edit me-2"></i>
                            Modifier
                        </a>
                    @endif
                </div>
            </div>

            {{-- Cartes d'information --}}
            <div class="row mb-5 g-4">
                <div class="col-md-4">
                    <div class="card stats-card primary shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-tasks icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Scénarios de test
                            </h6>
                            <h2 class="stats-number mb-0">{{ $project->testScenarios->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stats-card info shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-users icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Testeurs assignés
                            </h6>
                            <h2 class="stats-number mb-0">{{ $project->testers->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stats-card success shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-calendar-check icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Campagnes
                            </h6>
                            <h2 class="stats-number mb-0">{{ $project->campaigns->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Détails du projet --}}
            <div class="row">
                <div class="col-md-8">
                    <div class="card main-card shadow-lg mb-4">
                        <div class="card-body">
                            <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                                <i class="fas fa-info-circle me-3 icon-gradient"></i>
                                Informations générales
                            </h3>
                            
                            <div class="project-info">
                                <div class="info-item">
                                    <span class="info-label">Nom :</span>
                                    <span class="info-value">{{ $project->name }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Description :</span>
                                    <span class="info-value">{{ $project->description ?? 'Non renseignée' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Statut :</span>
                                    <span class="info-value">
                                        @switch($project->status)
                                            @case('active')
                                                <span class="badge badge-modern badge-active">
                                                    <i class="fas fa-check-circle me-1"></i> Actif
                                                </span>
                                                @break
                                            @case('inactive')
                                                <span class="badge badge-modern badge-warning">
                                                    <i class="fas fa-pause-circle me-1"></i> En pause
                                                </span>
                                                @break
                                            @case('archived')
                                                <span class="badge badge-modern badge-secondary">
                                                    <i class="fas fa-archive me-1"></i> Archivé
                                                </span>
                                                @break
                                        @endswitch
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Version :</span>
                                    <span class="info-value">{{ $project->version ?? 'Non spécifiée' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Date de création :</span>
                                    <span class="info-value">{{ $project->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Manager responsable :</span>
                                    <span class="info-value">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-2"
                                                style="width: 30px; height: 30px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.9rem;">
                                                {{ strtoupper(substr($project->creator->name, 0, 1)) }}
                                            </div>
                                            {{ $project->creator->name }}
                                        </div>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card main-card shadow-lg">
                        <div class="card-body">
                            <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                                <i class="fas fa-list-alt me-3 icon-gradient"></i>
                                Modules fonctionnels
                            </h3>
                            
                            @if($project->modules->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-modern">
                                        <thead>
                                            <tr>
                                                <th>Nom du module</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($project->modules as $module)
                                                <tr>
                                                    <td>{{ $module->name }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="empty-state-sm">
                                    <i class="fas fa-cubes"></i>
                                    <h5 class="mt-3 mb-2">Aucun module défini</h5>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card main-card shadow-lg mb-4">
                        <div class="card-body">
                            <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                                <i class="fas fa-users me-3 icon-gradient"></i>
                                Testeurs assignés
                            </h3>
                            
                            @if($project->testers->count() > 0)
                                <div class="assigned-testers">
                                    @foreach($project->testers as $tester)
                                        <div class="tester-item">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-3"
                                                    style="width: 40px; height: 40px; border-radius: 50%; background: var(--success-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1rem;">
                                                    {{ strtoupper(substr($tester->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="tester-name">{{ $tester->name }}</div>
                                                    <div class="tester-email text-muted">{{ $tester->email }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state-sm">
                                    <i class="fas fa-user-friends"></i>
                                    <h5 class="mt-3 mb-2">Aucun testeur assigné</h5>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card main-card shadow-lg">
                        <div class="card-body">
                            <h3 class="mb-4" style="color: #2c3e50; font-weight: 600;">
                                <i class="fas fa-calendar-check me-3 icon-gradient"></i>
                                Campagnes récentes
                            </h3>
                            
                            @if($project->campaigns->count() > 0)
                                <div class="campaign-list">
                                    @foreach($project->campaigns->take(3) as $campaign)
                                        <div class="campaign-item">
                                            <div class="d-flex justify-content-between">
                                                <div class="campaign-name">{{ $campaign->name }}</div>
                                                <div class="campaign-status">
                                                    @switch($campaign->status)
                                                        @case('planned')
                                                            <span class="badge badge-modern badge-info">Planifiée</span>
                                                            @break
                                                        @case('in_progress')
                                                            <span class="badge badge-modern badge-warning">En cours</span>
                                                            @break
                                                        @case('completed')
                                                            <span class="badge badge-modern badge-success">Terminée</span>
                                                            @break
                                                    @endswitch
                                                </div>
                                            </div>
                                            <div class="campaign-dates text-muted">
                                                {{ $campaign->created_at->format('d/m/Y') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                @if($project->campaigns->count() > 3)
                                    <div class="text-center mt-3">
                                        <a href="#" class="btn btn-modern btn-sm">Voir toutes les campagnes</a>
                                    </div>
                                @endif
                            @else
                                <div class="empty-state-sm">
                                    <i class="fas fa-calendar-times"></i>
                                    <h5 class="mt-3 mb-2">Aucune campagne</h5>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>