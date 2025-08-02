<?php

namespace App\Http\Controllers\Manager;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TesterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager');
    }

    /**
     * Afficher la liste des testeurs disponibles pour assignment
     */
    public function testers(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        // Récupérer les projets du manager pour les options d'assignment
        $managerProjects = Project::where('created_by', $manager->id)
            ->select('id', 'name', 'status')
            ->get();

        // Requête de base pour les testeurs
        $query = User::where('role', User::ROLE_TESTEUR_JUNIOR)
            ->where('is_active', true);

        // Recherche par nom ou email
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        // Filtre par statut d'assignment à un projet spécifique
        if ($request->has('project_filter') && !empty($request->project_filter)) {
            $projectId = $request->project_filter;
            
            // Vérifier que le projet appartient au manager
            $project = Project::where('id', $projectId)
                ->where('created_by', $manager->id)
                ->first();
            
            if ($project) {
                if ($request->has('assignment_status')) {
                    if ($request->assignment_status === 'assigned') {
                        // Testeurs assignés à ce projet
                        $query->whereHas('projects', function ($q) use ($projectId) {
                            $q->where('project_id', $projectId);
                        });
                    } elseif ($request->assignment_status === 'not_assigned') {
                        // Testeurs non assignés à ce projet
                        $query->whereDoesntHave('projects', function ($q) use ($projectId) {
                            $q->where('project_id', $projectId);
                        });
                    }
                }
            }
        }

        // Charger les relations avec les projets du manager
        $testers = $query->with(['projects' => function ($q) use ($manager) {
            $q->where('created_by', $manager->id)
              ->select('projects.id', 'projects.name', 'projects.status');
        }])
        ->withCount(['projects as total_projects_count'])
        ->orderBy('name')
        ->paginate(15);

        return view('manager.testers.index', compact('testers', 'managerProjects'));
    }

    /**
     * Assigner un testeur à un projet
     */
    public function assignTester(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $request->validate([
            'tester_id' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
        ]);

        // Vérifier que le testeur a le bon rôle et est actif
        $tester = User::where('id', $request->tester_id)
            ->where('role', User::ROLE_TESTEUR_JUNIOR)
            ->where('is_active', true)
            ->first();

        if (!$tester) {
            return redirect()->back()
                ->with('error', 'Testeur non trouvé ou inactif.');
        }

        // Vérifier que le projet appartient au manager
        $project = Project::where('id', $request->project_id)
            ->where('created_by', $manager->id)
            ->first();

        if (!$project) {
            return redirect()->back()
                ->with('error', 'Vous n\'avez pas les permissions pour ce projet.');
        }

        // Vérifier si le testeur n'est pas déjà assigné
        $existingAssignment = DB::table('project_user')
            ->where('project_id', $project->id)
            ->where('user_id', $tester->id)
            ->exists();

        if ($existingAssignment) {
            return redirect()->back()
                ->with('error', 'Ce testeur est déjà assigné à ce projet.');
        }

        // Assigner le testeur
        $project->testers()->attach($tester->id, [
            'role' => 'testeur_junior',
            'joined_at' => now(),
            'invited_by' => $manager->id
        ]);

        return redirect()->back()
            ->with('success', "Le testeur {$tester->name} a été assigné au projet {$project->name} avec succès.");
    }

    /**
     * Retirer un testeur d'un projet
     */
    public function unassignTester(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $request->validate([
            'tester_id' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
        ]);

        // Vérifier que le projet appartient au manager
        $project = Project::where('id', $request->project_id)
            ->where('created_by', $manager->id)
            ->first();

        if (!$project) {
            return redirect()->back()
                ->with('error', 'Vous n\'avez pas les permissions pour ce projet.');
        }

        // Récupérer le testeur
        $tester = User::find($request->tester_id);
        if (!$tester) {
            return redirect()->back()
                ->with('error', 'Testeur non trouvé.');
        }

        // Vérifier si le testeur est assigné au projet
        $assignment = DB::table('project_user')
            ->where('project_id', $project->id)
            ->where('user_id', $tester->id)
            ->exists();

        if (!$assignment) {
            return redirect()->back()
                ->with('error', 'Ce testeur n\'est pas assigné à ce projet.');
        }

        // Retirer le testeur du projet
        $project->testers()->detach($tester->id);

        return redirect()->back()
            ->with('success', "Le testeur {$tester->name} a été retiré du projet {$project->name} avec succès.");
    }

    /**
     * Afficher les détails d'un testeur (avec ses assignments aux projets du manager)
     */
    public function show(User $tester)
    {
        /** @var User $manager */
        $manager = Auth::user();

        // Vérifier que c'est bien un testeur
        if (!$tester->isTesteurJunior() || !$tester->is_active) {
            abort(404, 'Testeur non trouvé.');
        }

        // Charger les projets du manager auxquels ce testeur est assigné
        $assignedProjects = $tester->projects()
            ->where('created_by', $manager->id)
            ->withPivot('joined_at', 'invited_by')
            ->get();

        // Projets du manager où ce testeur n'est pas encore assigné
        $availableProjects = Project::where('created_by', $manager->id)
            ->whereNotIn('id', $assignedProjects->pluck('id'))
            ->where('status', 'active')
            ->get();

        return view('manager.testers.show', compact('tester', 'assignedProjects', 'availableProjects'));
    }

    /**
     * Assignment rapide - Assigner plusieurs testeurs à un projet
     */
    public function bulkAssign(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'testers' => 'required|array|min:1',
            'testers.*' => 'exists:users,id'
        ]);

        // Vérifier que le projet appartient au manager
        $project = Project::where('id', $request->project_id)
            ->where('created_by', $manager->id)
            ->first();

        if (!$project) {
            return redirect()->back()
                ->with('error', 'Vous n\'avez pas les permissions pour ce projet.');
        }

        $assignedCount = 0;
        $errors = [];

        foreach ($request->testers as $testerId) {
            // Vérifier que le testeur a le bon rôle et est actif
            $tester = User::where('id', $testerId)
                ->where('role', User::ROLE_TESTEUR_JUNIOR)
                ->where('is_active', true)
                ->first();

            if (!$tester) {
                $errors[] = "Testeur ID {$testerId} non trouvé ou inactif.";
                continue;
            }

            // Vérifier si déjà assigné
            $existingAssignment = DB::table('project_user')
                ->where('project_id', $project->id)
                ->where('user_id', $tester->id)
                ->exists();

            if ($existingAssignment) {
                $errors[] = "Le testeur {$tester->name} est déjà assigné à ce projet.";
                continue;
            }

            // Assigner le testeur
            $project->testers()->attach($tester->id, [
                'role' => 'testeur_junior',
                'joined_at' => now(),
                'invited_by' => $manager->id
            ]);

            $assignedCount++;
        }

        $message = "Assignment terminé : {$assignedCount} testeur(s) assigné(s) au projet {$project->name}.";
        
        if (!empty($errors)) {
            $message .= " Erreurs : " . implode(' ', $errors);
        }

        return redirect()->back()
            ->with($assignedCount > 0 ? 'success' : 'warning', $message);
    }

    /**
     * Retirer plusieurs testeurs d'un projet
     */
    public function bulkUnassign(Request $request)
    {
        /** @var User $manager */
        $manager = Auth::user();

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'testers' => 'required|array|min:1',
            'testers.*' => 'exists:users,id'
        ]);

        // Vérifier que le projet appartient au manager
        $project = Project::where('id', $request->project_id)
            ->where('created_by', $manager->id)
            ->first();

        if (!$project) {
            return redirect()->back()
                ->with('error', 'Vous n\'avez pas les permissions pour ce projet.');
        }

        $removedCount = 0;
        
        foreach ($request->testers as $testerId) {
            // Vérifier si le testeur est assigné au projet
            $assignment = DB::table('project_user')
                ->where('project_id', $project->id)
                ->where('user_id', $testerId)
                ->exists();

            if ($assignment) {
                $project->testers()->detach($testerId);
                $removedCount++;
            }
        }

        return redirect()->back()
            ->with('success', "{$removedCount} testeur(s) retiré(s) du projet {$project->name} avec succès.");
    }
}
