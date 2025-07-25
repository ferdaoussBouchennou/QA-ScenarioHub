<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
   public function definition(): array
    {
        return [
            'name' => $this->faker->firstName() . ' ' . $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => $this->faker->randomElement(['manager', 'testeur_junior']),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function manager()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'manager',
        ]);
    }

    public function testeur()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'testeur_junior',
        ]);
    }
}

// ProjectFactory.php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' - ' . $this->faker->words(2, true),
            'description' => $this->faker->paragraphs(3, true),
            'created_by' => User::where('role', 'manager')->inRandomOrder()->first()?->id ?? 1,
            'start_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'end_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'is_active' => $this->faker->boolean(85), // 85% de chances d'être actif
        ];
    }

    public function active()
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive()
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

// ModuleFactory.php
namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    public function definition(): array
    {
        $modules = [
            'Authentification et Sécurité',
            'Gestion des Utilisateurs',
            'Interface Utilisateur',
            'Base de Données',
            'API et Intégrations',
            'Rapports et Analytics',
            'Notifications',
            'Paiements',
            'Import/Export',
            'Administration',
            'Mobile App',
            'Recherche Avancée'
        ];

        return [
            'name' => $this->faker->randomElement($modules),
            'description' => $this->faker->sentence(10),
            'project_id' => Project::inRandomOrder()->first()?->id ?? 1,
        ];
    }
}

// TestScenarioFactory.php
namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use App\Models\TestScenario;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestScenarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(2, true),
            'project_id' => Project::inRandomOrder()->first()?->id ?? 1,
            'created_by' => User::whereIn('role', ['manager', 'admin'])->inRandomOrder()->first()?->id ?? 1,
            'validation_status' => $this->faker->randomElement([
                TestScenario::VALIDATION_PENDING,
                TestScenario::VALIDATION_VALIDATED,
                TestScenario::VALIDATION_REJECTED
            ]),
            'validated_by' => $this->faker->boolean(70) ? User::where('role', 'admin')->first()?->id : null,
            'validated_at' => $this->faker->boolean(70) ? $this->faker->dateTimeBetween('-1 month', 'now') : null,
            'rejection_reason' => null,
        ];
    }

    public function validated()
    {
        return $this->state(fn (array $attributes) => [
            'validation_status' => TestScenario::VALIDATION_VALIDATED,
            'validated_by' => User::where('role', 'admin')->first()?->id ?? 1,
            'validated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'rejection_reason' => null,
        ]);
    }

    public function pending()
    {
        return $this->state(fn (array $attributes) => [
            'validation_status' => TestScenario::VALIDATION_PENDING,
            'validated_by' => null,
            'validated_at' => null,
            'rejection_reason' => null,
        ]);
    }

    public function rejected()
    {
        return $this->state(fn (array $attributes) => [
            'validation_status' => TestScenario::VALIDATION_REJECTED,
            'validated_by' => User::where('role', 'admin')->first()?->id ?? 1,
            'validated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'rejection_reason' => $this->faker->sentence(8),
        ]);
    }
}

// TestCaseFactory.php
namespace Database\Factories;

use App\Models\TestScenario;
use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestCaseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(5),
            'description' => $this->faker->paragraphs(2, true),
            'preconditions' => $this->faker->paragraph(),
            'expected_result' => $this->faker->paragraph(),
            'test_scenario_id' => TestScenario::inRandomOrder()->first()?->id ?? 1,
            'module_id' => $this->faker->boolean(80) ? Module::inRandomOrder()->first()?->id : null,
            'created_by' => User::whereIn('role', ['manager', 'admin'])->inRandomOrder()->first()?->id ?? 1,
        ];
    }
}

// TestStepFactory.php
namespace Database\Factories;

use App\Models\TestCase;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestStepFactory extends Factory
{
    public function definition(): array
    {
        return [
            'step_number' => $this->faker->numberBetween(1, 10),
            'action' => $this->faker->sentence(8),
            'expected_result' => $this->faker->sentence(6),
            'test_case_id' => TestCase::inRandomOrder()->first()?->id ?? 1,
        ];
    }
}

// Seeder supplémentaire pour données aléatoires
namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Module;
use App\Models\TestScenario;
use App\Models\TestCase;
use App\Models\TestStep;
use Illuminate\Database\Seeder;

class AdditionalDataSeeder extends Seeder
{
    public function run(): void
    {
        // Créer des utilisateurs supplémentaires
        User::factory(5)->manager()->create();
        User::factory(10)->testeur()->create();

        // Créer des projets supplémentaires
        Project::factory(8)->create();

        // Créer des modules pour tous les projets
        $projects = Project::all();
        foreach ($projects as $project) {
            if ($project->modules()->count() < 3) {
                Module::factory(rand(2, 5))->create(['project_id' => $project->id]);
            }
        }

        // Créer des scénarios de test
        TestScenario::factory(25)->create();
        TestScenario::factory(5)->validated()->create();
        TestScenario::factory(3)->rejected()->create();

        // Créer des cas de test
        TestCase::factory(50)->create();

        // Créer des étapes pour chaque cas de test
        $testCases = TestCase::all();
        foreach ($testCases as $testCase) {
            $stepCount = rand(3, 8);
            for ($i = 1; $i <= $stepCount; $i++) {
                TestStep::factory()->create([
                    'test_case_id' => $testCase->id,
                    'step_number' => $i,
                ]);
            }
        }

        // Assigner des testeurs aux nouveaux projets
        $allProjects = Project::all();
        $allTesters = User::where('role', 'testeur_junior')->get();

        foreach ($allProjects as $project) {
            $randomTesters = $allTesters->random(rand(2, 4));
            $project->testers()->sync($randomTesters->pluck('id')->toArray());
        }

        echo "\n=== DONNÉES SUPPLÉMENTAIRES GÉNÉRÉES ===\n";
        echo "✅ Utilisateurs supplémentaires créés\n";
        echo "✅ Projets supplémentaires créés\n";
        echo "✅ Modules, scénarios, cas de test et étapes générés\n";
        echo "✅ Assignations testeurs mises à jour\n";
    }
}
