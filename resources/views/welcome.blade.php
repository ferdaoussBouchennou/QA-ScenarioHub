<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="QA-ScenarioHub - Plateforme collaborative pour la création et gestion de scénarios de test manuels avec IA">
    <meta name="keywords" content="QA, Test, Scénarios, Collaboration, Assistant Intelligent, Intelligence Artificielle">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>QA-ScenarioHub - Plateforme de Test Collaborative avec IA</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/welcome.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
            <div class="container-fluid px-5">
                <a class="navbar-brand" href="/">
                    <i class="fas fa-vial text-primary me-2"></i>
                    <span class="fw-bold">QA-ScenarioHub</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                    <ul class="navbar-nav ms-auto mb-4 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="#features">Fonctionnalités</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#stats">Statistiques</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">À propos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                    </ul>
                    <div class="d-flex gap-2 mt-2 mt-lg-0">
                        <a class="btn btn-outline-custom btn-header btn-sm" href="/login">
                            <i class="fas fa-sign-in-alt me-1"></i>
                            Connexion
                        </a>
                        <a class="btn btn-primary-custom btn-header btn-sm btn-dark" href="/register">
                            <i class="fas fa-user-plus me-1"></i>
                            Inscription
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mt-5 mt-lg-0">
                        <div class="hero-content">
                            <h1 class="hero-title">
                                Révolutionnez vos
                                <br><span class="gradient-text">Tests QA</span>
                                <br>avec l'Intelligence Artificielle
                            </h1>
                            <p class="hero-subtitle">
                                QA-ScenarioHub est la plateforme collaborative ultime pour créer, gérer et
                                partager vos scénarios de test manuels avec l'aide d'un assistant intelligent.
                                Optimisez votre productivité et améliorez la qualité de vos tests.
                            </p>
                            <div class="hero-buttons">
                                <a href="/register" class="btn btn-hero-primary btn-hero btn-dark">
                                    <i class="fas fa-rocket me-2"></i>
                                    Commencer Gratuitement
                                </a>
                                <a href="#features" class="btn btn-hero-outline btn-hero">
                                    <i class="fas fa-play-circle me-2"></i>
                                    Découvrir les fonctionnalités
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual">
                            <div class="hero-card">
                                <div class="card-header">
                                    <div class="card-dots">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                    <span class="card-title">Assistant QA Intelligent</span>
                                </div>
                                <div class="card-content">
                                    <div class="chat-message bot">
                                        <div class="message-avatar">
                                            <i class="fas fa-robot"></i>
                                        </div>
                                        <div class="message-content">
                                            🚀 Génération automatique de 15 scénarios de test pour la fonction
                                            "Connexion utilisateur" avec tests de sécurité intégrés
                                        </div>
                                    </div>
                                    <div class="chat-message user">
                                        <div class="message-content">
                                            Ajouter des tests de performance et d'accessibilité
                                        </div>
                                    </div>
                                    <div class="chat-message bot">
                                        <div class="message-avatar">
                                            <i class="fas fa-robot"></i>
                                        </div>
                                        <div class="message-content">
                                            ✅ Tests de charge ajoutés (100+ utilisateurs)<br>
                                            ✅ Tests d'accessibilité WCAG 2.1<br>
                                            ✅ Tests de compatibilité navigateurs<br>
                                            📊 Prêt à exporter en PDF/Excel
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center mb-5">
                        <h2 class="section-title">
                            <span class="gradient-text">Fonctionnalités</span> Avancées
                        </h2>
                        <p class="section-subtitle">
                            Découvrez les outils qui transformeront votre approche des tests QA
                        </p>
                    </div>
                </div>
                <div class="row g-4 ">
                    <div class=" col-6 col-12 col-lg-4 col-sm-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h3 class="feature-title">Assistant Intelligent</h3>
                            <p class="feature-description">
                                Génération automatique de scénarios de test à partir d'objectifs fonctionnels simples
                            </p>
                            <div class="feature-highlight">
                                <i class="fas fa-star"></i>
                                <span>IA Avancée</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-12 col-lg-4 col-sm-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3 class="feature-title">Collaboration</h3>
                            <p class="feature-description">
                                Travaillez en équipe sur vos campagnes de test avec un historique complet
                            </p>
                            <div class="feature-highlight">
                                <i class="fas fa-heart"></i>
                                <span>Équipe</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-12 col-lg-4 col-sm-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="feature-title">Rapports Avancés</h3>
                            <p class="feature-description">
                                Exportez vos cas de test en PDF ou Excel avec des statistiques détaillées
                            </p>
                            <div class="feature-highlight">
                                <i class="fas fa-trophy"></i>
                                <span>Pro</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-12 col-lg-4 col-sm-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="feature-title">Tests de Sécurité</h3>
                            <p class="feature-description">
                                Suggestions automatiques pour les tests de sécurité et validations
                            </p>
                            <div class="feature-highlight">
                                <i class="fas fa-shield-alt"></i>
                                <span>Sécurisé</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-12 col-lg-4 col-sm-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <h3 class="feature-title">Gestion de Projets</h3>
                            <p class="feature-description">
                                Organisez vos tests par projet et module fonctionnel
                            </p>
                            <div class="feature-highlight">
                                <i class="fas fa-cogs"></i>
                                <span>Organisé</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-12 col-lg-4 col-sm-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3 class="feature-title">Approche Pédagogique</h3>
                            <p class="feature-description">
                                Parfait pour les testeurs débutants avec des suggestions intelligentes
                            </p>
                            <div class="feature-highlight">
                                <i class="fas fa-lightbulb"></i>
                                <span>Éducatif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section id="stats" class="stats-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center mb-5">
                        <h2 class="section-title">
                            QA-ScenarioHub en <span class="gradient-text">Chiffres</span>
                        </h2>
                        <p class="section-subtitle">
                            Rejoignez la communauté grandissante des testeurs QA
                        </p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class=" col-6 col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-vial"></i>
                            </div>
                            <div class="stat-number" data-target="100">0</div>
                            <div class="stat-label">Scénarios générés</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number" data-target="20">0</div>
                            <div class="stat-label">Équipes actives</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="stat-number" data-target="99">0</div>
                            <div class="stat-label">Satisfaction client</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-number">24/24</div>
                            <div class="stat-label">Support disponible</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-content">
                            <h2 class="section-title">
                                Pourquoi choisir <span class="gradient-text">QA-ScenarioHub</span> ?
                            </h2>
                            <p class="about-text">
                                QA-ScenarioHub est une plateforme que j'ai conçue en tant qu'étudiante en informatique,
                                spécialement pensée pour les testeurs. Étant moi-même sensibilisée aux enjeux du test
                                logiciel, je comprends les défis quotidiens auxquels vous êtes confrontés : la création
                                de scénarios de test exhaustifs, la collaboration en équipe et l’optimisation du temps
                                de test.
                            </p>
                            <div class="about-features">
                                <div class="about-feature">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Interface intuitive et moderne</span>
                                </div>
                                <div class="about-feature">
                                    <i class="fas fa-check-circle"></i>
                                    <span>IA intégrée pour la génération automatique</span>
                                </div>
                                <div class="about-feature">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Collaboration en temps réel</span>
                                </div>
                                <div class="about-feature">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Export PDF/Excel avancé</span>
                                </div>
                            </div>
                            <div class="about-buttons">
                                <a href="/register" class="btn btn-hero-primary btn-hero btn-dark">
                                    <i class="fas fa-rocket me-2"></i>
                                    Commencer maintenant
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-visual">
                            <div class="about-card">
                                <div class="about-card-header">
                                    <h4>Exemple de Scénario</h4>
                                </div>
                                <div class="about-card-content">
                                    <div class="scenario-item">
                                        <div class="scenario-icon">
                                            <i class="fas fa-user-check"></i>
                                        </div>
                                        <div class="scenario-content">
                                            <h5>Connexion utilisateur</h5>
                                            <p>Tester la connexion avec différents cas d'usage</p>
                                        </div>
                                    </div>
                                    <div class="scenario-steps">
                                        <div class="step">
                                            <span class="step-number">1</span>
                                            <span class="step-text">Email valide + mot de passe correct</span>
                                        </div>
                                        <div class="step">
                                            <span class="step-number">2</span>
                                            <span class="step-text">Email invalide</span>
                                        </div>
                                        <div class="step">
                                            <span class="step-number">3</span>
                                            <span class="step-text">Champs vides</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cta section -->
        <section class="contact-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2 class="section-title">
                            Prêt à <span class="gradient-text">commencer</span> ?
                        </h2>
                        <p class="section-subtitle">
                            Rejoignez des milliers de testeurs qui ont déjà adopté QA-ScenarioHub
                        </p>
                        <div class="contact-buttons">
                            <a href="/register" class="btn btn-hero-primary btn-hero btn-dark">
                                <i class="fas fa-rocket me-2"></i>
                                Inscription Gratuite
                            </a>
                            <a href="/login" class="btn btn-hero-outline btn-hero btn-dark">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Se connecter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="contact" class="footer-section py-5 text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">
                        <i class="fas fa-vial text-primary me-2"></i>
                        <span class="fw-bold">QA-ScenarioHub</span>
                    </div>
                    <p>La plateforme collaborative pour révolutionner vos tests QA.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">Liens rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="#features" class="text-light text-decoration-none">Fonctionnalités</a></li>
                        <li><a href="#about" class="text-light text-decoration-none">À propos</a></li>
                        <li><a href="{{ route('login') }}" class="text-light text-decoration-none">Connexion</a></li>
                        <li><a href="{{ route('register') }}" class="text-light text-decoration-none">Inscription</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">Contact</h5>
                    <p><i class="fas fa-envelope me-2"></i>contact@qa-scenariohub.com</p>
                    <p><i class="fas fa-phone me-2"></i>+212 000 000 000</p>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2025 QA-ScenarioHub. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>Développé avec ❤️ pour la communauté QA</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="js/welcome.js"></script>
</body>

</html>
