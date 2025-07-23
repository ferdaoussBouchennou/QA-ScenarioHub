<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </x-slot>

    <div class="dashboard-container">
        {{-- En-tête moderne avec gradient --}}
        <div class="dashboard-header">
            <div class="header-content">
                <div class="header-title">
                    <div class="icon-wrapper">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h1>Tableau de bord</h1>
                        <p>Vue d'ensemble de votre plateforme</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistiques principales avec animations --}}
        <div class="stats-grid">
            <div class="stat-card stat-primary" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['totalUsers'] }}</div>
                    <div class="stat-label">Utilisateurs</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +{{ $stats['newUsers'] }} ce mois
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 85%"></div>
                </div>
            </div>

            <div class="stat-card stat-info" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['totalProjects'] }}</div>
                    <div class="stat-label">Projets</div>
                    <div class="stat-change neutral">
                        <i class="fas fa-play-circle"></i>
                        {{ $stats['activeProjects'] }} actifs
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 72%"></div>
                </div>
            </div>

            <div class="stat-card stat-warning" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $charts['usersByRole']['data'][1] }}</div>
                    <div class="stat-label">Managers</div>
                    <div class="stat-change positive">
                        <i class="fas fa-tasks"></i>
                        {{ $charts['projectsByStatus']['data'][0] }} projets gérés
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 64%"></div>
                </div>
            </div>

            <div class="stat-card stat-success" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $charts['usersByRole']['data'][2] }}</div>
                    <div class="stat-label">Testeurs</div>
                    <div class="stat-change positive">
                        <i class="fas fa-vial"></i>
                        {{ $charts['scenariosByProject']['data'][0] ?? 0 }} scénarios
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="progress-bar" style="width: 91%"></div>
                </div>
            </div>
        </div>

        {{-- Section des graphiques --}}
        <div class="charts-section">
            <div class="section-header">
                <h2>Analyse des données</h2>
            </div>

            <div class="charts-grid">
                <div class="chart-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="chart-header">
                        <h3>
                            <i class="fas fa-chart-pie"></i>
                            Répartition des utilisateurs
                        </h3>

                    </div>
                    <div class="chart-container">
                        <canvas id="usersByRoleChart"></canvas>
                    </div>
                </div>

                <div class="chart-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="chart-header">
                        <h3>
                            <i class="fas fa-chart-donut"></i>
                            Statut des projets
                        </h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="projectsByStatusChart"></canvas>
                    </div>
                </div>

                <div class="chart-card chart-card-wide" data-aos="fade-up" data-aos-delay="300">
                    <div class="chart-header">
                        <h3>
                            <i class="fas fa-chart-line"></i>
                            Évolution des projets
                        </h3>

                    </div>
                    <div class="chart-container">
                        <canvas id="monthlyProjectsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section des activités récentes --}}
        <div class="activity-section">

            <div class="activity-grid">
                <div class="activity-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="activity-header">
                        <h3>
                            <i class="fas fa-project-diagram"></i>
                            Derniers projets
                        </h3>
                    </div>
                    <div class="activity-list">
                        @forelse($recentProjects as $project)
                            <div class="activity-item">
                                <div class="activity-avatar">
                                    <i class="fas fa-folder"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>{{ $project->name }}</h4>
                                    <p>Créé par {{ $project->creator->name }}</p>
                                    <time>{{ $project->created_at->diffForHumans() }}</time>
                                </div>
                                <div class="activity-status">
                                    <span class="status-badge status-{{ $project->status }}">
                                        {{ $project->status === 'active' ? 'Actif' : ($project->status === 'inactive' ? 'En pause' : 'Archivé') }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Aucun projet récent</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="activity-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="activity-header">
                        <h3>
                            <i class="fas fa-user-plus"></i>
                            Nouveaux utilisateurs
                        </h3>
                    </div>
                    <div class="activity-list">
                        @forelse($recentUsers as $user)
                            <div class="activity-item">
                                <div class="activity-avatar user-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="activity-content">
                                    <h4>{{ $user->name }}</h4>
                                    <p>{{ $user->email }}</p>
                                    <time>{{ $user->created_at->diffForHumans() }}</time>
                                </div>
                                <div class="activity-status">
                                    <span class="status-badge status-{{ $user->is_active ? 'active' : 'inactive' }}">
                                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-user-slash"></i>
                                <p>Aucun utilisateur récent</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts pour les graphiques --}}
    <script>
        // Configuration globale Chart.js
        Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#64748b';

        // Graphique des utilisateurs par rôle
        const usersByRoleCtx = document.getElementById('usersByRoleChart').getContext('2d');
        new Chart(usersByRoleCtx, {
            type: 'doughnut',
            data: {
                labels: @json($charts['usersByRole']['labels']),
                datasets: [{
                    data: @json($charts['usersByRole']['data']),
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(236, 72, 153, 0.8)'
                    ],
                    borderColor: [
                        'rgb(99, 102, 241)',
                        'rgb(168, 85, 247)',
                        'rgb(236, 72, 153)'
                    ],
                    borderWidth: 2,
                    hoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 1000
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
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgb(34, 197, 94)',
                        'rgb(251, 191, 36)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 2,
                    hoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 1000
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
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgb(99, 102, 241)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                weight: '500'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            stepSize: 1,
                            font: {
                                weight: '500'
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });

        // Animation des nombres au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const statNumbers = document.querySelectorAll('.stat-number');

            statNumbers.forEach(stat => {
                const target = parseInt(stat.textContent);
                let current = 0;
                const increment = target / 50;

                const updateNumber = () => {
                    if (current < target) {
                        current += increment;
                        stat.textContent = Math.ceil(current);
                        requestAnimationFrame(updateNumber);
                    } else {
                        stat.textContent = target;
                    }
                };

                setTimeout(updateNumber, 500);
            });
        });
    </script>
</x-app-layout>
