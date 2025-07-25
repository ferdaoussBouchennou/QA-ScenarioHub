<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TestCase;
use App\Models\TestStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TestStepController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affichage des étapes d'un cas de test
     */
    public function index(TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        // Vérifier les permissions sur le cas de test
        if (!$this->canViewTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas accès à ce cas de test');
        }

        $testCase->load([
            'scenario.project',
            'module',
            'creator',
            'steps' => function ($query) {
                $query->orderBy('step_number');
            }
        ]);

        $steps = $testCase->steps;

        // Retourner la vue appropriée selon le rôle
        if ($user->isAdmin()) {
            return view('admin.test-steps.index', compact('testCase', 'steps'));
        } elseif ($user->isManager()) {
            return view('manager.test-steps.index', compact('testCase', 'steps'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.test-steps.index', compact('testCase', 'steps'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Formulaire de création d'une étape
     */
    public function create(TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour ajouter des étapes à ce cas de test');
        }

        $testCase->load(['scenario.project', 'module']);

        // Calculer le prochain numéro d'étape
        $nextStepNumber = $testCase->steps()->max('step_number') + 1;

        if ($user->isAdmin()) {
            return view('admin.test-steps.create', compact('testCase', 'nextStepNumber'));
        } elseif ($user->isManager()) {
            return view('manager.test-steps.create', compact('testCase', 'nextStepNumber'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Enregistrer une nouvelle étape
     */
    public function store(Request $request, TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour ajouter des étapes à ce cas de test');
        }

        $request->validate([
            'action' => 'required|string',
            'expected_result' => 'required|string',
            'step_number' => 'required|integer|min:1',
        ]);

        // Vérifier que le numéro d'étape n'existe pas déjà
        if ($testCase->steps()->where('step_number', $request->step_number)->exists()) {
            return back()->withErrors(['step_number' => 'Ce numéro d\'étape existe déjà.'])->withInput();
        }

        TestStep::create([
            'step_number' => $request->step_number,
            'action' => $request->action,
            'expected_result' => $request->expected_result,
            'test_case_id' => $testCase->id,
        ]);

        return redirect()->route('test-cases.show', $testCase)
            ->with('success', 'Étape ajoutée avec succès!');
    }

    /**
     * Afficher les détails d'une étape
     */
    public function show(TestCase $testCase, TestStep $testStep)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canViewTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas accès à ce cas de test');
        }

        // Vérifier que l'étape appartient bien au cas de test
        if ($testStep->test_case_id !== $testCase->id) {
            abort(404, 'Cette étape n\'appartient pas à ce cas de test');
        }

        $testCase->load(['scenario.project', 'module', 'creator']);

        if ($user->isAdmin()) {
            return view('admin.test-steps.show', compact('testCase', 'testStep'));
        } elseif ($user->isManager()) {
            return view('manager.test-steps.show', compact('testCase', 'testStep'));
        } elseif ($user->isTesteurJunior()) {
            return view('testeur.test-steps.show', compact('testCase', 'testStep'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Formulaire d'édition d'une étape
     */
    public function edit(TestCase $testCase, TestStep $testStep)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette étape');
        }

        // Vérifier que l'étape appartient bien au cas de test
        if ($testStep->test_case_id !== $testCase->id) {
            abort(404, 'Cette étape n\'appartient pas à ce cas de test');
        }

        $testCase->load(['scenario.project', 'module']);

        if ($user->isAdmin()) {
            return view('admin.test-steps.edit', compact('testCase', 'testStep'));
        } elseif ($user->isManager()) {
            return view('manager.test-steps.edit', compact('testCase', 'testStep'));
        }

        abort(403, 'Accès non autorisé');
    }

    /**
     * Mettre à jour une étape
     */
    public function update(Request $request, TestCase $testCase, TestStep $testStep)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour modifier cette étape');
        }

        // Vérifier que l'étape appartient bien au cas de test
        if ($testStep->test_case_id !== $testCase->id) {
            abort(404, 'Cette étape n\'appartient pas à ce cas de test');
        }

        $request->validate([
            'action' => 'required|string',
            'expected_result' => 'required|string',
            'step_number' => 'required|integer|min:1',
        ]);

        // Vérifier que le numéro d'étape n'existe pas déjà (sauf pour l'étape actuelle)
        if ($testCase->steps()->where('step_number', $request->step_number)->where('id', '!=', $testStep->id)->exists()) {
            return back()->withErrors(['step_number' => 'Ce numéro d\'étape existe déjà.'])->withInput();
        }

        $testStep->update([
            'step_number' => $request->step_number,
            'action' => $request->action,
            'expected_result' => $request->expected_result,
        ]);

        return redirect()->route('test-cases.show', $testCase)
            ->with('success', 'Étape mise à jour avec succès!');
    }

    /**
     * Supprimer une étape
     */
    public function destroy(TestCase $testCase, TestStep $testStep)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour supprimer cette étape');
        }

        // Vérifier que l'étape appartient bien au cas de test
        if ($testStep->test_case_id !== $testCase->id) {
            abort(404, 'Cette étape n\'appartient pas à ce cas de test');
        }

        $stepNumber = $testStep->step_number;
        $testStep->delete();

        return redirect()->route('test-cases.show', $testCase)
            ->with('success', "L'étape {$stepNumber} a été supprimée avec succès!");
    }

    /**
     * Réorganiser les étapes (glisser-déposer)
     */
    public function reorder(Request $request, TestCase $testCase)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$this->canEditTestCase($user, $testCase)) {
            abort(403, 'Vous n\'avez pas les permissions pour réorganiser les étapes');
        }

        $request->validate([
            'steps' => 'required|array',
            'steps.*.id' => 'required|exists:test_steps,id',
            'steps.*.step_number' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $testCase) {
            foreach ($request->steps as $stepData) {
                $step = TestStep::findOrFail($stepData['id']);
                
                // Vérifier que l'étape appartient au bon cas de test
                if ($step->test_case_id !== $testCase->id) {
                    continue;
                }
                
                $step->update(['step_number' => $stepData['step_number']]);
            }
        });

        return response()->json(['success' => true, 'message' => 'Étapes réorganisées avec succès!']);
    }

    // Méthodes de vérification des permissions (similaires à TestCaseController)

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
}
