<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestCampaign;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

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
        } elseif ($user->isManager()) {
            // Manager voit les campagnes de ses projets
            $query->whereHas('project', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } elseif ($user->isTesteurJunior()) {
            // Testeur voit les campagnes des projets où il est assigné
            $query->whereHas('project.testers', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Filtres de recherche
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhereHas('project', function($subQ) use ($search) {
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

        $campaigns = $query->withCount('testCases')->orderBy('created_at', 'desc')->paginate(15);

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
     * Formulaire de création d'une campagne
     */
    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isTesteurJunior()) {
            abort(403, 'Les testeurs ne peuvent pas créer de campagnes');
        }

        // Récupérer les projets selon le rôle
        if ($user->isAdmin()) {
            $projects = Project::with('creator')->get();
        } elseif ($user->isManager()) {
            $projects = Project::where('created_by', $user->id)->get();
        }

        $selectedProjectId = $request->get('project_id');

        if ($user->isAdmin()) {
            return view('admin.campaigns.create', compact('projects', 'selectedProjectId'));
        } elseif ($user->isManager()) {
            return view('manager.campaigns.create', compact('projects', 'selectedProjectId'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer une nouvelle campagne
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isTesteurJunior()) {
            abort(403, 'Les testeurs ne peuvent pas créer de campagnes');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'status' => 'required|in:draft,active,completed,archived',
        ]);

        // Vérifier les permissions sur le projet
        $project = Project::findOrFail($request->project_id);
        if (!$this->canManageProject($user, $project)) {
            abort(403, 'Vous ne pouvez pas créer de campagnes pour ce projet');
        }

        $campaign = TestCampaign::create([
            'name' => $request->name,
            'description' => $request->description,
            'project_id' => $request->project_id,
            'status' => $request->status,
        ]);

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campagne créée avec succès!');
    }

    /**
     * Afficher les détails d'une campagne
     */
    public function show(TestCampaign $campaign)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewCampaign($user, $campaign)) {
            abort(403, 'Vous n\'avez pas accès à cette campagne');
        }

        $campaign->load([
            'project.creator',
            'testCases.scenario',
            'testCases.module',
            'testCases.creator'
        ]);

        $stats = $campaign->getExecutionStats();

        // Récupérer les cas de test disponibles pour ajout (non encore dans la campagne)
        $availableTestCases = collect();
        if ($user->canEditCampaign($campaign)) {
            $query = TestCase::whereHas('scenario', function($q) use ($campaign) {
                $q->where('project_id', $campaign->project_id);
            })->whereNotIn('id', $campaign->testCases->pluck('id'));

            $availableTestCases = $query->with(['scenario', 'module'])->get();
        }

        // Vue selon le rôle
        if ($user->isAdmin()) {
            return view('admin.campaigns.show', compact('campaign', 'stats', 'availableTestCases'));
        } elseif ($user->isManager()) {
            return view('manager.campaigns.show', compact('campaign', 'stats', 'availableTestCases'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.campaigns.show', compact('campaign', 'stats'));
        }

        abort(403, 'Accès non autorisé');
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

        $campaign->load('project');

        if ($user->isAdmin()) {
            $projects = Project::with('creator')->get();
            return view('admin.campaigns.edit', compact('campaign', 'projects'));
        } elseif ($user->isManager()) {
            return view('manager.campaigns.edit', compact('campaign'));
        }

        abort(403, 'Accès non autorisé');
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
            'status' => 'required|in:draft,active,completed,archived',
        ];

        // Admin peut changer le projet
        if ($user->isAdmin()) {
            $rules['project_id'] = 'required|exists:projects,id';
        }

        $request->validate($rules);

        $updateData = [
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ];

        if ($user->isAdmin()) {
            $updateData['project_id'] = $request->project_id;
        }

        $campaign->update($updateData);

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campagne mise à jour avec succès!');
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

        return redirect()->route('campaigns.index')
            ->with('success', "La campagne '{$campaignName}' a été supprimée avec succès!");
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
            'test_case_ids' => 'required|array',
            'test_case_ids.*' => 'exists:test_cases,id',
        ]);

        // Vérifier que tous les cas de test appartiennent au même projet
        $testCases = TestCase::whereIn('id', $request->test_case_ids)
            ->whereHas('scenario', function($q) use ($campaign) {
                $q->where('project_id', $campaign->project_id);
            })->get();

        if ($testCases->count() !== count($request->test_case_ids)) {
            return back()->with('error', 'Certains cas de test ne sont pas valides ou n\'appartiennent pas au projet de la campagne.');
        }

        // Ajouter les cas de test à la campagne
        $existingIds = $campaign->testCases()->pluck('test_cases.id')->toArray();
        $newIds = array_diff($request->test_case_ids, $existingIds);

        if (!empty($newIds)) {
            $campaign->testCases()->attach($newIds);
            $count = count($newIds);
            return back()->with('success', "{$count} cas de test ajoutés à la campagne avec succès!");
        }

        return back()->with('info', 'Tous les cas de test sélectionnés sont déjà dans la campagne.');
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

        return back()->with('success', 'Cas de test retiré de la campagne avec succès!');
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
            return $campaign->project->testers()->where('user_id', $user->id)->exists();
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
}
