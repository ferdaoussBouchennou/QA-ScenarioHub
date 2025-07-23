<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;
use App\Models\Module;
use App\Models\TestScenario;
use App\Models\TestCampaign;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        // Créer 3 managers
        $managers = User::factory(3)->create([
            'role' => 'manager',
        ]);

        foreach ($managers as $manager) {
            // Chaque manager a entre 1 et 2 projets
            $projectCount = rand(1, 2);

            for ($i = 1; $i <= $projectCount; $i++) {
                $project = Project::create([
                    'name' => "Projet QA de {$manager->name} - {$i}",
                    'description' => "Projet créé par {$manager->name} pour valider des fonctionnalités QA.",
                    'status' => 'active',
                    'version' => '1.0.' . $i,
                    'start_date' => now()->subDays(rand(10, 30)),
                    'end_date' => now()->addDays(rand(30, 90)),
                    'created_by' => $manager->id,
                    'created_at' => now()->subDays(rand(5, 20)),
                ]);

                // Modules liés
                Module::insert([
                    ['name' => 'Module Authentification', 'project_id' => $project->id, 'created_at' => now(), 'updated_at' => now()],
                    ['name' => 'Module Dashboard', 'project_id' => $project->id, 'created_at' => now(), 'updated_at' => now()],
                    ['name' => 'Module Reporting', 'project_id' => $project->id, 'created_at' => now(), 'updated_at' => now()],
                ]);

                // Scénarios principaux
                TestScenario::insert([
                    ['title' => 'Vérifier le login', 'description' => 'Test de la connexion', 'project_id' => $project->id, 'created_at' => now(), 'updated_at' => now()],
                    ['title' => 'Inscription utilisateur', 'description' => 'Test du formulaire d’inscription', 'project_id' => $project->id, 'created_at' => now(), 'updated_at' => now()],
                    ['title' => 'Accès au dashboard', 'description' => 'Vérifie l’accès après login', 'project_id' => $project->id, 'created_at' => now(), 'updated_at' => now()],
                ]);

                // Campagnes
                TestCampaign::insert([
                    ['name' => 'Campagne Alpha', 'project_id' => $project->id, 'status' => 'planned', 'created_at' => now(), 'updated_at' => now()],
                    ['name' => 'Campagne Bêta', 'project_id' => $project->id, 'status' => 'in_progress', 'created_at' => now(), 'updated_at' => now()],
                ]);

                // Testeurs (4 testeurs par projet)
                $testeurs = User::factory(4)->create([
                    'role' => 'testeur_junior'
                ]);

                foreach ($testeurs as $testeur) {
                    DB::table('project_user')->insert([
                        'project_id' => $project->id,
                        'user_id' => $testeur->id,
                        'role' => 'testeur_junior',
                        'invited_by' => $manager->id,
                        'joined_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        DB::commit();
    }
}
