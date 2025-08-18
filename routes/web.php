<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BugController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\TestCaseController;
use App\Http\Controllers\TestStepController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\TestCampaignController;
use App\Http\Controllers\TestScenarioController;
use App\Http\Controllers\TestExecutionController;
use App\Http\Controllers\Manager\TesterController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Testeur\TesteurDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route publique
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Routes d'authentification (générées par Breeze)
require __DIR__ . '/auth.php';

// Routes protégées par authentification
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal - redirige selon le rôle
    Route::get('/dashboard', function () {
        $user = auth()->user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'manager':
                return redirect()->route('manager.dashboard');
            case 'testeur':
                return redirect()->route('testeur.dashboard');
            default:
                return redirect()->route('welcome');
        }
    })->name('dashboard'); // route generale qui redirige selon le role de user

    // Profil utilisateur (commun à tous les rôles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes ADMIN
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {


    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/realtime', [AdminDashboardController::class, 'realtime'])
     ->name('dashboard.realtime');
    Route::post('/dashboard/export', [AdminDashboardController::class, 'export'])
    ->name('dashboard.export');

    //Gestion des utilisateurs
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggle-status');

    // Voir les projets
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    //Les scenarios
    Route::get('scenarios', [TestScenarioController::class, 'index'])->name('scenarios.index');
    Route::get('scenarios/create', [TestScenarioController::class, 'create'])->name('scenarios.create');
    Route::post('scenarios', [TestScenarioController::class, 'store'])->name('scenarios.store');
    Route::get('scenarios/{testScenario}', [TestScenarioController::class, 'show'])->name('scenarios.show');
    Route::get('scenarios/{testScenario}/edit', [TestScenarioController::class, 'edit'])->name('scenarios.edit');
    Route::put('scenarios/{testScenario}', [TestScenarioController::class, 'update'])->name('scenarios.update');
    Route::delete('scenarios/{testScenario}', [TestScenarioController::class, 'destroy'])->name('scenarios.destroy');

    // Actions de validation
    Route::post('scenarios/{testScenario}/validate', [TestScenarioController::class, 'validateScenario'])->name('scenarios.validate');
    Route::post('scenarios/{testScenario}/reject', [TestScenarioController::class, 'reject'])->name('scenarios.reject');
    Route::post('scenarios/bulk-action', [TestScenarioController::class, 'bulkAction'])->name('scenarios.bulk-action');


    // Routes pour les Cas de Test
    Route::get('test-cases', [TestCaseController::class, 'index'])->name('test-cases.index');
    Route::get('test-cases/create', [TestCaseController::class, 'create'])->name('test-cases.create');
    Route::post('test-cases', [TestCaseController::class, 'store'])->name('test-cases.store');
    Route::get('test-cases/{testCase}', [TestCaseController::class, 'show'])->name('test-cases.show');
    Route::get('test-cases/{testCase}/edit', [TestCaseController::class, 'edit'])->name('test-cases.edit');
    Route::put('test-cases/{testCase}', [TestCaseController::class, 'update'])->name('test-cases.update');
    Route::delete('test-cases/{testCase}', [TestCaseController::class, 'destroy'])->name('test-cases.destroy');

    // Routes pour les étapes de test
    Route::get('test-cases/{testCase}/steps', [TestStepController::class, 'index'])->name('test-steps.index');
    Route::get('test-cases/{testCase}/steps/create', [TestStepController::class, 'create'])->name('test-steps.create');
    Route::post('test-cases/{testCase}/steps', [TestStepController::class, 'store'])->name('test-steps.store');
    Route::get('test-cases/{testCase}/steps/{testStep}', [TestStepController::class, 'show'])->name('test-steps.show');
    Route::get('test-cases/{testCase}/steps/{testStep}/edit', [TestStepController::class, 'edit'])->name('test-steps.edit');
    Route::put('test-cases/{testCase}/steps/{testStep}', [TestStepController::class, 'update'])->name('test-steps.update');
    Route::delete('test-cases/{testCase}/steps/{testStep}', [TestStepController::class, 'destroy'])->name('test-steps.destroy');

    // Gestion des campagnes de test
    Route::get('campaigns', [TestCampaignController::class, 'index'])->name('campaigns.index');

    Route::get('campaigns/{campaign}/export', [TestCampaignController::class, 'export'])->name('campaigns.export');
    Route::post('campaigns/{campaign}/close', [TestCampaignController::class, 'close'])->name('campaigns.close');
    Route::post('campaigns/{campaign}/start', [TestCampaignController::class, 'start'])->name('campaigns.start');
    Route::get('campaigns/create', [TestCampaignController::class, 'create'])->name('campaigns.create');
    Route::post('campaigns', [TestCampaignController::class, 'store'])->name('campaigns.store');
    Route::get('campaigns/{campaign}', [TestCampaignController::class, 'show'])->name('campaigns.show');
    Route::get('campaigns/{campaign}/edit', [TestCampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('campaigns/{campaign}', [TestCampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('campaigns/{campaign}', [TestCampaignController::class, 'destroy'])->name('campaigns.destroy');

    Route::get('campaigns/get-test-cases', [TestCampaignController::class, 'getProjectTestCases'])
        ->name('campaigns.get-test-cases');
    Route::post('campaigns/{campaign}/add-test-cases', [TestCampaignController::class, 'addTestCases'])->name('campaigns.add-test-cases');
    Route::delete('campaigns/{campaign}/remove-test-case/{testCase}', [TestCampaignController::class, 'removeTestCase'])
        ->name('campaigns.remove-test-case');



    // Gestion des exécutions de test
    Route::get('executions', [TestExecutionController::class, 'index'])->name('executions.index');
    Route::get('executions/create', [TestExecutionController::class, 'create'])->name('executions.create');
    Route::get('executions/{execution}', [TestExecutionController::class, 'show'])->name('executions.show');
    Route::get('executions/{execution}/edit', [TestExecutionController::class, 'edit'])->name('executions.edit');
    Route::put('executions/{execution}', [TestExecutionController::class, 'update'])->name('executions.update');
    Route::delete('executions/{execution}', [TestExecutionController::class, 'destroy'])->name('executions.destroy');
    
    Route::get('executions/export', [TestExecutionController::class, 'export'])->name('executions.export');

    // Exécution rapide depuis un cas de test ou une campagne
    Route::get('test-cases/{testCase}/execute', [TestExecutionController::class, 'create'])->name('test-cases.execute');
    Route::get('campaigns/{campaign}/execute/{testCase}', [TestExecutionController::class, 'create'])->name('campaigns.execute-test');
});


// Routes MANAGER
Route::middleware(['auth', 'verified', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

    Route::post('/bugs/{bug}', [BugController::class, 'show'])->name('bugs.show');

    // Gestion des projets pour les managers
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');


    // Gestion des testeurs
    Route::get('/testers', [TesterController::class, 'testers'])->name('testers.index');
    Route::get('/testers/{tester}', [TesterController::class, 'show'])->name('testers.show');
    Route::post('/testers/assign', [TesterController::class, 'assignTester'])->name('testers.assign');
    Route::post('/testers/assign', [TesterController::class, 'assignTester'])->name('testers.assign');
    Route::delete('/testers/unassign', [TesterController::class, 'unassignTester'])->name('testers.unassign');
    Route::post('scenarios/bulk-assign', [TesterController::class, 'bulkAssign'])->name('testers.bulk-assign');
    Route::post('scenarios/bulk-unassign', [TesterController::class, 'bulkUnassign'])->name('testers.bulk-unassign');

    // Gestion des scénarios pour les managers
    Route::get('/scenarios', [TestScenarioController::class, 'index'])->name('scenarios.index');
    Route::get('/scenarios/create', [TestScenarioController::class, 'create'])->name('scenarios.create');
    Route::post('/scenarios', [TestScenarioController::class, 'store'])->name('scenarios.store');
    Route::get('/scenarios/{testScenario}', [TestScenarioController::class, 'show'])->name('scenarios.show');
    Route::get('/scenarios/{testScenario}/edit', [TestScenarioController::class, 'edit'])->name('scenarios.edit');
    Route::put('/scenarios/{testScenario}', [TestScenarioController::class, 'update'])->name('scenarios.update');
    Route::delete('/scenarios/{testScenario}', [TestScenarioController::class, 'destroy'])->name('scenarios.destroy');

    Route::post('scenarios/{testScenario}/validate', [TestScenarioController::class, 'validateScenario'])->name('scenarios.validate');
    Route::post('scenarios/{testScenario}/reject', [TestScenarioController::class, 'reject'])->name('scenarios.reject');
    Route::post('scenarios/bulk-action', [TestScenarioController::class, 'bulkAction'])->name('scenarios.bulk-action');

    Route::get('test-cases', [TestCaseController::class, 'index'])->name('test-cases.index');
    Route::get('test-cases/create', [TestCaseController::class, 'create'])->name('test-cases.create');
    Route::post('test-cases', [TestCaseController::class, 'store'])->name('test-cases.store');
    Route::get('test-cases/{testCase}', [TestCaseController::class, 'show'])->name('test-cases.show');
    Route::get('test-cases/{testCase}/edit', [TestCaseController::class, 'edit'])->name('test-cases.edit');
    Route::put('test-cases/{testCase}', [TestCaseController::class, 'update'])->name('test-cases.update');
    Route::delete('test-cases/{testCase}', [TestCaseController::class, 'destroy'])->name('test-cases.destroy');

    // Routes pour les étapes de test
    Route::get('test-cases/{testCase}/steps', [TestStepController::class, 'index'])->name('test-steps.index');
    Route::get('test-cases/{testCase}/steps/create', [TestStepController::class, 'create'])->name('test-steps.create');
    Route::post('test-cases/{testCase}/steps', [TestStepController::class, 'store'])->name('test-steps.store');
    Route::get('test-cases/{testCase}/steps/{testStep}', [TestStepController::class, 'show'])->name('test-steps.show');
    Route::get('test-cases/{testCase}/steps/{testStep}/edit', [TestStepController::class, 'edit'])->name('test-steps.edit');
    Route::put('test-cases/{testCase}/steps/{testStep}', [TestStepController::class, 'update'])->name('test-steps.update');
    Route::delete('test-cases/{testCase}/steps/{testStep}', [TestStepController::class, 'destroy'])->name('test-steps.destroy');

    // Gestion des campagnes pour les managers
    Route::get('/campaigns', [TestCampaignController::class, 'index'])->name('campaigns.index');
    Route::get('campaigns/{campaign}/export', [TestCampaignController::class, 'export'])->name('campaigns.export');
    Route::get('/campaigns/create', [TestCampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns', [TestCampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{campaign}', [TestCampaignController::class, 'show'])->name('campaigns.show');
    Route::get('/campaigns/{campaign}/edit', [TestCampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('/campaigns/{campaign}', [TestCampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [TestCampaignController::class, 'destroy'])->name('campaigns.destroy');

    // Routes pour la gestion des assignations
    Route::post('/campaigns/{campaign}/assignments', [TestCampaignController::class, 'updateAssignments'])->name('campaigns.updateAssignments');
    Route::delete('/campaigns/{campaign}/assignments/{testCase}/users/{user}', [TestCampaignController::class, 'removeAssignment'])->name('campaigns.removeAssignment');

    // Routes pour les actions de statut des campagnes
    Route::post('/campaigns/{campaign}/start', [TestCampaignController::class, 'start'])->name('campaigns.start');
    Route::post('/campaigns/{campaign}/close', [TestCampaignController::class, 'close'])->name('campaigns.close');

    // Gestion des exécutions de test
    Route::get('executions', [TestExecutionController::class, 'index'])->name('executions.index');
    Route::get('executions/create', [TestExecutionController::class, 'create'])->name('executions.create');
    Route::get('executions/{execution}', [TestExecutionController::class, 'show'])->name('executions.show');
    Route::get('executions/{execution}/edit', [TestExecutionController::class, 'edit'])->name('executions.edit');
    Route::put('executions/{execution}', [TestExecutionController::class, 'update'])->name('executions.update');
    Route::delete('executions/{execution}', [TestExecutionController::class, 'destroy'])->name('executions.destroy');
    
    Route::get('executions/export', [TestExecutionController::class, 'export'])->name('executions.export');

    // Exécution rapide depuis un cas de test ou une campagne
    Route::get('test-cases/{testCase}/execute', [TestExecutionController::class, 'create'])->name('test-cases.execute');
    Route::get('campaigns/{campaign}/execute/{testCase}', [TestExecutionController::class, 'create'])->name('campaigns.execute-test');
});

// Routes TESTEUR
Route::middleware(['auth', 'verified', 'role:testeur_junior'])->prefix('testeur')->name('testeur.')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/dashboard', [TesteurDashboardController::class, 'index'])->name('dashboard');

    // Projets assignés (lecture seule)

    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    // Scénarios assignés

    Route::get('/scenarios', [TestScenarioController::class, 'index'])->name('scenarios.index');
    Route::post('/scenarios', [TestScenarioController::class, 'store'])->name('scenarios.store');
    Route::get('campaigns/{campaign}/export', [TestCampaignController::class, 'export'])->name('campaigns.export');
    Route::get('/scenarios/create', [TestScenarioController::class, 'create'])->name('scenarios.create');
    Route::get('/scenarios/{scenario}', [TestScenarioController::class, 'show'])->name('scenarios.show');

    Route::get('test-cases', [TestCaseController::class, 'index'])->name('test-cases.index');
    Route::get('test-cases/create', [TestCaseController::class, 'create'])->name('test-cases.create');
    Route::post('test-cases', [TestCaseController::class, 'store'])->name('test-cases.store');
    Route::get('test-cases/{testCase}', [TestCaseController::class, 'show'])->name('test-cases.show');
    Route::get('test-cases/{testCase}/edit', [TestCaseController::class, 'edit'])->name('test-cases.edit');
    Route::put('test-cases/{testCase}', [TestCaseController::class, 'update'])->name('test-cases.update');
    Route::delete('test-cases/{testCase}', [TestCaseController::class, 'destroy'])->name('test-cases.destroy');

    // Campagnes de test
    Route::get('/campaigns', [TestCampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [TestCampaignController::class, 'show'])->name('campaigns.show');

    // Exécutions de tests

    Route::get('/executions', [TestExecutionController::class, 'index'])->name('executions.index');
    Route::get('executions/export', [TestExecutionController::class, 'export'])
        ->name('executions.export');

    Route::get('/executions/create', [TestExecutionController::class, 'create'])->name('executions.create');
    Route::post('/executions', [TestExecutionController::class, 'store'])->name('executions.store');
    Route::get('/executions/{execution}', [TestExecutionController::class, 'show'])->name('executions.show');
    Route::get('/scenarios/{testScenario}/edit', [TestScenarioController::class, 'edit'])->name('scenarios.edit');
    Route::get('/executions/{execution}/edit', [TestExecutionController::class, 'edit'])->name('executions.edit');
    Route::put('/executions/{execution}', [TestExecutionController::class, 'update'])->name('executions.update');

    Route::post('/bugs', [BugController::class, 'store'])->name('bugs.store');


    // Résultats des tests
    Route::get('/results', [TesteurDashboardController::class, 'results'])->name('results.index');
    Route::get('/results/{execution}', [TesteurDashboardController::class, 'showResult'])->name('results.show');
});

// Routes PROJETS (Manager + Admin) - Routes partagées
Route::middleware(['auth', 'verified', 'role:manager,admin'])->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::post('/projects/{project}/assign-user', [ProjectController::class, 'assignUser'])->name('projects.assign-user');
    Route::delete('/projects/{project}/unassign-user', [ProjectController::class, 'unassignUser'])->name('projects.unassign-user');
});



// Routes CAMPAGNES DE TEST (Manager + Admin)
Route::middleware(['auth', 'verified', 'role:manager,admin'])->group(function () {
    Route::resource('test-campaigns', TestCampaignController::class);
    Route::post('/test-campaigns/{campaign}/start', [TestCampaignController::class, 'start'])->name('test-campaigns.start');
    Route::post('/test-campaigns/{campaign}/stop', [TestCampaignController::class, 'stop'])->name('test-campaigns.stop');
    Route::get('/test-campaigns/{campaign}/export', [TestCampaignController::class, 'export'])->name('test-campaigns.export');
});

// Routes CAS DE TEST (Manager + Admin)
Route::middleware(['auth', 'verified', 'role:manager,admin'])->group(function () {
    Route::resource('test-cases', TestCaseController::class);
    Route::post('/test-cases/{testCase}/duplicate', [TestCaseController::class, 'duplicate'])->name('test-cases.duplicate');
});

// Routes EXÉCUTIONS DE TEST (Tous les rôles authentifiés)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('test-executions', TestExecutionController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
    Route::get('/test-executions/{execution}/export', [TestExecutionController::class, 'export'])->name('test-executions.export');
});

// Routes du chatbot
Route::get('/chatbot', [App\Http\Controllers\ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/ask', [App\Http\Controllers\ChatbotController::class, 'ask'])->name('chatbot.ask');
Route::get('/chatbot/suggestions', [App\Http\Controllers\ChatbotController::class, 'suggestions'])->name('chatbot.suggestions');

// Route pour télécharger les exports
Route::middleware(['auth', 'verified'])->get('/downloads/{file}', function ($file) {
    $path = storage_path('app/exports/' . $file);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->download($path);
})->name('downloads');

// Route de fallback pour les 404 personnalisées
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
