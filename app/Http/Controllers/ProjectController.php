<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Module;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestStep;
use App\Models\TestScenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        
        //Filtre par manager (uniquement pour les admins)
        if($user->isAdmin() && $request->has('manager') && !empty($request->manager)){
            $query->where('created_by',$request->manager);
        }
        
        //Tri et pagination
        $projects=$query->orderBy('created_at','desc')->paginate(10);

        //utiliser pour afficher la liste des manager dans Blade <select>
        $managers=$user->isAdmin() ? User::where('role',User::ROLE_MANAGER)->get():collect();

        //Retourner la vue appropriée selon le role
        if($user->isAdmin()){
            return view('admin.projects.index',compact('projects','managers'));
        } elseif ($user->isManager()) {
            return view('manager.projects.index', compact('projects'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.projects.index', compact('projects'));
        }
        abort(403,'Accès non autorisé');
    }

    /**
     * Afficher le formulaire de création d'un projet (Admin et Manager)
     */
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Seuls les administrateurs et managers peuvent créer des projets');
        }

        $managers = User::where('role', User::ROLE_MANAGER)->get();
        $testeurs = User::where('role', User::ROLE_TESTEUR_JUNIOR)->get();

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.projects.create', compact('managers', 'testeurs'));
        } elseif ($user->isManager()) {
            return view('manager.projects.create', compact('managers', 'testeurs'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer un nouveau projet (Admin et Manager)
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin() && !$user->isManager()) {
            abort(403, 'Seuls les administrateurs et managers peuvent créer des projets');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,archived',
            'version' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'testers' => 'nullable|array',
            'testers.*' => 'exists:users,id',
            'modules' => 'nullable|array',
            'modules.*' => 'string|max:255'
        ];

        // Seuls les admins peuvent assigner un responsable différent
        if ($user->isAdmin()) {
            $rules['created_by'] = 'required|exists:users,id';
        }

        $request->validate($rules);

        DB::transaction(function () use ($request, $user) {
            // Créer le projet
            $projectData = [
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
                'version' => $request->version,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ];

            // Déterminer le responsable du projet
            if ($user->isAdmin() && $request->has('created_by')) {
                $projectData['created_by'] = $request->created_by;
            } else {
                // Manager crée un projet dont il est responsable
                $projectData['created_by'] = $user->id;
            }

            $project = Project::create($projectData);

            // Assigner les testeurs
            if ($request->has('testers') && is_array($request->testers)) {
                foreach ($request->testers as $testerId) {
                    $project->testers()->attach($testerId, [
                        'role' => 'testeur_junior',
                        'joined_at' => now(),
                        'invited_by' => Auth::id()
                    ]);
                }
            }

            // Créer les modules
            if ($request->has('modules') && is_array($request->modules)) {
                foreach ($request->modules as $moduleName) {
                    if (!empty(trim($moduleName))) {
                        $project->modules()->create([
                            'name' => trim($moduleName)
                        ]);
                    }
                }
            }
        });

        // Redirection appropriée selon le rôle
        $routeName = $user->isAdmin() ? 'admin.projects.index' : 'manager.projects.index';
        
        return redirect()->route($routeName)
            ->with('success', 'Projet créé avec succès!');
    }

    /**
     * Afficher les détails d'un projet
     */
    public function show(Project $project)
    {
        /** @var User $user */
        $user=Auth::user();

        //Verification des permissions
        if(!$this->canViewProject($user,$project)){
            abort(403,'Vous n\'avez pas accès à ce projet');
        }

        //charger les relations necessaires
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
     * Afficher le formulaire d'édition d'un projet
     */
    public function edit(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();

        // Vérifier les permissions
        if (!$this->canEditProject($user, $project)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce projet');
        }

        $managers = User::where('role', User::ROLE_MANAGER)->get();
        $testeurs = User::where('role', User::ROLE_TESTEUR_JUNIOR)->get();

        // Charger les relations nécessaires
        $project->load(['testers', 'modules']);

        if ($user->isAdmin()) {
            return view('admin.projects.edit', compact('project', 'managers', 'testeurs'));
        } elseif ($user->isManager()) {
            return view('manager.projects.edit', compact('project', 'testeurs'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour un projet
     */
    public function update(Request $request, Project $project)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if (!$this->canEditProject($user, $project)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier ce projet');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,archived',
            'version' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'testers' => 'nullable|array',
            'testers.*' => 'exists:users,id',
            'modules' => 'nullable|array',
            'modules.*' => 'string|max:255'
        ];
        /** @var User $user */

        // Seuls les admins peuvent changer le responsable
        if ($user->isAdmin()) {
            $rules['created_by'] = 'required|exists:users,id';
        }

        $request->validate($rules);

        DB::transaction(function () use ($request, $project, $user) {
            // Mettre à jour le projet
            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
                'version' => $request->version,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ];

            // Seuls les admins peuvent changer le responsable
            if ($user->isAdmin() && $request->has('created_by')) {
                $updateData['created_by'] = $request->created_by;
            }

            $project->update($updateData);

            // Mettre à jour les testeurs assignés
            $project->testers()->detach();
            if ($request->has('testers') && is_array($request->testers)) {
                foreach ($request->testers as $testerId) {
                    $project->testers()->attach($testerId, [
                        'role' => 'testeur_junior',
                        'joined_at' => now(),
                        'invited_by' => Auth::id()
                    ]);
                }
            }

            // Mettre à jour les modules
            $project->modules()->delete();
            if ($request->has('modules') && is_array($request->modules)) {
                foreach ($request->modules as $moduleName) {
                    if (!empty(trim($moduleName))) {
                        $project->modules()->create([
                            'name' => trim($moduleName)
                        ]);
                    }
                }
            }
        });

        // Redirection appropriée selon le rôle
        $routeName = $user->isAdmin() ? 'admin.projects.show' : 'manager.projects.show';
        
        return redirect()->route($routeName, $project)
            ->with('success', 'Projet mis à jour avec succès!');
    }

    /**
     * Supprimer un projet
     */
    public function destroy(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canDeleteProject($user, $project)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer ce projet');
        }

        $projectName = $project->name;
        $project->delete();

        // Redirection appropriée selon le rôle
        $routeName = $user->isAdmin() ? 'admin.projects.index' : 'manager.projects.index';
        
        return redirect()->route($routeName)
            ->with('success', "Le projet '{$projectName}' a été supprimé avec succès!");
    }

    /**
     * Vérifier si un utilisateur peut voir un projet
     */
    private function canViewProject(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin voit tous les projets
        }

        if ($user->isManager()) {
            return $project->created_by === $user->id; // Manager voit ses propres projets
        }

        if ($user->isTesteurJunior()) {
            return $project->testers()->where('user_id', $user->id)->exists(); // Testeur voit les projets assignés
        }

        return false;
    }

    /**
     * Vérifier si un utilisateur peut modifier un projet
     */
    private function canEditProject(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin peut modifier tous les projets
        }

        if ($user->isManager()) {
            // Manager peut modifier seulement ses propres projets (pas ceux créés par l'admin)
            return $project->created_by === $user->id;
        }

        return false; // Les testeurs ne peuvent pas modifier les projets
    }

    /**
     * Vérifier si un utilisateur peut supprimer un projet
     */
    private function canDeleteProject(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin peut supprimer tous les projets
        }

        if ($user->isManager()) {
            // Manager peut supprimer seulement ses propres projets (pas ceux créés par l'admin)
            return $project->created_by === $user->id;
        }

        return false; // Les testeurs ne peuvent pas supprimer les projets
    }
}