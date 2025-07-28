<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Module;
use App\Models\Project;
use App\Models\TestCase;
use App\Models\TestScenario;
use App\Models\TestCampaign;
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
    }

    private function createUsers(): void
    {
        // Admin (Superviseur QA)
        User::create([
            'name' => 'Admin QA',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Managers
        User::create([
            'name' => 'Manager 1 - Ahmed Benali',
            'email' => 'manager1@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Manager 2 - Fatima Zahra',
            'email' => 'manager2@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Manager 3 - Mohamed Alami',
            'email' => 'manager3@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);

        // Testeurs Junior
        User::create([
            'name' => 'Testeur 1 - Sara Idrissi',
            'email' => 'testeur1@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 2 - Youssef Tazi',
            'email' => 'testeur2@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 3 - Aicha Benkirane',
            'email' => 'testeur3@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 4 - Omar Senhaji',
            'email' => 'testeur4@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Testeur 5 - Laila Amrani',
            'email' => 'testeur5@test.com',
            'password' => Hash::make('password'),
            'role' => 'testeur_junior',
            'email_verified_at' => now(),
        ]);
    }

    private function createProjects(): void
    {
        // Projet 1 - Manager 1
        Project::create([
            'name' => 'Système de Gestion Bancaire',
            'description' => 'Application web pour la gestion des comptes bancaires, transactions et clients. Interface moderne avec tableaux de bord interactifs.',
            'created_by' => 2, // Manager 1
            'start_date' => '2024-01-15',
            'end_date' => '2024-06-30',
        ]);

        // Projet 2 - Manager 1
        Project::create([
            'name' => 'E-Commerce Marketplace',
            'description' => 'Plateforme de commerce électronique multi-vendeurs avec système de paiement intégré, gestion des stocks et notifications.',
            'created_by' => 2, // Manager 1
            'start_date' => '2024-02-01',
            'end_date' => '2024-08-15',
        ]);

        // Projet 3 - Manager 2
        Project::create([
            'name' => 'Application Mobile Santé',
            'description' => 'Application mobile pour la gestion des rendez-vous médicaux, suivi des patients et téléconsultations.',
            'created_by' => 3, // Manager 2
            'start_date' => '2024-03-01',
            'end_date' => '2024-09-30',
        ]);

        // Projet 4 - Manager 2
        Project::create([
            'name' => 'Système ERP Entreprise',
            'description' => 'Solution ERP complète pour la gestion des ressources humaines, comptabilité, inventaire et CRM.',
            'created_by' => 3, // Manager 2
            'start_date' => '2024-01-10',
            'end_date' => '2024-12-31',
        ]);

        // Projet 5 - Manager 3
        Project::create([
            'name' => 'Plateforme E-Learning',
            'description' => 'Plateforme d\'apprentissage en ligne avec cours vidéo, quiz interactifs, forums et certificats.',
            'created_by' => 4, // Manager 3
            'start_date' => '2024-02-15',
            'end_date' => '2024-10-30',
        ]);

        // Projet 6 - Manager 3 (Inactif)
        Project::create([
            'name' => 'Système de Réservation Hôtelière',
            'description' => 'Application de réservation d\'hôtels avec recherche avancée, paiements en ligne et gestion des chambres.',
            'created_by' => 4, // Manager 3
            'start_date' => '2023-09-01',
            'end_date' => '2024-01-31',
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
    }

    private function createTestScenarios(): void
    {
        // Scénarios pour Projet 1 (Système Bancaire)
        TestScenario::create([
            'title' => 'Création de compte bancaire standard',
            'description' => 'Test complet de la création d\'un nouveau compte bancaire avec validation des données client et génération du numéro de compte.',
            'project_id' => 1,
            'created_by' => 2,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(5),
        ]);

        TestScenario::create([
            'title' => 'Virement entre comptes internes',
            'description' => 'Processus de virement d\'argent entre deux comptes de la même banque avec vérification des soldes et historique.',
            'project_id' => 1,
            'created_by' => 2,
            'validation_status' => 'pending',
        ]);

        TestScenario::create([
            'title' => 'Génération de relevé mensuel',
            'description' => 'Création automatique du relevé de compte mensuel avec toutes les transactions et calcul du solde.',
            'project_id' => 1,
            'created_by' => 2,
            'validation_status' => 'rejected',
            'validated_by' => 1,
            'validated_at' => now()->subDays(2),
            'rejection_reason' => 'Manque de détails sur les formats de sortie et les critères de filtrage des transactions.',
        ]);

        // Scénarios pour Projet 2 (E-Commerce)
        TestScenario::create([
            'title' => 'Processus de commande complète',
            'description' => 'Test du parcours client depuis l\'ajout au panier jusqu\'à la confirmation de commande et paiement.',
            'project_id' => 2,
            'created_by' => 2,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(3),
        ]);

        TestScenario::create([
            'title' => 'Gestion des promotions et codes promo',
            'description' => 'Application des remises, codes promotionnels et calcul des prix finaux avec taxes.',
            'project_id' => 2,
            'created_by' => 2,
            'validation_status' => 'pending',
        ]);

        // Scénarios pour Projet 3 (App Santé)
        TestScenario::create([
            'title' => 'Prise de rendez-vous en ligne',
            'description' => 'Réservation d\'un créneau chez un médecin avec vérification de disponibilité et confirmation automatique.',
            'project_id' => 3,
            'created_by' => 3,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(4),
        ]);

        TestScenario::create([
            'title' => 'Consultation vidéo en temps réel',
            'description' => 'Test de la téléconsultation avec qualité vidéo, chat et partage de documents médicaux.',
            'project_id' => 3,
            'created_by' => 3,
            'validation_status' => 'pending',
        ]);

        // Scénarios pour Projet 4 (ERP)
        TestScenario::create([
            'title' => 'Calcul automatique de la paie',
            'description' => 'Génération des bulletins de paie avec calcul des cotisations, heures supplémentaires et déductions.',
            'project_id' => 4,
            'created_by' => 3,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(6),
        ]);

        TestScenario::create([
            'title' => 'Gestion des stocks avec alertes',
            'description' => 'Suivi des niveaux de stock avec alertes automatiques et suggestions de réapprovisionnement.',
            'project_id' => 4,
            'created_by' => 3,
            'validation_status' => 'pending',
        ]);

        // Scénarios pour Projet 5 (E-Learning)
        TestScenario::create([
            'title' => 'Création et publication d\'un cours',
            'description' => 'Upload de contenu vidéo, création de chapitres et publication avec paramètres d\'accès.',
            'project_id' => 5,
            'created_by' => 4,
            'validation_status' => 'validated',
            'validated_by' => 1,
            'validated_at' => now()->subDays(1),
        ]);

        TestScenario::create([
            'title' => 'Système d\'évaluation et notation',
            'description' => 'Création de quiz avec différents types de questions et calcul automatique des scores.',
            'project_id' => 5,
            'created_by' => 4,
            'validation_status' => 'pending',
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
            'module_id' => 5,
            'created_by' => 2,
        ]);

        TestCase::create([
            'title' => 'Processus de checkout complet',
            'description' => 'Validation complète de la commande avec adresse de livraison et paiement.',
            'preconditions' => 'Panier non vide, utilisateur connecté, méthode de paiement configurée.',
            'expected_result' => 'Commande confirmée avec numéro de suivi et email de confirmation envoyé.',
            'test_scenario_id' => 4,
            'module_id' => 6,
            'created_by' => 2,
        ]);

        // Cas de test pour le scénario 6 (Rendez-vous médical)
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
            'expected_result' => 'RDV confirmé, calendrier mis à jour, notifications envoyées aux deux parties.',
            'test_scenario_id' => 6,
            'module_id' => 10,
            'created_by' => 3,
        ]);

        // Cas de test pour le scénario 8 (Calcul paie)
        TestCase::create([
            'title' => 'Calcul salaire base avec heures normales',
            'description' => 'Vérification du calcul correct du salaire pour un mois standard.',
            'preconditions' => 'Employé avec contrat défini, heures travaillées saisies.',
            'expected_result' => 'Salaire brut calculé correctement selon le taux horaire et les heures.',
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

        // Cas de test pour le scénario 10 (Cours e-learning)
        TestCase::create([
            'title' => 'Upload et organisation du contenu vidéo',
            'description' => 'Téléchargement de fichiers vidéo et organisation en chapitres structurés.',
            'preconditions' => 'Instructeur connecté, fichiers vidéo préparés, quota de stockage suffisant.',
            'expected_result' => 'Vidéos uploadées avec succès, chapitres créés et ordonnés logiquement.',
            'test_scenario_id' => 10,
            'module_id' => 17,
            'created_by' => 4,
        ]);

        TestCase::create([
            'title' => 'Configuration des paramètres de cours',
            'description' => 'Définition des prix, niveaux requis et modalités d\'accès au cours.',
            'preconditions' => 'Contenu du cours uploadé et structuré.',
            'expected_result' => 'Paramètres sauvegardés, cours visible selon les critères définis.',
            'test_scenario_id' => 10,
            'module_id' => 17,
            'created_by' => 4,
        ]);
    }

    private function createTestSteps(): void
    {
        // Étapes pour "Création compte avec données valides"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Naviguer vers la page de création de compte bancaire',
            'expected_result' => 'La page de création s\'affiche avec tous les champs nécessaires',
            'test_case_id' => 1,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Saisir les informations personnelles : nom, prénom, date de naissance, CIN',
            'expected_result' => 'Les champs acceptent les données et affichent un format correct',
            'test_case_id' => 1,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Remplir les coordonnées : adresse complète, téléphone, email',
            'expected_result' => 'Validation en temps réel des formats (email, téléphone)',
            'test_case_id' => 1,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Sélectionner le type de compte et la devise',
            'expected_result' => 'Options disponibles affichées dans des listes déroulantes',
            'test_case_id' => 1,
        ]);

        TestStep::create([
            'step_number' => 5,
            'action' => 'Cliquer sur le bouton "Créer le compte"',
            'expected_result' => 'Compte créé avec succès, numéro de compte généré et affiché',
            'test_case_id' => 1,
        ]);

        // Étapes pour "Validation des données obligatoires"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Ouvrir la page de création de compte',
            'expected_result' => 'Formulaire vide s\'affiche avec les champs obligatoires marqués',
            'test_case_id' => 2,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Tenter de soumettre le formulaire sans remplir les champs obligatoires',
            'expected_result' => 'Messages d\'erreur apparaissent sous chaque champ manquant',
            'test_case_id' => 2,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Saisir un email au format invalide',
            'expected_result' => 'Message d\'erreur spécifique pour le format email',
            'test_case_id' => 2,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Corriger les erreurs et soumettre à nouveau',
            'expected_result' => 'Formulaire accepté et compte créé avec succès',
            'test_case_id' => 2,
        ]);

        // Étapes pour "Ajout produit au panier"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Se connecter avec un compte client valide',
            'expected_result' => 'Connexion réussie, redirection vers la page d\'accueil',
            'test_case_id' => 4,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Naviguer vers la page produit d\'un article en stock',
            'expected_result' => 'Page produit affichée avec prix, description et stock disponible',
            'test_case_id' => 4,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Sélectionner la quantité souhaitée et cliquer "Ajouter au panier"',
            'expected_result' => 'Message de confirmation, icône panier mise à jour avec le nombre d\'articles',
            'test_case_id' => 4,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Ouvrir le panier pour vérifier le contenu',
            'expected_result' => 'Produit affiché avec la bonne quantité, prix unitaire et total',
            'test_case_id' => 4,
        ]);

        // Étapes pour "Recherche créneaux disponibles"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Se connecter en tant que patient et accéder à la prise de RDV',
            'expected_result' => 'Interface de réservation accessible avec liste des spécialités',
            'test_case_id' => 6,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Sélectionner une spécialité et un médecin dans la liste',
            'expected_result' => 'Profil du médecin affiché avec ses disponibilités',
            'test_case_id' => 6,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Choisir une date dans le calendrier des 2 prochaines semaines',
            'expected_result' => 'Créneaux disponibles pour cette date affichés avec heures précises',
            'test_case_id' => 6,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Filtrer par type de consultation (présentiel ou téléconsultation)',
            'expected_result' => 'Liste filtrée selon le type sélectionné',
            'test_case_id' => 6,
        ]);

        // Étapes pour "Calcul salaire base"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Accéder au module RH et sélectionner l\'employé concerné',
            'expected_result' => 'Fiche employé affichée avec contrat et taux horaire',
            'test_case_id' => 8,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Saisir les heures travaillées pour le mois en cours',
            'expected_result' => 'Interface de saisie avec validation des heures (max 200h/mois)',
            'test_case_id' => 8,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Lancer le calcul automatique du salaire brut',
            'expected_result' => 'Salaire calculé = heures × taux horaire, résultat affiché',
            'test_case_id' => 8,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Vérifier le détail des calculs dans le récapitulatif',
            'expected_result' => 'Breakdown détaillé : heures normales, majorations, total brut',
            'test_case_id' => 8,
        ]);

        // Étapes pour "Upload contenu vidéo"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Se connecter comme instructeur et créer un nouveau cours',
            'expected_result' => 'Interface de création de cours avec champs titre et description',
            'test_case_id' => 10,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Uploader une vidéo de moins de 500MB au format MP4',
            'expected_result' => 'Barre de progression affichée, upload terminé avec succès',
            'test_case_id' => 10,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Créer des chapitres et associer les vidéos correspondantes',
            'expected_result' => 'Chapitres créés avec ordre logique, vidéos assignées correctement',
            'test_case_id' => 10,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Prévisualiser le cours avant publication',
            'expected_result' => 'Interface de prévisualisation fonctionnelle, vidéos lisibles',
            'test_case_id' => 10,
        ]);

        TestStep::create([
            'step_number' => 5,
            'action' => 'Publier le cours pour les étudiants',
            'expected_result' => 'Cours visible dans le catalogue, accessible aux utilisateurs autorisés',
            'test_case_id' => 10,
        ]);

        // Étapes pour "Processus de checkout complet"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Vérifier le contenu du panier avant finalisation',
            'expected_result' => 'Tous les produits affichés avec quantités et prix corrects',
            'test_case_id' => 5,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Saisir l\'adresse de livraison complète',
            'expected_result' => 'Formulaire d\'adresse avec validation des champs obligatoires',
            'test_case_id' => 5,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Choisir le mode de livraison et calculer les frais',
            'expected_result' => 'Options de livraison affichées avec délais et coûts',
            'test_case_id' => 5,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Sélectionner le mode de paiement (carte, PayPal, etc.)',
            'expected_result' => 'Interface de paiement sécurisée chargée correctement',
            'test_case_id' => 5,
        ]);

        TestStep::create([
            'step_number' => 5,
            'action' => 'Finaliser le paiement et confirmer la commande',
            'expected_result' => 'Paiement traité, numéro de commande généré, email de confirmation envoyé',
            'test_case_id' => 5,
        ]);

        // Étapes pour "Confirmation de rendez-vous"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Sélectionner un créneau disponible dans le calendrier',
            'expected_result' => 'Créneau mis en surbrillance, détails affichés (durée, type)',
            'test_case_id' => 7,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Remplir le motif de consultation et commentaires',
            'expected_result' => 'Champs texte fonctionnels avec limite de caractères affichée',
            'test_case_id' => 7,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Confirmer la réservation du rendez-vous',
            'expected_result' => 'Message de confirmation affiché, créneau bloqué dans le calendrier',
            'test_case_id' => 7,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Vérifier l\'envoi des notifications automatiques',
            'expected_result' => 'Email et/ou SMS envoyés au patient et au médecin',
            'test_case_id' => 7,
        ]);

        // Étapes pour "Application des déductions"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Accéder au module de calcul des cotisations sociales',
            'expected_result' => 'Interface avec taux configurés selon la législation en vigueur',
            'test_case_id' => 9,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Appliquer les cotisations CNSS (employé et employeur)',
            'expected_result' => 'Déductions calculées selon les tranches et plafonds définis',
            'test_case_id' => 9,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Calculer l\'impôt sur le revenu selon le barème progressif',
            'expected_result' => 'IR calculé avec application des tranches et abattements',
            'test_case_id' => 9,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Générer le bulletin de paie final avec tous les détails',
            'expected_result' => 'Bulletin PDF généré avec récapitulatif brut/net et détail des déductions',
            'test_case_id' => 9,
        ]);

        // Étapes pour "Configuration des paramètres de cours"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Définir le prix du cours et les modalités de paiement',
            'expected_result' => 'Prix saisi avec devise, options de paiement échelonné disponibles',
            'test_case_id' => 11,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Configurer les prérequis et niveau de difficulté',
            'expected_result' => 'Critères d\'accès définis, niveau affiché clairement',
            'test_case_id' => 11,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Paramétrer la durée d\'accès et les restrictions',
            'expected_result' => 'Durée d\'accès configurée (illimitée ou temporaire)',
            'test_case_id' => 11,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Activer le cours pour le rendre visible aux étudiants',
            'expected_result' => 'Cours publié et visible dans le catalogue selon les critères définis',
            'test_case_id' => 11,
        ]);

        // Étapes supplémentaires pour "Génération du numéro de compte unique"
        TestStep::create([
            'step_number' => 1,
            'action' => 'Vérifier la base de données des comptes existants',
            'expected_result' => 'Liste des numéros de comptes déjà attribués accessible',
            'test_case_id' => 3,
        ]);

        TestStep::create([
            'step_number' => 2,
            'action' => 'Lancer l\'algorithme de génération de numéro',
            'expected_result' => 'Numéro généré selon le format : BANK-YYYY-XXXXXX',
            'test_case_id' => 3,
        ]);

        TestStep::create([
            'step_number' => 3,
            'action' => 'Vérifier l\'unicité du numéro généré',
            'expected_result' => 'Contrôle effectué, aucun doublon détecté',
            'test_case_id' => 3,
        ]);

        TestStep::create([
            'step_number' => 4,
            'action' => 'Associer le numéro au nouveau compte et sauvegarder',
            'expected_result' => 'Numéro assigné définitivement, compte créé avec succès',
            'test_case_id' => 3,
        ]);
    }

    private function createTestCampaigns(): void
    {
        // Campagne 1 - Projet 1 (Système Bancaire) - Manager 1
        TestCampaign::create([
            'name' => 'Tests de Régression v2.1 - Module Comptes',
            'description' => 'Campagne de tests de régression pour valider les nouvelles fonctionnalités du module de gestion des comptes bancaires avant la mise en production.',
            'project_id' => 1,
            'status' => 'planned',
            'created_at' => now()->subDays(10),
        ]);

        // Campagne 2 - Projet 1 (Système Bancaire) - Manager 1
        TestCampaign::create([
            'name' => 'Tests d\'Intégration Transactions',
            'description' => 'Validation de l\'intégration entre les modules de transactions et de gestion des comptes.',
            'project_id' => 1,
            'status' => 'completed',
            'created_at' => now()->subDays(25),
        ]);

        // Campagne 3 - Projet 2 (E-Commerce) - Manager 1
        TestCampaign::create([
            'name' => 'Tests E2E Processus Commande',
            'description' => 'Tests end-to-end complets du processus de commande depuis l\'ajout au panier jusqu\'à la confirmation de paiement.',
            'project_id' => 2,
            'status' => 'planned',
            'created_at' => now()->subDays(7),
        ]);

        // Campagne 4 - Projet 2 (E-Commerce) - Manager 1
        TestCampaign::create([
            'name' => 'Tests Performance Black Friday',
            'description' => 'Campagne de tests de charge et de performance en préparation du Black Friday.',
            'project_id' => 2,
            'status' => 'in_progress',
            'created_at' => now()->subDays(3),
        ]);

        // Campagne 5 - Projet 3 (App Santé) - Manager 2
        TestCampaign::create([
            'name' => 'Tests Fonctionnels Téléconsultation',
            'description' => 'Validation complète des fonctionnalités de téléconsultation incluant la qualité vidéo, chat et partage de documents.',
            'project_id' => 3,
            'status' => 'planned',
            'created_at' => now()->subDays(14),
        ]);

        // Campagne 6 - Projet 3 (App Santé) - Manager 2
        TestCampaign::create([
            'name' => 'Tests de Sécurité RGPD',
            'description' => 'Campagne focalisée sur la conformité RGPD et la sécurité des données médicales.',
            'project_id' => 3,
            'status' => 'completed',
            'created_at' => now()->subDays(30),
        ]);

        // Campagne 7 - Projet 4 (ERP) - Manager 2
        TestCampaign::create([
            'name' => 'Tests Module Paie Décembre',
            'description' => 'Tests spécifiques pour la clôture annuelle et le calcul des primes de fin d\'année.',
            'project_id' => 4,
            'status' => 'planned',
            'created_at' => now()->subDays(5),
        ]);

        // Campagne 8 - Projet 4 (ERP) - Manager 2
        TestCampaign::create([
            'name' => 'Tests d\'Intégration CRM-Comptabilité',
            'description' => 'Validation de l\'intégration entre les modules CRM et comptabilité pour la facturation automatique.',
            'project_id' => 4,
            'status' => 'in_progress',
            'created_at' => now()->subDays(2),
        ]);

        // Campagne 9 - Projet 5 (E-Learning) - Manager 3
        TestCampaign::create([
            'name' => 'Tests Plateforme Mobile',
            'description' => 'Campagne de tests pour la version mobile de la plateforme e-learning sur iOS et Android.',
            'project_id' => 5,
            'status' => 'planned',
            'created_at' => now()->subDays(12),
        ]);

        // Campagne 10 - Projet 5 (E-Learning) - Manager 3
        TestCampaign::create([
            'name' => 'Tests Système Évaluation',
            'description' => 'Validation du nouveau système d\'évaluation avec support des questions multimedia.',
            'project_id' => 5,
            'status' => 'completed',
            'created_at' => now()->subDays(20),
        ]);

        // Campagne 11 - Projet 6 (Réservation Hôtelière) - Manager 3 - Archivée
        TestCampaign::create([
            'name' => 'Tests Finaux Avant Fermeture',
            'description' => 'Dernière campagne de tests avant l\'arrêt du projet de réservation hôtelière.',
            'project_id' => 6,
            'status' => 'planned',
            'created_at' => now()->subDays(45),
        ]);
    }

    private function assignTestCasesToCampaigns(): void
    {
        // Campagne 1 - Tests de Régression Module Comptes (Cas de test 1, 2, 3)
        $campaign1 = TestCampaign::find(1);
        $campaign1->testCases()->attach([
            1 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(8),
                'notes' => 'Test réussi sans problème. Toutes les validations fonctionnent correctement.'
            ],
            2 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(7),
                'notes' => 'Validation des champs obligatoires OK. Messages d\'erreur appropriés.'
            ],
            3 => [
                'execution_status' => 'failed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(6),
                'notes' => 'Problème dans la génération du numéro de compte. Doublons détectés dans certains cas.'
            ]
        ]);

        // Campagne 2 - Tests d\'Intégration Transactions (Cas de test 1, 2)
        $campaign2 = TestCampaign::find(2);
        $campaign2->testCases()->attach([
            1 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(23),
                'notes' => 'Intégration réussie avec le module de transactions.'
            ],
            2 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(22),
                'notes' => 'Toutes les validations passent avec succès.'
            ]
        ]);

        // Campagne 3 - Tests E2E Processus Commande (Cas de test 4, 5)
        $campaign3 = TestCampaign::find(3);
        $campaign3->testCases()->attach([
            4 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(5),
                'notes' => 'Ajout au panier fonctionne parfaitement sur tous les navigateurs testés.'
            ],
            5 => [
                'execution_status' => 'blocked',
                'executed_by' => 7, // Aicha
                'executed_at' => now()->subDays(4),
                'notes' => 'Test bloqué - problème avec l\'environnement de paiement de test.'
            ]
        ]);

        // Campagne 4 - Tests Performance Black Friday (Pas encore d\'exécution - draft)
        $campaign4 = TestCampaign::find(4);
        $campaign4->testCases()->attach([4, 5]); // Sans statut d'exécution

        // Campagne 5 - Tests Fonctionnels Téléconsultation (Cas de test 6, 7)
        $campaign5 = TestCampaign::find(5);
        $campaign5->testCases()->attach([
            6 => [
                'execution_status' => 'passed',
                'executed_by' => 7, // Aicha
                'executed_at' => now()->subDays(12),
                'notes' => 'Recherche de créneaux fonctionne bien. Interface utilisateur intuitive.'
            ],
            7 => [
                'execution_status' => 'failed',
                'executed_by' => 8, // Omar
                'executed_at' => now()->subDays(11),
                'notes' => 'Problème avec l\'envoi des notifications SMS. Emails OK.'
            ]
        ]);

        // Campagne 6 - Tests de Sécurité RGPD (Cas de test 6, 7)
        $campaign6 = TestCampaign::find(6);
        $campaign6->testCases()->attach([
            6 => [
                'execution_status' => 'passed',
                'executed_by' => 8, // Omar
                'executed_at' => now()->subDays(28),
                'notes' => 'Conformité RGPD validée pour la recherche de créneaux.'
            ],
            7 => [
                'execution_status' => 'passed',
                'executed_by' => 7, // Aicha
                'executed_at' => now()->subDays(27),
                'notes' => 'Chiffrement des données de confirmation OK.'
            ]
        ]);

        // Campagne 7 - Tests Module Paie Décembre (Cas de test 8, 9)
        $campaign7 = TestCampaign::find(7);
        $campaign7->testCases()->attach([
            8 => [
                'execution_status' => 'passed',
                'executed_by' => 8, // Omar
                'executed_at' => now()->subDays(3),
                'notes' => 'Calcul des salaires de base correct pour décembre.'
            ],
            9 => [
                'execution_status' => null,
                'executed_by' => null,
                'executed_at' => null,
                'notes' => null
            ]
        ]);

        // Campagne 8 - Tests d\'Intégration CRM-Comptabilité (Pas d\'exécution - draft)
        $campaign8 = TestCampaign::find(8);
        $campaign8->testCases()->attach([8, 9]);

        // Campagne 9 - Tests Plateforme Mobile (Cas de test 10, 11)
        $campaign9 = TestCampaign::find(9);
        $campaign9->testCases()->attach([
            10 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(10),
                'notes' => 'Upload vidéo fonctionne bien sur mobile. Interface adaptée.'
            ],
            11 => [
                'execution_status' => 'passed',
                'executed_by' => 9, // Laila
                'executed_at' => now()->subDays(9),
                'notes' => 'Configuration des paramètres OK sur tablette et smartphone.'
            ]
        ]);

        // Campagne 10 - Tests Système Évaluation (Cas de test 10, 11)
        $campaign10 = TestCampaign::find(10);
        $campaign10->testCases()->attach([
            10 => [
                'execution_status' => 'passed',
                'executed_by' => 9, // Laila
                'executed_at' => now()->subDays(18),
                'notes' => 'Système d\'évaluation multimedia validé.'
            ],
            11 => [
                'execution_status' => 'passed',
                'executed_by' => 5, // Sara
                'executed_at' => now()->subDays(17),
                'notes' => 'Configuration avancée des évaluations testée avec succès.'
            ]
        ]);

        // Campagne 11 - Tests Finaux Avant Fermeture (Cas de test archivés)
        $campaign11 = TestCampaign::find(11);
        $campaign11->testCases()->attach([
            1 => [
                'execution_status' => 'passed',
                'executed_by' => 6, // Youssef
                'executed_at' => now()->subDays(43),
                'notes' => 'Tests finaux réussis avant fermeture du projet.'
            ],
            2 => [
                'execution_status' => 'passed',
                'executed_by' => 7, // Aicha
                'executed_at' => now()->subDays(42),
                'notes' => 'Validation finale OK.'
            ]
        ]);
    }

    private function assignTestersToProjects(): void
    {
        // Assigner testeurs au Projet 1 (Système Bancaire)
        $project1 = Project::find(1);
        $project1->testers()->attach([5, 6]); // Sara et Youssef

        // Assigner testeurs au Projet 2 (E-Commerce)
        $project2 = Project::find(2);
        $project2->testers()->attach([6, 7]); // Youssef et Aicha

        // Assigner testeurs au Projet 3 (App Santé)
        $project3 = Project::find(3);
        $project3->testers()->attach([7, 8]); // Aicha et Omar

        // Assigner testeurs au Projet 4 (ERP)
        $project4 = Project::find(4);
        $project4->testers()->attach([8, 9]); // Omar et Laila

        // Assigner testeurs au Projet 5 (E-Learning)
        $project5 = Project::find(5);
        $project5->testers()->attach([5, 9]); // Sara et Laila

        // Assigner testeurs au Projet 6 (Réservation Hôtelière - Inactif)
        $project6 = Project::find(6);
        $project6->testers()->attach([6, 7, 8]); // Youssef, Aicha et Omar

        echo "\n=== SEEDER TERMINÉ AVEC SUCCÈS ===\n";
        echo "✅ 9 utilisateurs créés (1 admin, 3 managers, 5 testeurs)\n";
        echo "✅ 6 projets créés (5 actifs, 1 inactif)\n";
        echo "✅ 20 modules créés (répartis sur les projets)\n";
        echo "✅ 11 scénarios de test créés (statuts variés)\n";
        echo "✅ 11 cas de test créés avec détails complets\n";
        echo "✅ 45 étapes de test créées (procédures détaillées)\n";
        echo "✅ 11 campagnes de test créées (différents statuts)\n";
        echo "✅ Cas de test assignés aux campagnes avec résultats d'exécution\n";
        echo "✅ Testeurs assignés aux projets\n\n";
        
        echo "=== COMPTES DE TEST ===\n";
        echo "👤 Admin: admin@test.com / password\n";
        echo "👤 Manager 1: manager1@test.com / password\n";
        echo "👤 Manager 2: manager2@test.com / password\n";
        echo "👤 Manager 3: manager3@test.com / password\n";
        echo "👤 Testeur 1: testeur1@test.com / password\n";
        echo "👤 Testeur 2: testeur2@test.com / password\n";
        echo "👤 Testeur 3: testeur3@test.com / password\n";
        echo "👤 Testeur 4: testeur4@test.com / password\n";
        echo "👤 Testeur 5: testeur5@test.com / password\n";

        echo "\n=== CAMPAGNES CRÉÉES ===\n";
        echo "📋 11 campagnes avec différents statuts:\n";
        echo "   - 5 campagnes actives\n";
        echo "   - 3 campagnes terminées\n";
        echo "   - 2 campagnes en brouillon\n";
        echo "   - 1 campagne archivée\n";
        echo "📊 Résultats d'exécution variés pour simulation réaliste\n";
    }
}