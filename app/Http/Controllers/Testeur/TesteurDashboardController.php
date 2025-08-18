<?php

namespace App\Http\Controllers\Testeur;

use App\Models\Bug;
use App\Models\User;
use App\Models\Project;
use Illuminate\View\View;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use App\Models\TestExecution;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TesteurDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher le tableau de bord du testeur
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isTesteurJunior()) {
            abort(403, 'Accès réservé aux testeurs');
        }

        // Statistiques générales
        $stats = $this->getGeneralStats($user);
        
        // Projets assignés
        $projects = $this->getAssignedProjects($user);
        
        // Campagnes actives
        $activeCampaigns = $this->getActiveCampaigns($user);
        
        // Exécutions récentes
        $recentExecutions = $this->getRecentExecutions($user);
        
        // Bugs signalés récemment
        $recentBugs = $this->getRecentBugs($user);
        
        // Tâches en attente
        $pendingTasks = $this->getPendingTasks($user);

        return view('testeur.dashboard', compact(
            'stats',
            'projects',
            'activeCampaigns',
            'recentExecutions',
            'recentBugs',
            'pendingTasks'
        ));
    }

    /**
     * Obtenir les statistiques générales du testeur
     */
    private function getGeneralStats(User $user): array
    {
        // Statistiques du mois en cours
        $currentMonth = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        $monthlyExecutions = TestExecution::where('executed_by', $user->id)
            ->whereBetween('executed_at', [$currentMonth, $currentMonthEnd])
            ->get();

        $monthlyBugs = Bug::where('reported_by', $user->id)
            ->whereBetween('created_at', [$currentMonth, $currentMonthEnd])
            ->get();

        // Statistiques globales
        $totalExecutions = TestExecution::where('executed_by', $user->id)->count();
        $totalBugs = Bug::where('reported_by', $user->id)->count();

        return [
            'monthly_executions' => $monthlyExecutions->count(),
            'monthly_success_rate' => $monthlyExecutions->count() > 0 
                ? round(($monthlyExecutions->where('status', 'passed')->count() / $monthlyExecutions->count()) * 100, 1)
                : 0,
            'monthly_bugs' => $monthlyBugs->count(),
            'monthly_critical_bugs' => $monthlyBugs->where('severity', 'critical')->count(),
            'total_executions' => $totalExecutions,
            'total_bugs' => $totalBugs,
            'active_projects' => Project::whereHas('testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'active')->count(),
            'active_campaigns' => TestCampaign::whereHas('project.testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'in_progress')->count(),
        ];
    }

    /**
     * Obtenir les projets assignés au testeur
     */
    private function getAssignedProjects(User $user)
    {
        return Project::whereHas('testers', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->with(['creator', 'testScenarios'])
        ->withCount(['testScenarios', 'campaigns'])
        ->orderBy('updated_at', 'desc')
        ->limit(5)
        ->get();
    }

    /**
     * Obtenir les campagnes actives du testeur
     */
    private function getActiveCampaigns(User $user)
    {
        return TestCampaign::whereHas('project.testers', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->whereIn('status', ['planned', 'in_progress'])
        ->with(['project'])
        ->withCount(['testCases', 'executions'])
        ->orderBy('start_date', 'desc')
        ->limit(5)
        ->get()
        ->map(function ($campaign) use ($user) {
            // Calculer le pourcentage de tests exécutés par ce testeur
            $myExecutions = TestExecution::where('executed_by', $user->id)
                ->where('campaign_id', $campaign->id)
                ->count();
                
            $campaign->my_executions = $myExecutions;
            return $campaign;
        });
    }

    /**
     * Obtenir les exécutions récentes du testeur
     */
    private function getRecentExecutions(User $user)
    {
        return TestExecution::where('executed_by', $user->id)
            ->with([
                'testCase.scenario.project',
                'campaign'
            ])
            ->orderBy('executed_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Obtenir les bugs récemment signalés par le testeur
     */
    private function getRecentBugs(User $user)
    {
        return Bug::where('reported_by', $user->id)
            ->with(['testCase.scenario.project'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Obtenir les tâches en attente du testeur
     */
    private function getPendingTasks(User $user): array
    {
        // Cas de test assignés dans des campagnes actives non encore exécutés
        $pendingTestCases = DB::table('campaign_test_case_assignments as ctca')
            ->join('test_campaigns as tc', 'ctca.campaign_id', '=', 'tc.id')
            ->join('test_cases as tcs', 'ctca.test_case_id', '=', 'tcs.id')
            ->join('test_scenarios as ts', 'tcs.test_scenario_id', '=', 'ts.id')
            ->join('projects as p', 'ts.project_id', '=', 'p.id')
            ->leftJoin('test_executions as te', function ($join) use ($user) {
                $join->on('te.test_case_id', '=', 'tcs.id')
                     ->on('te.campaign_id', '=', 'tc.id')
                     ->where('te.executed_by', $user->id);
            })
            ->where('ctca.user_id', $user->id)
            ->whereIn('tc.status', ['planned', 'in_progress'])
            ->whereNull('te.id') // Pas encore exécuté par ce testeur
            ->select([
                'tcs.id as test_case_id',
                'tcs.title as test_case_title',
                'ts.title as scenario_title',
                'p.name as project_name',
                'tc.name as campaign_name',
                'tc.id as campaign_id',
                'tc.end_date'
            ])
            ->orderBy('tc.end_date', 'asc')
            ->limit(15)
            ->get();

        // Bugs assignés au testeur (si votre système permet l'assignation de bugs)
        $assignedBugs = Bug::where('assigned_to', $user->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->with(['testCase.scenario.project'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        return [
            'pending_test_cases' => $pendingTestCases,
            'assigned_bugs' => $assignedBugs,
            'total_pending' => $pendingTestCases->count() + $assignedBugs->count(),
        ];
    }

    /**
     * Obtenir les données pour les graphiques
     */
    public function getChartData(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isTesteurJunior()) {
            abort(403, 'Accès non autorisé');
        }

        $period = $request->get('period', '30'); // 7, 30, 90 jours
        $startDate = now()->subDays($period);

        // Graphique des exécutions par jour
        $executionsByDay = TestExecution::where('executed_by', $user->id)
            ->where('executed_at', '>=', $startDate)
            ->selectRaw('DATE(executed_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($executions, $date) {
                $dayData = [
                    'date' => $date,
                    'passed' => 0,
                    'failed' => 0,
                    'blocked' => 0,
                    'skipped' => 0,
                ];
                
                foreach ($executions as $execution) {
                    $dayData[$execution->status] = $execution->count;
                }
                
                return $dayData;
            })
            ->values();

        // Graphique des bugs par sévérité
        $bugsBySeverity = Bug::where('reported_by', $user->id)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('severity, COUNT(*) as count')
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        return response()->json([
            'executions_by_day' => $executionsByDay,
            'bugs_by_severity' => $bugsBySeverity,
        ]);
    }

    /**
     * Marquer une tâche comme terminée (pour l'UI)
     */
    public function markTaskCompleted(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'type' => 'required|in:test_case,bug',
            'id' => 'required|integer',
        ]);

        // Cette méthode peut être utilisée pour marquer des tâches comme "vues" 
        // ou pour d'autres interactions UI sans affecter les données principales

        return response()->json([
            'success' => true,
            'message' => 'Tâche marquée comme terminée'
        ]);
    }
}