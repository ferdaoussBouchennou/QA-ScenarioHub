<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Bug;
use App\Models\Module;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestExecution;
use App\Models\TestScenario;
use App\Models\TestCampaign;
use App\Models\TestStepExecution;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Hash;
use App\Models\TestStep;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Créer les utilisateurs
        $this->createUsers();
        
        // 2. Créer les projets
        $this->createProjects();
        
        // 3. Créer les modules
        $this->createModules();
        
        // 4. Créer les scénarios de test
        $this->createTestScenarios();
        
        // 5. Créer les cas de test
        $this->createTestCases();
        
        // 6. Créer les étapes de test
        $this->createTestSteps();
        
        // 7. Créer les campagnes de test
        $this->createTestCampaigns();
        
        // 8. Assigner les cas de test aux campagnes
        $this->assignTestCasesToCampaigns();
        
        // 9. Assigner les testeurs aux projets
        $this->assignTestersToProjects();
        
        // 10. Assigner les testeurs aux campagnes
        $this->assignTestersToCampaigns();
        
        // 11. Créer les exécutions de tests
        $this->createTestExecutions();
        
        // 12. Créer les exécutions d'étapes de test
        $this->createTestStepExecutions();
        
        // 13. Créer les bugs
        $this->createBugs();
    }

    private function createUsers(): void
    {
        // Admin (Superviseur QA)
        User::create([
            'name' => 'Admin QA',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Managers
        User::create([
            'name' => 'Manager 1 - Ahmed Benali',
            'email' => 'manager1@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Manager 2 - Fatima Zahra',
            'email' => 'manager2@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Manager 3 - Mohamed Alami',
            'email' => 'manager3@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Testeurs Junior
        User::create([
            'name' => 'Testeur 1 - Sara Idrissi',
            'email' => 'testeur1@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 2 - Youssef Tazi',
            'email' => 'testeur2@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 3 - Aicha Benkirane',
            'email' => 'testeur3@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 4 - Omar Senhaji',
            'email' => 'testeur4@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 5 - Laila Amrani',
            'email' => 'testeur5@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Testeur inactif pour les tests
        User::create([
            'name' => 'Testeur Inactif - Karim Fassi',
            'email' => 'testeur.inactif@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'is_active' => false,
            'email_verified_at' => now(),
        ]);
    }

    private function createProjects(): void
    {
        // Projet 1 - Manager 1
        Project::create([
            'name' => 'Système de Gestion Bancaire',
            'description' => 'Application web pour la gestion des comptes bancaires, transactions et clients. Interface moderne avec tableaux de bord interactifs.',
            'status' => 'active',
            'version' => '2.1.0',
            'created_by' => 2, // Manager 1
            'start_date' => '2024-01-15',
            'end_date' => '2024-06-30',
        ]);

        // Projet 2 - Manager 1
        Project::create([
            'name' => 'E-Commerce Marketplace',
            'description' => 'Plateforme de commerce électronique multi-vendeurs avec système de paiement intégré, gestion des stocks et notifications.',
            'status' => 'active',
            'version' => '1.5.2',
            'created_by' => 2, // Manager 1
            'start_date' => '2024-02-01',
            'end_date' => '2024-08-15',
        ]);

        // Projet 3 - Manager 2
        Project::create([
            'name' => 'Application Mobile Santé',
            'description' => 'Application mobile pour la gestion des rendez-vous médicaux, suivi des patients et téléconsultations.',
            'status' => 'active',
            'version' => '3.0.0',
            'created_by' => 3, // Manager 2
            'start_date' => '2024-03-01',
            'end_date' => '2024-09-30',
        ]);

        // Projet 4 - Manager 2
        Project::create([
            'name' => 'Système ERP Entreprise',
            'description' => 'Solution ERP complète pour la gestion des ressources humaines, comptabilité, inventaire et CRM.',
            'status' => 'active',
            'version' => '4.2.1',
            'created_by' => 3, // Manager 2
            'start_date' => '2024-01-10',
            'end_date' => '2024-12-31',
        ]);

        // Projet 5 - Manager 3
        Project::create([
            'name' => 'Plateforme E-Learning',
            'description' => 'Plateforme d\'apprentissage en ligne avec cours vidéo, quiz interactifs, forums et certificats.',
            'status' => 'active',
            'version' => '2.3.0',
            'created_by' => 4, // Manager 3
            'start_date' => '2024-02-15',
            'end_date' => '2024-10-30',
        ]);

        // Projet 6 - Manager 3 (Inactif)
        Project::create([
            'name' => 'Système de Réservation Hôtelière',
            'description' => 'Application de réservation d\'hôtels avec recherche avancée, paiements en ligne et gestion des chambres.',
            'status' => 'inactive',
            'version' => '1.0.0',
            'created_by' => 4, // Manager 3
            'start_date' => '2023-09-01',
            'end_date' => '2024-01-31',
        ]);

        // Projet 7 - Manager 1 (Archivé)
        Project::create([
            'name' => 'Ancien Système CRM',
            'description' => 'Ancien système de gestion de la relation client remplacé par le nouveau module ERP.',
            'status' => 'archived',
            'version' => '2.5.4',
            'created_by' => 2, // Manager 1
            'start_date' => '2023-01-01',
            'end_date' => '2023-12-31',
        ]);
    }

    private function createModules(): void
    {
        // Modules pour Projet 1 (Système Bancaire)
        Module::create(['name' => 'Gestion des Comptes', 'description' => 'Création, modification et suppression des comptes bancaires', 'project_id' => 1]);
        Module::create(['name' => 'Transactions', 'description' => 'Virements, dépôts, retraits et historique', 'project_id' => 1]);
        Module::create(['name' => 'Gestion Clients', 'description' => 'Profils clients et KYC', 'project_id' => 1]);
        Module::create(['name' => 'Rapports Financiers', 'description' => 'Génération de rapports et analyses', 'project_id' => 1]);

        // Modules pour Projet 2 (E-Commerce)
        Module::create(['name' => 'Catalogue Produits', 'description' => 'Gestion des produits et catégories', 'project_id' => 2]);
        Module::create(['name' => 'Panier et Commandes', 'description' => 'Processus de commande et panier', 'project_id' => 2]);
        Module::create(['name' => 'Paiements', 'description' => 'Intégration des passerelles de paiement', 'project_id' => 2]);
        Module::create(['name' => 'Gestion Vendeurs', 'description' => 'Interface vendeurs et commissions', 'project_id' => 2]);

        // Modules pour Projet 3 (App Santé)
        Module::create(['name' => 'Authentification', 'description' => 'Connexion patients et médecins', 'project_id' => 3]);
        Module::create(['name' => 'Rendez-vous', 'description' => 'Planification et gestion des RDV', 'project_id' => 3]);
        Module::create(['name' => 'Téléconsultation', 'description' => 'Consultations vidéo en ligne', 'project_id' => 3]);
        Module::create(['name' => 'Dossiers Médicaux', 'description' => 'Gestion des dossiers patients', 'project_id' => 3]);

        // Modules pour Projet 4 (ERP)
        Module::create(['name' => 'Ressources Humaines', 'description' => 'Gestion des employés et paie', 'project_id' => 4]);
        Module::create(['name' => 'Comptabilité', 'description' => 'Facturation et comptabilité générale', 'project_id' => 4]);
        Module::create(['name' => 'Inventaire', 'description' => 'Gestion des stocks et approvisionnements', 'project_id' => 4]);
        Module::create(['name' => 'CRM', 'description' => 'Gestion de la relation client', 'project_id' => 4]);

        // Modules pour Projet 5 (E-Learning)
        Module::create(['name' => 'Gestion des Cours', 'description' => 'Création et organisation des cours', 'project_id' => 5]);
        Module::create(['name' => 'Évaluations', 'description' => 'Quiz et examens en ligne', 'project_id' => 5]);
        Module::create(['name' => 'Forums', 'description' => 'Discussions et entraide', 'project_id' => 5]);
        Module::create(['name' => 'Certificats', 'description' => 'Génération des certificats', 'project_id' => 5]);

        // Modules pour Projet 6 (Réservation Hôtelière)
        Module::create(['name' => 'Réservations', 'description' => 'Gestion des réservations de chambres', 'project_id' => 6]);
        Module::create(['name' => 'Paiements Hôtel', 'description' => 'Traitement des paiements hôteliers', 'project_id' => 6]);

        // Modules pour Projet 7 (Ancien CRM - Archivé)
        Module::create(['name' => 'Contacts Legacy', 'description' => 'Ancien système de gestion des contacts', 'project_id' => 7]);
        Module::create(['name' => 'Opportunités Legacy', 'description' => 'Ancien système de suivi des opportunités', 'project_id' => 7]);
    }

    private function createTestScenarios(): void
    {
        // Scénarios pour Projet 1 (Système Bancaire)
        TestScenario::create([
            'title' => 'Création de compte bancaire standard',
            'description' => 'Test complet de la création d\'un nouveau compte bancaire avec validation des données client et génération du numéro de compte.',
            'project_id' => 1,
            'module_id' => 1,
            'created_by' => 2,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(5),
        ]);

        TestScenario::create([
            'title' => 'Virement entre comptes internes',
            'description' => 'Processus de virement d\'argent entre deux comptes de la même banque avec vérification des soldes et historique.',
            'project_id' => 1,
            'module_id' => 2,
            'created_by' => 2,
            'validation_status' => 'validated',
        ]);

        TestScenario::create([
            'title' => 'Génération de relevé mensuel',
            'description' => 'Création automatique du relevé de compte mensuel avec toutes les transactions et calcul du solde.',
            'project_id' => 1,
            'module_id' => 4,
            'created_by' => 2,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(2),
            'rejection_reason' => 'Manque de détails sur les formats de sortie et les critères de filtrage des transactions.',
        ]);

        // Scénarios pour Projet 2 (E-Commerce)
        TestScenario::create([
            'title' => 'Processus de commande complète',
            'description' => 'Test du parcours client depuis l\'ajout au panier jusqu\'à la confirmation de commande et paiement.',
            'project_id' => 2,
            'module_id' => 6,
            'created_by' => 2,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(3),
        ]);

        TestScenario::create([
            'title' => 'Gestion des promotions et codes promo',
            'description' => 'Application des remises, codes promotionnels et calcul des prix finaux avec taxes.',
            'project_id' => 2,
            'module_id' => 5,
            'created_by' => 2,
            'validation_status' => 'validated',
        ]);

        // Scénarios pour Projet 3 (App Santé)
        TestScenario::create([
            'title' => 'Prise de rendez-vous en ligne',
            'description' => 'Réservation d\'un créneau chez un médecin avec vérification de disponibilité et confirmation automatique.',
            'project_id' => 3,
            'module_id' => 10,
            'created_by' => 3,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(4),
        ]);

        TestScenario::create([
            'title' => 'Consultation vidéo en temps réel',
            'description' => 'Test de la téléconsultation avec qualité vidéo, chat et partage de documents médicaux.',
            'project_id' => 3,
            'module_id' => 11,
            'created_by' => 3,
            'validation_status' => 'validated',
        ]);

        // Scénarios pour Projet 4 (ERP)
        TestScenario::create([
            'title' => 'Calcul automatique de la paie',
            'description' => 'Génération des bulletins de paie avec calcul des cotisations, heures supplémentaires et déductions.',
            'project_id' => 4,
            'module_id' => 13,
            'created_by' => 3,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(6),
        ]);

        TestScenario::create([
            'title' => 'Gestion des stocks avec alertes',
            'description' => 'Suivi des niveaux de stock avec alertes automatiques et suggestions de réapprovisionnement.',
            'project_id' => 4,
            'module_id' => 15,
            'created_by' => 3,
            'validation_status' => 'validated',
        ]);

        // Scénarios pour Projet 5 (E-Learning)
        TestScenario::create([
            'title' => 'Création et publication d\'un cours',
            'description' => 'Upload de contenu vidéo, création de chapitres et publication avec paramètres d\'accès.',
            'project_id' => 5,
            'module_id' => 17,
            'created_by' => 4,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(1),
        ]);

        TestScenario::create([
            'title' => 'Système d\'évaluation et notation',
            'description' => 'Création de quiz avec différents types de questions et calcul automatique des scores.',
            'project_id' => 5,
            'module_id' => 18,
            'created_by' => 4,
            'validation_status' => 'validated',
        ]);

        // Scénarios pour Projet 6 (Réservation Hôtelière - Inactif)
        TestScenario::create([
            'title' => 'Recherche et réservation de chambre',
            'description' => 'Processus complet de recherche de chambres disponibles et confirmation de réservation.',
            'project_id' => 6,
            'module_id' => 21,
            'created_by' => 4,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(50),
        ]);
    }

    private function createTestCases(): void
    {
        // Cas de test pour le scénario 1 (Création compte bancaire)
        TestCase::create([
            'title' => 'Création compte avec données valides',
            'description' => 'Vérifier la création réussie d\'un compte avec toutes les informations client correctes.',
            'preconditions' => 'L\'utilisateur est connecté avec des droits de création de compte. Base de données accessible.',
            'expected_result' => 'Le compte est créé avec succès, un numéro unique est généré, et les données sont sauvegardées.',
            'test_scenario_id' => 1,
            'module_id' => 1,
            'created_by' => 2,
        ]);

        TestCase::create([
            'title' => 'Validation des données obligatoires',
            'description' => 'S\'assurer que tous les champs obligatoires sont vérifiés avant la création.',
            'preconditions' => 'Interface de création de compte ouverte.',
            'expected_result' => 'Messages d\'erreur appropriés pour les champs manquants ou invalides.',
            'test_scenario_id' => 1,
            'module_id' => 1,
            'created_by' => 2,
        ]);

        TestCase::create([
            'title' => 'Génération du numéro de compte unique',
            'description' => 'Vérifier que chaque nouveau compte reçoit un numéro unique non dupliqué.',
            'preconditions' => 'Plusieurs comptes existants dans la base de données.',
            'expected_result' => 'Le nouveau numéro de compte est unique et suit le format défini.',
            'test_scenario_id' => 1,
            'module_id' => 1,
            'created_by' => 2,
        ]);

        // Cas de test pour le scénario 4 (Processus commande e-commerce)
        TestCase::create([
            'title' => 'Ajout produit au panier',
            'description' => 'Test d\'ajout d\'un produit disponible au panier avec quantité spécifiée.',
            'preconditions' => 'Utilisateur connecté, produit en stock, panier accessible.',
            'expected_result' => 'Produit ajouté au panier avec la bonne quantité et prix affiché.',
            'test_scenario_id' => 4,
            'module_id' => 6,
            'created_by' => 2,
        ]);

        TestCase::create([
            'title' => 'Processus de checkout complet',
            'description' => 'Validation complète de la commande avec adresse de livraison et paiement.',
            'preconditions' => 'Panier non vide, utilisateur connecté, méthode de paiement configurée.',
            'expected_result' => 'Commande confirmée avec numéro de suivi et email de confirmation envoyé.',
            'test_scenario_id' => 4,
            'module_id' => 7,
            'created_by' => 2,
        ]);

        // Plus de cas de test pour avoir une base de données plus riche
        TestCase::create([
            'title' => 'Recherche créneaux disponibles',
            'description' => 'Affichage des créneaux libres pour un médecin sur une période donnée.',
            'preconditions' => 'Patient connecté, médecin sélectionné, calendrier accessible.',
            'expected_result' => 'Liste des créneaux disponibles avec heures et durées affichées.',
            'test_scenario_id' => 6,
            'module_id' => 10,
            'created_by' => 3,
        ]);

        TestCase::create([
            'title' => 'Confirmation de rendez-vous',
            'description' => 'Réservation effective d\'un créneau avec notifications automatiques.',
            'preconditions' => 'Créneau sélectionné, données patient complètes.',
            'expected_result' => 'RDV confirmé, calendrier mis à jour, notifications envoyées.',
            'test_scenario_id' => 6,
            'module_id' => 10,
            'created_by' => 3,
        ]);

        TestCase::create([
            'title' => 'Calcul salaire base avec heures normales',
            'description' => 'Vérification du calcul correct du salaire pour un mois standard.',
            'preconditions' => 'Employé avec contrat défini, heures travaillées saisies.',
            'expected_result' => 'Salaire brut calculé correctement selon le taux horaire.',
            'test_scenario_id' => 8,
            'module_id' => 13,
            'created_by' => 3,
        ]);

        TestCase::create([
            'title' => 'Application des déductions et cotisations',
            'description' => 'Calcul des charges sociales et fiscales selon la réglementation.',
            'preconditions' => 'Salaire brut calculé, taux de cotisations configurés.',
            'expected_result' => 'Déductions appliquées correctement, salaire net calculé.',
            'test_scenario_id' => 8,
            'module_id' => 13,
            'created_by' => 3,
        ]);

        TestCase::create([
            'title' => 'Upload et organisation du contenu vidéo',
            'description' => 'Téléchargement de fichiers vidéo et organisation en chapitres.',
            'preconditions' => 'Instructeur connecté, fichiers vidéo préparés.',
            'expected_result' => 'Vidéos uploadées avec succès, chapitres créés.',
            'test_scenario_id' => 10,
            'module_id' => 17,
            'created_by' => 4,
        ]);

        TestCase::create([
            'title' => 'Configuration des paramètres de cours',
            'description' => 'Définition des prix, niveaux requis et modalités d\'accès.',
            'preconditions' => 'Contenu du cours uploadé et structuré.',
            'expected_result' => 'Paramètres sauvegardés, cours visible selon les critères.',
            'test_scenario_id' => 10,
            'module_id' => 17,
            'created_by' => 4,
        ]);

        // Cas de test pour virement (scénario 2)
        TestCase::create([
            'title' => 'Virement avec solde suffisant',
            'description' => 'Test de virement entre comptes avec vérification du solde.',
            'preconditions' => 'Deux comptes valides, solde suffisant sur le compte source.',
            'expected_result' => 'Virement effectué, soldes mis à jour, historique enregistré.',
            'test_scenario_id' => 2,
            'module_id' => 2,
            'created_by' => 2,
        ]);

        TestCase::create([
            'title' => 'Virement avec solde insuffisant',
            'description' => 'Test de rejet de virement en cas de solde insuffisant.',
            'preconditions' => 'Compte source avec solde inférieur au montant du virement.',
            'expected_result' => 'Virement rejeté avec message d\'erreur explicite.',
            'test_scenario_id' => 2,
            'module_id' => 2,
            'created_by' => 2,
        ]);

        // Cas de test pour téléconsultation (scénario 7)
        TestCase::create([
            'title' => 'Démarrage session vidéo',
            'description' => 'Test de lancement d\'une session de téléconsultation.',
            'preconditions' => 'RDV confirmé, patients et médecin connectés.',
            'expected_result' => 'Session vidéo lancée avec audio et vidéo fonctionnels.',
            'test_scenario_id' => 7,
            'module_id' => 11,
            'created_by' => 3,
        ]);

        TestCase::create([
            'title' => 'Partage de documents médicaux',
            'description' => 'Test de partage de fichiers durant la téléconsultation.',
            'preconditions' => 'Session vidéo active, documents préparés.',
            'expected_result' => 'Documents partagés et visibles par les deux parties.',
            'test_scenario_id' => 7,
            'module_id' => 11,
            'created_by' => 3,
        ]);
    }

    private function createTestSteps(): void
    {
        // Étapes pour le cas de test 1 : "Création compte avec données valides"
        TestStep::create(['step_number' => 1, 'action' => 'Naviguer vers la page de création de compte bancaire', 'expected_result' => 'La page de création s\'affiche avec tous les champs nécessaires', 'test_case_id' => 1]);
        TestStep::create(['step_number' => 2, 'action' => 'Saisir les informations personnelles : nom, prénom, date de naissance, CIN', 'expected_result' => 'Les champs acceptent les données et affichent un format correct', 'test_case_id' => 1]);
        TestStep::create(['step_number' => 3, 'action' => 'Remplir les coordonnées : adresse complète, téléphone, email', 'expected_result' => 'Validation en temps réel des formats (email, téléphone)', 'test_case_id' => 1]);
        TestStep::create(['step_number' => 4, 'action' => 'Sélectionner le type de compte et la devise', 'expected_result' => 'Options disponibles affichées dans des listes déroulantes', 'test_case_id' => 1]);
        TestStep::create(['step_number' => 5, 'action' => 'Cliquer sur le bouton "Créer le compte"', 'expected_result' => 'Compte créé avec succès, numéro de compte généré et affiché', 'test_case_id' => 1]);

        // Étapes pour le cas de test 2 : "Validation des données obligatoires"
        TestStep::create(['step_number' => 1, 'action' => 'Ouvrir la page de création de compte', 'expected_result' => 'Formulaire vide s\'affiche avec les champs obligatoires marqués', 'test_case_id' => 2]);
        TestStep::create(['step_number' => 2, 'action' => 'Tenter de soumettre le formulaire sans remplir les champs obligatoires', 'expected_result' => 'Messages d\'erreur apparaissent sous chaque champ manquant', 'test_case_id' => 2]);
        TestStep::create(['step_number' => 3, 'action' => 'Saisir un email au format invalide', 'expected_result' => 'Message d\'erreur spécifique pour le format email', 'test_case_id' => 2]);
        TestStep::create(['step_number' => 4, 'action' => 'Corriger les erreurs et soumettre à nouveau', 'expected_result' => 'Formulaire accepté et compte créé avec succès', 'test_case_id' => 2]);

        // Étapes pour le cas de test 3 : "Génération du numéro de compte unique"
        TestStep::create(['step_number' => 1, 'action' => 'Vérifier la base de données des comptes existants', 'expected_result' => 'Liste des numéros de comptes déjà attribués accessible', 'test_case_id' => 3]);
        TestStep::create(['step_number' => 2, 'action' => 'Lancer l\'algorithme de génération de numéro', 'expected_result' => 'Numéro généré selon le format : BANK-YYYY-XXXXXX', 'test_case_id' => 3]);
        TestStep::create(['step_number' => 3, 'action' => 'Vérifier l\'unicité du numéro généré', 'expected_result' => 'Contrôle effectué, aucun doublon détecté', 'test_case_id' => 3]);
        TestStep::create(['step_number' => 4, 'action' => 'Associer le numéro au nouveau compte et sauvegarder', 'expected_result' => 'Numéro assigné définitivement, compte créé avec succès', 'test_case_id' => 3]);

        // Étapes pour le cas de test 4 : "Ajout produit au panier"
        TestStep::create(['step_number' => 1, 'action' => 'Se connecter avec un compte client valide', 'expected_result' => 'Connexion réussie, redirection vers la page d\'accueil', 'test_case_id' => 4]);
        TestStep::create(['step_number' => 2, 'action' => 'Naviguer vers la page produit d\'un article en stock', 'expected_result' => 'Page produit affichée avec prix, description et stock disponible', 'test_case_id' => 4]);
        TestStep::create(['step_number' => 3, 'action' => 'Sélectionner la quantité souhaitée et cliquer "Ajouter au panier"', 'expected_result' => 'Message de confirmation, icône panier mise à jour', 'test_case_id' => 4]);
        TestStep::create(['step_number' => 4, 'action' => 'Ouvrir le panier pour vérifier le contenu', 'expected_result' => 'Produit affiché avec la bonne quantité, prix unitaire et total', 'test_case_id' => 4]);

        // Étapes pour le cas de test 5 : "Processus de checkout complet"
        TestStep::create(['step_number' => 1, 'action' => 'Vérifier le contenu du panier avant finalisation', 'expected_result' => 'Tous les produits affichés avec quantités et prix corrects', 'test_case_id' => 5]);
        TestStep::create(['step_number' => 2, 'action' => 'Saisir l\'adresse de livraison complète', 'expected_result' => 'Formulaire d\'adresse avec validation des champs obligatoires', 'test_case_id' => 5]);
        TestStep::create(['step_number' => 3, 'action' => 'Choisir le mode de livraison et calculer les frais', 'expected_result' => 'Options de livraison affichées avec délais et coûts', 'test_case_id' => 5]);
        TestStep::create(['step_number' => 4, 'action' => 'Sélectionner le mode de paiement', 'expected_result' => 'Interface de paiement sécurisée chargée correctement', 'test_case_id' => 5]);
        TestStep::create(['step_number' => 5, 'action' => 'Finaliser le paiement et confirmer la commande', 'expected_result' => 'Paiement traité, numéro de commande généré, email envoyé', 'test_case_id' => 5]);

        // Étapes pour les autres cas de test (6-15)
        TestStep::create(['step_number' => 1, 'action' => 'Se connecter en tant que patient', 'expected_result' => 'Interface de réservation accessible', 'test_case_id' => 6]);
        TestStep::create(['step_number' => 2, 'action' => 'Sélectionner spécialité et médecin', 'expected_result' => 'Profil du médecin affiché avec disponibilités', 'test_case_id' => 6]);
        TestStep::create(['step_number' => 3, 'action' => 'Choisir une date dans le calendrier', 'expected_result' => 'Créneaux disponibles affichés', 'test_case_id' => 6]);

        TestStep::create(['step_number' => 1, 'action' => 'Sélectionner un créneau disponible', 'expected_result' => 'Créneau mis en surbrillance', 'test_case_id' => 7]);
        TestStep::create(['step_number' => 2, 'action' => 'Remplir le motif de consultation', 'expected_result' => 'Champs texte fonctionnels', 'test_case_id' => 7]);
        TestStep::create(['step_number' => 3, 'action' => 'Confirmer la réservation', 'expected_result' => 'Message de confirmation, créneau bloqué', 'test_case_id' => 7]);
        TestStep::create(['step_number' => 4, 'action' => 'Vérifier l\'envoi des notifications', 'expected_result' => 'Email et/ou SMS envoyés', 'test_case_id' => 7]);

        // Continuer pour tous les autres cas de test...
        TestStep::create(['step_number' => 1, 'action' => 'Accéder au module RH et sélectionner l\'employé', 'expected_result' => 'Fiche employé affichée', 'test_case_id' => 8]);
        TestStep::create(['step_number' => 2, 'action' => 'Saisir les heures travaillées', 'expected_result' => 'Interface de saisie avec validation', 'test_case_id' => 8]);
        TestStep::create(['step_number' => 3, 'action' => 'Lancer le calcul automatique', 'expected_result' => 'Salaire calculé et affiché', 'test_case_id' => 8]);

        TestStep::create(['step_number' => 1, 'action' => 'Accéder au module de calcul des cotisations', 'expected_result' => 'Interface avec taux configurés', 'test_case_id' => 9]);
        TestStep::create(['step_number' => 2, 'action' => 'Appliquer les cotisations CNSS', 'expected_result' => 'Déductions calculées selon les tranches', 'test_case_id' => 9]);
        TestStep::create(['step_number' => 3, 'action' => 'Calculer l\'impôt sur le revenu', 'expected_result' => 'IR calculé avec barème progressif', 'test_case_id' => 9]);
        TestStep::create(['step_number' => 4, 'action' => 'Générer le bulletin de paie final', 'expected_result' => 'Bulletin PDF généré avec détails', 'test_case_id' => 9]);

        TestStep::create(['step_number' => 1, 'action' => 'Se connecter comme instructeur', 'expected_result' => 'Interface de création de cours', 'test_case_id' => 10]);
        TestStep::create(['step_number' => 2, 'action' => 'Uploader une vidéo MP4', 'expected_result' => 'Barre de progression, upload réussi', 'test_case_id' => 10]);
        TestStep::create(['step_number' => 3, 'action' => 'Créer des chapitres', 'expected_result' => 'Chapitres créés avec ordre logique', 'test_case_id' => 10]);
        TestStep::create(['step_number' => 4, 'action' => 'Prévisualiser le cours', 'expected_result' => 'Interface de prévisualisation fonctionnelle', 'test_case_id' => 10]);

        TestStep::create(['step_number' => 1, 'action' => 'Définir le prix du cours', 'expected_result' => 'Prix saisi avec devise', 'test_case_id' => 11]);
        TestStep::create(['step_number' => 2, 'action' => 'Configurer les prérequis', 'expected_result' => 'Critères d\'accès définis', 'test_case_id' => 11]);
        TestStep::create(['step_number' => 3, 'action' => 'Paramétrer la durée d\'accès', 'expected_result' => 'Durée configurée', 'test_case_id' => 11]);
        TestStep::create(['step_number' => 4, 'action' => 'Activer le cours', 'expected_result' => 'Cours publié et visible', 'test_case_id' => 11]);

        // Étapes pour les cas de test de virement
        TestStep::create(['step_number' => 1, 'action' => 'Sélectionner le compte source', 'expected_result' => 'Compte sélectionné avec solde affiché', 'test_case_id' => 12]);
        TestStep::create(['step_number' => 2, 'action' => 'Saisir le compte destinataire', 'expected_result' => 'Validation du numéro de compte', 'test_case_id' => 12]);
        TestStep::create(['step_number' => 3, 'action' => 'Entrer le montant du virement', 'expected_result' => 'Montant validé, frais calculés', 'test_case_id' => 12]);
        TestStep::create(['step_number' => 4, 'action' => 'Confirmer l\'opération', 'expected_result' => 'Virement effectué, soldes mis à jour', 'test_case_id' => 12]);

        TestStep::create(['step_number' => 1, 'action' => 'Sélectionner un compte avec solde insuffisant', 'expected_result' => 'Compte sélectionné, solde affiché', 'test_case_id' => 13]);
        TestStep::create(['step_number' => 2, 'action' => 'Tenter un virement supérieur au solde', 'expected_result' => 'Message d\'erreur de solde insuffisant', 'test_case_id' => 13]);

        // Étapes pour téléconsultation
        TestStep::create(['step_number' => 1, 'action' => 'Rejoindre la session vidéo', 'expected_result' => 'Interface vidéo chargée', 'test_case_id' => 14]);
        TestStep::create(['step_number' => 2, 'action' => 'Tester audio et vidéo', 'expected_result' => 'Audio et vidéo fonctionnels', 'test_case_id' => 14]);
        TestStep::create(['step_number' => 3, 'action' => 'Utiliser les contrôles de session', 'expected_result' => 'Contrôles réactifs', 'test_case_id' => 14]);

        TestStep::create(['step_number' => 1, 'action' => 'Cliquer sur partage de document', 'expected_result' => 'Interface de partage ouverte', 'test_case_id' => 15]);
        TestStep::create(['step_number' => 2, 'action' => 'Sélectionner et uploader un fichier', 'expected_result' => 'Fichier uploadé avec succès', 'test_case_id' => 15]);
        TestStep::create(['step_number' => 3, 'action' => 'Partager avec l\'autre participant', 'expected_result' => 'Document visible des deux côtés', 'test_case_id' => 15]);
    }

    private function createTestCampaigns(): void
    {
        // Campagne 1 - Projet 1 (Système Bancaire) - Terminée
        TestCampaign::create([
            'name' => 'Tests de Régression v2.1 - Module Comptes',
            'description' => 'Campagne de tests de régression pour valider les nouvelles fonctionnalités du module de gestion des comptes bancaires.',
            'project_id' => 1,
            'created_by' => 2,
            'status' => 'completed',
            'start_date' => '2024-01-10',
            'end_date' => '2024-01-20',
            'started_at' => now()->subDays(25)->setTime(9, 0),
            'completed_at' => now()->subDays(20)->setTime(17, 30),
        ]);

        // Campagne 2 - Projet 1 (Système Bancaire) - En cours
        TestCampaign::create([
            'name' => 'Tests d\'Intégration Transactions',
            'description' => 'Validation de l\'intégration entre les modules de transactions et de gestion des comptes.',
            'project_id' => 1,
            'created_by' => 2,
            'status' => 'in_progress',
            'start_date' => '2024-01-25',
            'end_date' => '2024-02-05',
            'started_at' => now()->subDays(10)->setTime(8, 30),
        ]);

        // Campagne 3 - Projet 2 (E-Commerce) - Planifiée
        TestCampaign::create([
            'name' => 'Tests E2E Processus Commande',
            'description' => 'Tests end-to-end complets du processus de commande depuis l\'ajout au panier jusqu\'à la confirmation.',
            'project_id' => 2,
            'created_by' => 2,
            'status' => 'planned',
            'start_date' => '2024-02-10',
            'end_date' => '2024-02-15',
        ]);

        // Campagne 4 - Projet 2 (E-Commerce) - En cours
        TestCampaign::create([
            'name' => 'Tests Performance Black Friday',
            'description' => 'Campagne de tests de charge et de performance en préparation du Black Friday.',
            'project_id' => 2,
            'created_by' => 2,
            'status' => 'in_progress',
            'start_date' => '2024-02-01',
            'end_date' => '2024-02-12',
            'started_at' => now()->subDays(8)->setTime(10, 0),
        ]);

        // Campagne 5 - Projet 3 (App Santé) - Planifiée
        TestCampaign::create([
            'name' => 'Tests Fonctionnels Téléconsultation',
            'description' => 'Validation complète des fonctionnalités de téléconsultation incluant la qualité vidéo et le partage de documents.',
            'project_id' => 3,
            'created_by' => 3,
            'status' => 'planned',
            'start_date' => '2024-02-15',
            'end_date' => '2024-02-25',
        ]);

        // Campagne 6 - Projet 3 (App Santé) - Terminée
        TestCampaign::create([
            'name' => 'Tests de Sécurité RGPD',
            'description' => 'Campagne focalisée sur la conformité RGPD et la sécurité des données médicales.',
            'project_id' => 3,
            'created_by' => 3,
            'status' => 'completed',
            'start_date' => '2024-01-05',
            'end_date' => '2024-01-15',
            'started_at' => now()->subDays(35)->setTime(9, 0),
            'completed_at' => now()->subDays(30)->setTime(16, 45),
        ]);

        // Campagne 7 - Projet 4 (ERP) - En cours
        TestCampaign::create([
            'name' => 'Tests Module Paie Décembre',
            'description' => 'Tests spécifiques pour la clôture annuelle et le calcul des primes de fin d\'année.',
            'project_id' => 4,
            'created_by' => 3,
            'status' => 'in_progress',
            'start_date' => '2024-02-05',
            'end_date' => '2024-02-20',
            'started_at' => now()->subDays(5)->setTime(8, 0),
        ]);

        // Campagne 8 - Projet 4 (ERP) - Planifiée
        TestCampaign::create([
            'name' => 'Tests d\'Intégration CRM-Comptabilité',
            'description' => 'Validation de l\'intégration entre les modules CRM et comptabilité pour la facturation automatique.',
            'project_id' => 4,
            'created_by' => 3,
            'status' => 'planned',
            'start_date' => '2024-02-22',
            'end_date' => '2024-03-05',
        ]);

        // Campagne 9 - Projet 5 (E-Learning) - Terminée
        TestCampaign::create([
            'name' => 'Tests Plateforme Mobile',
            'description' => 'Campagne de tests pour la version mobile de la plateforme e-learning sur iOS et Android.',
            'project_id' => 5,
            'created_by' => 4,
            'status' => 'completed',
            'start_date' => '2024-01-15',
            'end_date' => '2024-01-25',
            'started_at' => now()->subDays(30)->setTime(9, 30),
            'completed_at' => now()->subDays(25)->setTime(18, 0),
        ]);

        // Campagne 10 - Projet 5 (E-Learning) - En cours
        TestCampaign::create([
            'name' => 'Tests Système Évaluation',
            'description' => 'Validation du nouveau système d\'évaluation avec support des questions multimedia.',
            'project_id' => 5,
            'created_by' => 4,
            'status' => 'in_progress',
            'start_date' => '2024-02-08',
            'end_date' => '2024-02-18',
            'started_at' => now()->subDays(7)->setTime(8, 45),
        ]);

        // Campagne 11 - Projet 6 (Réservation Hôtelière) - Terminée (Projet inactif)
        TestCampaign::create([
            'name' => 'Tests Finaux Avant Fermeture',
            'description' => 'Dernière campagne de tests avant l\'arrêt du projet de réservation hôtelière.',
            'project_id' => 6,
            'created_by' => 4,
            'status' => 'completed',
            'start_date' => '2023-12-15',
            'end_date' => '2023-12-30',
            'started_at' => now()->subDays(60)->setTime(9, 0),
            'completed_at' => now()->subDays(55)->setTime(17, 0),
        ]);

        // Campagne 12 - Projet 7 (CRM Legacy) - Terminée (Projet archivé)
        TestCampaign::create([
            'name' => 'Tests de Migration CRM Legacy',
            'description' => 'Tests finaux avant migration vers le nouveau système ERP.',
            'project_id' => 7,
            'created_by' => 2,
            'status' => 'completed',
            'start_date' => '2023-11-01',
            'end_date' => '2023-11-30',
            'started_at' => now()->subDays(90)->setTime(8, 0),
            'completed_at' => now()->subDays(80)->setTime(18, 30),
        ]);
    }

    private function assignTestCasesToCampaigns(): void
    {
        // Campagne 1 - Tests de Régression Module Comptes (Cas 1, 2, 3)
        $campaign1 = TestCampaign::find(1);
        $campaign1->testCases()->attach([
            1 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(22),
                'notes' => 'Test réussi sans problème. Toutes les validations fonctionnent correctement.'
            ],
            2 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(21),
                'notes' => 'Validation des champs obligatoires OK. Messages d\'erreur appropriés.'
            ],
            3 => [
                'execution_status' => 'failed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(20),
                'notes' => 'Problème dans la génération du numéro de compte. Doublons détectés dans certains cas. Bug #001 créé.'
            ]
        ]);

        // Campagne 2 - Tests d\'Intégration Transactions (Cas 12, 13)
        $campaign2 = TestCampaign::find(2);
        $campaign2->testCases()->attach([
            12 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(8),
                'notes' => 'Virement avec solde suffisant fonctionne parfaitement.'
            ],
            13 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(7),
                'notes' => 'Validation du solde insuffisant OK, message d\'erreur approprié.'
            ]
        ]);

        // Campagne 3 - Tests E2E Processus Commande (Cas 4, 5)
        $campaign3 = TestCampaign::find(3);
        $campaign3->testCases()->attach([4, 5]); // Pas encore exécutés

        // Campagne 4 - Tests Performance Black Friday (Cas 4, 5)
        $campaign4 = TestCampaign::find(4);
        $campaign4->testCases()->attach([
            4 => [
                'execution_status' => 'passed',
                'executed_by' => 7, // Aicha
                'executed_at' => now()->subDays(6),
                'notes' => 'Ajout au panier testé sous charge, performance acceptable.'
            ],
            5 => [
                'execution_status' => 'blocked',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(5),
                'notes' => 'Test bloqué - problème avec l\'environnement de paiement de test.'
            ]
        ]);

        // Campagne 5 - Tests Fonctionnels Téléconsultation (Cas 14, 15)
        $campaign5 = TestCampaign::find(5);
        $campaign5->testCases()->attach([14, 15]); // Pas encore exécutés

        // Campagne 6 - Tests de Sécurité RGPD (Cas 6, 7)
        $campaign6 = TestCampaign::find(6);
        $campaign6->testCases()->attach([
            6 => [
                'execution_status' => 'passed',
                'executed_by' => 7, // Aicha
                'executed_at' => now()->subDays(32),
                'notes' => 'Conformité RGPD validée pour la recherche de créneaux.'
            ],
            7 => [
                'execution_status' => 'passed',
                'executed_by' => 8, // Omar
                'executed_at' => now()->subDays(31),
                'notes' => 'Chiffrement des données de confirmation OK.'
            ]
        ]);

        // Campagne 7 - Tests Module Paie (Cas 8, 9)
        $campaign7 = TestCampaign::find(7);
        $campaign7->testCases()->attach([
            8 => [
                'execution_status' => 'passed',
                'executed_by' => 8, // Omar
                'executed_at' => now()->subDays(3),
                'notes' => 'Calcul des salaires de base correct pour décembre.'
            ],
            9 => [
                'execution_status' => 'failed',
                'executed_by' => 9, // Laila
                'executed_at' => now()->subDays(2),
                'notes' => 'Erreur dans le calcul des cotisations CNSS. Bug #002 créé.'
            ]
        ]);

        // Campagne 8 - Tests d\'Intégration CRM-Comptabilité
        $campaign8 = TestCampaign::find(8);
        $campaign8->testCases()->attach([8, 9]); // Pas encore exécutés

        // Campagne 9 - Tests Plateforme Mobile (Cas 10, 11)
        $campaign9 = TestCampaign::find(9);
        $campaign9->testCases()->attach([
            10 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(27),
                'notes' => 'Upload vidéo fonctionne bien sur mobile. Interface adaptée.'
            ],
            11 => [
                'execution_status' => 'passed',
                'executed_by' => 9, // Laila
                'executed_at' => now()->subDays(26),
                'notes' => 'Configuration des paramètres OK sur tablette et smartphone.'
            ]
        ]);

        // Campagne 10 - Tests Système Évaluation (Cas 10, 11)
        $campaign10 = TestCampaign::find(10);
        $campaign10->testCases()->attach([
            10 => [
                'execution_status' => 'passed',
                'executed_by' => 9, // Laila
                'executed_at' => now()->subDays(5),
                'notes' => 'Système d\'évaluation multimedia validé.'
            ],
            11 => [
                'execution_status' => 'skipped',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(4),
                'notes' => 'Test sauté - fonctionnalité non encore implémentée.'
            ]
        ]);

        // Campagne 11 - Tests Finaux Projet Hôtelier
        $campaign11 = TestCampaign::find(11);
        $campaign11->testCases()->attach([
            1 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(57),
                'notes' => 'Tests finaux réussis avant fermeture du projet.'
            ]
        ]);
    }

    private function assignTestersToProjects(): void
    {
        // Assigner testeurs au Projet 1 (Système Bancaire)
        $project1 = Project::find(1);
        $project1->testers()->attach([
            5 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(30), 'invited_by' => 2],
            6 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(28), 'invited_by' => 2]
        ]);

        // Assigner testeurs au Projet 2 (E-Commerce)
        $project2 = Project::find(2);
        $project2->testers()->attach([
            6 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(25), 'invited_by' => 2],
            7 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(24), 'invited_by' => 2]
        ]);

        // Assigner testeurs au Projet 3 (App Santé)
        $project3 = Project::find(3);
        $project3->testers()->attach([
            7 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(22), 'invited_by' => 3],
            8 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(20), 'invited_by' => 3]
        ]);

        // Assigner testeurs au Projet 4 (ERP)
        $project4 = Project::find(4);
        $project4->testers()->attach([
            8 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(18), 'invited_by' => 3],
            9 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(16), 'invited_by' => 3]
        ]);

        // Assigner testeurs au Projet 5 (E-Learning)
        $project5 = Project::find(5);
        $project5->testers()->attach([
            5 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(35), 'invited_by' => 4],
            9 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(33), 'invited_by' => 4]
        ]);

        // Assigner testeurs au Projet 6 (Réservation Hôtelière - Inactif)
        $project6 = Project::find(6);
        $project6->testers()->attach([
            6 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(120), 'invited_by' => 4],
            7 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(118), 'invited_by' => 4]
        ]);

        // Assigner testeurs au Projet 7 (CRM Legacy - Archivé)
        $project7 = Project::find(7);
        $project7->testers()->attach([
            5 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(150), 'invited_by' => 2],
            8 => ['role' => 'testeur_junior', 'joined_at' => now()->subDays(148), 'invited_by' => 2]
        ]);
    }

    private function assignTestersToCampaigns(): void
    {
        // Campagne 1 - Tests de Régression Module Comptes
        TestCampaign::find(1)->testers()->attach([
            5 => ['assigned_at' => now()->subDays(25), 'assigned_by' => 2],
            6 => ['assigned_at' => now()->subDays(25), 'assigned_by' => 2]
        ]);

        // Campagne 2 - Tests d'Intégration Transactions
        TestCampaign::find(2)->testers()->attach([
            5 => ['assigned_at' => now()->subDays(10), 'assigned_by' => 2],
            6 => ['assigned_at' => now()->subDays(10), 'assigned_by' => 2]
        ]);

        // Campagne 3 - Tests E2E Processus Commande
        TestCampaign::find(3)->testers()->attach([
            6 => ['assigned_at' => now()->subDays(5), 'assigned_by' => 2],
            7 => ['assigned_at' => now()->subDays(5), 'assigned_by' => 2]
        ]);

        // Campagne 4 - Tests Performance Black Friday
        TestCampaign::find(4)->testers()->attach([
            6 => ['assigned_at' => now()->subDays(8), 'assigned_by' => 2],
            7 => ['assigned_at' => now()->subDays(8), 'assigned_by' => 2]
        ]);

        // Campagne 5 - Tests Fonctionnels Téléconsultation
        TestCampaign::find(5)->testers()->attach([
            7 => ['assigned_at' => now()->subDays(3), 'assigned_by' => 3],
            8 => ['assigned_at' => now()->subDays(3), 'assigned_by' => 3]
        ]);

        // Campagne 6 - Tests de Sécurité RGPD
        TestCampaign::find(6)->testers()->attach([
            7 => ['assigned_at' => now()->subDays(35), 'assigned_by' => 3],
            8 => ['assigned_at' => now()->subDays(35), 'assigned_by' => 3]
        ]);

        // Campagne 7 - Tests Module Paie
        TestCampaign::find(7)->testers()->attach([
            8 => ['assigned_at' => now()->subDays(5), 'assigned_by' => 3],
            9 => ['assigned_at' => now()->subDays(5), 'assigned_by' => 3]
        ]);

        // Campagne 8 - Tests d'Intégration CRM-Comptabilité
        TestCampaign::find(8)->testers()->attach([
            8 => ['assigned_at' => now()->subDays(2), 'assigned_by' => 3],
            9 => ['assigned_at' => now()->subDays(2), 'assigned_by' => 3]
        ]);

        // Campagne 9 - Tests Plateforme Mobile
        TestCampaign::find(9)->testers()->attach([
            5 => ['assigned_at' => now()->subDays(30), 'assigned_by' => 4],
            9 => ['assigned_at' => now()->subDays(30), 'assigned_by' => 4]
        ]);

        // Campagne 10 - Tests Système Évaluation
        TestCampaign::find(10)->testers()->attach([
            5 => ['assigned_at' => now()->subDays(7), 'assigned_by' => 4],
            9 => ['assigned_at' => now()->subDays(7), 'assigned_by' => 4]
        ]);
    }

    private function createTestExecutions(): void
    {
        // Exécutions pour la campagne 1 (terminée)
        TestExecution::create([
            'test_case_id' => 1,
            'campaign_id' => 1,
            'executed_by' => 5,
            'executed_at' => now()->subDays(22)->setTime(10, 30),
            'status' => 'passed',
            'notes' => 'Exécution complète sans problème. Toutes les étapes validées.'
        ]);

        TestExecution::create([
            'test_case_id' => 2,
            'campaign_id' => 1,
            'executed_by' => 6,
            'executed_at' => now()->subDays(21)->setTime(14, 15),
            'status' => 'passed',
            'notes' => 'Validation des champs OK. Interface utilisateur conforme.'
        ]);

        TestExecution::create([
            'test_case_id' => 3,
            'campaign_id' => 1,
            'executed_by' => 5,
            'executed_at' => now()->subDays(20)->setTime(16, 45),
            'status' => 'failed',
            'notes' => 'Échec lors de la génération du numéro unique. Doublons détectés.'
        ]);

        // Exécutions pour la campagne 2 (en cours)
        TestExecution::create([
            'test_case_id' => 12,
            'campaign_id' => 2,
            'executed_by' => 6,
            'executed_at' => now()->subDays(8)->setTime(9, 20),
            'status' => 'passed',
            'notes' => 'Virement fonctionnel, soldes correctement mis à jour.'
        ]);

        TestExecution::create([
            'test_case_id' => 13,
            'campaign_id' => 2,
            'executed_by' => 5,
            'executed_at' => now()->subDays(7)->setTime(11, 35),
            'status' => 'passed',
            'notes' => 'Gestion du solde insuffisant correcte.'
        ]);

        // Exécutions pour la campagne 4 (en cours)
        TestExecution::create([
            'test_case_id' => 4,
            'campaign_id' => 4,
            'executed_by' => 7,
            'executed_at' => now()->subDays(6)->setTime(13, 10),
            'status' => 'passed',
            'notes' => 'Performance acceptable sous charge simulée.'
        ]);

        TestExecution::create([
            'test_case_id' => 5,
            'campaign_id' => 4,
            'executed_by' => 6,
            'executed_at' => now()->subDays(5)->setTime(15, 25),
            'status' => 'blocked',
            'notes' => 'Impossible de tester - environnement de paiement indisponible.'
        ]);

        // Exécutions pour la campagne 6 (terminée)
        TestExecution::create([
            'test_case_id' => 6,
            'campaign_id' => 6,
            'executed_by' => 7,
            'executed_at' => now()->subDays(32)->setTime(10, 0),
            'status' => 'passed',
            'notes' => 'Conformité RGPD validée pour la recherche.'
        ]);

        TestExecution::create([
            'test_case_id' => 7,
            'campaign_id' => 6,
            'executed_by' => 8,
            'executed_at' => now()->subDays(31)->setTime(14, 30),
            'status' => 'passed',
            'notes' => 'Sécurité des données de confirmation OK.'
        ]);

        // Exécutions pour la campagne 7 (en cours)
        TestExecution::create([
            'test_case_id' => 8,
            'campaign_id' => 7,
            'executed_by' => 8,
            'executed_at' => now()->subDays(3)->setTime(9, 45),
            'status' => 'passed',
            'notes' => 'Calcul de paie standard fonctionnel.'
        ]);

        TestExecution::create([
            'test_case_id' => 9,
            'campaign_id' => 7,
            'executed_by' => 9,
            'executed_at' => now()->subDays(2)->setTime(16, 20),
            'status' => 'failed',
            'notes' => 'Erreur dans le calcul des cotisations CNSS - formule incorrecte.'
        ]);

        // Exécutions pour la campagne 9 (terminée)
        TestExecution::create([
            'test_case_id' => 10,
            'campaign_id' => 9,
            'executed_by' => 5,
            'executed_at' => now()->subDays(27)->setTime(11, 15),
            'status' => 'passed',
            'notes' => 'Upload vidéo mobile testé avec succès.'
        ]);

        TestExecution::create([
            'test_case_id' => 11,
            'campaign_id' => 9,
            'executed_by' => 9,
            'executed_at' => now()->subDays(26)->setTime(13, 40),
            'status' => 'passed',
            'notes' => 'Configuration responsive validée.'
        ]);

        // Exécutions pour la campagne 10 (en cours)
        TestExecution::create([
            'test_case_id' => 10,
            'campaign_id' => 10,
            'executed_by' => 9,
            'executed_at' => now()->subDays(5)->setTime(10, 50),
            'status' => 'passed',
            'notes' => 'Nouveau système d\'évaluation validé.'
        ]);

        TestExecution::create([
            'test_case_id' => 11,
            'campaign_id' => 10,
            'executed_by' => 5,
            'executed_at' => now()->subDays(4)->setTime(14, 25),
            'status' => 'skipped',
            'notes' => 'Fonctionnalité pas encore développée.'
        ]);
    }

    private function createTestStepExecutions(): void
    {
        // Exécutions d'étapes pour le cas de test 1 (réussi)
        $execution1 = TestExecution::find(1);
        TestStepExecution::create([
            'test_execution_id' => 1,
            'step_number' => 1,
            'status' => 'passed',
            'actual_result' => 'Page de création affichée correctement avec tous les champs requis.',
            'notes' => 'Interface conforme aux spécifications.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 1,
            'step_number' => 2,
            'status' => 'passed',
            'actual_result' => 'Données saisies avec validation en temps réel.',
            'notes' => 'Format de saisie respecté.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 1,
            'step_number' => 3,
            'status' => 'passed',
            'actual_result' => 'Validation email et téléphone fonctionnelle.',
            'notes' => 'Messages d\'aide appropriés affichés.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 1,
            'step_number' => 4,
            'status' => 'passed',
            'actual_result' => 'Listes déroulantes chargées avec toutes les options.',
            'notes' => 'Performance acceptable.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 1,
            'step_number' => 5,
            'status' => 'passed',
            'actual_result' => 'Compte créé avec succès, numéro BANK-2024-001245 généré.',
            'notes' => 'Processus complet en 2.3 secondes.'
        ]);

        // Exécutions d'étapes pour le cas de test 3 (échec)
        TestStepExecution::create([
            'test_execution_id' => 3,
            'step_number' => 1,
            'status' => 'passed',
            'actual_result' => 'Base de données accessible, 1247 comptes existants.',
            'notes' => 'Connexion DB stable.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 3,
            'step_number' => 2,
            'status' => 'passed',
            'actual_result' => 'Numéro BANK-2024-001248 généré.',
            'notes' => 'Algorithme exécuté normalement.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 3,
            'step_number' => 3,
            'status' => 'failed',
            'actual_result' => 'Doublon détecté ! Le numéro BANK-2024-001248 existe déjà.',
            'notes' => 'Problème dans l\'algorithme de vérification d\'unicité.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 3,
            'step_number' => 4,
            'status' => 'blocked',
            'actual_result' => 'Impossible de sauvegarder à cause du doublon.',
            'notes' => 'Étape bloquée par l\'échec précédent.'
        ]);

        // Exécutions d'étapes pour le cas de test 12 (virement réussi)
        TestStepExecution::create([
            'test_execution_id' => 4,
            'step_number' => 1,
            'status' => 'passed',
            'actual_result' => 'Compte source sélectionné, solde 15750.00 MAD affiché.',
            'notes' => 'Solde récupéré en temps réel.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 4,
            'step_number' => 2,
            'status' => 'passed',
            'actual_result' => 'Compte destinataire BANK-2024-001156 validé.',
            'notes' => 'Validation instantanée du numéro.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 4,
            'step_number' => 3,
            'status' => 'passed',
            'actual_result' => 'Montant 500.00 MAD saisi, frais 2.50 MAD calculés.',
            'notes' => 'Calcul automatique des frais.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 4,
            'step_number' => 4,
            'status' => 'passed',
            'actual_result' => 'Virement effectué, nouveau solde 15247.50 MAD.',
            'notes' => 'Transaction traitée en 1.8 secondes.'
        ]);

        // Exécutions d'étapes pour le cas de test 5 (bloqué)
        TestStepExecution::create([
            'test_execution_id' => 7,
            'step_number' => 1,
            'status' => 'passed',
            'actual_result' => 'Panier affiché avec 3 articles, total 245.60 EUR.',
            'notes' => 'Contenu du panier correct.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 7,
            'step_number' => 2,
            'status' => 'passed',
            'actual_result' => 'Adresse de livraison saisie et validée.',
            'notes' => 'Validation des champs OK.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 7,
            'step_number' => 3,
            'status' => 'passed',
            'actual_result' => 'Mode livraison Standard sélectionné, frais 5.90 EUR.',
            'notes' => 'Calcul frais automatique.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 7,
            'step_number' => 4,
            'status' => 'blocked',
            'actual_result' => 'Erreur 503 - Service de paiement indisponible.',
            'notes' => 'Impossible de charger l\'interface de paiement Stripe.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 7,
            'step_number' => 5,
            'status' => 'blocked',
            'actual_result' => 'Étape non exécutée.',
            'notes' => 'Bloqué par l\'étape précédente.'
        ]);

        // Exécutions d'étapes pour le cas de test 9 (échec cotisations)
        TestStepExecution::create([
            'test_execution_id' => 10,
            'step_number' => 1,
            'status' => 'passed',
            'actual_result' => 'Module cotisations chargé, taux CNSS 2024 configurés.',
            'notes' => 'Taux à jour selon la législation.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 10,
            'step_number' => 2,
            'status' => 'failed',
            'actual_result' => 'Cotisation calculée : 456.78 MAD au lieu de 442.50 MAD attendu.',
            'notes' => 'Erreur dans la formule de calcul des tranches.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 10,
            'step_number' => 3,
            'status' => 'passed',
            'actual_result' => 'IR calculé correctement selon le barème progressif.',
            'notes' => 'Calcul fiscal OK.'
        ]);

        TestStepExecution::create([
            'test_execution_id' => 10,
            'step_number' => 4,
            'status' => 'failed',
            'actual_result' => 'Bulletin généré avec cotisations erronées.',
            'notes' => 'Erreur propagée depuis l\'étape 2.'
        ]);
    }

    private function createBugs(): void
    {
        // Bug #001 - Lié au cas de test 3 (génération numéro de compte)
        Bug::create([
            'title' => 'Doublons dans la génération de numéros de compte',
            'description' => 'L\'algorithme de génération de numéros de compte bancaire génère parfois des doublons, causant des erreurs lors de la création de nouveaux comptes.',
            'severity' => 'high',
            'priority' => 'high',
            'status' => 'open',
            'steps_to_reproduce' => "1. Créer plusieurs comptes simultanément\n2. Observer la génération des numéros\n3. Vérifier la présence de doublons dans la base",
            'expected_behavior' => 'Chaque compte doit recevoir un numéro unique selon le format BANK-YYYY-XXXXXX',
            'actual_behavior' => 'Des doublons sont générés quand plusieurs comptes sont créés en même temps',
            'environment_info' => 'Environnement de test - Base de données MySQL 8.0 - PHP 8.2',
            'test_case_id' => 3,
            'test_execution_id' => 3,
            'campaign_id' => 1,
            'scenario_id' => 1,
            'reported_by' => 5, // Sara
            'assigned_to' => 2, // Manager 1
        ]);

        // Bug #002 - Lié au cas de test 9 (calcul cotisations)
        Bug::create([
            'title' => 'Erreur de calcul des cotisations CNSS',
            'description' => 'Le module de calcul des cotisations sociales applique incorrectement les tranches CNSS, résultant en des montants erronés sur les bulletins de paie.',
            'severity' => 'critical',
            'priority' => 'urgent',
            'status' => 'in_progress',
            'steps_to_reproduce' => "1. Accéder au module de paie\n2. Calculer les cotisations pour un salaire de 8000 MAD\n3. Comparer avec le calcul manuel",
            'expected_behavior' => 'Cotisations calculées selon les tranches officielles CNSS 2024',
            'actual_behavior' => 'Montant erroné : 456.78 MAD au lieu de 442.50 MAD',
            'environment_info' => 'Module RH v4.2.1 - Serveur de production',
            'test_case_id' => 9,
            'test_execution_id' => 10,
            'campaign_id' => 7,
            'scenario_id' => 8,
            'reported_by' => 9, // Laila
            'assigned_to' => 3, // Manager 2
        ]);

        // Bug #003 - Service de paiement
        Bug::create([
            'title' => 'Service de paiement Stripe indisponible en test',
            'description' => 'L\'environnement de test ne peut pas se connecter au service de paiement Stripe, bloquant les tests de checkout.',
            'severity' => 'medium',
            'priority' => 'medium',
            'status' => 'open',
            'steps_to_reproduce' => "1. Ajouter un produit au panier\n2. Procéder au checkout\n3. Sélectionner le paiement par carte\n4. Observer l'erreur 503",
            'expected_behavior' => 'Interface de paiement Stripe doit se charger correctement',
            'actual_behavior' => 'Erreur 503 - Service indisponible',
            'environment_info' => 'Environnement de test - Configuration Stripe Test',
            'test_case_id' => 5,
            'test_execution_id' => 7,
            'campaign_id' => 4,
            'scenario_id' => 4,
            'reported_by' => 6, // Youssef
            'assigned_to' => 2, // Manager 1
        ]);

        // Bug #004 - Interface mobile
        Bug::create([
            'title' => 'Bouton upload non responsive sur mobile',
            'description' => 'Sur les écrans de petite taille, le bouton d\'upload de vidéos est trop petit et difficile à utiliser.',
            'severity' => 'low',
            'priority' => 'low',
            'status' => 'resolved',
            'steps_to_reproduce' => "1. Ouvrir l'app sur mobile\n2. Accéder à la création de cours\n3. Essayer de cliquer sur upload",
            'expected_behavior' => 'Bouton facilement cliquable sur tous les écrans',
            'actual_behavior' => 'Bouton trop petit sur mobile, difficile à toucher',
            'environment_info' => 'iPhone 12 - Safari - iOS 16.4',
            'test_case_id' => 10,
            'campaign_id' => 9,
            'scenario_id' => 10,
            'reported_by' => 5, // Sara
            'assigned_to' => 4, // Manager 3
            'resolved_by' => 4,
            'resolved_at' => now()->subDays(15),
        ]);

        // Bug #005 - Notifications SMS
        Bug::create([
            'title' => 'Échec envoi notifications SMS rendez-vous',
            'description' => 'Les notifications SMS pour les confirmations de rendez-vous ne sont pas envoyées, seuls les emails fonctionnent.',
            'severity' => 'medium',
            'priority' => 'medium',
            'status' => 'rejected',
            'steps_to_reproduce' => "1. Prendre un rendez-vous\n2. Confirmer avec numéro de téléphone\n3. Vérifier la réception SMS",
            'expected_behavior' => 'SMS de confirmation envoyé au patient et au médecin',
            'actual_behavior' => 'Seuls les emails sont envoyés, pas de SMS',
            'environment_info' => 'API SMS Orange Business Services - Production',
            'test_case_id' => 7,
            'campaign_id' => 5,
            'scenario_id' => 6,
            'reported_by' => 8, // Omar
            'assigned_to' => 3, // Manager 2
            'resolved_by' => 1, // Admin
            'resolved_at' => now()->subDays(5),
        ]);

        // Bug #006 - Performance
        Bug::create([
            'title' => 'Lenteur chargement catalogue produits',
            'description' => 'Le chargement de la page catalogue produits prend plus de 8 secondes avec plus de 1000 produits.',
            'severity' => 'medium',
            'priority' => 'high',
            'status' => 'in_progress',
            'steps_to_reproduce' => "1. Naviguer vers le catalogue\n2. Mesurer le temps de chargement\n3. Observer la pagination",
            'expected_behavior' => 'Chargement en moins de 3 secondes',
            'actual_behavior' => 'Temps de chargement : 8.5 secondes en moyenne',
            'environment_info' => 'Base de données avec 2500 produits - Serveur test',
            'campaign_id' => 4,
            'reported_by' => 7, // Aicha
            'assigned_to' => 2, // Manager 1
        ]);

        // Bug #007 - Archive
        Bug::create([
            'title' => 'Export données CRM legacy incomplet',
            'description' => 'L\'export des données du système CRM legacy ne récupère pas tous les contacts historiques.',
            'severity' => 'high',
            'priority' => 'medium',
            'status' => 'closed',
            'steps_to_reproduce' => "1. Lancer l'export CRM legacy\n2. Comparer avec le nombre total de contacts\n3. Identifier les données manquantes",
            'expected_behavior' => 'Export complet de tous les contacts (2847 entrées)',
            'actual_behavior' => 'Seulement 2156 contacts exportés',
            'environment_info' => 'Système legacy CRM v2.5.4 - Base MySQL 5.7',
            'campaign_id' => 12,
            'reported_by' => 5, // Sara
            'assigned_to' => 2, // Manager 1
            'resolved_by' => 1, // Admin
            'resolved_at' => now()->subDays(75),
        ]);

    }
}