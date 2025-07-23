<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </x-slot>

    <div class="container">
        <div class="container py-4">
            {{-- En-tête --}}
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="page-header">
                    <i class="fas fa-tachometer-alt me-3"></i>
                    Tableau de bord
                </h1>
            </div>

            {{-- Statistiques principales --}}
            <div class="row mb-5 g-4">
                <div class="col-md-3">
                    <div class="card stats-card primary shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-users icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Utilisateurs
                            </h6>
                            <h2 class="stats-number mb-0">{{ $stats['totalUsers'] }}</h2>
                            <small class="text-muted">{{ $stats['newUsers'] }} nouveaux ce mois</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stats-card info shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-project-diagram icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Projets
                            </h6>
                            <h2 class="stats-number mb-0">{{ $stats['totalProjects'] }}</h2>
                            <small class="text-muted">{{ $stats['activeProjects'] }} actifs</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stats-card warning shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-user-tie icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Managers
                            </h6>
                            <h2 class="stats-number mb-0">{{ $charts['usersByRole']['data'][1] }}</h2>
                            <small class="text-muted">{{ $charts['projectsByStatus']['data'][0] }} projets actifs</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stats-card success shadow-sm h-100">
                        <div class="card-body h-100 d-flex flex-column justify-content-center text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-user-graduate icon-gradient" style="font-size: 2.5rem;"></i>
                            </div>
                            <h6 class="text-muted mb-2 text-uppercase" style="letter-spacing: 1px; font-weight: 600;">
                                Testeurs
                            </h6>
                            <h2 class="stats-number mb-0">{{ $charts['usersByRole']['data'][2] }}</h2>
                            <small class="text-muted">{{ $charts['scenariosByProject']['data'][0] ?? 0 }} scénarios (top projet)</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Graphiques --}}
            <div class="row mb-5 g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-pie me-2"></i>
                                Répartition des utilisateurs par rôle
                            </h5>
                            <div class="chart-container">
                                <canvas id="usersByRoleChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-pie me-2"></i>
                                Statut des projets
                            </h5>
                            <div class="chart-container">
                                <canvas id="projectsByStatusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-5 g-4">
                <div class="col-md-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-line me-2"></i>
                                Projets créés par mois
                            </h5>
                            <div class="chart-container">
                                <canvas id="monthlyProjectsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-bar me-2"></i>
                                Top projets par scénarios
                            </h5>
                            <div class="chart-container">
                                <canvas id="scenariosByProjectChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Derniers éléments --}}
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-project-diagram me-2"></i>
                                Derniers projets créés
                            </h5>
                            <div class="list-group">
                                @forelse($recentProjects as $project)
                                <a href="{{ route('projects.show', $project->id) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $project->name }}</h6>
                                            <small class="text-muted">Créé par {{ $project->creator->name }}</small>
                                        </div>
                                        <span class="badge bg-{{ $project->status === 'active' ? 'success' : ($project->status === 'inactive' ? 'warning' : 'secondary') }}">
                                            {{ $project->status === 'active' ? 'Actif' : ($project->status === 'inactive' ? 'En pause' : 'Archivé') }}
                                        </span>
                                    </div>
                                </a>
                                @empty
                                <div class="list-group-item">
                                    <p class="mb-0 text-muted">Aucun projet récent</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-user-plus me-2"></i>
                                Derniers utilisateurs inscrits
                            </h5>
                            <div class="list-group">
                                @forelse($recentUsers as $user)
                                <a href="{{ route('admin.users.show', $user->id) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3"
                                            style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.1rem;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-1">{{ $user->name }}</h6>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                        <div class="ms-auto">
                                            <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                                {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                <div class="list-group-item">
                                    <p class="mb-0 text-muted">Aucun utilisateur récent</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Graphique des utilisateurs par rôle
        const usersByRoleCtx = document.getElementById('usersByRoleChart').getContext('2d');
        new Chart(usersByRoleCtx, {
            type: 'doughnut',
            data: {
                labels: @json($charts['usersByRole']['labels']),
                datasets: [{
                    data: @json($charts['usersByRole']['data']),
                    backgroundColor: @json($charts['usersByRole']['colors']),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Graphique des projets par statut
        const projectsByStatusCtx = document.getElementById('projectsByStatusChart').getContext('2d');
        new Chart(projectsByStatusCtx, {
            type: 'pie',
            data: {
                labels: @json($charts['projectsByStatus']['labels']),
                datasets: [{
                    data: @json($charts['projectsByStatus']['data']),
                    backgroundColor: @json($charts['projectsByStatus']['colors']),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });

        // Graphique des projets par mois
        const monthlyProjectsCtx = document.getElementById('monthlyProjectsChart').getContext('2d');
        new Chart(monthlyProjectsCtx, {
            type: 'line',
            data: {
                labels: @json($charts['monthlyProjects']['labels']),
                datasets: [{
                    label: 'Projets créés',
                    data: @json($charts['monthlyProjects']['data']),
                    backgroundColor: 'rgba(66, 165, 245, 0.2)',
                    borderColor: '#42A5F5',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Graphique des scénarios par projet
        const scenariosByProjectCtx = document.getElementById('scenariosByProjectChart').getContext('2d');
        new Chart(scenariosByProjectCtx, {
            type: 'bar',
            data: {
                labels: @json($charts['scenariosByProject']['labels']),
                datasets: [{
                    label: 'Nombre de scénarios',
                    data: @json($charts['scenariosByProject']['data']),
                    backgroundColor: '#66BB6A',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>