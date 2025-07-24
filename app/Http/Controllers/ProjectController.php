<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Module;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestStep;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage de la liste des projets selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Début de la requête de base
        $query = Project::query();

        if ($user->isAdmin()) {
            // Admin voit tous les projets
            $query->with(['creator', 'testers', 'testScenarios', 'campaigns'])
                ->withCount(['testScenarios', 'testers']);
        } elseif ($user->isManager()) {
            // Manager voit ses projets créés
            $query->where('created_by', $user->id)
                ->with(['testers', 'testScenarios', 'campaigns'])
                ->withCount(['testScenarios', 'testers']);
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les projets où il est assigné
            $query->whereHas('testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
                ->with(['creator', 'testScenarios', 'campaigns'])
                ->withCount(['testScenarios']);
        }

        // Ajout des fonctionnalités de recherche et filtrage
        // Recherche par nom, description ou version
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('version', 'like', "%$search%");
            });
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filtre par manager (uniquement pour les admins)
        if ($user->isAdmin() && $request->has('manager') && !empty($request->manager)) {
            $query->where('created_by', $request->manager);
        }

        // Tri et pagination
        $projects = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        // Données supplémentaires pour les filtres
        $managers = $user->isAdmin() ? User::where('role', User::ROLE_MANAGER)->get() : collect();

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.projects.index', compact('projects', 'managers'));
        } elseif ($user->isManager()) {
            return view('manager.projects.index', compact('projects'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.projects.index', compact('projects'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher les détails d'un projet
     */
    public function show(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();

        // Vérification des permissions
        if (!$this->canViewProject($user, $project)) {
            abort(403, 'Vous n\'avez pas accès à ce projet');
        }

        // Charger les relations nécessaires
        $project->load([
            'creator',
            'testers',
            'modules',
            'testScenarios',
            'campaigns' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }
        ]);

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.projects.show', compact('project'));
        }

        if ($user->isManager()) {
            return view('manager.projects.show', compact('project'));
        }

        if ($user->isTesteurJunior()) {
            return view('testeur.projects.show', compact('project'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher le formulaire de création (Manager seulement)
     */
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager()) {
            abort(403, 'Seuls les managers peuvent créer des projets');
        }

        $users = User::where('role', User::ROLE_TESTEUR_JUNIOR)
            ->where('is_active', true)
            ->get();

        return view('manager.projects.create', compact('users'));
    }

    /**
     * Enregistrer un nouveau projet (Manager seulement)
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager()) {
            abort(403, 'Seuls les managers peuvent créer des projets');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'version' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'modules' => 'nullable|array',
            'modules.*' => 'string|max:255',
            'testers' => 'nullable|array',
            'testers.*' => 'exists:users,id'
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'version' => $validated['version'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'created_by' => Auth::id(),
            'status' => 'active'
        ]);

        // Ajouter les modules si fournis
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $moduleName) {
                if (!empty(trim($moduleName))) {
                    Module::create([
                        'name' => trim($moduleName),
                        'project_id' => $project->id
                    ]);
                }
            }
        }

        // Assigner les testeurs si fournis
        if (!empty($validated['testers'])) {
            foreach ($validated['testers'] as $testerId) {
                $project->testers()->attach($testerId, [
                    'role' => 'testeur_junior',
                    'joined_at' => now(),
                    'invited_by' => Auth::id()
                ]);
            }
        }

        return redirect()->route('projects.index')
            ->with('success', 'Projet créé avec succès');
    }

    /**
     * Afficher le formulaire d'édition (Manager propriétaire seulement)
     */
    public function edit(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager() || $project->created_by !== $user->id) {
            abort(403, 'Vous ne pouvez pas modifier ce projet');
        }

        $users = User::where('role', User::ROLE_TESTEUR_JUNIOR)
            ->where('is_active', true)
            ->get();

        $project->load(['modules', 'testers']);

        return view('manager.projects.edit', compact('project', 'users'));
    }

    /**
     * Mettre à jour un projet (Manager propriétaire seulement)
     */
    public function update(Request $request, Project $project)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager() || $project->created_by !== $user->id) {
            abort(403, 'Vous ne pouvez pas modifier ce projet');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'version' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive,archived',
            'modules' => 'nullable|array',
            'modules.*' => 'string|max:255',
            'testers' => 'nullable|array',
            'testers.*' => 'exists:users,id'
        ]);

        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'version' => $validated['version'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $validated['status']
        ]);

        // Mettre à jour les modules
        $project->modules()->delete();
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $moduleName) {
                if (!empty(trim($moduleName))) {
                    Module::create([
                        'name' => trim($moduleName),
                        'project_id' => $project->id
                    ]);
                }
            }
        }

        // Mettre à jour les testeurs assignés
        $project->testers()->detach();
        if (!empty($validated['testers'])) {
            foreach ($validated['testers'] as $testerId) {
                $project->testers()->attach($testerId, [
                    'role' => 'testeur_junior',
                    'joined_at' => now(),
                    'invited_by' => Auth::id()
                ]);
            }
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet mis à jour avec succès');
    }

    /**
     * Supprimer un projet (Manager propriétaire seulement)
     */
    public function destroy(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager() || $project->created_by !== $user->id) {
            abort(403, 'Vous ne pouvez pas supprimer ce projet');
        }

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projet supprimé avec succès');
    }

    /**
     * Assigner un testeur à un projet (Manager propriétaire seulement)
     */
    public function assignTester(Request $request, Project $project)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager() || $project->created_by !== $user->id) {
            abort(403, 'Vous ne pouvez pas assigner des testeurs à ce projet');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($validated['user_id']);

        if (!$user->isTesteurJunior()) {
            return back()->withErrors(['user_id' => 'Seuls les testeurs juniors peuvent être assignés']);
        }

        // Vérifier si déjà assigné
        if ($project->testers()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['user_id' => 'Ce testeur est déjà assigné au projet']);
        }

        $project->testers()->attach($user->id, [
            'role' => 'testeur_junior',
            'joined_at' => now(),
            'invited_by' => Auth::id()
        ]);

        return back()->with('success', 'Testeur assigné avec succès');
    }

    /**
     * Retirer un testeur d'un projet (Manager propriétaire seulement)
     */
    public function removeTester(Request $request, Project $project)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isManager() || $project->created_by !== $user->id) {
            abort(403, 'Vous ne pouvez pas retirer des testeurs de ce projet');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $project->testers()->detach($validated['user_id']);

        return back()->with('success', 'Testeur retiré du projet');
    }

    /**
     * Vérifier si un utilisateur peut voir un projet
     */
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

    /**
     * Obtenir les statistiques pour le tableau de bord
     */
    public function getDashboardStats()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return [
                'total_projects' => Project::count(),
                'active_projects' => Project::where('status', 'active')->count(),
                'total_managers' => User::where('role', User::ROLE_MANAGER)->count(),
                'total_testers' => User::where('role', User::ROLE_TESTEUR_JUNIOR)->count(),
            ];
        }

        if ($user->isManager()) {
            return [
                'my_projects' => $user->ownedProjects()->count(),
                'active_projects' => $user->ownedProjects()->where('status', 'active')->count(),
                'total_scenarios' => TestScenario::whereIn('project_id', $user->ownedProjects()->pluck('id'))->count(),
                'assigned_testers' => User::whereHas('projects', function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                })->count(),
            ];
        }

        if ($user->isTesteurJunior()) {
            return [
                'assigned_projects' => $user->projects()->count(),
                'active_projects' => $user->projects()->where('status', 'active')->count(),
                'total_scenarios' => TestScenario::whereIn('project_id', $user->projects()->pluck('id'))->count(),
                'pending_tests' => 0,
            ];
        }

        return [];
    }
    // Ajoutez ces méthodes au ProjectController

/**
 * Afficher les test cases d'un projet
 */
public function showTestCases(Project $project)
{
    /** @var User $user */
    $user = Auth::user();

    if (!$this->canViewProject($user, $project)) {
        abort(403, 'Vous n\'avez pas accès à ce projet');
    }

    $testCases = $project->testCases()
        ->with(['module', 'creator', 'scenario'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    $modules = $project->modules;
    $scenarios = $project->testScenarios;

    if ($user->isAdmin()) {
        return view('admin.projects.test_cases', compact('project', 'testCases', 'modules', 'scenarios'));
    }

    if ($user->isManager()) {
        return view('manager.projects.test_cases', compact('project', 'testCases', 'modules', 'scenarios'));
    }

    if ($user->isTesteurJunior()) {
        return view('testeur.projects.test_cases', compact('project', 'testCases', 'modules', 'scenarios'));
    }
}

/**
 * Afficher les détails d'un test case
 */
public function showTestCase(Project $project, TestCase $testCase)
{
    /** @var User $user */
    $user = Auth::user();

    if (!$this->canViewProject($user, $project) || $testCase->scenario->project_id !== $project->id) {
        abort(403, 'Vous n\'avez pas accès à ce test case');
    }

    $testCase->load(['steps', 'module', 'creator', 'scenario']);

    if ($user->isAdmin()) {
        return view('admin.projects.test_case_show', compact('project', 'testCase'));
    }

    if ($user->isManager()) {
        return view('manager.projects.test_case_show', compact('project', 'testCase'));
    }

    if ($user->isTesteurJunior()) {
        return view('testeur.projects.test_case_show', compact('project', 'testCase'));
    }
}

/**
 * Créer un nouveau test case
 */
public function createTestCase(Project $project)
{
    /** @var User $user */
    $user = Auth::user();

    if (!$user->isManager() || $project->created_by !== $user->id) {
        abort(403, 'Seuls les managers peuvent créer des test cases');
    }

    $modules = $project->modules;
    $scenarios = $project->testScenarios;

    return view('manager.projects.test_case_create', compact('project', 'modules', 'scenarios'));
}

/**
 * Enregistrer un nouveau test case
 */
public function storeTestCase(Request $request, Project $project)
{
    /** @var User $user */
    $user = Auth::user();

    if (!$user->isManager() || $project->created_by !== $user->id) {
        abort(403, 'Seuls les managers peuvent créer des test cases');
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'preconditions' => 'nullable|string',
        'expected_result' => 'required|string',
        'status' => 'required|in:draft,ready,obsolete',
        'priority' => 'required|in:low,medium,high,critical',
        'test_scenario_id' => 'required|exists:test_scenarios,id,project_id,'.$project->id,
        'module_id' => 'nullable|exists:modules,id,project_id,'.$project->id,
        'steps' => 'required|array',
        'steps.*.action' => 'required|string',
        'steps.*.expected_result' => 'required|string',
    ]);

    $testCase = TestCase::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'preconditions' => $validated['preconditions'],
        'expected_result' => $validated['expected_result'],
        'status' => $validated['status'],
        'priority' => $validated['priority'],
        'test_scenario_id' => $validated['test_scenario_id'],
        'module_id' => $validated['module_id'],
        'created_by' => $user->id,
    ]);

    foreach ($validated['steps'] as $index => $step) {
        TestStep::create([
            'step_number' => $index + 1,
            'action' => $step['action'],
            'expected_result' => $step['expected_result'],
            'test_case_id' => $testCase->id,
        ]);
    }

    return redirect()->route('projects.test-cases.show', [$project, $testCase])
        ->with('success', 'Test case créé avec succès');
}
}