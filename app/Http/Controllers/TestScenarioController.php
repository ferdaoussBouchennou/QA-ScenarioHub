<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TestScenarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage de tous les scénarios selon le rôle
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = TestScenario::with(['project', 'project.creator', 'creator', 'validator']);

        if ($user->isAdmin()) {
            // Admin voit TOUS les scénarios de TOUS les projets
            $query->withCount(['testCases']);
        } elseif ($user->isManager()) {
            // Manager voit :
            // 1. Les scénarios de SES projets (créés par lui ou des testeurs juniors dans ses projets)
            // 2. Les scénarios en attente de validation dans SES projets
            $query->whereHas('project', function ($subQ) use ($user) {
                $subQ->where('created_by', $user->id);
            })->withCount(['testCases']);
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les scénarios des projets où il est assigné
            $query->whereHas('project.testers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->withCount(['testCases']);
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhereHas('project', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filtre par projet (pour admin et manager)
        if (($user->isAdmin() || $user->isManager()) && $request->has('project_id') && !empty($request->project_id)) {
            $query->where('project_id', $request->project_id);
        }

        // Filtre par statut de validation (pour admin et manager)
        if (($user->isAdmin() || $user->isManager()) && $request->has('validation_status') && !empty($request->validation_status)) {
            $query->where('validation_status', $request->validation_status);
        }

        $scenarios = $query->orderBy('updated_at', 'desc')->paginate(15);

        // Données pour les filtres
        $projects = collect();
        if ($user->isAdmin()) {
            $projects = Project::with('modules')->get();
        } elseif ($user->isManager()) {
            // Manager voit ses propres projets
            $projects = Project::where('created_by', $user->id)
                ->with('modules')
                ->get();
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.scenarios.index', compact('scenarios', 'projects'));
        } elseif ($user->isManager()) {
            return view('manager.scenarios.index', compact('scenarios', 'projects'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.scenarios.index', compact('scenarios'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Afficher les détails d'un scénario
     */
    public function show(TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        // Charger explicitement la relation project AVANT la vérification
        $testScenario->load('project');

        if (!$this->canViewScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas accès à ce scénario');
        }

        $testScenario->load([
            'project',
            'project.creator',
            'creator',
            'validator',
            'testCases' => function ($query) {
                $query->with(['module', 'creator', 'steps'])->orderBy('created_at');
            }
        ]);

        // Vue selon le rôle
        if ($user->isAdmin()) {
            return view('admin.scenarios.show', compact('testScenario'));
        } elseif ($user->isManager()) {
            return view('manager.scenarios.show', compact('testScenario'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.scenarios.show', compact('testScenario'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Formulaire de création d'un scénario
     */
    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Récupérer les projets selon le rôle
        if ($user->isAdmin()) {
            $projects = Project::with('modules')->get();
        } elseif ($user->isManager()) {
            $projects = Project::with('modules')->where('created_by', $user->id)->get();
        } elseif ($user->isTesteurJunior()) {
            // Testeurs juniors voient seulement les projets où ils sont assignés
            $projects = $user->assignedProjects()->with('modules')->get();
        } else {
            $projects = collect();
        }

        $selectedProjectId = $request->get('project_id');
        $modules = collect();

        // Si un projet est sélectionné, charger ses modules
        if ($selectedProjectId) {
            $selectedProject = $projects->firstWhere('id', $selectedProjectId);
            if ($selectedProject) {
                $modules = $selectedProject->modules;
            }
        }

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.scenarios.create', compact('projects', 'selectedProjectId', 'modules'));
        } elseif ($user->isManager()) {
            return view('manager.scenarios.create', compact('projects', 'selectedProjectId', 'modules'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.scenarios.create', compact('projects', 'selectedProjectId', 'modules'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer un nouveau scénario
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'module_id' => 'nullable|exists:modules,id',
        ]);

        // Vérifier les permissions sur le projet
        $project = Project::findOrFail($request->project_id);

        if ($user->isTesteurJunior()) {
            // Vérifier que le testeur est bien assigné au projet
            if (!$project->testers()->where('user_id', $user->id)->exists()) {
                abort(403, 'Vous n\'êtes pas assigné à ce projet');
            }
        } elseif (!$this->canManageProjectScenarios($user, $project)) {
            abort(403, 'Vous ne pouvez pas créer de scénarios pour ce projet');
        }

        // Si un module est sélectionné, vérifier qu'il appartient au projet
        if ($request->module_id) {
            $module = $project->modules()->find($request->module_id);
            if (!$module) {
                return back()->withErrors(['module_id' => 'Le module sélectionné n\'appartient pas au projet choisi.'])->withInput();
            }
        }

        // Déterminer le statut de validation
        $validationStatus = TestScenario::VALIDATION_PENDING;
        $validatedBy = null;
        $validatedAt = null;

        // Les scénarios créés par l'admin et le manager sont automatiquement validés
        if ($user->isAdmin() || $user->isManager()) {
            $validationStatus = TestScenario::VALIDATION_VALIDATED;
            $validatedBy = $user->id;
            $validatedAt = now();
        }

        $testScenario = TestScenario::create([
            'title' => $request->title,
            'description' => $request->description,
            'project_id' => $request->project_id,
            'module_id' => $request->module_id,
            'created_by' => $user->id,
            'validation_status' => $validationStatus,
            'validated_by' => $validatedBy,
            'validated_at' => $validatedAt,
        ]);

        // Redirection selon le rôle
        if ($user->isAdmin()) {
            $routeName = 'admin.scenarios.show';
        } elseif ($user->isManager()) {
            $routeName = 'manager.scenarios.show';
        } else {
            $routeName = 'testeur.scenarios.show';
        }

        return redirect()->route($routeName, $testScenario)
            ->with('success', 'Scénario créé avec succès! ' .
                ($validationStatus === TestScenario::VALIDATION_PENDING ? 'Il est en attente de validation.' : ''));
    }

    /**
     * Formulaire d'édition d'un scénario
     */
    public function edit(TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce scénario');
        }

        $testScenario->load('project');

        if ($user->isAdmin()) {
            $projects = Project::with('creator')->get();
            return view('admin.scenarios.edit', compact('testScenario', 'projects'));
        } elseif ($user->isManager()) {
            return view('manager.scenarios.edit', compact('testScenario'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour un scénario
     */
    public function update(Request $request, TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce scénario');
        }

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];

        // Admin peut changer le projet
        if ($user->isAdmin()) {
            $rules['project_id'] = 'required|exists:projects,id';
        }

        $request->validate($rules);

        $updateData = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        // Admin peut changer le projet et garde le statut validé
        if ($user->isAdmin()) {
            $updateData['project_id'] = $request->project_id;
            // Si l'admin modifie, c'est automatiquement validé
            if ($testScenario->validation_status !== TestScenario::VALIDATION_VALIDATED) {
                $updateData['validation_status'] = TestScenario::VALIDATION_VALIDATED;
                $updateData['validated_by'] = $user->id;
                $updateData['validated_at'] = now();
            }
        } elseif ($user->isManager()) {
            // Si un manager modifie son propre scénario, il reste validé
            if ($testScenario->created_by === $user->id) {
                $updateData['validation_status'] = TestScenario::VALIDATION_VALIDATED;
                $updateData['validated_by'] = $user->id;
                $updateData['validated_at'] = now();
            } else {
                // Si un manager modifie un scénario d'un testeur, il repasse en pending
                $updateData['validation_status'] = TestScenario::VALIDATION_PENDING;
                $updateData['validated_by'] = null;
                $updateData['validated_at'] = null;
            }
        } else {
            // Si un testeur modifie son scénario, il repasse en pending
            $updateData['validation_status'] = TestScenario::VALIDATION_PENDING;
            $updateData['validated_by'] = null;
            $updateData['validated_at'] = null;
        }

        $testScenario->update($updateData);

        // Redirection appropriée selon le rôle
        $routeName = $user->isAdmin() ? 'admin.scenarios.show' : ($user->isManager() ? 'manager.scenarios.show' : 'testeur.scenarios.show');

        return redirect()->route($routeName, $testScenario)
            ->with('success', 'Scénario mis à jour avec succès!');
    }

    /**
     * Supprimer un scénario
     */
    public function destroy(TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer ce scénario');
        }

        $scenarioTitle = $testScenario->title;
        $testScenario->delete();

        // Redirection appropriée selon le rôle
        $routeName = $user->isAdmin() ? 'admin.scenarios.index' : 'manager.scenarios.index';

        return redirect()->route($routeName)
            ->with('success', "Le scénario '{$scenarioTitle}' a été supprimé avec succès!");
    }

    /**
     * Valider un scénario
     */
    public function validateScenario(TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canValidateScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas les permissions pour valider ce scénario');
        }

        $testScenario->update([
            'validation_status' => TestScenario::VALIDATION_VALIDATED,
            'validated_by' => $user->id,
            'validated_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Scénario validé avec succès!');
    }

    /**
     * Rejeter un scénario
     */
    public function reject(Request $request, TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canValidateScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas les permissions pour rejeter ce scénario');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $testScenario->update([
            'validation_status' => TestScenario::VALIDATION_REJECTED,
            'validated_by' => $user->id,
            'validated_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Scénario rejeté avec succès!');
    }

    /**
     * Actions en lot pour l'admin et manager
     */
    public function bulkAction(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isManager()) {
            return response()->json(['error' => 'Action non autorisée'], 403);
        }

        // Validation des données
        try {
            $validated = $request->validate([
                'action' => 'required|in:validate,reject,delete',
                'scenario_ids' => 'required|array|min:1',
                'scenario_ids.*' => 'integer|exists:test_scenarios,id',
                'rejection_reason' => 'nullable|string|max:1000'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        // Validation spécifique pour le rejet
        if ($validated['action'] === 'reject' && empty($validated['rejection_reason'])) {
            return back()->withErrors(['rejection_reason' => 'La raison de rejet est obligatoire.'])->withInput();
        }

        $scenarios = TestScenario::whereIn('id', $validated['scenario_ids'])->get();

        if ($scenarios->isEmpty()) {
            return back()->with('error', 'Aucun scénario trouvé avec les IDs fournis.');
        }

        $count = 0;
        $errors = [];

        try {
            DB::transaction(function () use ($validated, $scenarios, $user, &$count, &$errors) {
                foreach ($scenarios as $scenario) {
                    try {
                        // Vérifier les permissions pour chaque action
                        if ($validated['action'] === 'delete' && !$this->canDeleteScenario($user, $scenario)) {
                            $errors[] = "Vous n'avez pas les permissions pour supprimer le scénario '{$scenario->title}'.";
                            continue;
                        }

                        if (($validated['action'] === 'validate' || $validated['action'] === 'reject') &&
                            !$this->canValidateScenario($user, $scenario)
                        ) {
                            $errors[] = "Vous n'avez pas les permissions pour valider/rejeter le scénario '{$scenario->title}'.";
                            continue;
                        }

                        switch ($validated['action']) {
                            case 'validate':
                                if ($scenario->validation_status !== TestScenario::VALIDATION_VALIDATED) {
                                    $scenario->update([
                                        'validation_status' => TestScenario::VALIDATION_VALIDATED,
                                        'validated_by' => $user->id,
                                        'validated_at' => now(),
                                        'rejection_reason' => null,
                                    ]);
                                    $count++;
                                }
                                break;

                            case 'reject':
                                if ($scenario->validation_status !== TestScenario::VALIDATION_REJECTED) {
                                    $scenario->update([
                                        'validation_status' => TestScenario::VALIDATION_REJECTED,
                                        'validated_by' => $user->id,
                                        'validated_at' => now(),
                                        'rejection_reason' => $validated['rejection_reason'],
                                    ]);
                                    $count++;
                                }
                                break;

                            case 'delete':
                                // Vérifier si le scénario peut être supprimé
                                if ($scenario->testCases()->count() > 0) {
                                    $errors[] = "Le scénario '{$scenario->title}' ne peut pas être supprimé car il contient des cas de test.";
                                } else {
                                    $scenario->delete();
                                    $count++;
                                }
                                break;
                        }
                    } catch (\Exception $e) {
                        $errors[] = "Erreur lors du traitement du scénario '{$scenario->title}': " . $e->getMessage();
                    }
                }
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du traitement en lot: ' . $e->getMessage());
        }

        // Préparer les messages de retour
        $messages = [];

        if ($count > 0) {
            $actionText = [
                'validate' => 'validés',
                'reject' => 'rejetés',
                'delete' => 'supprimés'
            ];
            $messages[] = "{$count} scénario(s) {$actionText[$validated['action']]} avec succès!";
        }

        if (!empty($errors)) {
            $messages[] = "Certaines opérations ont échoué: " . implode(', ', $errors);
        }

        if (empty($messages)) {
            $messages[] = "Aucune modification effectuée.";
        }

        $messageType = empty($errors) && $count > 0 ? 'success' : 'warning';

        return back()->with($messageType, implode(' ', $messages));
    }

    // Méthodes de vérification des permissions

   private function canViewScenario(User $user, TestScenario $testScenario): bool
{
    // 1. Les admins voient tout
    if ($user->isAdmin()) {
        return true;
    }

    // 2. Vérifier que le projet existe
    if (!$testScenario->project) {
        return false;
    }

    // 3. Charger explicitement les testers si pas déjà fait
    if (!$testScenario->project->relationLoaded('testers')) {
        $testScenario->project->load('testers');
    }

    // 4. Pour les managers : projet créé par eux OU assigné comme manager
    if ($user->isManager()) {
        return $testScenario->project->created_by === $user->id || 
               $testScenario->project->testers->contains($user->id);
    }

    // 5. Pour les testeurs : vérifier l'assignation au projet
    if ($user->isTesteurJunior()) {
        return $testScenario->project->testers->contains($user->id);
    }

    return false;
}

    private function canEditScenario(User $user, TestScenario $testScenario): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin peut tout modifier
        }

        if ($user->isManager()) {
            // Manager peut modifier ses propres scénarios seulement
            return $testScenario->created_by === $user->id;
        }

        // Testeurs juniors peuvent modifier leurs propres scénarios non validés
        if ($user->isTesteurJunior()) {
            return $testScenario->created_by === $user->id &&
                $testScenario->validation_status === TestScenario::VALIDATION_PENDING;
        }

        return false;
    }

    private function canDeleteScenario(User $user, TestScenario $testScenario): bool
    {
        if ($user->isAdmin()) {
            // Admin peut supprimer seulement les scénarios des testeurs juniors
            return $testScenario->creator && $testScenario->creator->isTesteurJunior();
        }

        if ($user->isManager()) {
            // Manager peut supprimer :
            // 1. Ses propres scénarios
            // 2. Les scénarios des testeurs juniors dans ses projets
            return ($testScenario->created_by === $user->id) ||
                ($testScenario->creator &&
                    $testScenario->creator->isTesteurJunior() &&
                    $testScenario->project->created_by === $user->id);
        }

        // Testeurs juniors peuvent supprimer leurs propres scénarios non validés
        if ($user->isTesteurJunior()) {
            return $testScenario->created_by === $user->id &&
                $testScenario->validation_status === TestScenario::VALIDATION_PENDING;
        }

        return false;
    }

    private function canValidateScenario(User $user, TestScenario $testScenario): bool
    {
        if ($user->isAdmin()) {
            // Admin peut valider/rejeter seulement les scénarios des testeurs juniors
            return $testScenario->creator && $testScenario->creator->isTesteurJunior();
        }

        if ($user->isManager()) {
            // Manager peut valider/rejeter les scénarios des testeurs juniors dans ses projets
            return $testScenario->creator &&
                $testScenario->creator->isTesteurJunior() &&
                $testScenario->project->created_by === $user->id;
        }

        return false;
    }

    private function canManageProjectScenarios(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $project->created_by === $user->id;
        }

        return false;
    }
}
