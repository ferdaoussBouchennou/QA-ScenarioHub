<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bug;
use App\Models\User;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use App\Models\TestExecution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function __construct()
    {

        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            /** @var User $user */
            $user = Auth::user();
            if (!$user->isAdmin()) {
                abort(403, 'Accès réservé aux administrateurs');
            }
            return $next($request);
        });
    }

    /**
     * Afficher le tableau de bord administrateur
     */
    public function index(Request $request)
    {
        // Statistiques générales
        $stats = $this->getGeneralStats();

        // Statistiques des utilisateurs
        $userStats = $this->getUserStats();

        // Statistiques des projets
        $projectStats = $this->getProjectStats();

        // Statistiques des campagnes
        $campaignStats = $this->getCampaignStats();

        // Statistiques des exécutions
        $executionStats = $this->getExecutionStats();

        // Statistiques des bugs
        $bugStats = $this->getBugStats();

        // Activité récente
        $recentActivity = $this->getRecentActivity();

        // Graphiques et tendances
        $charts = $this->getChartsData();

        // Projets récents
        $recentProjects = $this->getRecentProjects();

        // Campagnes en cours
        $activeCampaigns = $this->getActiveCampaigns();

        // Utilisateurs actifs récents
        $recentUsers = $this->getRecentUsers();

        // Alertes et notifications
        $alerts = $this->getSystemAlerts();

        return view('admin.dashboard', compact(
            'stats',
            'userStats',
            'projectStats',
            'campaignStats',
            'executionStats',
            'bugStats',
            'recentActivity',
            'charts',
            'recentProjects',
            'activeCampaigns',
            'recentUsers',
            'alerts'
        ));
    }

    /**
     * Statistiques générales du système
     */
    private function getGeneralStats(): array
    {
        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'total_campaigns' => TestCampaign::count(),
            'active_campaigns' => TestCampaign::where('status', TestCampaign::STATUS_IN_PROGRESS)->count(),
            'total_test_cases' => TestCase::count(),
            'total_executions' => TestExecution::count(),
            'total_bugs' => Bug::count(),
            'open_bugs' => Bug::where('status', 'open')->count(),
        ];
    }

    /**
     * Statistiques détaillées des utilisateurs
     */
    private function getUserStats(): array
    {
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $newUsersLastMonth = User::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $userGrowth = $newUsersLastMonth > 0
            ? round((($newUsersThisMonth - $newUsersLastMonth) / $newUsersLastMonth) * 100, 2)
            : ($newUsersThisMonth > 0 ? 100 : 0);

        return [
            'total_users' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'managers' => User::where('role', User::ROLE_MANAGER)->count(),
            'testers' => User::where('role', User::ROLE_TESTEUR_JUNIOR)->count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'new_users_this_month' => $newUsersThisMonth,
            'new_users_last_month' => $newUsersLastMonth,
            'user_growth_rate' => $userGrowth,
            'users_by_role' => User::select('role', DB::raw('count(*) as count'))
                ->groupBy('role')
                ->pluck('count', 'role')
                ->toArray(),
        ];
    }

    /**
     * Statistiques détaillées des projets
     */
    private function getProjectStats(): array
    {
        $newProjectsThisMonth = Project::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'inactive_projects' => Project::where('status', 'inactive')->count(),
            'archived_projects' => Project::where('status', 'archived')->count(),
            'new_projects_this_month' => $newProjectsThisMonth,
            'projects_by_status' => Project::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'projects_with_scenarios' => Project::has('testScenarios')->count(),
            'projects_with_campaigns' => Project::has('campaigns')->count(),
            'average_scenarios_per_project' => round(TestScenario::count() / max(Project::count(), 1), 2),
        ];
    }

    /**
     * Statistiques détaillées des campagnes
     */
    private function getCampaignStats(): array
    {
        $newCampaignsThisMonth = TestCampaign::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            'total_campaigns' => TestCampaign::count(),
            'planned_campaigns' => TestCampaign::where('status', TestCampaign::STATUS_PLANNED)->count(),
            'active_campaigns' => TestCampaign::where('status', TestCampaign::STATUS_IN_PROGRESS)->count(),
            'completed_campaigns' => TestCampaign::where('status', TestCampaign::STATUS_COMPLETED)->count(),
            'new_campaigns_this_month' => $newCampaignsThisMonth,
            'campaigns_by_status' => TestCampaign::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'average_test_cases_per_campaign' => round(
                DB::table('campaign_test_cases')->count() / max(TestCampaign::count(), 1),
                2
            ),
        ];
    }

    /**
     * Statistiques détaillées des exécutions
     */
    private function getExecutionStats(): array
    {
        $thisMonth = TestExecution::whereMonth('executed_at', now()->month)
            ->whereYear('executed_at', now()->year);

        $lastMonth = TestExecution::whereMonth('executed_at', now()->subMonth()->month)
            ->whereYear('executed_at', now()->subMonth()->year);

        $executionsThisMonth = $thisMonth->count();
        $executionsLastMonth = $lastMonth->count();

        $executionGrowth = $executionsLastMonth > 0
            ? round((($executionsThisMonth - $executionsLastMonth) / $executionsLastMonth) * 100, 2)
            : ($executionsThisMonth > 0 ? 100 : 0);

        return [
            'total_executions' => TestExecution::count(),
            'executions_this_month' => $executionsThisMonth,
            'executions_last_month' => $executionsLastMonth,
            'execution_growth_rate' => $executionGrowth,
            'passed_executions' => TestExecution::where('status', 'passed')->count(),
            'failed_executions' => TestExecution::where('status', 'failed')->count(),
            'blocked_executions' => TestExecution::where('status', 'blocked')->count(),
            'skipped_executions' => TestExecution::where('status', 'skipped')->count(),
            'executions_by_status' => TestExecution::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'success_rate' => TestExecution::count() > 0
                ? round((TestExecution::where('status', 'passed')->count() / TestExecution::count()) * 100, 2)
                : 0,
            'executions_today' => TestExecution::whereDate('executed_at', today())->count(),
            'executions_this_week' => TestExecution::whereBetween('executed_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];
    }

    /**
     * Statistiques détaillées des bugs
     */
    private function getBugStats(): array
    {
        $newBugsThisMonth = Bug::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $resolvedBugsThisMonth = Bug::whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->where('status', 'resolved')
            ->count();

        return [
            'total_bugs' => Bug::count(),
            'open_bugs' => Bug::where('status', 'open')->count(),
            'in_progress_bugs' => Bug::where('status', 'in_progress')->count(),
            'resolved_bugs' => Bug::where('status', 'resolved')->count(),
            'closed_bugs' => Bug::where('status', 'closed')->count(),
            'new_bugs_this_month' => $newBugsThisMonth,
            'resolved_bugs_this_month' => $resolvedBugsThisMonth,
            'bugs_by_status' => Bug::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'bugs_by_severity' => Bug::select('severity', DB::raw('count(*) as count'))
                ->groupBy('severity')
                ->pluck('count', 'severity')
                ->toArray(),
            'bugs_by_priority' => Bug::select('priority', DB::raw('count(*) as count'))
                ->groupBy('priority')
                ->pluck('count', 'priority')
                ->toArray(),
            'critical_bugs' => Bug::where('severity', 'critical')->where('status', 'open')->count(),
            'high_priority_bugs' => Bug::where('priority', 'urgent')->where('status', 'open')->count(),
        ];
    }

    /**
     * Activité récente du système
     */
    private function getRecentActivity(): array
    {
        $activities = [];

        // Nouveaux utilisateurs
        $recentUsers = User::latest('created_at')->take(5)->get();
        foreach ($recentUsers as $user) {
            $activities[] = [
                'type' => 'user_created',
                'message' => "Nouvel utilisateur créé : {$user->name}",
                'date' => $user->created_at,
                'icon' => 'user-plus',
                'color' => 'green'
            ];
        }

        // Nouveaux projets
        $recentProjects = Project::latest('created_at')->take(5)->get();
        foreach ($recentProjects as $project) {
            $activities[] = [
                'type' => 'project_created',
                'message' => "Nouveau projet créé : {$project->name}",
                'date' => $project->created_at,
                'icon' => 'folder-plus',
                'color' => 'blue'
            ];
        }

        // Nouvelles campagnes
        $recentCampaigns = TestCampaign::with('project')->latest('created_at')->take(5)->get();
        foreach ($recentCampaigns as $campaign) {
            $activities[] = [
                'type' => 'campaign_created',
                'message' => "Nouvelle campagne créée : {$campaign->name} ({$campaign->project->name})",
                'date' => $campaign->created_at,
                'icon' => 'play-circle',
                'color' => 'purple'
            ];
        }

        // Bugs critiques récents
        $criticalBugs = Bug::where('severity', 'critical')
            ->where('status', 'open')
            ->with('reporter')
            ->latest('created_at')
            ->take(5)
            ->get();
        foreach ($criticalBugs as $bug) {
            $activities[] = [
                'type' => 'critical_bug',
                'message' => "Bug critique signalé : {$bug->title}",
                'date' => $bug->created_at,
                'icon' => 'alert-triangle',
                'color' => 'red'
            ];
        }

        // Trier par date décroissante
        usort($activities, function ($a, $b) {
            return $b['date'] <=> $a['date'];
        });

        return array_slice($activities, 0, 10);
    }

    /**
     * Données pour les graphiques
     */
    private function getChartsData(): array
    {
        // Graphique des exécutions par jour (30 derniers jours)
        $executionsChart = $this->getExecutionsChartData();

        // Graphique des bugs par mois (12 derniers mois)
        $bugsChart = $this->getBugsChartData();

        // Graphique des projets par statut
        $projectsChart = $this->getProjectsChartData();

        // Graphique des utilisateurs par rôle
        $usersChart = $this->getUsersChartData();

        return [
            'executions' => $executionsChart,
            'bugs' => $bugsChart,
            'projects' => $projectsChart,
            'users' => $usersChart,
        ];
    }

    /**
     * Graphique des exécutions par jour
     */
    private function getExecutionsChartData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d/m');

            $executions = TestExecution::whereDate('executed_at', $date)->get();

            $data[] = [
                'date' => $date->format('Y-m-d'),
                'total' => $executions->count(),
                'passed' => $executions->where('status', 'passed')->count(),
                'failed' => $executions->where('status', 'failed')->count(),
                'blocked' => $executions->where('status', 'blocked')->count(),
                'skipped' => $executions->where('status', 'skipped')->count(),
            ];
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Graphique des bugs par mois
     */
    private function getBugsChartData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $bugs = Bug::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->get();

            $data[] = [
                'month' => $date->format('Y-m'),
                'total' => $bugs->count(),
                'critical' => $bugs->where('severity', 'critical')->count(),
                'high' => $bugs->where('severity', 'high')->count(),
                'medium' => $bugs->where('severity', 'medium')->count(),
                'low' => $bugs->where('severity', 'low')->count(),
            ];
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Graphique des projets par statut
     */
    private function getProjectsChartData(): array
    {
        return Project::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            })
            ->toArray();
    }

    /**
     * Graphique des utilisateurs par rôle
     */
    private function getUsersChartData(): array
    {
        return User::select('role', DB::raw('count(*) as count'))
            ->groupBy('role')
            ->get()
            ->mapWithKeys(function ($item) {
                $roleNames = [
                    'admin' => 'Administrateurs',
                    'manager' => 'Managers',
                    'testeur_junior' => 'Testeurs',
                ];
                return [$roleNames[$item->role] ?? $item->role => $item->count];
            })
            ->toArray();
    }

    /**
     * Projets récents
     */
    private function getRecentProjects(): array
    {
        return Project::with('creator')
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($project) {
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'status' => $project->status,
                    'creator' => $project->creator->name,
                    'created_at' => $project->created_at,
                    'scenarios_count' => $project->testScenarios()->count(),
                    'campaigns_count' => $project->campaigns()->count(),
                ];
            })
            ->toArray();
    }

    /**
     * Campagnes actives
     */
    private function getActiveCampaigns(): array
    {
        return TestCampaign::with(['project', 'creator'])
            ->where('status', TestCampaign::STATUS_IN_PROGRESS)
            ->latest('start_date')
            ->take(5)
            ->get()
            ->map(function ($campaign) {
                $totalTestCases = $campaign->testCases()->count();
                $executedTestCases = $campaign->executions()->distinct('test_case_id')->count();
                $completionRate = $totalTestCases > 0 ? round(($executedTestCases / $totalTestCases) * 100, 2) : 0;

                return [
                    'id' => $campaign->id,
                    'name' => $campaign->name,
                    'project_name' => $campaign->project->name,
                    'creator' => $campaign->creator->name,
                    'start_date' => $campaign->start_date,
                    'end_date' => $campaign->end_date,
                    'total_test_cases' => $totalTestCases,
                    'executed_test_cases' => $executedTestCases,
                    'completion_rate' => $completionRate,
                ];
            })
            ->toArray();
    }

    /**
     * Utilisateurs récents
     */
    private function getRecentUsers(): array
    {
        return User::latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'created_at' => $user->created_at,
                    'projects_count' => $user->role === 'manager'
                        ? $user->managedProjects()->count()
                        : $user->assignedProjects()->count(),
                ];
            })
            ->toArray();
    }

    /**
     * Alertes et notifications système
     */
    private function getSystemAlerts(): array
    {
        $alerts = [];

        // Bugs critiques non assignés
        $unassignedCriticalBugs = Bug::where('severity', 'critical')
            ->where('status', 'open')
            ->whereNull('assigned_to')
            ->count();

        if ($unassignedCriticalBugs > 0) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'alert-triangle',
                'title' => 'Bugs critiques non assignés',
                'message' => "{$unassignedCriticalBugs} bug(s) critique(s) en attente d'assignation",
                'action' => 'Voir les bugs',
                'url' => route('admin.bugs.index', ['severity' => 'critical', 'assigned_to' => 'unassigned'])
            ];
        }

        // Campagnes en retard
        $overdueCampaigns = TestCampaign::where('status', TestCampaign::STATUS_IN_PROGRESS)
            ->where('end_date', '<', now())
            ->count();

        if ($overdueCampaigns > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'clock',
                'title' => 'Campagnes en retard',
                'message' => "{$overdueCampaigns} campagne(s) dépassent leur date de fin prévue",
                'action' => 'Voir les campagnes',
                'url' => route('admin.campaigns.index', ['status' => 'overdue'])
            ];
        }

        // Utilisateurs inactifs récemment créés
        $inactiveNewUsers = User::where('is_active', false)
            ->where('created_at', '>', now()->subDays(7))
            ->count();

        if ($inactiveNewUsers > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'user-x',
                'title' => 'Nouveaux utilisateurs inactifs',
                'message' => "{$inactiveNewUsers} utilisateur(s) créé(s) récemment sont inactifs",
                'action' => 'Activer les comptes',
                'url' => route('admin.users.index', ['status' => 'inactive'])
            ];
        }

        // Projets sans activité récente
        $inactiveProjects = Project::where('status', 'active')
            ->whereDoesntHave('campaigns', function ($query) {
                $query->where('created_at', '>', now()->subMonth());
            })
            ->whereDoesntHave('testScenarios', function ($query) {
                $query->where('created_at', '>', now()->subMonth());
            })
            ->count();

        if ($inactiveProjects > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'folder',
                'title' => 'Projets inactifs',
                'message' => "{$inactiveProjects} projet(s) actif(s) sans activité depuis un mois",
                'action' => 'Voir les projets',
                'url' => route('admin.projects.index', ['filter' => 'inactive'])
            ];
        }

        return $alerts;
    }

    /**
     * API pour les données en temps réel (AJAX)
     */
    public function getRealtimeStats()
    {
        return response()->json([
            'executions_today' => TestExecution::whereDate('executed_at', today())->count(),
            'new_bugs_today' => Bug::whereDate('created_at', today())->count(),
            'active_users' => User::where('is_active', true)->count(),
            'active_campaigns' => TestCampaign::where('status', TestCampaign::STATUS_IN_PROGRESS)->count(),
        ]);
    }

    /**
     * Export des statistiques
     */
    public function exportStats(Request $request)
    {
        $format = $request->get('format', 'csv');
        $period = $request->get('period', 'month'); // month, quarter, year

        $data = $this->getExportData($period);

        switch ($format) {
            case 'pdf':
                return $this->exportStatsToPdf($data, $period);
            case 'excel':
                return $this->exportStatsToExcel($data, $period);
            default:
                return $this->exportStatsToCsv($data, $period);
        }
    }

    /**
     * Données pour l'export
     */
    private function getExportData(string $period): array
    {
        $startDate = match ($period) {
            'quarter' => now()->subMonths(3),
            'year' => now()->subYear(),
            default => now()->subMonth(),
        };

        return [
            'period' => $period,
            'start_date' => $startDate->format('d/m/Y'),
            'end_date' => now()->format('d/m/Y'),
            'users' => $this->getUserStats(),
            'projects' => $this->getProjectStats(),
            'campaigns' => $this->getCampaignStats(),
            'executions' => $this->getExecutionStats(),
            'bugs' => $this->getBugStats(),
        ];
    }

    /**
     * Export CSV
     */
    private function exportStatsToCsv(array $data, string $period): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $filename = "admin_stats_{$period}_" . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            // En-têtes
            fputcsv($file, ['Statistiques Administrateur - ' . ucfirst($data['period'])]);
            fputcsv($file, ['Période', $data['start_date'] . ' - ' . $data['end_date']]);
            fputcsv($file, []);

            // Utilisateurs
            fputcsv($file, ['=== UTILISATEURS ===']);
            foreach ($data['users'] as $key => $value) {
                fputcsv($file, [$key, $value]);
            }
            fputcsv($file, []);

            // Projets
            fputcsv($file, ['=== PROJETS ===']);
            foreach ($data['projects'] as $key => $value) {
                fputcsv($file, [$key, $value]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export PDF (implémentation de base)
     */
    private function exportStatsToPdf(array $data, string $period)
    {
        // Implementation avec DomPDF
        // return PDF::loadView('admin.exports.stats', compact('data', 'period'))->download('stats.pdf');

        // Pour l'exemple, on retourne du CSV
        return $this->exportStatsToCsv($data, $period);
    }
}
