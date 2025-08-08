<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use App\Models\TestExecution;
use App\Models\Bug;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Dashboard principal avec statistiques générales
     */
    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        $stats = $this->getGlobalStats($user);
        $recentActivity = $this->getRecentActivity($user);
        $charts = $this->getChartData($user);

        if ($user->isAdmin()) {
            return view('admin.reports.dashboard', compact('stats', 'recentActivity', 'charts'));
        } elseif ($user->isManager()) {
            return view('manager.reports.dashboard', compact('stats', 'recentActivity', 'charts'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.reports.dashboard', compact('stats', 'recentActivity', 'charts'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Rapport détaillé d'une campagne
     */
    public function campaignReport(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas accès à cette campagne');
        }

        $campaign->load([
            'project.creator',
            'testCases.scenario',
            'testCases.executions' => function($query) use ($campaign) {
                $query->where('campaign_id', $campaign->id)->with('executor');
            },
            'executions.testCase.scenario',
            'bugs.reporter'
        ]);

        $report = [
            'campaign' => $campaign,
            'overview' => $this->getCampaignOverview($campaign),
            'execution_details' => $this->getCampaignExecutionDetails($campaign),
            'tester_performance' => $this->getTesterPerformance($campaign),
            'bug_analysis' => $this->getBugAnalysis($campaign),
            'timeline' => $this->getCampaignTimeline($campaign),
            'recommendations' => $this->getCampaignRecommendations($campaign),
        ];

        return view('reports.campaign', compact('report'));
    }

    /**
     * Rapport de performance d'un testeur
     */
    public function testerReport(User $tester, Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewTesterReport($user, $tester)) {
            abort(403, 'Vous n\'avez pas accès à ce rapport');
        }

        $dateFrom = $request->get('date_from', now()->subMonth());
        $dateTo = $request->get('date_to', now());

        $report = [
            'tester' => $tester,
            'period' => ['from' => $dateFrom, 'to' => $dateTo],
            'execution_stats' => $this->getTesterExecutionStats($tester, $dateFrom, $dateTo),
            'bug_stats' => $this->getTesterBugStats($tester, $dateFrom, $dateTo),
            'project_activity' => $this->getTesterProjectActivity($tester, $dateFrom, $dateTo),
            'quality_metrics' => $this->getTesterQualityMetrics($tester, $dateFrom, $dateTo),
            'progression' => $this->getTesterProgression($tester, $dateFrom, $dateTo),
        ];

        return view('reports.tester', compact('report'));
    }

    /**
     * Rapport qualité d'un projet
     */
    public function projectQualityReport(Project $project, Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewProject($user, $project)) {
            abort(403, 'Vous n\'avez pas accès à ce projet');
        }

        $dateFrom = $request->get('date_from', $project->start_date ?? now()->subMonth());
        $dateTo = $request->get('date_to', now());

        $report = [
            'project' => $project,
            'period' => ['from' => $dateFrom, 'to' => $dateTo],
            'test_coverage' => $this->getTestCoverage($project),
            'execution_trends' => $this->getExecutionTrends($project, $dateFrom, $dateTo),
            'bug_trends' => $this->getBugTrends($project, $dateFrom, $dateTo),
            'scenario_status' => $this->getScenarioStatus($project),
            'team_performance' => $this->getTeamPerformance($project, $dateFrom, $dateTo),
            'quality_indicators' => $this->getQualityIndicators($project, $dateFrom, $dateTo),
        ];

        return view('reports.project-quality', compact('report'));
    }

    /**
     * Exporter un rapport en PDF ou Excel
     */
    public function exportReport(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'type' => 'required|in:campaign,project,tester,global',
            'format' => 'required|in:pdf,excel',
            'entity_id' => 'required|integer',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        switch ($request->type) {
            case 'campaign':
                $campaign = TestCampaign::findOrFail($request->entity_id);
                if (!$this->canViewCampaign($user, $campaign)) {
                    abort(403);
                }
                return $this->exportCampaignReport($campaign, $request->format);

            case 'project':
                $project = Project::findOrFail($request->entity_id);
                if (!$this->canViewProject($user, $project)) {
                    abort(403);
                }
                return $this->exportProjectReport($project, $request->format, $request->date_from, $request->date_to);

            case 'tester':
                $tester = User::findOrFail($request->entity_id);
                if (!$this->canViewTesterReport($user, $tester)) {
                    abort(403);
                }
                return $this->exportTesterReport($tester, $request->format, $request->date_from, $request->date_to);

            case 'global':
                if (!$user->isAdmin()) {
                    abort(403);
                }
                return $this->exportGlobalReport($request->format, $request->date_from, $request->date_to);
        }

        abort(400, 'Type de rapport invalide');
    }

    // Méthodes privées pour les calculs de statistiques

    private function getGlobalStats(User $user): array
    {
        $baseQuery = function($model) use ($user) {
            if ($user->isAdmin()) {
                return $model::query();
            } elseif ($user->isManager()) {
                return $model::whereHas('project', function($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
            } else {
                return $model::whereHas('project.testers', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                });
            }
        };

        $stats = [
            'projects' => $user->isAdmin() ? Project::count() : 
                         ($user->isManager() ? $user->ownedProjects()->count() : $user->assignedProjects()->count()),
            'campaigns' => $baseQuery(TestCampaign::class)->count(),
            'test_cases' => $baseQuery(TestCase::class)->count(),
            'executions' => $baseQuery(TestExecution::class)->count(),
            'bugs' => $baseQuery(Bug::class)->count(),
        ];

        // Statistiques spécifiques selon le rôle
        if ($user->isTesteurJunior()) {
            $stats['my_executions'] = $user->executedTests()->count();
            $stats['my_bugs'] = $user->reportedBugs()->count();
            $stats['assigned_bugs'] = $user->assignedBugs()->count();
        }

        return $stats;
    }

    private function getRecentActivity(User $user): array
    {
        $activities = [];

        // Exécutions récentes
        $executions = TestExecution::with(['testCase.scenario', 'executor'])
            ->when($user->isManager(), function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            })
            ->when($user->isTesteurJunior(), function($q) use ($user) {
                $q->where('executed_by', $user->id);
            })
            ->orderBy('executed_at', 'desc')
            ->limit(10)
            ->get();

        foreach ($executions as $execution) {
            $activities[] = [
                'type' => 'execution',
                'icon' => 'play-circle',
                'title' => "Test exécuté: {$execution->testCase->title}",
                'description' => "Statut: {$execution->getStatusName()}",
                'user' => $execution->executor->name,
                'date' => $execution->executed_at,
                'status_class' => $execution->getStatusClass(),
            ];
        }

        // Bugs récents
        $bugs = Bug::with(['reporter', 'testCase'])
            ->when($user->isManager(), function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            })
            ->when($user->isTesteurJunior(), function($q) use ($user) {
                $q->where('reported_by', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($bugs as $bug) {
            $activities[] = [
                'type' => 'bug',
                'icon' => 'bug',
                'title' => "Bug signalé: {$bug->title}",
                'description' => "Sévérité: {$bug->getSeverityName()}",
                'user' => $bug->reporter->name,
                'date' => $bug->created_at,
                'status_class' => $bug->getSeverityClass(),
            ];
        }

        // Trier par date
        usort($activities, function($a, $b) {
            return $b['date'] <=> $a['date'];
        });

        return array_slice($activities, 0, 15);
    }

    private function getChartData(User $user): array
    {
        $charts = [];

        // Graphique des exécutions par statut
        $executionStats = TestExecution::selectRaw('status, COUNT(*) as count')
            ->when($user->isManager(), function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            })
            ->when($user->isTesteurJunior(), function($q) use ($user) {
                $q->where('executed_by', $user->id);
            })
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $charts['execution_status'] = [
            'labels' => array_keys(TestExecution::getStatuses()),
            'data' => array_values($executionStats),
            'colors' => ['#28a745', '#dc3545', '#ffc107', '#6c757d'],
        ];

        // Graphique des bugs par sévérité
        $bugStats = Bug::selectRaw('severity, COUNT(*) as count')
            ->when($user->isManager(), function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            })
            ->when($user->isTesteurJunior(), function($q) use ($user) {
                $q->where('reported_by', $user->id);
            })
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        $charts['bug_severity'] = [
            'labels' => array_keys(Bug::getSeverities()),
            'data' => array_values($bugStats),
            'colors' => ['#28a745', '#ffc107', '#fd7e14', '#dc3545'],
        ];

        // Évolution mensuelle des exécutions
        $monthlyExecutions = TestExecution::selectRaw('DATE_FORMAT(executed_at, "%Y-%m") as month, COUNT(*) as count')
            ->when($user->isManager(), function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            })
            ->when($user->isTesteurJunior(), function($q) use ($user) {
                $q->where('executed_by', $user->id);
            })
            ->where('executed_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $charts['monthly_executions'] = [
            'labels' => array_keys($monthlyExecutions),
            'data' => array_values($monthlyExecutions),
        ];

        return $charts;
    }

    // Méthodes pour les rapports spécifiques

    private function getCampaignOverview(TestCampaign $campaign): array
    {
        $totalTestCases = $campaign->testCases->count();
        $executedCount = $campaign->executions->count();
        $uniqueExecutedCases = $campaign->executions->unique('test_case_id')->count();

        return [
            'total_test_cases' => $totalTestCases,
            'executed_cases' => $uniqueExecutedCases,
            'total_executions' => $executedCount,
            'completion_rate' => $totalTestCases > 0 ? round(($uniqueExecutedCases / $totalTestCases) * 100, 2) : 0,
            'execution_stats' => $campaign->execution_stats,
            'duration' => $campaign->duration,
            'bugs_found' => $campaign->bugs->count(),
        ];
    }

    private function getCampaignExecutionDetails(TestCampaign $campaign): array
    {
        return $campaign->testCases->map(function($testCase) use ($campaign) {
            $latestExecution = $testCase->executions->first();
            return [
                'test_case' => $testCase,
                'scenario' => $testCase->scenario,
                'latest_execution' => $latestExecution,
                'execution_count' => $testCase->executions->count(),
                'bugs_count' => $testCase->bugs->count(),
            ];
        })->toArray();
    }

    private function getTesterPerformance(TestCampaign $campaign): array
    {
        $testerStats = [];
        
        foreach ($campaign->executions as $execution) {
            $testerId = $execution->executed_by;
            
            if (!isset($testerStats[$testerId])) {
                $testerStats[$testerId] = [
                    'tester' => $execution->executor,
                    'total_executions' => 0,
                    'passed' => 0,
                    'failed' => 0,
                    'blocked' => 0,
                    'skipped' => 0,
                    'bugs_found' => 0,
                ];
            }
            
            $testerStats[$testerId]['total_executions']++;
            $testerStats[$testerId][$execution->status]++;
        }

        // Ajouter le nombre de bugs trouvés par testeur
        foreach ($campaign->bugs as $bug) {
            if (isset($testerStats[$bug->reported_by])) {
                $testerStats[$bug->reported_by]['bugs_found']++;
            }
        }

        return array_values($testerStats);
    }

    private function getBugAnalysis(TestCampaign $campaign): array
    {
        $bugs = $campaign->bugs;
        
        return [
            'total' => $bugs->count(),
            'by_severity' => $bugs->groupBy('severity')->map->count(),
            'by_status' => $bugs->groupBy('status')->map->count(),
            'by_scenario' => $bugs->groupBy('scenario.title')->map->count()->take(5),
            'critical_bugs' => $bugs->where('severity', Bug::SEVERITY_CRITICAL),
            'open_bugs' => $bugs->where('status', Bug::STATUS_OPEN),
        ];
    }

    private function getCampaignTimeline(TestCampaign $campaign): array
    {
        $timeline = [];
        
        // Événements d'exécution
        foreach ($campaign->executions as $execution) {
            $timeline[] = [
                'date' => $execution->executed_at,
                'type' => 'execution',
                'title' => "Test exécuté: {$execution->testCase->title}",
                'status' => $execution->status,
                'user' => $execution->executor->name,
            ];
        }
        
        // Événements de bugs
        foreach ($campaign->bugs as $bug) {
            $timeline[] = [
                'date' => $bug->created_at,
                'type' => 'bug',
                'title' => "Bug signalé: {$bug->title}",
                'severity' => $bug->severity,
                'user' => $bug->reporter->name,
            ];
        }
        
        // Trier par date
        usort($timeline, function($a, $b) {
            return $a['date'] <=> $b['date'];
        });
        
        return $timeline;
    }

    private function getCampaignRecommendations(TestCampaign $campaign): array
    {
        $recommendations = [];
        $stats = $campaign->execution_stats;
        
        // Recommandations basées sur le taux de réussite
        if ($stats['executed'] > 0) {
            $successRate = ($stats['passed'] / $stats['executed']) * 100;
            
            if ($successRate < 70) {
                $recommendations[] = [
                    'type' => 'warning',
                    'title' => 'Taux de réussite faible',
                    'description' => "Le taux de réussite de {$successRate}% est inférieur aux standards. Considérez une révision des tests ou du code.",
                ];
            }
        }
        
        // Recommandations basées sur les bugs
        $criticalBugs = $campaign->bugs->where('severity', Bug::SEVERITY_CRITICAL)->count();
        if ($criticalBugs > 0) {
            $recommendations[] = [
                'type' => 'danger',
                'title' => 'Bugs critiques détectés',
                'description' => "{$criticalBugs} bug(s) critique(s) ont été détectés. Traitez-les prioritairement.",
            ];
        }
        
        // Recommandations basées sur la couverture
        $completionRate = $campaign->completion_rate;
        if ($completionRate < 80) {
            $recommendations[] = [
                'type' => 'info',
                'title' => 'Couverture de test incomplète',
                'description' => "Seulement {$completionRate}% des tests ont été exécutés. Planifiez l'exécution des tests restants.",
            ];
        }
        
        return $recommendations;
    }

    // Méthodes de vérification des permissions

    private function canViewCampaign(User $user, TestCampaign $campaign): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $campaign->project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            return $campaign->project->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    private function canViewTesterReport(User $user, User $tester): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            // Manager peut voir les rapports des testeurs de ses projets
            return $tester->assignedProjects()->where('created_by', $user->id)->exists();
        }

        // Un testeur peut voir son propre rapport
        return $user->id === $tester->id;
    }

    private function canViewProject(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            return $project->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    // Méthodes d'export (à implémenter selon les packages choisis)
    private function exportCampaignReport(TestCampaign $campaign, string $format)
    {
        // Implémentation avec PDF/Excel selon les packages installés
        // Exemple avec DomPDF ou Laravel Excel
        
        return response()->download(
            storage_path("app/exports/campaign_{$campaign->id}_report.{$format}")
        );
    }

    private function exportProjectReport(Project $project, string $format, $dateFrom = null, $dateTo = null)
    {
        // Implémentation export projet
        return response()->download(
            storage_path("app/exports/project_{$project->id}_report.{$format}")
        );
    }

    private function exportTesterReport(User $tester, string $format, $dateFrom = null, $dateTo = null)
    {
        // Implémentation export testeur
        return response()->download(
            storage_path("app/exports/tester_{$tester->id}_report.{$format}")
        );
    }

    private function exportGlobalReport(string $format, $dateFrom = null, $dateTo = null)
    {
        // Implémentation export global
        return response()->download(
            storage_path("app/exports/global_report.{$format}")
        );
    }
}