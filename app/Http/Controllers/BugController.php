<?php

namespace App\Http\Controllers;

use App\Models\Bug;
use App\Models\User;
use App\Models\TestCase;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use App\Models\TestExecution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BugController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage de la liste des bugs selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Bug::with([
            'reporter',
            'assignee',
            'testCase.scenario.project',
            'campaign.project',
            'scenario.project'
        ]);

        // Filtrage selon les permissions
        if ($user->isAdmin()) {
            // Admin voit tous les bugs
        } elseif ($user->isManager()) {
            // Manager voit les bugs de ses projets
            $query->where(function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                })
                ->orWhereHas('campaign.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                })
                ->orWhereHas('scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            });
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les bugs qu'il a signalés ou qui sont dans ses projets
            $query->where(function($q) use ($user) {
                $q->where('reported_by', $user->id)
                  ->orWhere('assigned_to', $user->id)
                  ->orWhereHas('testCase.scenario.project.testers', function($subQ) use ($user) {
                      $subQ->where('user_id', $user->id);
                  })
                  ->orWhereHas('campaign.project.testers', function($subQ) use ($user) {
                      $subQ->where('user_id', $user->id);
                  });
            });
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhereHas('testCase', function($subQ) use ($search) {
                      $subQ->where('title', 'like', "%$search%");
                  });
            });
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filtre par sévérité
        if ($request->has('severity') && !empty($request->severity)) {
            $query->where('severity', $request->severity);
        }

        // Filtre par priorité
        if ($request->has('priority') && !empty($request->priority)) {
            $query->where('priority', $request->priority);
        }

        // Filtre par campagne
        if ($request->has('campaign_id') && !empty($request->campaign_id)) {
            $query->where('campaign_id', $request->campaign_id);
        }

        // Filtre par assigné
        if ($request->has('assigned_to') && !empty($request->assigned_to)) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $bugs = $query->orderBy('created_at', 'desc')->paginate(15);

        // Données pour les filtres
        $campaigns = collect();
        $assignees = collect();

        if ($user->isAdmin()) {
            $campaigns = TestCampaign::with('project')->get();
            $assignees = User::whereIn('role', ['admin', 'manager', 'testeur_junior'])->get();
        } elseif ($user->isManager()) {
            $campaigns = TestCampaign::whereHas('project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
            $assignees = User::whereHas('projects', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
        } elseif ($user->isTesteurJunior()) {
            $campaigns = TestCampaign::whereHas('project.testers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->get();
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.bugs.index', compact('bugs', 'campaigns', 'assignees'));
        } elseif ($user->isManager()) {
            return view('manager.bugs.index', compact('bugs', 'campaigns', 'assignees'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.bugs.index', compact('bugs'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher les détails d'un bug
     */
    public function show(Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas accès à ce bug');
        }

        $bug->load([
            'reporter',
            'assignee',
            'resolver',
            'testCase.scenario.project',
            'testExecution.executor',
            'campaign.project',
            'scenario.project'
        ]);

        // Vue selon le rôle
        if ($user->isAdmin()) {
            return view('admin.bugs.show', compact('bug'));
        } elseif ($user->isManager()) {
            return view('manager.bugs.show', compact('bug'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.bugs.show', compact('bug'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Formulaire de création d'un bug
     */
    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $testCaseId = $request->get('test_case_id');
        $executionId = $request->get('execution_id');
        $campaignId = $request->get('campaign_id');

        $testCase = null;
        $execution = null;
        $campaign = null;

        if ($testCaseId) {
            $testCase = TestCase::with(['scenario.project'])->findOrFail($testCaseId);
            if (!$this->canAccessTestCase($user, $testCase)) {
                abort(403, 'Vous n\'avez pas accès à ce cas de test');
            }
        }

        if ($executionId) {
            $execution = TestExecution::with(['testCase.scenario.project'])->findOrFail($executionId);
            if (!$this->canAccessExecution($user, $execution)) {
                abort(403, 'Vous n\'avez pas accès à cette exécution');
            }
            $testCase = $execution->testCase;
        }

        if ($campaignId) {
            $campaign = TestCampaign::with('project')->findOrFail($campaignId);
            if (!$this->canAccessCampaign($user, $campaign)) {
                abort(403, 'Vous n\'avez pas accès à cette campagne');
            }
        }

        // Récupérer les données pour les selects
        $campaigns = collect();
        $testCases = collect();
        $assignees = collect();

        if ($user->isAdmin()) {
            $campaigns = TestCampaign::with('project')->get();
            $testCases = TestCase::with(['scenario.project'])->get();
            $assignees = User::whereIn('role', ['admin', 'manager', 'testeur_junior'])->get();
        } elseif ($user->isManager()) {
            $campaigns = TestCampaign::whereHas('project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
            $testCases = TestCase::whereHas('scenario.project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->with(['scenario.project'])->get();
            $assignees = User::whereHas('projects', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
        } elseif ($user->isTesteurJunior()) {
            $campaigns = TestCampaign::whereHas('project.testers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->get();
            $testCases = TestCase::whereHas('scenario.project.testers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with(['scenario.project'])->get();
        }

        if ($user->isAdmin()) {
            return view('admin.bugs.create', compact('testCase', 'execution', 'campaign', 'campaigns', 'testCases', 'assignees'));
        } elseif ($user->isManager()) {
            return view('manager.bugs.create', compact('testCase', 'execution', 'campaign', 'campaigns', 'testCases', 'assignees'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.bugs.create', compact('testCase', 'execution', 'campaign', 'campaigns', 'testCases'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer un nouveau bug
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:low,medium,high,critical',
            'priority' => 'required|in:low,medium,high,urgent',
            'steps_to_reproduce' => 'nullable|string',
            'expected_behavior' => 'nullable|string',
            'actual_behavior' => 'nullable|string',
            'environment_info' => 'nullable|string',
            'test_case_id' => 'nullable|exists:test_cases,id',
            'test_execution_id' => 'nullable|exists:test_executions,id',
            'campaign_id' => 'nullable|exists:test_campaigns,id',
            'scenario_id' => 'nullable|exists:test_scenarios,id',
            'assigned_to' => 'nullable|exists:users,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt',
        ]);

        // Vérifications des permissions selon les relations
        if ($request->test_case_id) {
            $testCase = TestCase::findOrFail($request->test_case_id);
            if (!$this->canAccessTestCase($user, $testCase)) {
                abort(403, 'Vous n\'avez pas accès à ce cas de test');
            }
        }

        if ($request->campaign_id) {
            $campaign = TestCampaign::findOrFail($request->campaign_id);
            if (!$this->canAccessCampaign($user, $campaign)) {
                abort(403, 'Vous n\'avez pas accès à cette campagne');
            }
        }

        DB::transaction(function() use ($request, $user) {
            // Gérer les fichiers uploadés
            $attachmentPaths = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('bugs/attachments', 'public');
                    $attachmentPaths[] = $path;
                }
            }

            // Créer le bug
            $bugData = [
                'title' => $request->title,
                'description' => $request->description,
                'severity' => $request->severity,
                'priority' => $request->priority,
                'steps_to_reproduce' => $request->steps_to_reproduce,
                'expected_behavior' => $request->expected_behavior,
                'actual_behavior' => $request->actual_behavior,
                'environment_info' => $request->environment_info,
                'test_case_id' => $request->test_case_id,
                'test_execution_id' => $request->test_execution_id,
                'campaign_id' => $request->campaign_id,
                'scenario_id' => $request->scenario_id,
                'reported_by' => $user->id,
                'attachments' => $attachmentPaths,
            ];

            // Seuls admin et manager peuvent assigner directement
            if (($user->isAdmin() || $user->isManager()) && $request->assigned_to) {
                $bugData['assigned_to'] = $request->assigned_to;
                $bugData['status'] = Bug::STATUS_IN_PROGRESS;
            }

            Bug::create($bugData);
        });

        $routeName = $user->isAdmin() ? 'admin.bugs.index' : 
                    ($user->isManager() ? 'manager.bugs.index' : 'testeur.bugs.index');

        return redirect()->route($routeName)->with('success', 'Bug signalé avec succès!');
    }

    /**
     * Formulaire d'édition d'un bug
     */
    public function edit(Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce bug');
        }

        $bug->load(['testCase', 'campaign', 'scenario']);

        // Récupérer les données pour les selects
        $assignees = collect();
        if ($user->isAdmin()) {
            $assignees = User::whereIn('role', ['admin', 'manager', 'testeur_junior'])->get();
        } elseif ($user->isManager()) {
            $assignees = User::whereHas('projects', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->get();
        }

        if ($user->isAdmin()) {
            return view('admin.bugs.edit', compact('bug', 'assignees'));
        } elseif ($user->isManager()) {
            return view('manager.bugs.edit', compact('bug', 'assignees'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour un bug
     */
    public function update(Request $request, Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce bug');
        }

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:low,medium,high,critical',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,resolved,closed,rejected',
            'steps_to_reproduce' => 'nullable|string',
            'expected_behavior' => 'nullable|string',
            'actual_behavior' => 'nullable|string',
            'environment_info' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt',
        ];

        $request->validate($rules);

        DB::transaction(function() use ($request, $bug, $user) {
            // Gérer les nouveaux fichiers uploadés
            $existingAttachments = $bug->attachments ?? [];
            $newAttachmentPaths = [];

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('bugs/attachments', 'public');
                    $newAttachmentPaths[] = $path;
                }
            }

            $allAttachments = array_merge($existingAttachments, $newAttachmentPaths);

            // Données de mise à jour
            $updateData = [
                'title' => $request->title,
                'description' => $request->description,
                'severity' => $request->severity,
                'priority' => $request->priority,
                'status' => $request->status,
                'steps_to_reproduce' => $request->steps_to_reproduce,
                'expected_behavior' => $request->expected_behavior,
                'actual_behavior' => $request->actual_behavior,
                'environment_info' => $request->environment_info,
                'attachments' => $allAttachments,
            ];

            // Gestion de l'assignation
            if ($user->isAdmin() || $user->isManager()) {
                $updateData['assigned_to'] = $request->assigned_to;
            }

            // Gestion de la résolution
            if ($request->status === Bug::STATUS_RESOLVED && $bug->status !== Bug::STATUS_RESOLVED) {
                $updateData['resolved_by'] = $user->id;
                $updateData['resolved_at'] = now();
            } elseif ($request->status !== Bug::STATUS_RESOLVED && $bug->status === Bug::STATUS_RESOLVED) {
                $updateData['resolved_by'] = null;
                $updateData['resolved_at'] = null;
            }

            $bug->update($updateData);
        });

        return redirect()->route('bugs.show', $bug)->with('success', 'Bug mis à jour avec succès!');
    }

    /**
     * Supprimer un bug
     */
    public function destroy(Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer ce bug');
        }

        // Supprimer les fichiers attachés
        if ($bug->attachments) {
            foreach ($bug->attachments as $attachment) {
                Storage::disk('public')->delete($attachment);
            }
        }

        $bugTitle = $bug->title;
        $bug->delete();

        $routeName = $user->isAdmin() ? 'admin.bugs.index' : 'manager.bugs.index';
        return redirect()->route($routeName)->with('success', "Le bug '{$bugTitle}' a été supprimé avec succès!");
    }

    /**
     * Assigner un bug à un utilisateur
     */
    public function assign(Request $request, Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Seuls les administrateurs et managers peuvent assigner des bugs');
        }

        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $assignee = User::findOrFail($request->assigned_to);
        $bug->assignTo($assignee);

        return back()->with('success', "Bug assigné à {$assignee->name} avec succès!");
    }

    /**
     * Marquer un bug comme résolu
     */
    public function resolve(Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canResolveBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas les permissions pour résoudre ce bug');
        }

        $bug->markAsResolved($user);

        return back()->with('success', 'Bug marqué comme résolu!');
    }

    /**
     * Rouvrir un bug
     */
    public function reopen(Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas les permissions pour rouvrir ce bug');
        }

        $bug->reopen();

        return back()->with('success', 'Bug rouvert avec succès!');
    }

    /**
     * Supprimer un fichier attaché
     */
    public function removeAttachment(Request $request, Bug $bug)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditBug($user, $bug)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce bug');
        }

        $request->validate([
            'attachment' => 'required|string',
        ]);

        $attachment = $request->attachment;
        
        // Vérifier que le fichier appartient bien au bug
        if (!in_array($attachment, $bug->attachments ?? [])) {
            abort(404, 'Fichier non trouvé');
        }

        // Supprimer le fichier du stockage
        Storage::disk('public')->delete($attachment);
        
        // Retirer le fichier de la liste
        $bug->removeAttachment($attachment);

        return back()->with('success', 'Fichier supprimé avec succès!');
    }

    /**
     * Actions en lot pour admin et manager
     */
    public function bulkAction(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Action non autorisée');
        }

        $request->validate([
            'action' => 'required|in:assign,resolve,close,delete',
            'bug_ids' => 'required|array|min:1',
            'bug_ids.*' => 'exists:bugs,id',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $bugs = Bug::whereIn('id', $request->bug_ids)->get();
        $count = 0;

        DB::transaction(function() use ($request, $bugs, $user, &$count) {
            foreach ($bugs as $bug) {
                // Vérifier les permissions pour chaque bug
                if (!$this->canEditBug($user, $bug)) {
                    continue;
                }

                switch ($request->action) {
                    case 'assign':
                        if ($request->assigned_to) {
                            $assignee = User::findOrFail($request->assigned_to);
                            $bug->assignTo($assignee);
                            $count++;
                        }
                        break;

                    case 'resolve':
                        if ($bug->status !== Bug::STATUS_RESOLVED) {
                            $bug->markAsResolved($user);
                            $count++;
                        }
                        break;

                    case 'close':
                        if ($bug->status !== Bug::STATUS_CLOSED) {
                            $bug->update(['status' => Bug::STATUS_CLOSED]);
                            $count++;
                        }
                        break;

                    case 'delete':
                        if ($this->canDeleteBug($user, $bug)) {
                            // Supprimer les fichiers attachés
                            if ($bug->attachments) {
                                foreach ($bug->attachments as $attachment) {
                                    Storage::disk('public')->delete($attachment);
                                }
                            }
                            $bug->delete();
                            $count++;
                        }
                        break;
                }
            }
        });

        $actionNames = [
            'assign' => 'assignés',
            'resolve' => 'résolus',
            'close' => 'fermés',
            'delete' => 'supprimés'
        ];

        return back()->with('success', "{$count} bug(s) {$actionNames[$request->action]} avec succès!");
    }

    /**
     * API pour obtenir les statistiques de bugs pour les graphiques
     */
    public function getStats(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Bug::query();

        // Filtrage selon les permissions
        if ($user->isManager()) {
            $query->where(function($q) use ($user) {
                $q->whereHas('testCase.scenario.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                })
                ->orWhereHas('campaign.project', function($subQ) use ($user) {
                    $subQ->where('created_by', $user->id);
                });
            });
        } elseif ($user->isTesteurJunior()) {
            $query->where(function($q) use ($user) {
                $q->where('reported_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        }

        // Filtre par période si spécifiée
        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('created_at', [$request->date_from, $request->date_to]);
        }

        $stats = [
            'by_status' => $query->selectRaw('status, COUNT(*) as count')
                                ->groupBy('status')
                                ->pluck('count', 'status')
                                ->toArray(),
            
            'by_severity' => $query->selectRaw('severity, COUNT(*) as count')
                                  ->groupBy('severity')
                                  ->pluck('count', 'severity')
                                  ->toArray(),
            
            'by_priority' => $query->selectRaw('priority, COUNT(*) as count')
                                  ->groupBy('priority')
                                  ->pluck('count', 'priority')
                                  ->toArray(),
            
            'monthly_trend' => $query->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                                    ->where('created_at', '>=', now()->subMonths(12))
                                    ->groupBy('month')
                                    ->orderBy('month')
                                    ->pluck('count', 'month')
                                    ->toArray(),
        ];

        return response()->json($stats);
    }

    // Méthodes de vérification des permissions

    private function canViewBug(User $user, Bug $bug): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            // Manager peut voir les bugs de ses projets
            return ($bug->testCase && $bug->testCase->scenario->project->created_by === $user->id) ||
                   ($bug->campaign && $bug->campaign->project->created_by === $user->id) ||
                   ($bug->scenario && $bug->scenario->project->created_by === $user->id);
        }

        if ($user->isTesteurJunior()) {
            // Testeur peut voir les bugs qu'il a signalés, qui lui sont assignés, ou dans ses projets
            return $bug->reported_by === $user->id ||
                   $bug->assigned_to === $user->id ||
                   ($bug->testCase && $bug->testCase->scenario->project->testers()->where('user_id', $user->id)->exists()) ||
                   ($bug->campaign && $bug->campaign->project->testers()->where('user_id', $user->id)->exists());
        }

        return false;
    }

    private function canEditBug(User $user, Bug $bug): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            // Manager peut éditer les bugs de ses projets
            return ($bug->testCase && $bug->testCase->scenario->project->created_by === $user->id) ||
                   ($bug->campaign && $bug->campaign->project->created_by === $user->id) ||
                   ($bug->scenario && $bug->scenario->project->created_by === $user->id);
        }

        // Testeurs ne peuvent pas éditer les bugs (seulement les créer)
        return false;
    }

    private function canDeleteBug(User $user, Bug $bug): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            // Manager peut supprimer les bugs de ses projets
            return ($bug->testCase && $bug->testCase->scenario->project->created_by === $user->id) ||
                   ($bug->campaign && $bug->campaign->project->created_by === $user->id) ||
                   ($bug->scenario && $bug->scenario->project->created_by === $user->id);
        }

        return false;
    }

    private function canResolveBug(User $user, Bug $bug): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $this->canEditBug($user, $bug);
        }

        // Testeur peut résoudre les bugs qui lui sont assignés
        if ($user->isTesteurJunior()) {
            return $bug->assigned_to === $user->id;
        }

        return false;
    }

    private function canAccessTestCase(User $user, TestCase $testCase): bool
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

    private function canAccessExecution(User $user, TestExecution $execution): bool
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
}