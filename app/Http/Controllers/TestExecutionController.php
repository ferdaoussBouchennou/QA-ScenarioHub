<?php

namespace App\Http\Controllers;

use App\Models\Bug;
use App\Models\User;
use App\Models\TestCase;
use App\Models\TestStep;
use App\Models\TestCampaign;
use App\Models\TestExecution;
use Illuminate\Http\Request;
use App\Models\TestStepExecution;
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
     * Affichage de la liste des exécutions selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = TestExecution::with([
            'testCase.scenario.project',
            'campaign.project',
            'executor'
        ]);

        // Filtrage selon les permissions
        if ($user->isAdmin()) {
            // Admin voit toutes les exécutions
        } elseif ($user->isManager()) {
            // Manager voit les exécutions de ses projets
            $query->whereHas('testCase.scenario.project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit ses exécutions et celles des projets où il est assigné
            $query->where(function ($q) use ($user) {
                $q->where('executed_by', $user->id)
                    ->orWhereHas('testCase.scenario.project.testers', function ($subQ) use ($user) {
                        $subQ->where('user_id', $user->id);
                    });
            });
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('testCase', function ($subQ) use ($search) {
                    $subQ->where('title', 'like', "%$search%");
                })
                    ->orWhereHas('testCase.scenario', function ($subQ) use ($search) {
                        $subQ->where('title', 'like', "%$search%");
                    })
                    ->orWhereHas('executor', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filtre par campagne
        if ($request->has('campaign_id') && !empty($request->campaign_id)) {
            $query->where('campaign_id', $request->campaign_id);
        }

        // Filtre par exécuteur
        if ($request->has('executed_by') && !empty($request->executed_by)) {
            $query->where('executed_by', $request->executed_by);
        }

        // Filtre par période
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('executed_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('executed_at', '<=', $request->date_to);
        }

        $executions = $query->orderBy('executed_at', 'desc')->paginate(15);

        // Données pour les filtres
        $campaigns = collect();
        $executors = collect();

        if ($user->isAdmin()) {
            $campaigns = TestCampaign::with('project')->get();
            $executors = User::whereIn('role', ['admin', 'manager', 'testeur_junior'])->get();
        } elseif ($user->isManager()) {
            $campaigns = TestCampaign::whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
            $executors = User::whereHas('projects', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
        } elseif ($user->isTesteurJunior()) {
            $campaigns = TestCampaign::whereHas('project.testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->get();
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.executions.index', compact('executions', 'campaigns', 'executors'));
        } elseif ($user->isManager()) {
            return view('manager.executions.index', compact('executions', 'campaigns', 'executors'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.index', compact('executions'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher les détails d'une exécution
     */
    public function show(TestExecution $execution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewExecution($user, $execution)) {
            abort(403, 'Vous n\'avez pas accès à cette exécution');
        }

        $execution->load([
        'testCase.scenario.project',  // Charge le cas de test, son scénario et le projet
        'testCase.steps' => function ($query) {
            $query->orderBy('step_number');
        },
        'campaign.project',
        'executor',
        'stepExecutions' => function ($query) {
            $query->orderBy('step_number');
        },
        'bugs.reporter'
    ]);

    // Vérifier si les relations existent
    if (!$execution->testCase || !$execution->testCase->scenario) {
        abort(404, 'Cas de test ou scénario associé introuvable');
    }

        // Vue selon le rôle
        if ($user->isAdmin()) {
            return view('admin.executions.show', compact('execution'));
        } elseif ($user->isManager()) {
            return view('manager.executions.show', compact('execution'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.show', compact('execution'));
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

        $testCaseId = $request->get('test_case');
        $campaignId = $request->get('campaign_id');

        if (!$testCaseId) {
            abort(400, 'Cas de test requis');
        }

        $testCase = TestCase::with([
            'scenario.project',
            'steps' => function ($query) {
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

        if ($user->isAdmin() || $user->isManager()) {
            return view('admin.executions.create', compact('testCase', 'campaign'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.create', compact('testCase', 'campaign'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer une nouvelle exécution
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
            'execution_time' => 'nullable|integer|min:0',
            'environment_info' => 'nullable|string',

            // Validation des exécutions d'étapes
            'step_executions' => 'nullable|array',
            'step_executions.*.step_number' => 'required|integer|min:1',
            'step_executions.*.status' => 'required|in:passed,failed,blocked,skipped',
            'step_executions.*.actual_result' => 'nullable|string',
            'step_executions.*.notes' => 'nullable|string',
            'step_executions.*.execution_time' => 'nullable|integer|min:0',
            'step_executions.*.issues' => 'nullable|string',
            'step_executions.*.attachments' => 'nullable|array',
            'step_executions.*.attachments.*' => 'file|image|max:5120', // 5MB max

            // ⭐ AJOUT : Validation des bugs
            'bugs' => 'nullable|array',
            'bugs.*.title' => 'nullable|string|max:255',
            'bugs.*.description' => 'nullable|string',
            'bugs.*.severity' => 'nullable|in:low,medium,high,critical',
            'bugs.*.priority' => 'nullable|in:low,medium,high,urgent',
            'bugs.*.step_number' => 'nullable|integer|min:1',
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

        DB::transaction(function () use ($request, $user) {
            // Créer l'exécution
            $execution = TestExecution::create([
                'test_case_id' => $request->test_case_id,
                'campaign_id' => $request->campaign_id,
                'executed_by' => $user->id,
                'executed_at' => now(),
                'status' => $request->status,
                'notes' => $request->notes,
                'execution_time' => $request->execution_time,
                'environment_info' => $request->environment_info,
            ]);

            // Créer les exécutions d'étapes si fournies
            if ($request->has('step_executions') && is_array($request->step_executions)) {
                foreach ($request->step_executions as $index => $stepData) {
                    $attachments = [];

                    // Traiter les fichiers uploadés
                    if ($request->hasFile("step_executions.{$index}.attachments")) {
                        foreach ($request->file("step_executions.{$index}.attachments") as $file) {
                            $path = $file->store('test-executions/attachments', 'public');
                            $attachments[] = $path;
                        }
                    }

                    $execution->stepExecutions()->create([
                        'step_number' => $stepData['step_number'],
                        'status' => $stepData['status'],
                        'actual_result' => $stepData['actual_result'] ?? null,
                        'notes' => $stepData['notes'] ?? null,
                        'execution_time' => $stepData['execution_time'] ?? null,
                        'attachments' => !empty($attachments) ? $attachments : null,
                    ]);
                }
            }

            // ⭐ AJOUT : Traiter les bugs signalés
            if ($request->has('bugs') && is_array($request->bugs)) {
                foreach ($request->bugs as $stepIndex => $bugData) {
                    // Vérifier si les données de bug sont complètes
                    if (!empty($bugData['title']) && !empty($bugData['description'])) {
                        // Récupérer le numéro d'étape correspondant
                        $stepNumber = $request->step_executions[$stepIndex]['step_number'] ?? null;

                        Bug::create([
                            'title' => $bugData['title'],
                            'description' => $bugData['description'],
                            'severity' => $bugData['severity'] ?? 'medium',
                            'priority' => $bugData['priority'] ?? 'medium',
                            'status' => 'open',
                            'test_case_id' => $execution->test_case_id,
                            'test_execution_id' => $execution->id,
                            'campaign_id' => $execution->campaign_id,
                            'scenario_id' => $execution->testCase->scenario_id,
                            'reported_by' => $user->id,
                            'environment_info' => $request->environment_info,
                            'steps_to_reproduce' => "Étape {$stepNumber}: " . ($request->step_executions[$stepIndex]['actual_result'] ?? ''),
                            'expected_behavior' => $execution->testCase->expected_result,
                            'actual_behavior' => $request->step_executions[$stepIndex]['actual_result'] ?? '',
                        ]);
                    }
                }
            }

            $execution->updateOverallStatus();
        });

        $routeName = match ($user->role) {
            'admin' => 'admin.executions.index',
            'manager' => 'manager.executions.index',
            'testeur_junior' => 'testeur.executions.index',
        };

        return redirect()->route($routeName)->with('success', 'Exécution enregistrée avec succès!');
    }

    /**
     * Formulaire d'édition d'une exécution
     */
    public function edit(TestExecution $execution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditExecution($user, $execution)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette exécution');
        }

        $execution->load([
            'testCase.scenario.project',
            'testCase.steps' => function ($query) {
                $query->orderBy('step_number');
            },
            'campaign',
            'stepExecutions' => function ($query) {
                $query->orderBy('step_number');
            }
        ]);

        if ($user->isAdmin() || $user->isManager()) {
            return view('admin.executions.edit', compact('execution'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.executions.edit', compact('execution'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour une exécution
     */
    public function update(Request $request, TestExecution $execution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditExecution($user, $execution)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette exécution');
        }

        $request->validate([
            'status' => 'required|in:passed,failed,blocked,skipped',
            'notes' => 'nullable|string',
            'execution_time' => 'nullable|integer|min:0',
            'environment_info' => 'nullable|string',
            'step_executions' => 'nullable|array',
            'step_executions.*.step_number' => 'required|integer|min:1',
            'step_executions.*.status' => 'required|in:passed,failed,blocked,skipped',
            'step_executions.*.actual_result' => 'nullable|string',
            'step_executions.*.notes' => 'nullable|string',
            'step_executions.*.execution_time' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $execution) {
            // Mettre à jour l'exécution
            $execution->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'execution_time' => $request->execution_time,
                'environment_info' => $request->environment_info,
            ]);

            // Mettre à jour les exécutions d'étapes
            if ($request->has('step_executions') && is_array($request->step_executions)) {
                // Supprimer les exécutions d'étapes existantes
                $execution->stepExecutions()->delete();

                // Créer les nouvelles exécutions d'étapes
                foreach ($request->step_executions as $stepData) {
                    $execution->stepExecutions()->create([
                        'step_number' => $stepData['step_number'],
                        'status' => $stepData['status'],
                        'actual_result' => $stepData['actual_result'] ?? null,
                        'notes' => $stepData['notes'] ?? null,
                        'execution_time' => $stepData['execution_time'] ?? null,
                    ]);
                }

                // Recalculer le statut global
                $execution->updateOverallStatus();
            }
        });

        return redirect()->route('executions.show', $execution)
            ->with('success', 'Exécution mise à jour avec succès!');
    }

    /**
     * Supprimer une exécution
     */
    public function destroy(TestExecution $execution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteExecution($user, $execution)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer cette exécution');
        }

        
        $execution->delete();

        $routeName = match ($user->role) {
            'admin' => 'admin.executions.index',
            'manager' => 'manager.executions.index',
            'testeur_junior' => 'testeur.executions.index',
        };

        return redirect()->route($routeName)
            ->with('success', "L'exécution du cas de test  a été supprimée avec succès!");
    }

    /**
     * Exécution rapide d'un cas de test (modal/AJAX)
     */
    public function quickExecute(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'test_case_id' => 'required|exists:test_cases,id',
            'campaign_id' => 'nullable|exists:test_campaigns,id',
            'status' => 'required|in:passed,failed,blocked,skipped',
            'notes' => 'nullable|string|max:1000',
        ]);

        $testCase = TestCase::findOrFail($request->test_case_id);

        if (!$this->canExecuteTestCase($user, $testCase)) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'avez pas les permissions pour exécuter ce cas de test'
            ], 403);
        }

        if ($request->campaign_id) {
            $campaign = TestCampaign::findOrFail($request->campaign_id);
            if (!$this->canAccessCampaign($user, $campaign)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas accès à cette campagne'
                ], 403);
            }
        }

        $execution = TestExecution::create([
            'test_case_id' => $request->test_case_id,
            'campaign_id' => $request->campaign_id,
            'executed_by' => $user->id,
            'executed_at' => now(),
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Exécution enregistrée avec succès!',
            'execution' => [
                'id' => $execution->id,
                'status' => $execution->status,
                'status_name' => $execution->status_name,
                'executed_at' => $execution->executed_at->format('d/m/Y H:i'),
                'executor_name' => $execution->executor->name,
            ]
        ]);
    }

    /**
     * Obtenir les statistiques d'exécution
     */
    public function getStats(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = TestExecution::query();

        // Filtrage selon les permissions
        if ($user->isManager()) {
            $query->whereHas('testCase.scenario.project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } elseif ($user->isTesteurJunior()) {
            $query->where('executed_by', $user->id);
        }

        // Filtres optionnels
        if ($request->has('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('executed_at', [$request->date_from, $request->date_to]);
        }

        $executions = $query->get();

        $stats = [
            'total' => $executions->count(),
            'by_status' => [
                'passed' => $executions->where('status', 'passed')->count(),
                'failed' => $executions->where('status', 'failed')->count(),
                'blocked' => $executions->where('status', 'blocked')->count(),
                'skipped' => $executions->where('status', 'skipped')->count(),
            ],
            'success_rate' => $executions->count() > 0
                ? round(($executions->where('status', 'passed')->count() / $executions->count()) * 100, 2)
                : 0,
            'daily_executions' => $executions->groupBy(function ($execution) {
                return $execution->executed_at->format('Y-m-d');
            })->map->count()->take(30),
        ];

        return response()->json($stats);
    }

    /**
     * Réexécuter un cas de test
     */
    public function reExecute(TestCase $testCase, Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canExecuteTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour exécuter ce cas de test');
        }

        $campaignId = $request->get('campaign_id');
        $lastExecution = $testCase->executions()
            ->when($campaignId, function ($query, $campaignId) {
                return $query->where('campaign_id', $campaignId);
            })
            ->latest('executed_at')
            ->first();

        return redirect()->route('executions.create', [
            'test_case_id' => $testCase->id,
            'campaign_id' => $campaignId,
            'reference_execution' => $lastExecution?->id
        ]);
    }

    /**
     * Cloner une exécution (pour re-test)
     */
    public function clone(TestExecution $execution, Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canExecuteTestCase($user, $execution->testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour cloner cette exécution');
        }

        $request->validate([
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($execution, $request, $user) {
            // Créer la nouvelle exécution
            $newExecution = TestExecution::create([
                'test_case_id' => $execution->test_case_id,
                'campaign_id' => $execution->campaign_id,
                'executed_by' => $user->id,
                'executed_at' => now(),
                'status' => 'skipped', // Statut initial
                'notes' => $request->notes ?? "Clonée depuis l'exécution #{$execution->id}",
                'environment_info' => $execution->environment_info,
            ]);

            // Cloner les exécutions d'étapes avec statut réinitialisé
            foreach ($execution->stepExecutions as $stepExecution) {
                $newExecution->stepExecutions()->create([
                    'step_number' => $stepExecution->step_number,
                    'status' => 'skipped',
                    'actual_result' => null,
                    'notes' => 'À réexécuter',
                ]);
            }
        });

        return back()->with('success', 'Exécution clonée avec succès! Vous pouvez maintenant la modifier.');
    }

    /**
     * Marquer une exécution comme favorite (pour les testeurs)
     */
    public function toggleFavorite(TestExecution $execution)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewExecution($user, $execution)) {
            abort(403, 'Vous n\'avez pas accès à cette exécution');
        }

        // Implémentation simple avec une relation many-to-many
        if ($user->favoriteExecutions()->where('test_execution_id', $execution->id)->exists()) {
            $user->favoriteExecutions()->detach($execution->id);
            $message = 'Exécution retirée des favoris';
            $isFavorite = false;
        } else {
            $user->favoriteExecutions()->attach($execution->id);
            $message = 'Exécution ajoutée aux favoris';
            $isFavorite = true;
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'is_favorite' => $isFavorite
        ]);
    }

    /**
     * Exporter les résultats d'exécutions
     */
    public function export(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'format' => 'required|in:csv,pdf,excel',
            'campaign_id' => 'nullable|exists:test_campaigns,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $query = TestExecution::with(['testCase.scenario', 'executor', 'campaign']);

        // Filtrage selon les permissions
        if ($user->isManager()) {
            $query->whereHas('testCase.scenario.project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } elseif ($user->isTesteurJunior()) {
            $query->where('executed_by', $user->id);
        }

        // Appliquer les filtres
        if ($request->campaign_id) {
            $query->where('campaign_id', $request->campaign_id);
        }

        if ($request->date_from && $request->date_to) {
            $query->whereBetween('executed_at', [$request->date_from, $request->date_to]);
        }

        $executions = $query->orderBy('executed_at', 'desc')->get();

        return $this->exportExecutions($executions, $request->format);
    }

    /**
     * Actions en lot
     */
    public function bulkAction(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Action non autorisée');
        }

        $request->validate([
            'action' => 'required|in:delete,export',
            'execution_ids' => 'required|array|min:1',
            'execution_ids.*' => 'exists:test_executions,id',
        ]);

        $executions = TestExecution::whereIn('id', $request->execution_ids)->get();
        $count = 0;

        switch ($request->action) {
            case 'delete':
                DB::transaction(function () use ($executions, $user, &$count) {
                    foreach ($executions as $execution) {
                        if ($this->canDeleteExecution($user, $execution)) {
                            $execution->delete();
                            $count++;
                        }
                    }
                });
                return back()->with('success', "{$count} exécution(s) supprimée(s) avec succès!");

            case 'export':
                return $this->exportExecutions($executions, 'csv');
        }
    }

    // Méthodes privées pour les permissions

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

    private function canEditExecution(User $user, TestExecution $execution): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $execution->testCase->scenario->project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            // Testeur peut éditer ses propres exécutions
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

        // Testeurs ne peuvent généralement pas supprimer leurs exécutions
        // (pour maintenir la traçabilité)
        return false;
    }

    private function canExecuteTestCase(User $user, TestCase $testCase): bool
    {
        if ($user->isAdmin() || $user->isManager()) {
            if ($user->isManager()) {
                return $testCase->scenario->project->created_by === $user->id;
            }
            return true;
        }

        if ($user->isTesteurJunior()) {
            return $testCase->scenario->project->testers()->where('user_id', $user->id)->exists();
        }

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
            return $campaign->project->testers()->where('user_id', $user->id)->exists() ||
                $campaign->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    // Méthodes utilitaires

    private function exportExecutions($executions, string $format)
    {
        $data = $executions->map(function ($execution) {
            return [
                'ID' => $execution->id,
                'Cas de test' => $execution->testCase->title,
                'Scénario' => $execution->testCase->scenario->title,
                'Projet' => $execution->testCase->scenario->project->name,
                'Campagne' => $execution->campaign?->name ?? 'N/A',
                'Statut' => $execution->status_name,
                'Exécuteur' => $execution->executor->name,
                'Date d\'exécution' => $execution->executed_at->format('d/m/Y H:i'),
                'Temps d\'exécution' => $execution->execution_time_formatted,
                'Notes' => $execution->notes ?? '',
            ];
        });

        switch ($format) {
            case 'csv':
                return $this->exportToCsv($data, 'executions_' . now()->format('Y-m-d_H-i-s') . '.csv');
            case 'excel':
                return $this->exportToExcel($data, 'executions_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
            case 'pdf':
                return $this->exportToPdf($data, 'executions_' . now()->format('Y-m-d_H-i-s') . '.pdf');
        }
    }

    private function exportToCsv($data, string $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()));
            }

            // Données
            foreach ($data as $row) {
                fputcsv($file, array_values($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



    private function exportToPdf($data, string $filename)
    {
        // Implémentation avec DomPDF ou similaire
        // Pour l'exemple, on retourne du CSV
        return $this->exportToCsv($data, $filename);
    }
}
