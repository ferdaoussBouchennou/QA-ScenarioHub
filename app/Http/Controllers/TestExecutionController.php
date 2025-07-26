<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestCampaign;
use Illuminate\Http\Request;
use App\Models\TestExecution;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TestExecutionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage de la liste des exécutions de tests selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = TestExecution::with([
            'testCase.scenario.project',
            'testCase.module',
            'executor',
            'campaign'
        ]);

        // Filtrage selon les permissions
        if ($user->isAdmin()) {
            // Admin voit toutes les exécutions
        } elseif ($user->isManager()) {
            // Manager voit les exécutions de ses projets
            $query->whereHas('testCase.scenario.project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit ses exécutions et celles des projets où il est assigné
            $query->where(function($q) use ($user) {
                $q->where('executed_by', $user->id)
                  ->orWhereHas('testCase.scenario.project.testers', function($subQ) use ($user) {
                      $subQ->where('user_id', $user->id);
                  });
            });
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('testCase', function($subQ) use ($search) {
                    $subQ->where('title', 'like', "%$search%");
                })
                ->orWhereHas('testCase.scenario', function($subQ) use ($search) {
                    $subQ->where('title', 'like', "%$search%");
                })
                ->orWhereHas('testCase.scenario.project', function($subQ) use ($search) {
                    $subQ->where('name', 'like', "%$search%");
                });
            });
        }

        // Filtre par projet
        if ($request->has('project_id') && !empty($request->project_id)) {
            $query->whereHas('testCase.scenario', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        // Filtre par campagne
        if ($request->has('campaign_id') && !empty($request->campaign_id)) {
            $query->where('campaign_id', $request->campaign_id);
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filtre par exécuteur (pour admin et manager)
        if (($user->isAdmin() || $user->isManager()) && $request->has('executor_id') && !empty($request->executor_id)) {
            $query->where('executed_by', $request->executor_id);
        }

        $executions = $query->orderBy('executed_at', 'desc')->paginate(15);

        // Données pour les filtres
        $projects = collect();
        $campaigns = collect();
        $executors = collect();

        if ($user->isAdmin()) {
            $projects = Project::all();
            $campaigns = TestCampaign::with('project')->get();
            $executors = User::whereIn('role', ['admin', 'manager', 'testeur_junior'])->get();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
            $campaigns = TestCampaign::whereHas('project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
            $executors = User::whereHas('projects', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.executions.index', compact('executions', 'projects', 'campaigns', 'executors'));
        } elseif ($user->isManager()) {
            return view('manager.executions.index', compact('executions', 'projects', 'campaigns', 'executors'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.index', compact('executions'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher les détails d'une exécution
     */
    public function show(TestExecution $testExecution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewExecution($user, $testExecution)) {
            abort(403, 'Vous n\'avez pas accès à cette exécution');
        }

        $testExecution->load([
            'testCase.scenario.project',
            'testCase.module',
            'testCase.steps' => function($query) {
                $query->orderBy('step_number');
            },
            'executor',
            'campaign',
            'stepExecutions' => function($query) {
                $query->orderBy('step_number');
            }
        ]);

        // Vue selon le rôle
        if ($user->isAdmin()) {
            return view('admin.executions.show', compact('testExecution'));
        } elseif ($user->isManager()) {
            return view('manager.executions.show', compact('testExecution'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.show', compact('testExecution'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Formulaire d'exécution d'un cas de test
     */
    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isTesteurJunior() && !$user->isManager() && !$user->isAdmin()) {
            abort(403, 'Vous ne pouvez pas exécuter de tests');
        }

        $testCaseId = $request->get('test_case_id');
        $campaignId = $request->get('campaign_id');

        if (!$testCaseId) {
            return redirect()->route('test-cases.index')
                ->with('error', 'Aucun cas de test spécifié');
        }

        $testCase = TestCase::with([
            'scenario.project',
            'module',
            'steps' => function($query) {
                $query->orderBy('step_number');
            }
        ])->findOrFail($testCaseId);

        if (!$this->canExecuteTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour exécuter ce cas de test');
        }

        $campaign = null;
        if ($campaignId) {
            $campaign = TestCampaign::findOrFail($campaignId);
            if (!$this->canAccessCampaign($user, $campaign)) {
                abort(403, 'Vous n\'avez pas accès à cette campagne');
            }
        }

        if ($user->isAdmin()) {
            return view('admin.executions.create', compact('testCase', 'campaign'));
        } elseif ($user->isManager()) {
            return view('manager.executions.create', compact('testCase', 'campaign'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.create', compact('testCase', 'campaign'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer une nouvelle exécution de test
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'test_case_id' => 'required|exists:test_cases,id',
            'campaign_id' => 'nullable|exists:test_campaigns,id',
            'status' => 'required|in:passed,failed,blocked,skipped',
            'notes' => 'nullable|string',
            'executed_at' => 'required|date',
            'steps' => 'nullable|array',
            'steps.*.step_number' => 'required|integer',
            'steps.*.status' => 'required|in:passed,failed,blocked,skipped',
            'steps.*.actual_result' => 'nullable|string',
            'steps.*.notes' => 'nullable|string',
        ]);

        $testCase = TestCase::findOrFail($request->test_case_id);

        if (!$this->canExecuteTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour exécuter ce cas de test');
        }

        if ($request->campaign_id) {
            $campaign = TestCampaign::findOrFail($request->campaign_id);
            if (!$this->canAccessCampaign($user, $campaign)) {
                abort(403, 'Vous n\'avez pas accès à cette campagne');
            }
        }

        DB::transaction(function() use ($request, $user) {
            // Créer l'exécution
            $execution = TestExecution::create([
                'test_case_id' => $request->test_case_id,
                'campaign_id' => $request->campaign_id,
                'executed_by' => $user->id,
                'executed_at' => $request->executed_at,
                'status' => $request->status,
                'notes' => $request->notes,
            ]);

            // Créer les exécutions d'étapes si fournies
            if ($request->has('steps') && is_array($request->steps)) {
                foreach ($request->steps as $stepData) {
                    $execution->stepExecutions()->create([
                        'step_number' => $stepData['step_number'],
                        'status' => $stepData['status'],
                        'actual_result' => $stepData['actual_result'] ?? null,
                        'notes' => $stepData['notes'] ?? null,
                    ]);
                }
            }

            // Mettre à jour le statut dans la campagne si applicable
            if ($request->campaign_id) {
                $campaign = TestCampaign::find($request->campaign_id);
                $campaign->testCases()->updateExistingPivot($request->test_case_id, [
                    'execution_status' => $request->status,
                    'executed_by' => $user->id,
                    'executed_at' => $request->executed_at,
                    'notes' => $request->notes,
                ]);
            }
        });

        $redirectRoute = $request->campaign_id ? 
            'campaigns.show' : 
            'executions.index';
        
        $redirectParam = $request->campaign_id ?: null;

        return redirect()->route($redirectRoute, $redirectParam)
            ->with('success', 'Exécution enregistrée avec succès!');
    }

    /**
     * Formulaire d'édition d'une exécution
     */
    public function edit(TestExecution $testExecution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditExecution($user, $testExecution)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette exécution');
        }

        $testExecution->load([
            'testCase.scenario.project',
            'testCase.module',
            'testCase.steps' => function($query) {
                $query->orderBy('step_number');
            },
            'campaign',
            'stepExecutions' => function($query) {
                $query->orderBy('step_number');
            }
        ]);

        if ($user->isAdmin()) {
            return view('admin.executions.edit', compact('testExecution'));
        } elseif ($user->isManager()) {
            return view('manager.executions.edit', compact('testExecution'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.edit', compact('testExecution'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour une exécution
     */
    public function update(Request $request, TestExecution $testExecution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditExecution($user, $testExecution)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette exécution');
        }

        $request->validate([
            'status' => 'required|in:passed,failed,blocked,skipped',
            'notes' => 'nullable|string',
            'executed_at' => 'required|date',
            'steps' => 'nullable|array',
            'steps.*.step_number' => 'required|integer',
            'steps.*.status' => 'required|in:passed,failed,blocked,skipped',
            'steps.*.actual_result' => 'nullable|string',
            'steps.*.notes' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request, $testExecution) {
            // Mettre à jour l'exécution
            $testExecution->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'executed_at' => $request->executed_at,
            ]);

            // Mettre à jour les exécutions d'étapes
            $testExecution->stepExecutions()->delete();
            if ($request->has('steps') && is_array($request->steps)) {
                foreach ($request->steps as $stepData) {
                    $testExecution->stepExecutions()->create([
                        'step_number' => $stepData['step_number'],
                        'status' => $stepData['status'],
                        'actual_result' => $stepData['actual_result'] ?? null,
                        'notes' => $stepData['notes'] ?? null,
                    ]);
                }
            }

            // Mettre à jour le statut dans la campagne si applicable
            if ($testExecution->campaign_id) {
                $campaign = $testExecution->campaign;
                $campaign->testCases()->updateExistingPivot($testExecution->test_case_id, [
                    'execution_status' => $request->status,
                    'executed_at' => $request->executed_at,
                    'notes' => $request->notes,
                ]);
            }
        });

        return redirect()->route('executions.show', $testExecution)
            ->with('success', 'Exécution mise à jour avec succès!');
    }

    /**
     * Supprimer une exécution
     */
    public function destroy(TestExecution $testExecution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteExecution($user, $testExecution)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer cette exécution');
        }

        // Réinitialiser le statut dans la campagne si applicable
        if ($testExecution->campaign_id) {
            $campaign = $testExecution->campaign;
            $campaign->testCases()->updateExistingPivot($testExecution->test_case_id, [
                'execution_status' => null,
                'executed_by' => null,
                'executed_at' => null,
                'notes' => null,
            ]);
        }

        $testExecution->delete();

        return redirect()->route('executions.index')
            ->with('success', 'Exécution supprimée avec succès!');
    }

    /**
     * Statistiques d'exécution pour un projet
     */
    public function projectStats(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewProject($user, $project)) {
            abort(403, 'Vous n\'avez pas accès à ce projet');
        }

        $stats = [
            'total_executions' => TestExecution::whereHas('testCase.scenario', function($q) use ($project) {
                $q->where('project_id', $project->id);
            })->count(),
            
            'passed' => TestExecution::whereHas('testCase.scenario', function($q) use ($project) {
                $q->where('project_id', $project->id);
            })->where('status', 'passed')->count(),
            
            'failed' => TestExecution::whereHas('testCase.scenario', function($q) use ($project) {
                $q->where('project_id', $project->id);
            })->where('status', 'failed')->count(),
            
            'blocked' => TestExecution::whereHas('testCase.scenario', function($q) use ($project) {
                $q->where('project_id', $project->id);
            })->where('status', 'blocked')->count(),
            
            'skipped' => TestExecution::whereHas('testCase.scenario', function($q) use ($project) {
                $q->where('project_id', $project->id);
            })->where('status', 'skipped')->count(),
        ];

        $stats['success_rate'] = $stats['total_executions'] > 0 ? 
            round(($stats['passed'] / $stats['total_executions']) * 100, 2) : 0;

        return response()->json($stats);
    }

    // Méthodes de vérification des permissions

    private function canViewExecution(User $user, TestExecution $execution): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $execution->testCase->scenario->project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            return $execution->executed_by === $user->id ||
                   $execution->testCase->scenario->project->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    private function canExecuteTestCase(User $user, TestCase $testCase): bool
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

    private function canEditExecution(User $user, TestExecution $execution): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $execution->testCase->scenario->project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            return $execution->executed_by === $user->id;
        }

        return false;
    }

    private function canDeleteExecution(User $user, TestExecution $execution): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $execution->testCase->scenario->project->created_by === $user->id;
        }

        // Les testeurs ne peuvent pas supprimer leurs exécutions
        return false;
    }

    private function canAccessCampaign(User $user, TestCampaign $campaign): bool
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
}
