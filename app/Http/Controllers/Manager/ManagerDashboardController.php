<?php

namespace App\Http\Controllers\Manager;

use App\Models\Bug;
use App\Models\User;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use App\Models\TestExecution;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ManagerDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager');
    }

    /**
     * Affichage du tableau de bord manager
     */
    public function index(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        // 1. Statistiques générales
        $generalStats = $this->getGeneralStats($manager);

        // 2. Projets récents et statistiques par projet
        $projectsStats = $this->getProjectsStats($manager);

        // 3. Campagnes de test en cours
        $activeCampaigns = $this->getActiveCampaigns($manager);

        // 4. Activité des testeurs
        $testersActivity = $this->getTestersActivity($manager);

        // 5. Bugs récents et critiques
        $bugsStats = $this->getBugsStats($manager);

        // 6. Exécutions récentes
        $recentExecutions = $this->getRecentExecutions($manager);

        // 7. Progression des campagnes
        $campaignsProgress = $this->getCampaignsProgress($manager);

        // 8. Alertes et notifications
        $alerts = $this->getAlerts($manager);

        // 9. Données pour les graphiques
        $chartsData = $this->getChartsData($manager, $request);

        return view('manager.dashboard', compact(
            'generalStats',
            'projectsStats',
            'activeCampaigns',
            'testersActivity',
            'bugsStats',
            'recentExecutions',
            'campaignsProgress',
            'alerts',
            'chartsData'
        ));
    }

    /**
     * Statistiques générales du manager
     */
    private function getGeneralStats(User $manager): array
    {
        $managerProjects = Project::where('created_by', $manager->id);

        return [
            'total_projects' => $managerProjects->count(),
            'active_projects' => $managerProjects->where('status', 'active')->count(),
            'total_campaigns' => TestCampaign::whereHas('project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->count(),
            'active_campaigns' => TestCampaign::whereHas('project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->where('status', TestCampaign::STATUS_IN_PROGRESS)->count(),
            'total_testers' => User::whereHas('projects', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->where('role', User::ROLE_TESTEUR_JUNIOR)->distinct()->count(),
            'total_test_cases' => TestCase::whereHas('scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->count(),
            'executed_test_cases' => TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->distinct('test_case_id')->count(),
            'total_bugs' => Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->count(),
            'critical_bugs' => Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->where('severity', 'critical')->where('status', '!=', 'resolved')->count(),
        ];
    }

    /**
     * Statistiques détaillées par projet
     */
    private function getProjectsStats(User $manager): array
    {
        $projects = Project::where('created_by', $manager->id)
            ->with(['testScenarios', 'testers'])
            ->withCount([
                'testScenarios',
                'testScenarios as validated_scenarios_count' => function ($query) {
                    $query->where('validation_status', 'validated');
                }
            ])
            ->get()
            ->map(function ($project) {
                $totalTestCases = TestCase::whereHas('scenario', function ($q) use ($project) {
                    $q->where('project_id', $project->id);
                })->count();

                $executedTestCases = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
                    $q->where('project_id', $project->id);
                })->distinct('test_case_id')->count();

                $activeCampaigns = TestCampaign::where('project_id', $project->id)
                    ->where('status', TestCampaign::STATUS_IN_PROGRESS)
                    ->count();

                $openBugs = Bug::whereHas('testCase.scenario', function ($q) use ($project) {
                    $q->where('project_id', $project->id);
                })->where('status', '!=', 'resolved')->count();

                return [
                    'project' => $project,
                    'test_scenarios_count' => $project->test_scenarios_count,
                    'validated_scenarios_count' => $project->validated_scenarios_count,
                    'test_cases_count' => $totalTestCases,
                    'executed_test_cases_count' => $executedTestCases,
                    'testers_count' => $project->testers->count(),
                    'active_campaigns_count' => $activeCampaigns,
                    'open_bugs_count' => $openBugs,
                    'completion_rate' => $totalTestCases > 0 
                        ? round(($executedTestCases / $totalTestCases) * 100, 2)
                        : 0,
                    'validation_rate' => $project->test_scenarios_count > 0
                        ? round(($project->validated_scenarios_count / $project->test_scenarios_count) * 100, 2)
                        : 0,
                ];
            });

        return $projects->toArray();
    }

    /**
     * Campagnes actives avec progression
     */
    private function getActiveCampaigns(User $manager): array
    {
        return TestCampaign::whereHas('project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('status', TestCampaign::STATUS_IN_PROGRESS)
            ->with(['project'])
            ->withCount(['testCases', 'executions'])
            ->get()
            ->map(function ($campaign) {
                $totalTestCases = $campaign->test_cases_count;
                $executedCount = TestExecution::where('campaign_id', $campaign->id)
                    ->distinct('test_case_id')
                    ->count();

                $passedCount = TestExecution::where('campaign_id', $campaign->id)
                    ->where('status', 'passed')
                    ->distinct('test_case_id')
                    ->count();

                return [
                    'campaign' => $campaign,
                    'total_test_cases' => $totalTestCases,
                    'executed_count' => $executedCount,
                    'passed_count' => $passedCount,
                    'completion_rate' => $totalTestCases > 0 
                        ? round(($executedCount / $totalTestCases) * 100, 2)
                        : 0,
                    'success_rate' => $executedCount > 0 
                        ? round(($passedCount / $executedCount) * 100, 2)
                        : 0,
                ];
            })
            ->toArray();
    }

    /**
     * Activité des testeurs
     */
    private function getTestersActivity(User $manager): array
    {
        $dateFrom = now()->subDays(30);
        $dateTo = now();

        $testers = User::whereHas('projects', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('role', User::ROLE_TESTEUR_JUNIOR)
            ->where('is_active', true)
            ->get()
            ->map(function ($tester) use ($manager, $dateFrom, $dateTo) {
                $executions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                    $q->where('created_by', $manager->id);
                })
                    ->where('executed_by', $tester->id)
                    ->whereBetween('executed_at', [$dateFrom, $dateTo])
                    ->get();

                $bugsReported = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                    $q->where('created_by', $manager->id);
                })
                    ->where('reported_by', $tester->id)
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->count();

                $assignedProjects = $tester->projects()
                    ->where('created_by', $manager->id)
                    ->count();

                return [
                    'tester' => $tester,
                    'assigned_projects' => $assignedProjects,
                    'executions_count' => $executions->count(),
                    'passed_executions' => $executions->where('status', 'passed')->count(),
                    'failed_executions' => $executions->where('status', 'failed')->count(),
                    'bugs_reported' => $bugsReported,
                    'success_rate' => $executions->count() > 0 
                        ? round(($executions->where('status', 'passed')->count() / $executions->count()) * 100, 2)
                        : 0,
                    'avg_daily_executions' => round($executions->count() / 30, 1),
                    'last_activity' => $executions->max('executed_at'),
                ];
            });

        return $testers->sortByDesc('executions_count')->values()->toArray();
    }

    /**
     * Statistiques des bugs
     */
    private function getBugsStats(User $manager): array
    {
        $bugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        });

        $recentBugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->with(['reporter', 'testCase.scenario'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $criticalBugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('severity', 'critical')
            ->where('status', '!=', 'resolved')
            ->with(['reporter', 'testCase.scenario'])
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'total_bugs' => $bugs->count(),
            'open_bugs' => $bugs->where('status', '!=', 'resolved')->count(),
            'critical_bugs' => $bugs->where('severity', 'critical')->where('status', '!=', 'resolved')->count(),
            'high_bugs' => $bugs->where('severity', 'high')->where('status', '!=', 'resolved')->count(),
            'resolved_bugs' => $bugs->where('status', 'resolved')->count(),
            'bugs_by_severity' => [
                'critical' => $bugs->where('severity', 'critical')->count(),
                'high' => $bugs->where('severity', 'high')->count(),
                'medium' => $bugs->where('severity', 'medium')->count(),
                'low' => $bugs->where('severity', 'low')->count(),
            ],
            'bugs_by_status' => [
                'open' => $bugs->where('status', 'open')->count(),
                'in_progress' => $bugs->where('status', 'in_progress')->count(),
                'resolved' => $bugs->where('status', 'resolved')->count(),
                'closed' => $bugs->where('status', 'closed')->count(),
            ],
            'recent_bugs' => $recentBugs,
            'critical_bugs_list' => $criticalBugs,
        ];
    }

    /**
     * Exécutions récentes
     */
    private function getRecentExecutions(User $manager): array
    {
        return TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->with(['testCase.scenario', 'executor', 'campaign'])
            ->orderBy('executed_at', 'desc')
            ->limit(15)
            ->get()
            ->map(function ($execution) {
                return [
                    'execution' => $execution,
                    'project_name' => $execution->testCase->scenario->project->name,
                    'scenario_title' => $execution->testCase->scenario->title,
                    'test_case_title' => $execution->testCase->title,
                    'executor_name' => $execution->executor->name,
                    'campaign_name' => $execution->campaign?->name,
                    'status' => $execution->status,
                    'executed_at' => $execution->executed_at,
                ];
            })
            ->toArray();
    }

    /**
     * Progression des campagnes
     */
    private function getCampaignsProgress(User $manager): array
    {
        return TestCampaign::whereHas('project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->with(['project'])
            ->get()
            ->map(function ($campaign) {
                $totalTestCases = $campaign->testCases()->count();
                $executedTestCases = TestExecution::where('campaign_id', $campaign->id)
                    ->distinct('test_case_id')
                    ->count();

                $results = TestExecution::where('campaign_id', $campaign->id)
                    ->selectRaw('status, COUNT(DISTINCT test_case_id) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
                    ->toArray();

                return [
                    'campaign' => $campaign,
                    'total_test_cases' => $totalTestCases,
                    'executed_test_cases' => $executedTestCases,
                    'completion_rate' => $totalTestCases > 0 
                        ? round(($executedTestCases / $totalTestCases) * 100, 2)
                        : 0,
                    'results' => [
                        'passed' => $results['passed'] ?? 0,
                        'failed' => $results['failed'] ?? 0,
                        'blocked' => $results['blocked'] ?? 0,
                        'skipped' => $results['skipped'] ?? 0,
                    ],
                    'success_rate' => $executedTestCases > 0 
                        ? round((($results['passed'] ?? 0) / $executedTestCases) * 100, 2)
                        : 0,
                ];
            })
            ->toArray();
    }

    /**
     * Alertes et notifications importantes
     */
    private function getAlerts(User $manager): array
    {
        $alerts = [];

        // Bugs critiques non résolus
        $criticalBugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('severity', 'critical')
            ->where('status', '!=', 'resolved')
            ->count();

        if ($criticalBugs > 0) {
            $alerts[] = [
                'type' => 'critical',
                'title' => 'Bugs critiques',
                'message' => "Vous avez {$criticalBugs} bug(s) critique(s) non résolu(s)",
                'count' => $criticalBugs,
                'route' => 'manager.bugs.index',
                'params' => ['severity' => 'critical', 'status' => 'open']
            ];
        }

        // Campagnes en retard
        $overdueCampaigns = TestCampaign::whereHas('project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('status', TestCampaign::STATUS_IN_PROGRESS)
            ->where('end_date', '<', now())
            ->count();

        if ($overdueCampaigns > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Campagnes en retard',
                'message' => "Vous avez {$overdueCampaigns} campagne(s) en retard",
                'count' => $overdueCampaigns,
                'route' => 'manager.campaigns.index',
                'params' => ['status' => 'in_progress']
            ];
        }

        

        // Projets sans testeurs
        $projectsWithoutTesters = Project::where('created_by', $manager->id)
            ->where('status', 'active')
            ->whereDoesntHave('testers')
            ->count();

        if ($projectsWithoutTesters > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Projets sans testeurs',
                'message' => "{$projectsWithoutTesters} projet(s) actif(s) n'ont aucun testeur assigné",
                'count' => $projectsWithoutTesters,
                'route' => 'manager.projects.index',
                'params' => ['status' => 'active']
            ];
        }

        return $alerts;
    }

    /**
     * Données pour les graphiques du tableau de bord
     */
    private function getChartsData(User $manager, Request $request): array
    {
        $period = $request->get('period', '30'); // 7, 30, 90 jours
        $dateFrom = now()->subDays((int)$period);
        $dateTo = now();

        return [
            'executions_trend' => $this->getExecutionsTrend($manager, $dateFrom, $dateTo),
            'bugs_trend' => $this->getBugsTrend($manager, $dateFrom, $dateTo),
            'campaigns_status' => $this->getCampaignsStatusChart($manager),
            'testers_performance' => $this->getTestersPerformanceChart($manager, $dateFrom, $dateTo),
            'projects_progress' => $this->getProjectsProgressChart($manager),
            'quality_metrics' => $this->getQualityMetrics($manager, $dateFrom, $dateTo),
        ];
    }

    /**
     * Tendance des exécutions de tests
     */
    private function getExecutionsTrend(User $manager, $dateFrom, $dateTo): array
    {
        $executions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->whereBetween('executed_at', [$dateFrom, $dateTo])
            ->selectRaw('DATE(executed_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        $trend = [];
        $currentDate = $dateFrom->copy();

        while ($currentDate <= $dateTo) {
            $dateStr = $currentDate->format('Y-m-d');
            $dayExecutions = $executions->where('date', $dateStr);

            $trend[] = [
                'date' => $dateStr,
                'total' => $dayExecutions->sum('count'),
                'passed' => $dayExecutions->where('status', 'passed')->sum('count'),
                'failed' => $dayExecutions->where('status', 'failed')->sum('count'),
                'blocked' => $dayExecutions->where('status', 'blocked')->sum('count'),
                'skipped' => $dayExecutions->where('status', 'skipped')->sum('count'),
            ];

            $currentDate->addDay();
        }

        return $trend;
    }

    /**
     * Tendance des bugs
     */
    private function getBugsTrend(User $manager, $dateFrom, $dateTo): array
    {
        $bugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('DATE(created_at) as date, severity, COUNT(*) as count')
            ->groupBy('date', 'severity')
            ->orderBy('date')
            ->get();

        $trend = [];
        $currentDate = $dateFrom->copy();

        while ($currentDate <= $dateTo) {
            $dateStr = $currentDate->format('Y-m-d');
            $dayBugs = $bugs->where('date', $dateStr);

            $trend[] = [
                'date' => $dateStr,
                'total' => $dayBugs->sum('count'),
                'critical' => $dayBugs->where('severity', 'critical')->sum('count'),
                'high' => $dayBugs->where('severity', 'high')->sum('count'),
                'medium' => $dayBugs->where('severity', 'medium')->sum('count'),
                'low' => $dayBugs->where('severity', 'low')->sum('count'),
            ];

            $currentDate->addDay();
        }

        return $trend;
    }

    /**
     * Graphique du statut des campagnes
     */
    private function getCampaignsStatusChart(User $manager): array
    {
        return TestCampaign::whereHas('project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    /**
     * Performance des testeurs
     */
    private function getTestersPerformanceChart(User $manager, $dateFrom, $dateTo): array
    {
        return User::whereHas('projects', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('role', User::ROLE_TESTEUR_JUNIOR)
            ->where('is_active', true)
            ->get()
            ->map(function ($tester) use ($manager, $dateFrom, $dateTo) {
                $executions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                    $q->where('created_by', $manager->id);
                })
                    ->where('executed_by', $tester->id)
                    ->whereBetween('executed_at', [$dateFrom, $dateTo])
                    ->get();

                return [
                    'name' => $tester->name,
                    'executions' => $executions->count(),
                    'success_rate' => $executions->count() > 0 
                        ? round(($executions->where('status', 'passed')->count() / $executions->count()) * 100, 2)
                        : 0,
                ];
            })
            ->toArray();
    }

    /**
     * Progression des projets
     */
    private function getProjectsProgressChart(User $manager): array
    {
        return Project::where('created_by', $manager->id)
            ->get()
            ->map(function ($project) {
                $totalTestCases = TestCase::whereHas('scenario', function ($q) use ($project) {
                    $q->where('project_id', $project->id);
                })->count();

                $executedTestCases = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
                    $q->where('project_id', $project->id);
                })->distinct('test_case_id')->count();

                return [
                    'name' => $project->name,
                    'completion_rate' => $totalTestCases > 0 
                        ? round(($executedTestCases / $totalTestCases) * 100, 2)
                        : 0,
                ];
            })
            ->toArray();
    }

    /**
     * Métriques de qualité
     */
    private function getQualityMetrics(User $manager, $dateFrom, $dateTo): array
    {
        $executions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->whereBetween('executed_at', [$dateFrom, $dateTo])
            ->get();

        $bugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->get();

        $totalExecutions = $executions->count();
        $passedExecutions = $executions->where('status', 'passed')->count();

        return [
            'success_rate' => $totalExecutions > 0 
                ? round(($passedExecutions / $totalExecutions) * 100, 2)
                : 0,
            'bug_density' => $totalExecutions > 0 
                ? round($bugs->count() / $totalExecutions, 3)
                : 0,
            'critical_bug_rate' => $bugs->count() > 0 
                ? round(($bugs->where('severity', 'critical')->count() / $bugs->count()) * 100, 2)
                : 0,
            'avg_execution_time' => $executions->where('execution_time', '>', 0)->avg('execution_time') ?? 0,
        ];
    }

    /**
     * API pour récupérer les données filtrées (AJAX)
     */
    public function getFilteredData(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $period = $request->get('period', '30');
        $projectId = $request->get('project_id');

        $dateFrom = now()->subDays((int)$period);
        $dateTo = now();

        $data = [
            'executions_trend' => $this->getExecutionsTrend($manager, $dateFrom, $dateTo),
            'bugs_trend' => $this->getBugsTrend($manager, $dateFrom, $dateTo),
            'quality_metrics' => $this->getQualityMetrics($manager, $dateFrom, $dateTo),
        ];

        if ($projectId) {
            $data = $this->filterDataByProject($data, $projectId, $manager);
        }

        return response()->json($data);
    }

    /**
     * Filtrer les données par projet
     */
    private function filterDataByProject(array $data, int $projectId, User $manager): array
    {
        // Vérifier que le projet appartient au manager
        $project = Project::where('id', $projectId)
            ->where('created_by', $manager->id)
            ->first();

        if (!$project) {
            return $data;
        }

        // Refilter les données pour le projet spécifique
        // Cette méthode peut être étendue selon les besoins
        return $data;
    }

    /**
     * Exporter le rapport du tableau de bord
     */
    public function exportReport(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $format = $request->get('format', 'pdf'); // pdf, excel, csv
        $period = $request->get('period', '30');

        // Collecter toutes les données du tableau de bord
        $reportData = [
            'manager' => $manager,
            'period' => $period,
            'generated_at' => now(),
            'general_stats' => $this->getGeneralStats($manager),
            'projects_stats' => $this->getProjectsStats($manager),
            'campaigns_progress' => $this->getCampaignsProgress($manager),
            'testers_activity' => $this->getTestersActivity($manager),
            'bugs_stats' => $this->getBugsStats($manager),
        ];

        switch ($format) {
            case 'pdf':
                return $this->exportToPdf($reportData);
            case 'excel':
                return $this->exportToExcel($reportData);
            case 'csv':
                return $this->exportToCsv($reportData);
            default:
                return back()->with('error', 'Format non supporté');
        }
    }

    /**
     * Exporter en PDF
     */
    private function exportToPdf(array $data)
    {
        // Implémentation avec DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('manager.dashboard.report-pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 150,
                'defaultFont' => 'sans-serif',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
            ]);

        $filename = 'dashboard_report_' . now()->format('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Exporter en Excel
     */
    private function exportToExcel(array $data)
    {
        // Implémentation avec PhpSpreadsheet ou similaire
        $filename = 'dashboard_report_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        // Pour l'exemple, on retourne du CSV
        return $this->exportToCsv($data, $filename);
    }

    /**
     * Exporter en CSV
     */
    private function exportToCsv(array $data, string $filename = null)
    {
        $filename = $filename ?? 'dashboard_report_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            // En-têtes
            fputcsv($file, ['Rapport du Tableau de Bord Manager']);
            fputcsv($file, ['Généré le', $data['generated_at']->format('d/m/Y H:i')]);
            fputcsv($file, ['Manager', $data['manager']->name]);
            fputcsv($file, ['Période', $data['period'] . ' jours']);
            fputcsv($file, []);

            // Statistiques générales
            fputcsv($file, ['=== STATISTIQUES GÉNÉRALES ===']);
            fputcsv($file, ['Projets totaux', $data['general_stats']['total_projects']]);
            fputcsv($file, ['Projets actifs', $data['general_stats']['active_projects']]);
            fputcsv($file, ['Campagnes totales', $data['general_stats']['total_campaigns']]);
            fputcsv($file, ['Campagnes actives', $data['general_stats']['active_campaigns']]);
            fputcsv($file, ['Testeurs totaux', $data['general_stats']['total_testers']]);
            fputcsv($file, ['Cas de test totaux', $data['general_stats']['total_test_cases']]);
            fputcsv($file, ['Cas de test exécutés', $data['general_stats']['executed_test_cases']]);
            fputcsv($file, ['Bugs totaux', $data['general_stats']['total_bugs']]);
            fputcsv($file, ['Bugs critiques', $data['general_stats']['critical_bugs']]);
            fputcsv($file, []);

            // Statistiques par projet
            fputcsv($file, ['=== STATISTIQUES PAR PROJET ===']);
            fputcsv($file, [
                'Projet',
                'Scénarios',
                'Scénarios validés',
                'Cas de test',
                'Cas exécutés',
                'Testeurs',
                'Campagnes actives',
                'Bugs ouverts',
                'Taux completion',
                'Taux validation'
            ]);

            foreach ($data['projects_stats'] as $projectStat) {
                fputcsv($file, [
                    $projectStat['project']->name,
                    $projectStat['test_scenarios_count'],
                    $projectStat['validated_scenarios_count'],
                    $projectStat['test_cases_count'],
                    $projectStat['executed_test_cases_count'],
                    $projectStat['testers_count'],
                    $projectStat['active_campaigns_count'],
                    $projectStat['open_bugs_count'],
                    $projectStat['completion_rate'] . '%',
                    $projectStat['validation_rate'] . '%'
                ]);
            }
            fputcsv($file, []);

            // Progression des campagnes
            fputcsv($file, ['=== PROGRESSION DES CAMPAGNES ===']);
            fputcsv($file, [
                'Campagne',
                'Projet',
                'Cas de test totaux',
                'Cas exécutés',
                'Taux completion',
                'Réussis',
                'Échoués',
                'Bloqués',
                'Ignorés',
                'Taux réussite'
            ]);

            foreach ($data['campaigns_progress'] as $campaign) {
                fputcsv($file, [
                    $campaign['campaign']->name,
                    $campaign['campaign']->project->name,
                    $campaign['total_test_cases'],
                    $campaign['executed_test_cases'],
                    $campaign['completion_rate'] . '%',
                    $campaign['results']['passed'],
                    $campaign['results']['failed'],
                    $campaign['results']['blocked'],
                    $campaign['results']['skipped'],
                    $campaign['success_rate'] . '%'
                ]);
            }
            fputcsv($file, []);

            // Activité des testeurs
            fputcsv($file, ['=== ACTIVITÉ DES TESTEURS ===']);
            fputcsv($file, [
                'Testeur',
                'Projets assignés',
                'Exécutions',
                'Réussites',
                'Échecs',
                'Bugs reportés',
                'Taux réussite',
                'Moy. quotidienne',
                'Dernière activité'
            ]);

            foreach ($data['testers_activity'] as $tester) {
                fputcsv($file, [
                    $tester['tester']->name,
                    $tester['assigned_projects'],
                    $tester['executions_count'],
                    $tester['passed_executions'],
                    $tester['failed_executions'],
                    $tester['bugs_reported'],
                    $tester['success_rate'] . '%',
                    $tester['avg_daily_executions'],
                    $tester['last_activity'] ? $tester['last_activity']->format('d/m/Y H:i') : 'Aucune'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API pour obtenir les statistiques en temps réel
     */
    public function getRealtimeStats(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $stats = [
            'executions_today' => TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->whereDate('executed_at', today())->count(),

            'bugs_today' => Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })->whereDate('created_at', today())->count(),

            'active_testers_today' => TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })
                ->whereDate('executed_at', today())
                ->distinct('executed_by')
                ->count(),

            'completion_rate_today' => $this->getTodayCompletionRate($manager),

            'critical_bugs_count' => Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })
                ->where('severity', 'critical')
                ->where('status', '!=', 'resolved')
                ->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Calcul du taux de completion du jour
     */
    private function getTodayCompletionRate(User $manager): float
    {
        $plannedExecutions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->whereHas('campaign', function ($q) {
                $q->where('status', TestCampaign::STATUS_IN_PROGRESS)
                    ->whereDate('start_date', '<=', today())
                    ->whereDate('end_date', '>=', today());
            })
            ->distinct('test_case_id')
            ->count();

        $completedExecutions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->whereDate('executed_at', today())
            ->distinct('test_case_id')
            ->count();

        return $plannedExecutions > 0 
            ? round(($completedExecutions / $plannedExecutions) * 100, 2)
            : 0;
    }

    /**
     * Obtenir les données de comparaison avec la période précédente
     */
    public function getComparisonData(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $period = (int)$request->get('period', 30);
        
        $currentPeriodStart = now()->subDays($period);
        $currentPeriodEnd = now();
        
        $previousPeriodStart = now()->subDays($period * 2);
        $previousPeriodEnd = now()->subDays($period);

        $currentStats = $this->getPerformanceStats($manager, $currentPeriodStart, $currentPeriodEnd);
        $previousStats = $this->getPerformanceStats($manager, $previousPeriodStart, $previousPeriodEnd);

        $comparison = [];
        foreach ($currentStats as $key => $currentValue) {
            $previousValue = $previousStats[$key] ?? 0;
            $change = $previousValue != 0 
                ? round((($currentValue - $previousValue) / $previousValue) * 100, 2)
                : ($currentValue > 0 ? 100 : 0);

            $comparison[$key] = [
                'current' => $currentValue,
                'previous' => $previousValue,
                'change' => $change,
                'trend' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'stable')
            ];
        }

        return response()->json($comparison);
    }

    /**
     * Statistiques de performance pour une période donnée
     */
    private function getPerformanceStats(User $manager, $dateFrom, $dateTo): array
    {
        $executions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })->whereBetween('executed_at', [$dateFrom, $dateTo]);

        $bugs = Bug::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })->whereBetween('created_at', [$dateFrom, $dateTo]);

        $totalExecutions = $executions->count();
        $passedExecutions = $executions->where('status', 'passed')->count();

        return [
            'total_executions' => $totalExecutions,
            'passed_executions' => $passedExecutions,
            'success_rate' => $totalExecutions > 0 ? round(($passedExecutions / $totalExecutions) * 100, 2) : 0,
            'total_bugs' => $bugs->count(),
            'critical_bugs' => $bugs->where('severity', 'critical')->count(),
            'bug_density' => $totalExecutions > 0 ? round($bugs->count() / $totalExecutions, 3) : 0,
        ];
    }

    /**
     * Obtenir les recommandations d'amélioration
     */
    public function getRecommendations()
    {
        /** @var User $manager */
        $manager = Auth::user();

        $recommendations = [];

        // Analyser les projets sans testeurs
        $projectsWithoutTesters = Project::where('created_by', $manager->id)
            ->where('status', 'active')
            ->whereDoesntHave('testers')
            ->count();

        if ($projectsWithoutTesters > 0) {
            $recommendations[] = [
                'type' => 'assignment',
                'priority' => 'high',
                'title' => 'Assigner des testeurs aux projets',
                'description' => "Vous avez {$projectsWithoutTesters} projet(s) actif(s) sans testeurs assignés",
                'action' => 'Assignez des testeurs pour commencer les tests',
                'route' => 'manager.projects.index'
            ];
        }

        // Analyser les campagnes en retard
        $overdueCampaigns = TestCampaign::whereHas('project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('status', TestCampaign::STATUS_IN_PROGRESS)
            ->where('end_date', '<', now())
            ->count();

        if ($overdueCampaigns > 0) {
            $recommendations[] = [
                'type' => 'timeline',
                'priority' => 'high',
                'title' => 'Réviser les délais des campagnes',
                'description' => "{$overdueCampaigns} campagne(s) ont dépassé leur date de fin",
                'action' => 'Révisez les plannings ou étendez les délais',
                'route' => 'manager.campaigns.index'
            ];
        }

        // Analyser la répartition de charge
        $testersWorkload = User::whereHas('projects', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('role', User::ROLE_TESTEUR_JUNIOR)
            ->withCount(['executions as executions_last_week' => function ($query) {
                $query->where('executed_at', '>=', now()->subWeek());
            }])
            ->get();

        $overloadedTesters = $testersWorkload->where('executions_last_week', '>', 50)->count();
        $underloadedTesters = $testersWorkload->where('executions_last_week', '<', 10)->count();

        if ($overloadedTesters > 0 || $underloadedTesters > 0) {
            $recommendations[] = [
                'type' => 'workload',
                'priority' => 'medium',
                'title' => 'Équilibrer la charge de travail',
                'description' => "Répartition inégale: {$overloadedTesters} testeur(s) surchargé(s), {$underloadedTesters} sous-utilisé(s)",
                'action' => 'Redistribuez les assignations pour optimiser la productivité',
                'route' => 'manager.testers.index'
            ];
        }

        // Analyser le taux d'échec élevé
        $recentExecutions = TestExecution::whereHas('testCase.scenario.project', function ($q) use ($manager) {
            $q->where('created_by', $manager->id);
        })
            ->where('executed_at', '>=', now()->subWeek())
            ->get();

        $failureRate = $recentExecutions->count() > 0 
            ? ($recentExecutions->where('status', 'failed')->count() / $recentExecutions->count()) * 100
            : 0;

        if ($failureRate > 30) {
            $recommendations[] = [
                'type' => 'quality',
                'priority' => 'high',
                'title' => 'Améliorer la qualité des tests',
                'description' => "Taux d'échec élevé: {$failureRate}% cette semaine",
                'action' => 'Analysez les causes des échecs et améliorez les cas de test',
                'route' => 'manager.executions.index'
            ];
        }

        // Trier par priorité
        usort($recommendations, function ($a, $b) {
            $priorities = ['high' => 3, 'medium' => 2, 'low' => 1];
            return $priorities[$b['priority']] - $priorities[$a['priority']];
        });

        return response()->json($recommendations);
    }

    /**
     * Configuration des préférences du tableau de bord
     */
    public function updateDashboardPreferences(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $request->validate([
            'default_period' => 'in:7,30,90',
            'show_charts' => 'boolean',
            'show_alerts' => 'boolean',
            'email_notifications' => 'boolean',
            'preferred_view' => 'in:grid,list',
        ]);

        // Sauvegarder les préférences (par exemple dans une table user_preferences)
        $preferences = [
            'dashboard' => [
                'default_period' => $request->get('default_period', '30'),
                'show_charts' => $request->boolean('show_charts', true),
                'show_alerts' => $request->boolean('show_alerts', true),
                'email_notifications' => $request->boolean('email_notifications', true),
                'preferred_view' => $request->get('preferred_view', 'grid'),
            ]
        ];

        // Mise à jour des préférences utilisateur
        DB::table('user_preferences')->updateOrInsert(
            ['user_id' => $manager->id],
            [
                'preferences' => json_encode($preferences),
                'updated_at' => now()
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Préférences mises à jour avec succès'
        ]);
    }

    /**
     * Obtenir les préférences du tableau de bord
     */
    public function getDashboardPreferences()
    {
        /** @var User $manager */
        $manager = Auth::user();

        $preferences = DB::table('user_preferences')
            ->where('user_id', $manager->id)
            ->first();

        $defaultPreferences = [
            'dashboard' => [
                'default_period' => '30',
                'show_charts' => true,
                'show_alerts' => true,
                'email_notifications' => true,
                'preferred_view' => 'grid',
            ]
        ];

        if ($preferences) {
            $userPreferences = json_decode($preferences->preferences, true);
            return response()->json($userPreferences['dashboard'] ?? $defaultPreferences['dashboard']);
        }

        return response()->json($defaultPreferences['dashboard']);
    }
}