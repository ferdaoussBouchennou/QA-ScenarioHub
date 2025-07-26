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
            // Manager voit seulement les scénarios de SES projets
            $query->whereHas('project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->withCount(['testCases']);
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les scénarios des projets où il est assigné
            $query->whereHas('project.testers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->withCount(['testCases']);
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhereHas('project', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%$search%");
                  });
            });
        }

        // Filtre par projet (pour admin et manager)
        if (($user->isAdmin() || $user->isManager()) && $request->has('project_id') && !empty($request->project_id)) {
            $query->where('project_id', $request->project_id);
        }

        // Filtre par statut de validation (pour admin)
        if ($user->isAdmin() && $request->has('validation_status') && !empty($request->validation_status)) {
            $query->where('validation_status', $request->validation_status);
        }

        $scenarios = $query->orderBy('updated_at', 'desc')->paginate(15);
        
        // Données pour les filtres
        $projects = collect();
        if ($user->isAdmin()) {
            $projects = Project::all();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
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

        if (!$this->canViewScenario($user, $testScenario)) {
            abort(403, 'Vous n\'avez pas accès à ce scénario');
        }

        $testScenario->load([
            'project',
            'project.creator',
            'creator',
            'validator',
            'testCases' => function($query) {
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

        if ($user->isTesteurJunior()) {
            abort(403, 'Les testeurs ne peuvent pas créer de scénarios');
        }

        // Récupérer les projets selon le rôle
        if ($user->isAdmin()) {
            $projects = Project::with('creator')->get();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
        }

        $selectedProjectId = $request->get('project_id');

        if ($user->isAdmin()) {
            return view('admin.scenarios.create', compact('projects', 'selectedProjectId'));
        } elseif ($user->isManager()) {
            return view('manager.scenarios.create', compact('projects', 'selectedProjectId'));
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

        if ($user->isTesteurJunior()) {
            abort(403, 'Les testeurs ne peuvent pas créer de scénarios');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
        ]);

        // Vérifier les permissions sur le projet
        $project = Project::findOrFail($request->project_id);
        if (!$this->canManageProjectScenarios($user, $project)) {
            abort(403, 'Vous ne pouvez pas créer de scénarios pour ce projet');
        }

        $scenario = TestScenario::create([
            'title' => $request->title,
            'description' => $request->description,
            'project_id' => $request->project_id,
            'created_by' => $user->id,
            'validation_status' => $user->isAdmin() ? TestScenario::VALIDATION_VALIDATED : TestScenario::VALIDATION_PENDING,
            'validated_by' => $user->isAdmin() ? $user->id : null,
            'validated_at' => $user->isAdmin() ? now() : null,
        ]);

        return redirect()->route('admin.scenarios.show', $scenario)
            ->with('success', 'Scénario créé avec succès!');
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
        } else {
            // Si un manager modifie son scénario, il repasse en pending
            $updateData['validation_status'] = TestScenario::VALIDATION_PENDING;
            $updateData['validated_by'] = null;
            $updateData['validated_at'] = null;
        }

        $testScenario->update($updateData);

        return redirect()->route('scenarios.show', $testScenario)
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

        return redirect()->route('admin.scenarios.index')
            ->with('success', "Le scénario '{$scenarioTitle}' a été supprimé avec succès!");
    }

    /**
     * Valider un scénario (Admin uniquement)
     */
    public function validateScenario(TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Seuls les administrateurs peuvent valider les scénarios');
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
     * Rejeter un scénario (Admin uniquement)
     */
    public function reject(Request $request, TestScenario $testScenario)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Seuls les administrateurs peuvent rejeter les scénarios');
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
     * Actions en lot pour l'admin (validation multiple, suppression, etc.)
     */
    public function bulkAction(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Action non autorisée');
        }

        $request->validate([
            'action' => 'required|in:validate,reject,delete',
            'scenario_ids' => 'required|array',
            'scenario_ids.*' => 'exists:test_scenarios,id',
            'rejection_reason' => 'required_if:action,reject|string|max:1000'
        ]);

        $scenarios = TestScenario::whereIn('id', $request->scenario_ids)->get();
        $count = 0;

        DB::transaction(function() use ($request, $scenarios, $user, &$count) {
            foreach ($scenarios as $scenario) {
                switch ($request->action) {
                    case 'validate':
                        $scenario->update([
                            'validation_status' => TestScenario::VALIDATION_VALIDATED,
                            'validated_by' => $user->id,
                            'validated_at' => now(),
                            'rejection_reason' => null,
                        ]);
                        $count++;
                        break;

                    case 'reject':
                        $scenario->update([
                            'validation_status' => TestScenario::VALIDATION_REJECTED,
                            'validated_by' => $user->id,
                            'validated_at' => now(),
                            'rejection_reason' => $request->rejection_reason,
                        ]);
                        $count++;
                        break;

                    case 'delete':
                        $scenario->delete();
                        $count++;
                        break;
                }
            }
        });

        $actionText = [
            'validate' => 'validés',
            'reject' => 'rejetés',
            'delete' => 'supprimés'
        ];

        return back()->with('success', "{$count} scénarios {$actionText[$request->action]} avec succès!");
    }

    // Méthodes de vérification des permissions

    private function canViewScenario(User $user, TestScenario $scenario): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin voit tout
        }

        if ($user->isManager()) {
            return $scenario->project->created_by === $user->id;
        }

        if ($user->isTesteurJunior()) {
            return $scenario->project->testers()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    private function canEditScenario(User $user, TestScenario $scenario): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin peut tout modifier
        }

        if ($user->isManager()) {
            return $scenario->project->created_by === $user->id;
        }

        return false; // Testeurs ne peuvent pas modifier
    }

    private function canDeleteScenario(User $user, TestScenario $scenario): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin peut tout supprimer
        }

        if ($user->isManager()) {
            // Manager peut supprimer ses scénarios non validés
            return $scenario->project->created_by === $user->id && 
                   $scenario->validation_status !== TestScenario::VALIDATION_VALIDATED;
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
