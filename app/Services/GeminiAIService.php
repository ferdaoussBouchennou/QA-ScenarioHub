<?php

namespace App\Services;

use App\Models\User;
use App\Models\Project;
use App\Models\TestCampaign;
use App\Models\TestScenario;
use App\Models\Bug;
use App\Models\TestExecution;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GeminiAIService
{
    private $apiKey;
    private $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';
    }

    /**
     * Génère une réponse contextuelle basée sur les données de l'application
     */
    public function generateResponse(string $userRole, string $question, ?string $context = null): array
    {
        try {
            // Récupérer le contexte applicatif
            $appContext = $this->getApplicationContext($userRole);
            
            // Construire le prompt contextuel
            $prompt = $this->buildContextualPrompt($userRole, $question, $context, $appContext);
            
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1000,
                    'topK' => 40,
                    'topP' => 0.95,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Désolé, je n\'ai pas pu générer une réponse.';
                
                return [
                    'success' => true,
                    'response' => $this->formatResponse($content)
                ];
            }

            return [
                'success' => false,
                'error' => 'Erreur lors de la génération de la réponse: ' . $response->body()
            ];

        } catch (\Exception $e) {
            Log::error('Erreur GeminiAI Service', [
                'error' => $e->getMessage(),
                'user_role' => $userRole,
                'question' => $question
            ]);

            return [
                'success' => false,
                'error' => 'Une erreur technique est survenue. Veuillez réessayer.'
            ];
        }
    }

    /**
     * Récupère le contexte applicatif selon le rôle
     */
    private function getApplicationContext(string $userRole): array
    {
        $user = Auth::user();
        $context = [
            'user_info' => [
                'role' => $userRole,
                'name' => $user->name,
            ],
            'app_info' => [
                'type' => 'Application de gestion de tests logiciels',
                'features' => [
                    'Gestion de projets de test',
                    'Création de scénarios de test',
                    'Campagnes de test',
                    'Exécution de cas de test',
                    'Suivi des bugs',
                    'Rapports et statistiques'
                ]
            ]
        ];

        // Contexte spécifique selon le rôle
        switch ($userRole) {
            case 'admin':
                $context['data'] = $this->getAdminContext();
                break;
            case 'manager':
                $context['data'] = $this->getManagerContext($user);
                break;
            case 'testeur_junior':
                $context['data'] = $this->getTesterContext($user);
                break;
        }

        return $context;
    }

    /**
     * Contexte pour l'administrateur
     */
    private function getAdminContext(): array
    {
        return [
            'total_projects' => Project::count(),
            'total_users' => User::count(),
            'total_campaigns' => TestCampaign::count(),
            'total_scenarios' => TestScenario::count(),
            'total_bugs' => Bug::count(),
            'active_campaigns' => TestCampaign::where('status', 'in_progress')->count(),
            'pending_scenarios' => TestScenario::where('validation_status', 'pending')->count(),
            'recent_projects' => Project::latest()->limit(5)->pluck('name')->toArray(),
            'user_stats' => [
                'admins' => User::where('role', 'admin')->count(),
                'managers' => User::where('role', 'manager')->count(),
                'testers' => User::where('role', 'testeur_junior')->count(),
            ]
        ];
    }

    /**
     * Contexte pour le manager
     */
    private function getManagerContext(User $user): array
    {
        $projects = Project::where('created_by', $user->id)->get();
        $projectIds = $projects->pluck('id');

        return [
            'my_projects' => $projects->count(),
            'project_names' => $projects->pluck('name')->toArray(),
            'my_campaigns' => TestCampaign::whereIn('project_id', $projectIds)->count(),
            'active_campaigns' => TestCampaign::whereIn('project_id', $projectIds)
                                              ->where('status', 'in_progress')->count(),
            'my_scenarios' => TestScenario::whereIn('project_id', $projectIds)->count(),
            'pending_scenarios' => TestScenario::whereIn('project_id', $projectIds)
                                              ->where('validation_status', 'pending')->count(),
            'my_testers' => DB::table('project_user')
                              ->whereIn('project_id', $projectIds)
                              ->distinct('user_id')
                              ->count(),
            'recent_bugs' => Bug::whereHas('testCase.scenario', function($q) use ($projectIds) {
                                $q->whereIn('project_id', $projectIds);
                            })->latest()->limit(5)->get(['title', 'severity', 'status'])->toArray(),
        ];
    }

    /**
     * Contexte pour le testeur
     */
    private function getTesterContext(User $user): array
    {
        $assignedProjects = $user->assignedProjects;
        $projectIds = $assignedProjects->pluck('id');

        return [
            'assigned_projects' => $assignedProjects->count(),
            'project_names' => $assignedProjects->pluck('name')->toArray(),
            'my_scenarios' => TestScenario::where('created_by', $user->id)->count(),
            'pending_scenarios' => TestScenario::where('created_by', $user->id)
                                              ->where('validation_status', 'pending')->count(),
            'my_executions' => TestExecution::where('executed_by', $user->id)->count(),
            'recent_executions' => TestExecution::where('executed_by', $user->id)
                                                ->latest()
                                                ->limit(5)
                                                ->with('testCase')
                                                ->get()
                                                ->map(fn($e) => [
                                                    'test_case' => $e->testCase->title,
                                                    'status' => $e->status,
                                                    'date' => $e->executed_at->format('d/m/Y')
                                                ])->toArray(),
            'my_bugs' => Bug::where('reported_by', $user->id)->count(),
            'recent_bugs' => Bug::where('reported_by', $user->id)
                               ->latest()
                               ->limit(3)
                               ->get(['title', 'severity', 'status'])
                               ->toArray(),
        ];
    }

    /**
     * Construit le prompt contextuel
     */
    private function buildContextualPrompt(string $userRole, string $question, ?string $context, array $appContext): string
    {
        $roleDescriptions = [
            'admin' => 'Vous êtes un assistant IA pour un administrateur d\'une application de gestion de tests logiciels.',
            'manager' => 'Vous êtes un assistant IA pour un manager de projet dans une application de gestion de tests logiciels.',
            'testeur_junior' => 'Vous êtes un assistant IA pour un testeur junior dans une application de gestion de tests logiciels.'
        ];

        $prompt = $roleDescriptions[$userRole] . "\n\n";
        
        $prompt .= "CONTEXTE DE L'APPLICATION:\n";
        $prompt .= "- Type: " . $appContext['app_info']['type'] . "\n";
        $prompt .= "- Fonctionnalités: " . implode(', ', $appContext['app_info']['features']) . "\n\n";

        $prompt .= "INFORMATIONS UTILISATEUR:\n";
        $prompt .= "- Nom: " . $appContext['user_info']['name'] . "\n";
        $prompt .= "- Rôle: " . $this->getRoleDisplayName($userRole) . "\n\n";

        $prompt .= "DONNÉES ACTUELLES:\n";
        $prompt .= $this->formatContextData($appContext['data']) . "\n\n";

        if ($context) {
            $prompt .= "CONTEXTE SUPPLÉMENTAIRE: " . $context . "\n\n";
        }

        $prompt .= "QUESTION: " . $question . "\n\n";

        $prompt .= "INSTRUCTIONS:\n";
        $prompt .= "1. Répondez de manière spécifique à cette application de gestion de tests\n";
        $prompt .= "2. Utilisez les données contextuelles fournies\n";
        $prompt .= "3. Adaptez votre réponse au rôle de l'utilisateur (" . $this->getRoleDisplayName($userRole) . ")\n";
        $prompt .= "4. Soyez précis et actionnable\n";
        $prompt .= "5. Si vous mentionnez des fonctionnalités, référez-vous aux vrais éléments de l'app\n";
        $prompt .= "6. Répondez en français\n";
        $prompt .= "7. Limitez votre réponse à 300 mots maximum\n\n";

        return $prompt;
    }

    /**
     * Formate les données contextuelles
     */
    private function formatContextData(array $data): string
    {
        $formatted = "";
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $formatted .= "- " . ucfirst(str_replace('_', ' ', $key)) . ": " . implode(', ', $value) . "\n";
            } else {
                $formatted .= "- " . ucfirst(str_replace('_', ' ', $key)) . ": " . $value . "\n";
            }
        }
        return $formatted;
    }

    /**
     * Obtient les suggestions contextuelles selon le rôle
     */
    public function getSuggestions(string $userRole): array
    {
        $suggestions = [
            'admin' => [
                "Quelles sont les statistiques globales de l'application ?",
                "Comment puis-je gérer efficacement les utilisateurs ?",
                "Quels sont les projets les plus actifs ?",
                "Comment analyser les performances des équipes ?",
                "Quels sont les indicateurs clés à surveiller ?"
            ],
            'manager' => [
                "Comment organiser mes campagnes de test ?",
                "Quelles sont les performances de mon équipe ?",
                "Comment prioriser mes scénarios de test ?",
                "Quels sont les bugs critiques dans mes projets ?",
                "Comment améliorer l'efficacité de mes tests ?"
            ],
            'testeur_junior' => [
                "Comment créer un bon scénario de test ?",
                "Quelles sont mes tâches en attente ?",
                "Comment rapporter efficacement un bug ?",
                "Quels sont mes projets assignés ?",
                "Comment améliorer mes compétences en test ?"
            ]
        ];

        return $suggestions[$userRole] ?? [];
    }

    /**
     * Analyse la question pour déterminer le type de réponse nécessaire
     */
    private function analyzeQuestion(string $question): array
    {
        $keywords = [
            'statistics' => ['statistique', 'nombre', 'combien', 'total', 'count'],
            'howto' => ['comment', 'how', 'étapes', 'procédure', 'guide'],
            'status' => ['statut', 'état', 'status', 'situation'],
            'performance' => ['performance', 'efficacité', 'qualité', 'metrics'],
            'bugs' => ['bug', 'défaut', 'erreur', 'problème'],
            'projects' => ['projet', 'project'],
            'campaigns' => ['campagne', 'campaign'],
            'scenarios' => ['scénario', 'scenario', 'cas de test']
        ];

        $detectedTypes = [];
        $questionLower = strtolower($question);

        foreach ($keywords as $type => $words) {
            foreach ($words as $word) {
                if (strpos($questionLower, $word) !== false) {
                    $detectedTypes[] = $type;
                    break;
                }
            }
        }

        return $detectedTypes;
    }

    /**
     * Formate la réponse
     */
    private function formatResponse(string $response): string
    {
        // Nettoyer et formater la réponse
        $response = trim($response);
        
        // Remplacer les références génériques par des références spécifiques à l'app
        $replacements = [
            'système de gestion de tests' => 'votre application de gestion de tests',
            'plateforme' => 'application',
            'outil' => 'application'
        ];

        foreach ($replacements as $search => $replace) {
            $response = str_ireplace($search, $replace, $response);
        }

        return $response;
    }

    /**
     * Obtient le nom d'affichage du rôle
     */
    private function getRoleDisplayName(string $role): string
    {
        $roles = [
            'admin' => 'Administrateur',
            'manager' => 'Manager',
            'testeur_junior' => 'Testeur Junior'
        ];

        return $roles[$role] ?? $role;
    }

    /**
     * Vérifie si l'API est configurée
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Test de connexion à l'API
     */
    public function testConnection(): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => 'Test de connexion']
                        ]
                    ]
                ]
            ]);

            return [
                'success' => $response->successful(),
                'status' => $response->status()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}