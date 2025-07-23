<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\TestScenario; // Ajout de cette ligne
use App\Models\Campaign; // Ajout de cette ligne
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistiques de base
        $stats = [
            'totalUsers' => User::count(),
            'newUsers' => User::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
            'totalProjects' => Project::count(),
            'activeProjects' => Project::where('status', 'active')->count(),
            'totalScenarios' => TestScenario::count(), // Ajout du nombre total de scénarios
        ];

        // Données pour les graphiques
        $charts = [
            'usersByRole' => $this->getUsersByRoleData(),
            'projectsByStatus' => $this->getProjectsByStatusData(),
            'monthlyProjects' => $this->getMonthlyProjectsData(),
            'scenariosByProject' => $this->getScenariosByProjectData(),
        ];

        // Derniers projets créés
        $recentProjects = Project::with('creator')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Derniers utilisateurs inscrits
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 
            'charts',
            'recentProjects',
            'recentUsers'
        ));
    }

    private function getUsersByRoleData()
    {
        $roles = ['admin', 'manager', 'testeur_junior'];
        $data = [];

        foreach ($roles as $role) {
            $data[$role] = User::where('role', $role)->count();
        }

        return [
            'labels' => array_keys($data),
            'data' => array_values($data),
            'colors' => ['#FF6384', '#36A2EB', '#FFCE56']
        ];
    }

    private function getProjectsByStatusData()
    {
        $statuses = ['active', 'inactive', 'archived'];
        $data = [];

        foreach ($statuses as $status) {
            $data[$status] = Project::where('status', $status)->count();
        }

        return [
            'labels' => array_keys($data),
            'data' => array_values($data),
            'colors' => ['#4BC0C0', '#FF9F40', '#9966FF']
        ];
    }

    private function getMonthlyProjectsData()
    {
        $months = [];
        $data = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M Y');
            $data[] = Project::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return [
            'labels' => $months,
            'data' => $data,
            'color' => '#42A5F5'
        ];
    }

    private function getScenariosByProjectData()
    {
        $projects = Project::withCount('testScenarios')
            ->orderBy('test_scenarios_count', 'desc')
            ->take(5)
            ->get();

        return [
            'labels' => $projects->pluck('name')->toArray(),
            'data' => $projects->pluck('test_scenarios_count')->toArray(),
            'color' => '#66BB6A'
        ];
    }
}