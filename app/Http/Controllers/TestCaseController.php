<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;

class TestCaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage de la liste des cas de test selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Début de la requête de base
        $query = TestCase::with(['scenario.project', 'module', 'creator', 'steps']);

        if ($user->isAdmin()) {
            // Admin voit tous les cas de test
            $query->withCount(['steps']);
        } elseif ($user->isManager()) {
            // Manager voit les cas de test de ses projets
            $query->whereHas('scenario.project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->withCount(['steps']);
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les cas de test des projets où il est assigné
            $query->whereHas('scenario.project.testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->withCount(['steps']);
        }

        // Recherche par titre, description
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhereHas('scenario', function ($subQ) use ($search) {
                        $subQ->where('title', 'like', "%$search%");
                    })
                    ->orWhereHas('scenario.project', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filtre par projet (pour admin et manager)
        if (($user->isAdmin() || $user->isManager()) && $request->has('project_id') && !empty($request->project_id)) {
            $query->whereHas('scenario', function ($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        // Filtre par scénario
        if ($request->has('scenario_id') && !empty($request->scenario_id)) {
            $query->where('test_scenario_id', $request->scenario_id);
        }

        // Filtre par module
        if ($request->has('module_id') && !empty($request->module_id)) {
            $query->where('module_id', $request->module_id);
        }

        $testCases = $query->orderBy('created_at', 'desc')->paginate(15);

        // Données pour les filtres
        $projects = collect();
        $scenarios = collect();
        $modules = collect();

        if ($user->isAdmin()) {
            $projects = Project::all();
            $scenarios = TestScenario::all();
            $modules = Module::all();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
            $scenarios = TestScenario::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
            $modules = Module::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.scenarios.show', compact('testCases', 'projects', 'scenarios', 'modules'));
        } elseif ($user->isManager()) {
            return view('manager.test-cases.index', compact('testCases', 'projects', 'scenarios', 'modules'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.test-cases.index', compact('testCases'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher le formulaire de création d'un cas de test
     */
    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isTesteurJunior()) {
            abort(403, 'Les testeurs ne peuvent pas créer de cas de test');
        }

        // Récupérer les données selon le rôle
        $projects = collect();
        $scenarios = collect();
        $modules = collect();

        if ($user->isAdmin()) {
            $projects = Project::with('creator')->get();
            $scenarios = TestScenario::with('project')->get();
            $modules = Module::with('project')->get();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
            $scenarios = TestScenario::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->with('project')->get();
            $modules = Module::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->with('project')->get();
        }

        $selectedScenarioId = $request->get('scenario_id');
        $selectedProjectId = $request->get('project_id');

        if ($user->isAdmin()) {
            return view('admin.test-cases.create', compact('projects', 'scenarios', 'modules', 'selectedScenarioId', 'selectedProjectId'));
        } elseif ($user->isManager()) {
            return view('manager.test-cases.create', compact('projects', 'scenarios', 'modules', 'selectedScenarioId', 'selectedProjectId'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer un nouveau cas de test
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isTesteurJunior()) {
            abort(403, 'Les testeurs ne peuvent pas créer de cas de test');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'preconditions' => 'nullable|string',
            'expected_result' => 'required|string',
            'test_scenario_id' => 'required|exists:test_scenarios,id',
            'module_id' => 'nullable|exists:modules,id',
            'steps' => 'nullable|array',
            'steps.*.action' => 'required|string',
            'steps.*.expected_result' => 'required|string',
        ]);

        // Vérifier les permissions sur le scénario
        $scenario = TestScenario::findOrFail($request->test_scenario_id);
        if (!$this->canManageScenarioTestCases($user, $scenario)) {
            abort(403, 'Vous ne pouvez pas créer de cas de test pour ce scénario');
        }

        // Vérifier que le module appartient au même projet si spécifié
        if ($request->module_id) {
            $module = Module::findOrFail($request->module_id);
            if ($module->project_id !== $scenario->project_id) {
                abort(422, 'Le module doit appartenir au même projet que le scénario');
            }
        }

        DB::transaction(function () use ($request, $user) {
            // Créer le cas de test
            $testCase = TestCase::create([
                'title' => $request->title,
                'description' => $request->description,
                'preconditions' => $request->preconditions,
                'expected_result' => $request->expected_result,
                'test_scenario_id' => $request->test_scenario_id,
                'module_id' => $request->module_id,
                'created_by' => $user->id,
            ]);

            // Créer les étapes de test
            if ($request->has('steps') && is_array($request->steps)) {
                foreach ($request->steps as $index => $step) {
                    if (!empty(trim($step['action'])) && !empty(trim($step['expected_result']))) {
                        $testCase->steps()->create([
                            'step_number' => $index + 1,
                            'action' => trim($step['action']),
                            'expected_result' => trim($step['expected_result']),
                        ]);
                    }
                }
            }
        });
        if ($user->isAdmin()) {
            return redirect()->route('admin.scenarios.show', $request->test_scenario_id)
                ->with('success', 'Cas de test créé avec succès!');
        } elseif ($user->isManager()) {
            return redirect()->route('manager.scenarios.show', $request->test_scenario_id)
                ->with('success', 'Cas de test créé avec succès!');
        }
    }

    /**
     * Afficher les détails d'un cas de test
     */
    public function show(TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas accès à ce cas de test');
        }

        $testCase->load([
            'scenario.project.creator',
            'module',
            'creator',
            'steps' => function ($query) {
                $query->orderBy('step_number');
            }
        ]);

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.test-cases.show', compact('testCase'));
        } elseif ($user->isManager()) {
            return view('manager.test-cases.show', compact('testCase'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.test-cases.show', compact('testCase'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher le formulaire d'édition d'un cas de test
     */
    public function edit(TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce cas de test');
        }

        $testCase->load(['scenario.project', 'module', 'steps' => function ($query) {
            $query->orderBy('step_number');
        }]);

        // Récupérer les données selon le rôle
        $projects = collect();
        $scenarios = collect();
        $modules = collect();

        if ($user->isAdmin()) {
            $projects = Project::with('creator')->get();
            $scenarios = TestScenario::with('project')->get();
            $modules = Module::with('project')->get();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
            $scenarios = TestScenario::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->with('project')->get();
            $modules = Module::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->with('project')->get();
        }

        if ($user->isAdmin()) {
            return view('admin.test-cases.edit', compact('testCase', 'projects', 'scenarios', 'modules'));
        } elseif ($user->isManager()) {
            return view('manager.test-cases.edit', compact('testCase', 'projects', 'scenarios', 'modules'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour un cas de test
     */
    public function update(Request $request, TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce cas de test');
        }

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'preconditions' => 'nullable|string',
            'expected_result' => 'required|string',
            'module_id' => 'nullable|exists:modules,id',
            'steps' => 'nullable|array',
            'steps.*.action' => 'required|string',
            'steps.*.expected_result' => 'required|string',
        ];

        // Admin peut changer le scénario
        if ($user->isAdmin()) {
            $rules['test_scenario_id'] = 'required|exists:test_scenarios,id';
        }

        $request->validate($rules);

        // Vérifications de cohérence
        $scenarioId = $user->isAdmin() ? $request->test_scenario_id : $testCase->test_scenario_id;
        $scenario = TestScenario::findOrFail($scenarioId);

        if ($request->module_id) {
            $module = Module::findOrFail($request->module_id);
            if ($module->project_id !== $scenario->project_id) {
                abort(422, 'Le module doit appartenir au même projet que le scénario');
            }
        }

        DB::transaction(function () use ($request, $testCase, $user, $scenarioId) {
            // Mettre à jour le cas de test
            $updateData = [
                'title' => $request->title,
                'description' => $request->description,
                'preconditions' => $request->preconditions,
                'expected_result' => $request->expected_result,
                'module_id' => $request->module_id,
            ];

            if ($user->isAdmin()) {
                $updateData['test_scenario_id'] = $scenarioId;
            }

            $testCase->update($updateData);

            // Mettre à jour les étapes
            $testCase->steps()->delete();
            if ($request->has('steps') && is_array($request->steps)) {
                foreach ($request->steps as $index => $step) {
                    if (!empty(trim($step['action'])) && !empty(trim($step['expected_result']))) {
                        $testCase->steps()->create([
                            'step_number' => $index + 1,
                            'action' => trim($step['action']),
                            'expected_result' => trim($step['expected_result']),
                        ]);
                    }
                }
            }
        });

        return redirect()->route('test-cases.show', $testCase)
            ->with('success', 'Cas de test mis à jour avec succès!');
    }

    /**
     * Supprimer un cas de test
     */
    public function destroy(TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer ce cas de test');
        }

        $testCaseTitle = $testCase->title;
        $testCase->delete();

        return redirect()->route('test-cases.index')
            ->with('success', "Le cas de test '{$testCaseTitle}' a été supprimé avec succès!");
    }

    /**
     * Actions en lot pour l'admin
     */
    public function bulkAction(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Action non autorisée');
        }

        $request->validate([
            'action' => 'required|in:delete',
            'test_case_ids' => 'required|array',
            'test_case_ids.*' => 'exists:test_cases,id',
        ]);

        $testCases = TestCase::whereIn('id', $request->test_case_ids)->get();
        $count = 0;

        DB::transaction(function () use ($request, $testCases, &$count) {
            foreach ($testCases as $testCase) {
                if ($request->action === 'delete') {
                    $testCase->delete();
                    $count++;
                }
            }
        });

        return back()->with('success', "{$count} cas de test supprimés avec succès!");
    }

    /**
     * API pour récupérer les scénarios d'un projet
     */
    public function getScenariosByProject(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $projectId = $request->get('project_id');

        if (!$projectId) {
            return response()->json([]);
        }

        $query = TestScenario::where('project_id', $projectId);

        // Filtrer selon les permissions
        if ($user->isManager()) {
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }

        $scenarios = $query->select('id', 'title')->get();

        return response()->json($scenarios);
    }

    /**
     * API pour récupérer les modules d'un projet
     */
    public function getModulesByProject(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $projectId = $request->get('project_id');

        if (!$projectId) {
            return response()->json([]);
        }

        $query = Module::where('project_id', $projectId);

        // Filtrer selon les permissions
        if ($user->isManager()) {
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }

        $modules = $query->select('id', 'name')->get();

        return response()->json($modules);
    }

    // Méthodes de vérification des permissions

    private function canViewTestCase(User $user, TestCase $testCase): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $testCase->scenario->project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            return $testCase->scenario->project->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    private function canEditTestCase(User $user, TestCase $testCase): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $testCase->scenario->project->created_by === $user->id;
        }

        return false;
    }

    private function canDeleteTestCase(User $user, TestCase $testCase): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $testCase->scenario->project->created_by === $user->id;
        }

        return false;
    }

    private function canManageScenarioTestCases(User $user, TestScenario $scenario): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $scenario->project->created_by === $user->id;
        }

        return false;
    }
}
