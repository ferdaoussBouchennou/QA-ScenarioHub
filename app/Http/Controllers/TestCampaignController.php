<?php

namespace App\Http\Controllers;

use App\Models\Bug;
use App\Models\User;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use App\Models\TestExecution;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TestCampaignController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage de la liste des campagnes selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = TestCampaign::with(['project', 'project.creator']);

        // Filtrage selon les permissions
        if ($user->isAdmin()) {
            // Admin voit toutes les campagnes
            $query->withCount(['testCases', 'executions']);
        } elseif ($user->isManager()) {
            // Manager voit les campagnes de ses projets
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->withCount(['testCases', 'executions']);
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les campagnes des projets où il est assigné
            $query->whereHas('project.testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->withCount(['testCases', 'executions']);
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhereHas('project', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filtre par projet
        if ($request->has('project_id') && !empty($request->project_id)) {
            $query->where('project_id', $request->project_id);
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $campaigns = $query->orderBy('created_at', 'desc')->paginate(15);

        // Données pour les filtres
        $projects = collect();
        if ($user->isAdmin()) {
            $projects = Project::all();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.campaigns.index', compact('campaigns', 'projects'));
        } elseif ($user->isManager()) {
            return view('manager.campaigns.index', compact('campaigns', 'projects'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.campaigns.index', compact('campaigns'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher les détails d'une campagne avec toutes les informations demandées
     */
    public function show(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas accès à cette campagne');
        }

        // Charger toutes les relations nécessaires
        $campaign->load([
            'project.creator',
            'project.testers',
            'testCases.scenario',
            'testCases.module',
            'testCases.executions' => function ($query) use ($campaign) {
                $query->where('campaign_id', $campaign->id)
                    ->with('executor')
                    ->orderBy('executed_at', 'desc');
            },
            'executions.executor',
            'executions.testCase.scenario',
            'bugs' => function ($query) {
                $query->with(['reporter', 'scenario'])
                    ->orderBy('created_at', 'desc');
            }
        ]);

        // 1. Informations générales (déjà dans le modèle)

        // 2. Calcul des statistiques des scénarios
        $scenarioStats = $this->calculateScenarioStats($campaign);

        // 3. Statistiques des testeurs
        $testerStats = $this->calculateTesterStats($campaign);

        // 4. Résultats globaux
        $results = $this->calculateCampaignResults($campaign);

        // 5. Bugs signalés (déjà chargés via la relation)

        // 6. Progression temporelle pour les graphiques
        $progressionData = $this->getProgressionData($campaign);

        // Vue selon le rôle
        if ($user->isAdmin()) {
            return view('admin.campaigns.show', compact(
                'campaign',
                'scenarioStats',
                'testerStats',
                'results',
                'progressionData'
            ));
        } elseif ($user->isManager()) {
            return view('manager.campaigns.show', compact(
                'campaign',
                'scenarioStats',
                'testerStats',
                'results',
                'progressionData'
            ));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.campaigns.show', compact('campaign', 'results'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Formulaire de création d'une campagne
     */
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Seuls les administrateurs et managers peuvent créer des campagnes');
        }

        // Récupérer les projets selon le rôle
        if ($user->isAdmin()) {
            $projects = Project::with(['creator', 'testScenarios.testCases', 'testers'])->get();
        } else {
            $projects = Project::where('created_by', $user->id)
                ->with(['testScenarios.testCases', 'testers'])
                ->get();
        }

        if ($user->isAdmin()) {
            return view('admin.campaigns.create', compact('projects'));
        } else {
            return view('manager.campaigns.create', compact('projects'));
        }
    }

    /**
     * Enregistrer une nouvelle campagne avec assignation des testeurs aux cas de test
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Seuls les administrateurs et managers peuvent créer des campagnes');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'test_cases' => 'required|array|min:1',
            'test_cases.*' => 'exists:test_cases,id',
            'test_case_assignments' => 'nullable|array',
            'test_case_assignments.*.* ' => 'exists:users,id',
        ]);

        // Vérifier les permissions sur le projet
        $project = Project::findOrFail($request->project_id);
        if (!$this->canManageProject($user, $project)) {
            abort(403, 'Vous ne pouvez pas créer de campagnes pour ce projet');
        }

        // Vérifier que les cas de test appartiennent au projet
        $testCases = TestCase::whereIn('id', $request->test_cases)
            ->whereHas('scenario', function ($q) use ($request) {
                $q->where('project_id', $request->project_id);
            })->get();

        if ($testCases->count() !== count($request->test_cases)) {
            return back()->withErrors(['test_cases' => 'Certains cas de test ne correspondent pas au projet sélectionné.']);
        }

        // Vérifier que les testeurs assignés appartiennent bien au projet
        $assignedTesterIds = [];
        if ($request->has('test_case_assignments') && is_array($request->test_case_assignments)) {
            foreach ($request->test_case_assignments as $testCaseId => $testerIds) {
                if (is_array($testerIds)) {
                    $assignedTesterIds = array_merge($assignedTesterIds, $testerIds);
                }
            }
        }

        if (!empty($assignedTesterIds)) {
            $validTesters = $project->testers()->whereIn('user_id', array_unique($assignedTesterIds))->pluck('user_id')->toArray();
            $invalidTesters = array_diff(array_unique($assignedTesterIds), $validTesters);

            if (!empty($invalidTesters)) {
                return back()->withErrors(['test_case_assignments' => 'Certains testeurs assignés ne font pas partie de l\'équipe du projet.']);
            }
        }

        DB::transaction(function () use ($request, $user, $testCases) {
            // Créer la campagne
            $campaign = TestCampaign::create([
                'name' => $request->name,
                'description' => $request->description,
                'project_id' => $request->project_id,
                'created_by' => $user->id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => TestCampaign::STATUS_PLANNED,
            ]);

            // Attacher les cas de test à la campagne
            foreach ($testCases as $testCase) {
                $campaign->testCases()->attach($testCase->id, [
                    'added_at' => now(),
                    'added_by' => $user->id
                ]);
            }

            // Traiter les assignations de testeurs aux cas de test
            if ($request->has('test_case_assignments') && is_array($request->test_case_assignments)) {
                foreach ($request->test_case_assignments as $testCaseId => $testerIds) {
                    // Vérifier que le cas de test fait partie de la sélection
                    if (!in_array($testCaseId, $request->test_cases)) {
                        continue;
                    }

                    if (is_array($testerIds)) {
                        foreach ($testerIds as $testerId) {
                            // Créer l'assignation dans la table pivot campaign_test_case_assignments
                            DB::table('campaign_test_case_assignments')->insert([
                                'campaign_id' => $campaign->id,
                                'test_case_id' => $testCaseId,
                                'user_id' => $testerId,
                                'assigned_at' => now(),
                                'assigned_by' => $user->id,
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);
                        }
                    }
                }
            }

            // Log de l'activité
            Log::info('Nouvelle campagne créée avec assignations', [
                'campaign_id' => $campaign->id,
                'campaign_name' => $campaign->name,
                'project_id' => $request->project_id,
                'created_by' => $user->id,
                'test_cases_count' => $testCases->count(),
                'assignments_count' => collect($request->test_case_assignments ?? [])->flatten()->count()
            ]);
        });

        $routeName = $user->isAdmin() ? 'admin.campaigns.index' : 'manager.campaigns.index';
        return redirect()->route($routeName)->with('success', 'Campagne créée avec succès avec les assignations de testeurs!');
    }

    /**
     * Méthode pour récupérer les assignations d'une campagne
     */
    public function getCampaignAssignments(TestCampaign $campaign)
    {
        $assignments = DB::table('campaign_test_case_assignments')
            ->join('test_cases', 'campaign_test_case_assignments.test_case_id', '=', 'test_cases.id')
            ->join('users', 'campaign_test_case_assignments.user_id', '=', 'users.id')
            ->join('test_scenarios', 'test_cases.test_scenario_id', '=', 'test_scenarios.id')
            ->where('campaign_test_case_assignments.campaign_id', $campaign->id)
            ->select(
                'test_cases.id as test_case_id',
                'test_cases.title as test_case_title',
                'test_scenarios.title as scenario_title',
                'users.id as user_id',
                'users.name as user_name',
                'users.email as user_email',
                'campaign_test_case_assignments.assigned_at',
                'campaign_test_case_assignments.assigned_by'
            )
            ->orderBy('test_scenarios.title')
            ->orderBy('test_cases.title')
            ->orderBy('users.name')
            ->get();

        return $assignments->groupBy('test_case_id');
    }

    /**
     * Méthode pour mettre à jour les assignations d'une campagne
     */
    public function updateAssignments(Request $request, TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier les assignations de cette campagne');
        }

        $request->validate([
            'test_case_assignments' => 'nullable|array',
            'test_case_assignments.*.* ' => 'exists:users,id',
        ]);

        // Vérifier que les testeurs assignés font partie du projet
        $assignedTesterIds = [];
        if ($request->has('test_case_assignments') && is_array($request->test_case_assignments)) {
            foreach ($request->test_case_assignments as $testCaseId => $testerIds) {
                if (is_array($testerIds)) {
                    $assignedTesterIds = array_merge($assignedTesterIds, $testerIds);
                }
            }
        }

        if (!empty($assignedTesterIds)) {
            $validTesters = $campaign->project->testers()
                ->whereIn('user_id', array_unique($assignedTesterIds))
                ->pluck('user_id')
                ->toArray();

            $invalidTesters = array_diff(array_unique($assignedTesterIds), $validTesters);

            if (!empty($invalidTesters)) {
                return back()->withErrors(['test_case_assignments' => 'Certains testeurs assignés ne font pas partie de l\'équipe du projet.']);
            }
        }

        DB::transaction(function () use ($request, $campaign, $user) {
            // Supprimer toutes les assignations existantes
            DB::table('campaign_test_case_assignments')
                ->where('campaign_id', $campaign->id)
                ->delete();

            // Recréer les assignations
            if ($request->has('test_case_assignments') && is_array($request->test_case_assignments)) {
                $campaignTestCaseIds = $campaign->testCases()->pluck('test_cases.id')->toArray();

                foreach ($request->test_case_assignments as $testCaseId => $testerIds) {
                    // Vérifier que le cas de test fait partie de la campagne
                    if (!in_array($testCaseId, $campaignTestCaseIds)) {
                        continue;
                    }

                    if (is_array($testerIds)) {
                        foreach ($testerIds as $testerId) {
                            DB::table('campaign_test_case_assignments')->insert([
                                'campaign_id' => $campaign->id,
                                'test_case_id' => $testCaseId,
                                'user_id' => $testerId,
                                'assigned_at' => now(),
                                'assigned_by' => $user->id,
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);
                        }
                    }
                }
            }

            // Log de l'activité
            Log::info('Assignations de campagne mises à jour', [
                'campaign_id' => $campaign->id,
                'updated_by' => $user->id,
                'assignments_count' => collect($request->test_case_assignments ?? [])->flatten()->count()
            ]);
        });

        return back()->with('success', 'Les assignations ont été mises à jour avec succès!');
    }

    /**
     * Supprimer une assignation spécifique
     */
    public function removeAssignment(TestCampaign $campaign, TestCase $testCase, User $tester)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier les assignations');
        }

        $deleted = DB::table('campaign_test_case_assignments')
            ->where('campaign_id', $campaign->id)
            ->where('test_case_id', $testCase->id)
            ->where('user_id', $tester->id)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => "L'assignation de {$tester->name} au cas de test '{$testCase->title}' a été supprimée."
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Assignation non trouvée.'
        ], 404);
    }

    /**
     * Ajouter une assignation
     */
    public function addAssignment(Request $request, TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier les assignations');
        }

        $request->validate([
            'test_case_id' => 'required|exists:test_cases,id',
            'user_id' => 'required|exists:users,id',
        ]);

        // Vérifier que le cas de test fait partie de la campagne
        if (!$campaign->testCases()->where('test_cases.id', $request->test_case_id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Ce cas de test ne fait pas partie de la campagne.'
            ], 400);
        }

        // Vérifier que le testeur fait partie du projet
        if (!$campaign->project->testers()->where('user_id', $request->user_id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Ce testeur ne fait pas partie de l\'équipe du projet.'
            ], 400);
        }

        // Vérifier que l'assignation n'existe pas déjà
        $exists = DB::table('campaign_test_case_assignments')
            ->where('campaign_id', $campaign->id)
            ->where('test_case_id', $request->test_case_id)
            ->where('user_id', $request->user_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Cette assignation existe déjà.'
            ], 400);
        }

        DB::table('campaign_test_case_assignments')->insert([
            'campaign_id' => $campaign->id,
            'test_case_id' => $request->test_case_id,
            'user_id' => $request->user_id,
            'assigned_at' => now(),
            'assigned_by' => $user->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $testCase = TestCase::find($request->test_case_id);
        $assignedUser = User::find($request->user_id);

        return response()->json([
            'success' => true,
            'message' => "{$assignedUser->name} a été assigné au cas de test '{$testCase->title}'."
        ]);
    }

    /**
     * Formulaire d'édition d'une campagne
     */
    public function edit(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette campagne');
        }

        $campaign->load(['project', 'testCases.scenario', 'testers']);

        // Récupérer les projets disponibles
        if ($user->isAdmin()) {
            $projects = Project::with(['testScenarios.testCases', 'testers'])->get();
        } else {
            $projects = Project::where('created_by', $user->id)
                ->with(['testScenarios.testCases', 'testers'])
                ->get();
        }

        if ($user->isAdmin()) {
            return view('admin.campaigns.edit', compact('campaign', 'projects'));
        } else {
            return view('manager.campaigns.edit', compact('campaign', 'projects'));
        }
    }

    /**
     * Mettre à jour une campagne
     */
    public function update(Request $request, TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette campagne');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'test_cases' => 'required|array|min:1',
            'test_cases.*' => 'exists:test_cases,id',
            'testers' => 'nullable|array',
            'testers.*' => 'exists:users,id',
        ];

        // Admin peut changer le projet
        if ($user->isAdmin()) {
            $rules['project_id'] = 'required|exists:projects,id';
        }

        $request->validate($rules);

        $projectId = $user->isAdmin() ? $request->project_id : $campaign->project_id;

        // Vérifier que les cas de test appartiennent au projet
        $testCases = TestCase::whereIn('id', $request->test_cases)
            ->whereHas('scenario', function ($q) use ($projectId) {
                $q->where('project_id', $projectId);
            })->get();

        if ($testCases->count() !== count($request->test_cases)) {
            return back()->withErrors(['test_cases' => 'Certains cas de test ne correspondent pas au projet.']);
        }

        DB::transaction(function () use ($request, $campaign, $user, $testCases, $projectId) {
            // Mettre à jour la campagne
            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ];

            if ($user->isAdmin()) {
                $updateData['project_id'] = $projectId;
            }

            $campaign->update($updateData);

            // Mettre à jour les cas de test
            $campaign->testCases()->detach();
            foreach ($testCases as $testCase) {
                $campaign->testCases()->attach($testCase->id);
            }

            // Mettre à jour les testeurs
            $campaign->testers()->detach();
            if ($request->has('testers') && is_array($request->testers)) {
                foreach ($request->testers as $testerId) {
                    $campaign->testers()->attach($testerId, [
                        'assigned_at' => now(),
                        'assigned_by' => $user->id
                    ]);
                }
            }
        });

        $routeName = $user->isAdmin() ? 'admin.campaigns.show' : 'manager.campaigns.show';
        return redirect()->route($routeName, $campaign)->with('success', 'Campagne mise à jour avec succès!');
    }

    /**
     * Supprimer une campagne
     */
    public function destroy(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer cette campagne');
        }

        $campaignName = $campaign->name;
        $campaign->delete();

        $routeName = $user->isAdmin() ? 'admin.campaigns.index' : 'manager.campaigns.index';
        return redirect()->route($routeName)->with('success', "La campagne '{$campaignName}' a été supprimée avec succès!");
    }

    /**
     * Démarrer une campagne
     */
    public function start(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour démarrer cette campagne');
        }

        if ($campaign->status !== TestCampaign::STATUS_PLANNED) {
            return back()->with('error', 'Seules les campagnes planifiées peuvent être démarrées.');
        }

        $campaign->update([
            'status' => TestCampaign::STATUS_IN_PROGRESS,
            'started_at' => now(),
        ]);

        return back()->with('success', 'Campagne démarrée avec succès!');
    }

    /**
     * Clôturer une campagne
     */
    public function close(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour clôturer cette campagne');
        }

        if ($campaign->status === TestCampaign::STATUS_COMPLETED) {
            return back()->with('error', 'Cette campagne est déjà clôturée.');
        }

        $campaign->update([
            'status' => TestCampaign::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Campagne clôturée avec succès!');
    }

    /**
     * Ajouter des cas de test à une campagne
     */
    public function addTestCases(Request $request, TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette campagne');
        }

        $request->validate([
            'test_cases' => 'required|array|min:1',
            'test_cases.*' => 'exists:test_cases,id',
        ]);

        // Vérifier que les cas de test appartiennent au même projet
        $testCases = TestCase::whereIn('id', $request->test_cases)
            ->whereHas('scenario', function ($q) use ($campaign) {
                $q->where('project_id', $campaign->project_id);
            })->get();

        if ($testCases->count() !== count($request->test_cases)) {
            return back()->withErrors(['test_cases' => 'Certains cas de test ne correspondent pas au projet de la campagne.']);
        }

        // Attacher seulement les nouveaux cas de test
        $existingTestCaseIds = $campaign->testCases()->pluck('test_cases.id')->toArray();
        $newTestCases = $testCases->whereNotIn('id', $existingTestCaseIds);

        foreach ($newTestCases as $testCase) {
            $campaign->testCases()->attach($testCase->id);
        }

        return back()->with('success', count($newTestCases) . ' cas de test ajoutés à la campagne!');
    }

    /**
     * Retirer un cas de test d'une campagne
     */
    public function removeTestCase(TestCampaign $campaign, TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette campagne');
        }

        $campaign->testCases()->detach($testCase->id);

        return back()->with('success', 'Cas de test retiré de la campagne!');
    }

    /**
     * Exporter les résultats de la campagne
     */
    public function export(Request $request, TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas accès à cette campagne');
        }

        $format = $request->get('format', 'pdf'); // pdf ou excel

        // Charger toutes les données nécessaires
        $campaign->load([
            'project.creator',
            'testCases.scenario',
            'testCases.executions' => function ($query) use ($campaign) {
                $query->where('campaign_id', $campaign->id)
                    ->with('executor')
                    ->orderBy('executed_at', 'desc');
            },
            'executions.testCase.scenario',
            'executions.executor',
            'bugs.reporter'
        ]);

        $results = $this->calculateCampaignResults($campaign);

        return $this->exportToPdf($campaign, $results);
    }

    /**
     * API pour récupérer les cas de test d'un projet pour les campagnes
     */
    public function getProjectTestCases(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $projectId = $request->get('project_id');
        if (!$projectId) {
            return response()->json([]);
        }

        // Vérifier que le projet existe et que l'utilisateur a accès
        $project = Project::find($projectId);
        if (!$project) {
            return response()->json(['error' => 'Projet non trouvé'], 404);
        }

        // Vérifier les permissions sur le projet
        if (!$this->canManageProject($user, $project)) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        try {
            $query = TestCase::with(['scenario:id,title,project_id', 'module:id,name'])
                ->whereHas('scenario', function ($q) use ($projectId) {
                    $q->where('project_id', $projectId);
                    // Optionnel : ne récupérer que les scénarios validés
                    // $q->where('validation_status', 'validated');
                });

            // Filtrer selon les permissions utilisateur (redondant mais sécurisé)
            if ($user->isManager()) {
                $query->whereHas('scenario.project', function ($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
            }

            $testCases = $query->select([
                'id',
                'title',
                'description',
                'test_scenario_id',
                'module_id'
            ])
                ->orderBy('title')
                ->get()
                ->map(function ($testCase) {
                    return [
                        'id' => $testCase->id,
                        'title' => $testCase->title,
                        'description' => $testCase->description ?? '',
                        'scenario_id' => $testCase->test_scenario_id,
                        'scenario_title' => $testCase->scenario ? $testCase->scenario->title : 'N/A',
                        'module_id' => $testCase->module_id,
                        'module_name' => $testCase->module ? $testCase->module->name : 'Aucun module',
                    ];
                });

            return response()->json($testCases);
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des cas de test', [
                'project_id' => $projectId,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Erreur lors du chargement des cas de test'], 500);
        }
    }

    /**
     * Version alternative avec groupement par scénario
     */
    public function getProjectTestCasesGrouped(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $projectId = $request->get('project_id');
        if (!$projectId) {
            return response()->json([]);
        }

        $project = Project::find($projectId);
        if (!$project || !$this->canManageProject($user, $project)) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        try {
            $testCases = TestCase::with(['scenario:id,title', 'module:id,name'])
                ->whereHas('scenario', function ($q) use ($projectId) {
                    $q->where('project_id', $projectId);
                })
                ->when($user->isManager(), function ($query) use ($user) {
                    $query->whereHas('scenario.project', function ($q) use ($user) {
                        $q->where('created_by', $user->id);
                    });
                })
                ->get()
                ->groupBy('test_scenario_id')
                ->map(function ($testCases, $scenarioId) {
                    $firstTestCase = $testCases->first();
                    return [
                        'scenario_id' => $scenarioId,
                        'scenario_title' => $firstTestCase->scenario ? $firstTestCase->scenario->title : 'N/A',
                        'test_cases' => $testCases->map(function ($testCase) {
                            return [
                                'id' => $testCase->id,
                                'title' => $testCase->title,
                                'description' => $testCase->description ?? '',
                                'module_name' => $testCase->module ? $testCase->module->name : 'Aucun module',
                            ];
                        })->values()
                    ];
                })
                ->values();

            return response()->json($testCases);
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des cas de test groupés', [
                'project_id' => $projectId,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Erreur lors du chargement'], 500);
        }
    }

    // Méthodes privées pour les calculs

    /**
     * Calculer les statistiques des scénarios
     */
    private function calculateScenarioStats(TestCampaign $campaign): array
    {
        $stats = [];

        foreach ($campaign->testCases as $testCase) {
            $scenarioId = $testCase->scenario->id;
            $scenarioTitle = $testCase->scenario->title;

            if (!isset($stats[$scenarioId])) {
                $stats[$scenarioId] = [
                    'scenario' => $testCase->scenario,
                    'total_test_cases' => 0,
                    'executed' => 0,
                    'passed' => 0,
                    'failed' => 0,
                    'blocked' => 0,
                    'skipped' => 0,
                    'not_executed' => 0,
                ];
            }

            $stats[$scenarioId]['total_test_cases']++;

            $latestExecution = $testCase->executions->first();
            if ($latestExecution) {
                $stats[$scenarioId]['executed']++;
                $stats[$scenarioId][$latestExecution->status]++;
            } else {
                $stats[$scenarioId]['not_executed']++;
            }
        }

        return $stats;
    }

    /**
     * Calculer les statistiques des testeurs
     */
    private function calculateTesterStats(TestCampaign $campaign): array
    {
        $stats = [];

        foreach ($campaign->executions as $execution) {
            $testerId = $execution->executed_by;
            $testerName = $execution->executor->name;

            if (!isset($stats[$testerId])) {
                $stats[$testerId] = [
                    'tester' => $execution->executor,
                    'total_executed' => 0,
                    'passed' => 0,
                    'failed' => 0,
                    'blocked' => 0,
                    'skipped' => 0,
                    'scenarios' => [],
                ];
            }

            $stats[$testerId]['total_executed']++;
            $stats[$testerId][$execution->status]++;

            $scenarioTitle = $execution->testCase->scenario->title;
            if (!in_array($scenarioTitle, $stats[$testerId]['scenarios'])) {
                $stats[$testerId]['scenarios'][] = $scenarioTitle;
            }
        }

        return $stats;
    }

    /**
     * Calculer les résultats globaux de la campagne
     */
    private function calculateCampaignResults(TestCampaign $campaign): array
    {
        $totalTestCases = $campaign->testCases->count();
        $executedCount = 0;
        $results = [
            'total_test_cases' => $totalTestCases,
            'executed' => 0,
            'not_executed' => 0,
            'passed' => 0,
            'failed' => 0,
            'blocked' => 0,
            'skipped' => 0,
            'success_rate' => 0,
            'completion_rate' => 0,
        ];

        foreach ($campaign->testCases as $testCase) {
            $latestExecution = $testCase->executions->first();
            if ($latestExecution) {
                $executedCount++;
                $results[$latestExecution->status]++;
            }
        }

        $results['executed'] = $executedCount;
        $results['not_executed'] = $totalTestCases - $executedCount;
        $results['completion_rate'] = $totalTestCases > 0 ? round(($executedCount / $totalTestCases) * 100, 2) : 0;
        $results['success_rate'] = $executedCount > 0 ? round(($results['passed'] / $executedCount) * 100, 2) : 0;

        return $results;
    }

    /**
     * Obtenir les données de progression pour les graphiques
     */
    private function getProgressionData(TestCampaign $campaign): array
    {
        $executions = $campaign->executions()
            ->selectRaw('DATE(executed_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        $progressionData = [];
        foreach ($executions as $execution) {
            $date = $execution->date;
            if (!isset($progressionData[$date])) {
                $progressionData[$date] = [
                    'date' => $date,
                    'passed' => 0,
                    'failed' => 0,
                    'blocked' => 0,
                    'skipped' => 0,
                ];
            }
            $progressionData[$date][$execution->status] = $execution->count;
        }

        return array_values($progressionData);
    }

    /**
     * Exporter vers PDF
     */
    private function exportToPdf(TestCampaign $campaign, array $results)
    {
        // Calculer les statistiques détaillées pour le PDF
        $scenarioStats = $this->calculateScenarioStats($campaign);
        $testerStats = $this->calculateTesterStats($campaign);
        $progressionData = $this->getProgressionData($campaign);

        // Préparer les données pour la vue PDF
        $data = [
            'campaign' => $campaign,
            'results' => $results,
            'scenarioStats' => $scenarioStats,
            'testerStats' => $testerStats,
            'progressionData' => $progressionData,
            'exportDate' => now(),
            'project' => $campaign->project,
            'bugs' => $campaign->bugs()->with(['reporter', 'scenario'])->get(),
            'executions' => $campaign->executions()->with(['executor', 'testCase.scenario'])
                ->orderBy('executed_at', 'desc')
                ->get(),
        ];

        // Configuration du PDF
        $pdf = Pdf::loadView('exports.campaign-report', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 150,
                'defaultFont' => 'sans-serif',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
            ]);

        // Créer le répertoire d'export s'il n'existe pas
        $exportPath = storage_path('app/exports');
        if (!file_exists($exportPath)) {
            mkdir($exportPath, 0755, true);
        }

        // Nom du fichier avec timestamp pour éviter les conflits
        $filename = 'campaign_' . $campaign->id . '_report_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $filePath = $exportPath . '/' . $filename;

        // Sauvegarder le PDF
        $pdf->save($filePath);

        // Retourner la réponse de téléchargement
        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend();
    }

    /**
     * Méthode alternative pour stream direct (sans sauvegarde temporaire)
     */
    private function streamPdfReport(TestCampaign $campaign, array $results)
    {
        $scenarioStats = $this->calculateScenarioStats($campaign);
        $testerStats = $this->calculateTesterStats($campaign);
        $progressionData = $this->getProgressionData($campaign);

        $data = [
            'campaign' => $campaign,
            'results' => $results,
            'scenarioStats' => $scenarioStats,
            'testerStats' => $testerStats,
            'progressionData' => $progressionData,
            'exportDate' => now(),
            'project' => $campaign->project,
            'bugs' => $campaign->bugs()->with(['reporter', 'scenario'])->get(),
            'executions' => $campaign->executions()->with(['executor', 'testCase.scenario'])
                ->orderBy('executed_at', 'desc')
                ->get(),
        ];

        $filename = 'rapport_campagne_' . $campaign->name . '_' . now()->format('Y-m-d') . '.pdf';

        return Pdf::loadView('exports.campaign-report', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 150,
                'defaultFont' => 'sans-serif',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
            ])
            ->download($filename);
    }

    /**
     * Méthode pour générer un PDF avec graphiques base64
     */
    private function exportToPdfWithCharts(TestCampaign $campaign, array $results)
    {
        // Générer les graphiques en base64 pour inclusion dans le PDF
        $chartData = $this->generateChartsForPdf($campaign, $results);

        $scenarioStats = $this->calculateScenarioStats($campaign);
        $testerStats = $this->calculateTesterStats($campaign);
        $progressionData = $this->getProgressionData($campaign);

        $data = [
            'campaign' => $campaign,
            'results' => $results,
            'scenarioStats' => $scenarioStats,
            'testerStats' => $testerStats,
            'progressionData' => $progressionData,
            'charts' => $chartData,
            'exportDate' => now(),
            'project' => $campaign->project,
            'bugs' => $campaign->bugs()->with(['reporter', 'scenario'])->get(),
            'executions' => $campaign->executions()->with(['executor', 'testCase.scenario'])
                ->orderBy('executed_at', 'desc')
                ->get(),
        ];

        $exportPath = storage_path('app/exports');
        if (!file_exists($exportPath)) {
            mkdir($exportPath, 0755, true);
        }

        $filename = 'campaign_' . $campaign->id . '_detailed_report_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $filePath = $exportPath . '/' . $filename;

        $pdf = Pdf::loadView('exports.campaign-report-detailed', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 150,
                'defaultFont' => 'sans-serif',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'chroot' => public_path(),
            ]);

        $pdf->save($filePath);

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ])->deleteFileAfterSend();
    }

    /**
     * Générer des graphiques en base64 pour le PDF
     */
    private function generateChartsForPdf(TestCampaign $campaign, array $results): array
    {
        // Cette méthode nécessiterait une librairie comme ChartJS-to-image
        // ou la génération côté serveur avec une librairie comme jpgraph

        $charts = [];

        // Graphique en secteurs pour les statuts d'exécution
        $executionData = [
            'passed' => $results['passed'],
            'failed' => $results['failed'],
            'blocked' => $results['blocked'],
            'skipped' => $results['skipped'],
        ];

        // Pour l'exemple, on retourne des données structurées
        // Dans un vrai projet, vous généreriez des images base64
        $charts['execution_status'] = [
            'type' => 'pie',
            'data' => $executionData,
            'title' => 'Répartition des résultats d\'exécution'
        ];

        // Graphique de progression temporelle
        $charts['progression'] = [
            'type' => 'line',
            'data' => $this->getProgressionData($campaign),
            'title' => 'Progression de la campagne'
        ];

        return $charts;
    }

    /**
     * Méthode pour nettoyer les anciens fichiers d'export
     */
    private function cleanupOldExports(): void
    {
        $exportPath = storage_path('app/exports');
        if (!is_dir($exportPath)) {
            return;
        }

        $files = glob($exportPath . '/campaign_*_report_*.pdf');
        $currentTime = time();

        foreach ($files as $file) {
            // Supprimer les fichiers de plus d'1 heure
            if (is_file($file) && ($currentTime - filemtime($file)) > 3600) {
                unlink($file);
            }
        }
    }

    /**
     * Méthode utilitaire pour formater les données pour le PDF
     */
    private function formatDataForPdf(TestCampaign $campaign): array
    {
        return [
            'general_info' => [
                'name' => $campaign->name,
                'description' => $campaign->description,
                'project_name' => $campaign->project->name,
                'creator_name' => $campaign->creator->name,
                'status' => $campaign->getStatusName(),
                'start_date' => $campaign->start_date?->format('d/m/Y'),
                'end_date' => $campaign->end_date?->format('d/m/Y'),
                'started_at' => $campaign->started_at?->format('d/m/Y H:i'),
                'completed_at' => $campaign->completed_at?->format('d/m/Y H:i'),
                'duration' => $campaign->duration ? $campaign->duration . ' jours' : 'N/A',
            ],
            'summary' => [
                'total_test_cases' => $campaign->total_test_cases,
                'executed_test_cases' => $campaign->executed_test_cases,
                'completion_rate' => $campaign->completion_rate . '%',
                'success_rate' => $campaign->success_rate . '%',
                'total_bugs' => $campaign->bugs()->count(),
                'critical_bugs' => $campaign->bugs()->where('severity', 'critical')->count(),
            ]
        ];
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
            return $campaign->project->testers()->where('user_id', $user->id)->exists() ||
                $campaign->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    private function canEditCampaign(User $user, TestCampaign $campaign): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $campaign->project->created_by === $user->id;
        }

        return false;
    }

    private function canDeleteCampaign(User $user, TestCampaign $campaign): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $campaign->project->created_by === $user->id;
        }

        return false;
    }

    private function canManageProject(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $project->created_by === $user->id;
        }

        return false;
    }
    /**
     * Obtenir les statistiques détaillées pour les testeurs (méthodes privées manquantes)
     */
    private function getTesterExecutionStats(User $tester, $dateFrom, $dateTo): array
    {
        $executions = TestExecution::where('executed_by', $tester->id)
            ->whereBetween('executed_at', [$dateFrom, $dateTo])
            ->get();

        $stats = [
            'total_executions' => $executions->count(),
            'passed' => $executions->where('status', 'passed')->count(),
            'failed' => $executions->where('status', 'failed')->count(),
            'blocked' => $executions->where('status', 'blocked')->count(),
            'skipped' => $executions->where('status', 'skipped')->count(),
            'avg_per_day' => 0,
        ];

        $days = now()->parse($dateFrom)->diffInDays(now()->parse($dateTo));
        if ($days > 0) {
            $stats['avg_per_day'] = round($stats['total_executions'] / $days, 2);
        }

        return $stats;
    }

    private function getTesterBugStats(User $tester, $dateFrom, $dateTo): array
    {
        $reportedBugs = Bug::where('reported_by', $tester->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->get();

        $assignedBugs = Bug::where('assigned_to', $tester->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->get();

        return [
            'reported_total' => $reportedBugs->count(),
            'reported_critical' => $reportedBugs->where('severity', Bug::SEVERITY_CRITICAL)->count(),
            'reported_by_severity' => $reportedBugs->groupBy('severity')->map->count(),
            'assigned_total' => $assignedBugs->count(),
            'assigned_resolved' => $assignedBugs->where('status', Bug::STATUS_RESOLVED)->count(),
            'resolution_rate' => $assignedBugs->count() > 0
                ? round(($assignedBugs->where('status', Bug::STATUS_RESOLVED)->count() / $assignedBugs->count()) * 100, 2)
                : 0,
        ];
    }

    private function getTesterProjectActivity(User $tester, $dateFrom, $dateTo): array
    {
        $projectStats = [];

        $projects = Project::whereHas('testers', function ($q) use ($tester) {
            $q->where('user_id', $tester->id);
        })->get();

        foreach ($projects as $project) {
            $executions = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
                $q->where('project_id', $project->id);
            })
                ->where('executed_by', $tester->id)
                ->whereBetween('executed_at', [$dateFrom, $dateTo])
                ->get();

            $bugs = Bug::whereHas('testCase.scenario', function ($q) use ($project) {
                $q->where('project_id', $project->id);
            })
                ->where('reported_by', $tester->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->get();

            $projectStats[] = [
                'project' => $project,
                'executions' => $executions->count(),
                'bugs_found' => $bugs->count(),
                'success_rate' => $executions->count() > 0
                    ? round(($executions->where('status', 'passed')->count() / $executions->count()) * 100, 2)
                    : 0,
            ];
        }

        return $projectStats;
    }

    private function getTesterQualityMetrics(User $tester, $dateFrom, $dateTo): array
    {
        $executions = TestExecution::where('executed_by', $tester->id)
            ->whereBetween('executed_at', [$dateFrom, $dateTo])
            ->get();

        $bugs = Bug::where('reported_by', $tester->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->get();

        // Calcul du taux de détection de bugs (bugs trouvés / tests exécutés)
        $bugDetectionRate = $executions->count() > 0
            ? round(($bugs->count() / $executions->count()) * 100, 2)
            : 0;

        // Calcul de la qualité des rapports de bugs (pourcentage de bugs acceptés)
        $validBugs = $bugs->whereNotIn('status', [Bug::STATUS_REJECTED])->count();
        $bugQualityRate = $bugs->count() > 0
            ? round(($validBugs / $bugs->count()) * 100, 2)
            : 0;

        return [
            'bug_detection_rate' => $bugDetectionRate,
            'bug_quality_rate' => $bugQualityRate,
            'avg_execution_time' => $this->calculateAverageExecutionTime($executions),
            'consistency_score' => $this->calculateConsistencyScore($executions),
        ];
    }

    private function getTesterProgression(User $tester, $dateFrom, $dateTo): array
    {
        $weeks = [];
        $currentDate = now()->parse($dateFrom);
        $endDate = now()->parse($dateTo);

        while ($currentDate->lte($endDate)) {
            $weekStart = $currentDate->copy()->startOfWeek();
            $weekEnd = $currentDate->copy()->endOfWeek();

            $executions = TestExecution::where('executed_by', $tester->id)
                ->whereBetween('executed_at', [$weekStart, $weekEnd])
                ->count();

            $bugs = Bug::where('reported_by', $tester->id)
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->count();

            $weeks[] = [
                'week' => $weekStart->format('Y-m-d'),
                'executions' => $executions,
                'bugs_found' => $bugs,
            ];

            $currentDate->addWeek();
        }

        return $weeks;
    }

    /**
     * Méthodes pour les rapports de qualité de projet
     */
    private function getTestCoverage(Project $project): array
    {
        $totalScenarios = $project->testScenarios()->count();
        $totalTestCases = TestCase::whereHas('scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })->count();

        $executedTestCases = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })->distinct('test_case_id')->count();

        $validatedScenarios = $project->testScenarios()
            ->where('validation_status', 'validated')
            ->count();

        return [
            'total_scenarios' => $totalScenarios,
            'validated_scenarios' => $validatedScenarios,
            'scenario_validation_rate' => $totalScenarios > 0
                ? round(($validatedScenarios / $totalScenarios) * 100, 2)
                : 0,
            'total_test_cases' => $totalTestCases,
            'executed_test_cases' => $executedTestCases,
            'test_coverage_rate' => $totalTestCases > 0
                ? round(($executedTestCases / $totalTestCases) * 100, 2)
                : 0,
        ];
    }

    private function getExecutionTrends(Project $project, $dateFrom, $dateTo): array
    {
        $executions = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })
            ->whereBetween('executed_at', [$dateFrom, $dateTo])
            ->selectRaw('DATE(executed_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        $trends = [];
        foreach ($executions as $execution) {
            $date = $execution->date;
            if (!isset($trends[$date])) {
                $trends[$date] = [
                    'date' => $date,
                    'passed' => 0,
                    'failed' => 0,
                    'blocked' => 0,
                    'skipped' => 0,
                ];
            }
            $trends[$date][$execution->status] = $execution->count;
        }

        return array_values($trends);
    }

    private function getBugTrends(Project $project, $dateFrom, $dateTo): array
    {
        $bugs = Bug::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('DATE(created_at) as date, severity, COUNT(*) as count')
            ->groupBy('date', 'severity')
            ->orderBy('date')
            ->get();

        $trends = [];
        foreach ($bugs as $bug) {
            $date = $bug->date;
            if (!isset($trends[$date])) {
                $trends[$date] = [
                    'date' => $date,
                    'low' => 0,
                    'medium' => 0,
                    'high' => 0,
                    'critical' => 0,
                ];
            }
            $trends[$date][$bug->severity] = $bug->count;
        }

        return array_values($trends);
    }

    private function getScenarioStatus(Project $project): array
    {
        $scenarios = $project->testScenarios()
            ->withCount(['testCases', 'testCases as executed_test_cases' => function ($q) {
                $q->whereHas('executions');
            }])
            ->get();

        return $scenarios->map(function ($scenario) {
            $completionRate = $scenario->test_cases_count > 0
                ? round(($scenario->executed_test_cases / $scenario->test_cases_count) * 100, 2)
                : 0;

            return [
                'scenario' => $scenario,
                'total_test_cases' => $scenario->test_cases_count,
                'executed_test_cases' => $scenario->executed_test_cases,
                'completion_rate' => $completionRate,
                'status' => $this->determineScenarioStatus($completionRate),
            ];
        })->toArray();
    }

    private function getTeamPerformance(Project $project, $dateFrom, $dateTo): array
    {
        $teamStats = [];

        $testers = $project->testers;

        foreach ($testers as $tester) {
            $executions = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
                $q->where('project_id', $project->id);
            })
                ->where('executed_by', $tester->id)
                ->whereBetween('executed_at', [$dateFrom, $dateTo])
                ->get();

            $bugs = Bug::whereHas('testCase.scenario', function ($q) use ($project) {
                $q->where('project_id', $project->id);
            })
                ->where('reported_by', $tester->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->get();

            $teamStats[] = [
                'tester' => $tester,
                'executions' => $executions->count(),
                'success_rate' => $executions->count() > 0
                    ? round(($executions->where('status', 'passed')->count() / $executions->count()) * 100, 2)
                    : 0,
                'bugs_found' => $bugs->count(),
                'critical_bugs' => $bugs->where('severity', Bug::SEVERITY_CRITICAL)->count(),
            ];
        }

        return $teamStats;
    }

    private function getQualityIndicators(Project $project, $dateFrom, $dateTo): array
    {
        $allExecutions = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })->whereBetween('executed_at', [$dateFrom, $dateTo])->get();

        $allBugs = Bug::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })->whereBetween('created_at', [$dateFrom, $dateTo])->get();

        $totalTests = $allExecutions->count();
        $passedTests = $allExecutions->where('status', 'passed')->count();
        $failedTests = $allExecutions->where('status', 'failed')->count();

        $qualityScore = $this->calculateQualityScore($allExecutions, $allBugs);

        return [
            'total_tests' => $totalTests,
            'success_rate' => $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0,
            'failure_rate' => $totalTests > 0 ? round(($failedTests / $totalTests) * 100, 2) : 0,
            'total_bugs' => $allBugs->count(),
            'critical_bugs' => $allBugs->where('severity', Bug::SEVERITY_CRITICAL)->count(),
            'bug_density' => $totalTests > 0 ? round($allBugs->count() / $totalTests, 3) : 0,
            'quality_score' => $qualityScore,
            'trend' => $this->getQualityTrend($project, $dateFrom, $dateTo),
        ];
    }

    /**
     * Méthodes utilitaires privées
     */
    private function calculateAverageExecutionTime($executions): float
    {
        if ($executions->isEmpty()) {
            return 0;
        }

        $totalTime = 0;
        $count = 0;

        foreach ($executions as $execution) {
            if ($execution->execution_time) {
                $totalTime += $execution->execution_time;
                $count++;
            }
        }

        return $count > 0 ? round($totalTime / $count, 2) : 0;
    }

    private function calculateConsistencyScore($executions): float
    {
        if ($executions->count() < 2) {
            return 100; // Score parfait si moins de 2 exécutions
        }

        // Calcul basé sur la variance des temps d'exécution et résultats
        $times = $executions->pluck('execution_time')->filter()->toArray();
        $results = $executions->pluck('status')->toArray();

        $timeConsistency = $this->calculateVarianceConsistency($times);
        $resultConsistency = $this->calculateResultConsistency($results);

        return round(($timeConsistency + $resultConsistency) / 2, 2);
    }

    private function calculateVarianceConsistency(array $times): float
    {
        if (count($times) < 2) {
            return 100;
        }

        $mean = array_sum($times) / count($times);
        $variance = array_sum(array_map(function ($time) use ($mean) {
            return pow($time - $mean, 2);
        }, $times)) / count($times);

        $coefficient = $mean > 0 ? sqrt($variance) / $mean : 0;

        // Convertir en score de consistance (plus le coefficient est bas, plus c'est consistant)
        return max(0, 100 - ($coefficient * 100));
    }

    private function calculateResultConsistency(array $results): float
    {
        $total = count($results);
        if ($total < 2) {
            return 100;
        }

        $passed = count(array_filter($results, fn($r) => $r === 'passed'));
        $failed = count(array_filter($results, fn($r) => $r === 'failed'));

        // Plus il y a de variété dans les résultats, moins c'est consistant
        $dominantResult = max($passed, $failed);

        return round(($dominantResult / $total) * 100, 2);
    }

    private function determineScenarioStatus(float $completionRate): string
    {
        if ($completionRate >= 100) {
            return 'completed';
        } elseif ($completionRate >= 50) {
            return 'in_progress';
        } elseif ($completionRate > 0) {
            return 'started';
        } else {
            return 'not_started';
        }
    }

    private function calculateQualityScore($executions, $bugs): float
    {
        $totalTests = $executions->count();
        if ($totalTests === 0) {
            return 0;
        }

        $successRate = ($executions->where('status', 'passed')->count() / $totalTests) * 100;
        $bugDensity = $bugs->count() / $totalTests;
        $criticalBugPenalty = $bugs->where('severity', Bug::SEVERITY_CRITICAL)->count() * 10;

        // Score basé sur le taux de succès, pénalisé par la densité de bugs
        $score = $successRate - ($bugDensity * 20) - $criticalBugPenalty;

        return max(0, min(100, round($score, 2)));
    }

    private function getQualityTrend(Project $project, $dateFrom, $dateTo): string
    {
        $midPoint = now()->parse($dateFrom)->addDays(
            now()->parse($dateFrom)->diffInDays(now()->parse($dateTo)) / 2
        );

        $firstHalfExecutions = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })->whereBetween('executed_at', [$dateFrom, $midPoint])->get();

        $secondHalfExecutions = TestExecution::whereHas('testCase.scenario', function ($q) use ($project) {
            $q->where('project_id', $project->id);
        })->whereBetween('executed_at', [$midPoint, $dateTo])->get();

        $firstHalfScore = $firstHalfExecutions->count() > 0
            ? ($firstHalfExecutions->where('status', 'passed')->count() / $firstHalfExecutions->count()) * 100
            : 0;

        $secondHalfScore = $secondHalfExecutions->count() > 0
            ? ($secondHalfExecutions->where('status', 'passed')->count() / $secondHalfExecutions->count()) * 100
            : 0;

        $diff = $secondHalfScore - $firstHalfScore;

        if ($diff > 5) {
            return 'improving';
        } elseif ($diff < -5) {
            return 'declining';
        } else {
            return 'stable';
        }
    }
}
