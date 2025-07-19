{{-- resources/views/components/sidebar.blade.php --}}
<div class="sidebar-modern" style="min-height: 100vh; width: 250px;">
    <div class="sidebar-header">
        {{-- Ajouter le logo --}}
        <div class="sidebar-logo">
            <a href="{{ route('dashboard') }}" class="logo-link">
                <div class="brand-icon">
                <i class="fas fa-vial"></i>
            </div>
            <span class="brand-text">QA-ScenarioHub</span>
            </a>
        </div>
        <div class="role-indicator">
            @if (auth()->user()->role === 'admin')
                <div class="role-icon admin">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="role-text">
                    <h6>Administration</h6>
                    <span>Contrôle total</span>
                </div>
            @elseif(auth()->user()->role === 'manager')
                <div class="role-icon manager">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="role-text">
                    <h6>Manager</h6>
                    <span>Gestion de projets</span>
                </div>
            @else
                <div class="role-icon testeur">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="role-text">
                    <h6>Testeur</h6>
                    <span>Exécution de tests</span>
                </div>
            @endif
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            {{-- Navigation pour Admin --}}
            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <div class="nav-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <span>Tableau de bord</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('admin.users*') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Utilisateurs</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('admin.projects*') ? 'active' : '' }}"
                        href="{{ route('admin.projects.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <span>Tous les projets</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                {{-- Navigation pour Manager --}}
            @elseif(auth()->user()->role === 'manager')
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}"
                        href="{{ route('manager.dashboard') }}">
                        <div class="nav-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <span>Tableau de bord</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('projects.create') ? 'active' : '' }}"
                        href="{{ route('projects.create') }}">
                        <div class="nav-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span>Créer un projet</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('projects.index') ? 'active' : '' }}"
                        href="{{ route('projects.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-folder"></i>
                        </div>
                        <span>Mes projets</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('test-scenarios*') ? 'active' : '' }}"
                        href="{{ route('test-scenarios.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-vial"></i>
                        </div>
                        <span>Scénarios de test</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('manager.testers*') ? 'active' : '' }}"
                        href="{{ route('manager.testers.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Gérer les testeurs</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('test-campaigns*') ? 'active' : '' }}"
                        href="{{ route('test-campaigns.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span>Campagnes de test</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link-modern" href="#">
                        <div class="nav-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <span>Notifications</span>
                        <div class="nav-badge">
                            <span class="badge-count"></span>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern" href="#">
                        <div class="nav-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <span>Assistant AI</span>
                        <div class="nav-badge new">
                            <span class="badge-new">Nouveau</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern" href="#">
                        <div class="nav-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <span>Export</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                {{-- Navigation pour Testeur --}}
            @else
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('testeur.dashboard') ? 'active' : '' }}"
                        href="{{ route('testeur.dashboard') }}">
                        <div class="nav-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <span>Tableau de bord</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('testeur.projects*') ? 'active' : '' }}"
                        href="{{ route('testeur.projects.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <span>Projets assignés</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('testeur.scenarios*') ? 'active' : '' }}"
                        href="{{ route('testeur.scenarios.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <span>Mes scénarios</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('testeur.execute*') ? 'active' : '' }}"
                        href="{{ route('testeur.execute.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <span>Exécuter un test</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('testeur.results*') ? 'active' : '' }}"
                        href="{{ route('testeur.results.index') }}">
                        <div class="nav-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span>Résultats</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link-modern" href="#">
                        <div class="nav-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <span>Notifications</span>
                        <div class="nav-badge">
                            <span class="badge-count"></span>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern" href="#">
                        <div class="nav-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <span>Assistant AI</span>
                        <div class="nav-badge new">
                            <span class="badge-new">Nouveau</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-modern" href="#">
                        <div class="nav-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <span>Export</span>
                        <div class="nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
</div>

<style>
    :root {
        --primary-color: #4f46e5;
        --primary-light: #6366f1;
        --secondary-color: #06b6d4;
        --accent-color: #10b981;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-white: #ffffff;
        --bg-light: #f8fafc;
        --bg-hover: #f1f5f9;
        --border-light: #e2e8f0;
        --border-subtle: #f1f5f9;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --gradient-primary: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
        --gradient-secondary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-accent: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --gradient-light: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        --border-radius: 12px;
        --border-radius-sm: 8px;
        --border-radius-lg: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-modern {
        background: var(--bg-white);
        backdrop-filter: blur(10px);
        border-right: 1px solid var(--border-light);
        box-shadow: var(--shadow-lg);
        position: fixed;
        top: 0;
        /* Commencer en haut au lieu de 76px */
        left: 0;
        height: 100vh;
        /* Hauteur complète */
        overflow-y: auto;
        transition: var(--transition);
        z-index: 1040;
        /* Plus élevé que la navbar */
        width: 280px;
    }

    .sidebar-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(180deg,
                rgba(255, 255, 255, 0.8) 0%,
                rgba(248, 250, 252, 0.9) 50%,
                rgba(241, 245, 249, 0.95) 100%);
        z-index: -1;
        pointer-events: none;
    }

    .sidebar-modern::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-modern::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-modern::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, var(--primary-color), var(--primary-light));
        border-radius: 3px;
        transition: var(--transition);
    }

    .sidebar-modern::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, var(--primary-light), var(--primary-color));
    }

    /* Nouveau CSS pour le logo dans la sidebar */
    .sidebar-logo {
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-subtle);
    }

    .logo-link {
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
        color: var(--text-primary);
        transition: var(--transition);
        padding: 8px 0;
    }

    .logo-link:hover {
        transform: translatey(-2px);
    }

    .sidebar-header {
        padding: 24px 24px 28px 24px;
        /* Augmenter le padding top */
        background: var(--bg-white);
        border-bottom: 1px solid var(--border-subtle);
        position: relative;
        margin-bottom: 8px;
    }

    .sidebar-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 24px;
        right: 24px;
        height: 2px;
        background: var(--gradient-primary);
        border-radius: 1px;
        opacity: 0.6;
    }

    .role-indicator {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 4px 0;
    }

    .role-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        position: relative;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
    }

    .role-icon:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .role-icon.admin {
        background: var(--gradient-primary);
    }

    .role-icon.manager {
        background: var(--gradient-secondary);
    }

    .role-icon.testeur {
        background: var(--gradient-accent);
    }

    .role-icon::before {
        content: '';
        position: absolute;
        inset: -3px;
        background: var(--gradient-light);
        border-radius: calc(var(--border-radius) + 3px);
        z-index: -1;
        opacity: 0.5;
    }

    .role-text h6 {
        margin: 0 0 4px 0;
        font-weight: 700;
        color: var(--text-primary);
        font-size: 17px;
        letter-spacing: -0.025em;
    }

    .role-text span {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 0.025em;
    }

    .sidebar-nav {
        padding: 12px 0 24px 0;
    }

    .nav-item {
        margin: 0 16px 6px 16px;
        position: relative;
    }

    .nav-link-modern {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        color: var(--text-primary);
        text-decoration: none;
        border-radius: var(--border-radius);
        transition: var(--transition);
        position: relative;
        font-weight: 500;
        font-size: 14px;
        overflow: hidden;
        background: transparent;
        border: 1px solid transparent;
        letter-spacing: 0.025em;
    }

    .nav-link-modern::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 0;
        background: var(--gradient-primary);
        transition: var(--transition);
        border-radius: var(--border-radius);
        z-index: -1;
    }

    .nav-link-modern::after {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--bg-hover);
        border-radius: var(--border-radius);
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .nav-link-modern:hover {
        color: var(--text-primary);
        text-decoration: none;
        transform: translateX(8px);
        box-shadow: var(--shadow-md);
        border-color: var(--border-light);
    }

    .nav-link-modern:hover::after {
        opacity: 1;
    }

    .nav-link-modern:hover::before {
        width: 4px;
    }

    .nav-link-modern:hover .nav-icon {
        color: var(--primary-color);
    }

    .nav-link-modern.active {
        background: var(--gradient-primary);
        color: white;
        transform: translateX(8px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-light);
    }

    .nav-link-modern.active::before {
        width: 4px;
        background: rgba(255, 255, 255, 0.3);
    }

    .nav-link-modern.active .nav-arrow {
        opacity: 1;
        color: rgba(255, 255, 255, 0.9);
    }

    .nav-link-modern.active .nav-icon {
        color: white;
    }

    .nav-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        font-size: 16px;
        transition: var(--transition);
        color: var(--text-secondary);
        flex-shrink: 0;
    }

    .nav-link-modern:hover .nav-icon {
        transform: scale(1.1);
    }

    .nav-arrow {
        margin-left: auto;
        opacity: 0;
        transition: var(--transition);
        font-size: 12px;
        color: var(--text-muted);
        flex-shrink: 0;
    }

    .nav-link-modern:hover .nav-arrow {
        opacity: 0.7;
        transform: translateX(4px);
    }

    .nav-badge {
        margin-left: auto;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .badge-count {
        background: var(--gradient-secondary);
        color: white;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        min-width: 24px;
        text-align: center;
        box-shadow: var(--shadow-sm);
        border: 2px solid var(--bg-white);
    }

    .badge-new {
        background: var(--gradient-accent);
        color: white;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: var(--shadow-sm);
        border: 2px solid var(--bg-white);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.8;
        }
    }

    .nav-divider {
        margin: 24px 16px 16px;
        padding: 0 20px;
        position: relative;
    }

    .nav-divider::before {
        content: '';
        position: absolute;
        top: 0;
        left: 20px;
        right: 20px;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--border-light), transparent);
    }

    .nav-divider span {
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 12px;
        display: block;
    }

    .sidebar-footer {
        margin-top: auto;
        padding: 24px;
        background: var(--bg-light);
        border-top: 1px solid var(--border-subtle);
        position: relative;
    }

    .footer-gradient {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--gradient-primary);
    }

    .version-info {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 500;
    }

    .version-info i {
        color: var(--text-secondary);
        opacity: 0.8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar-modern {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            width: 280px;
            z-index: 1050;/* Plus élevé sur mobile */
        }

        .sidebar-modern.show {
            transform: translateX(0);
        }
    }

    /* Animations améliorées */
    @keyframes slideInLeft {
        from {
            transform: translateX(-30px);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes fadeInUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .nav-item {
        animation: slideInLeft 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-item:nth-child(1) {
        animation-delay: 0.05s;
    }

    .nav-item:nth-child(2) {
        animation-delay: 0.1s;
    }

    .nav-item:nth-child(3) {
        animation-delay: 0.15s;
    }

    .nav-item:nth-child(4) {
        animation-delay: 0.2s;
    }

    .nav-item:nth-child(5) {
        animation-delay: 0.25s;
    }

    .nav-item:nth-child(6) {
        animation-delay: 0.3s;
    }

    .nav-item:nth-child(7) {
        animation-delay: 0.35s;
    }

    .nav-item:nth-child(8) {
        animation-delay: 0.4s;
    }

    .nav-item:nth-child(9) {
        animation-delay: 0.45s;
    }

    .nav-item:nth-child(10) {
        animation-delay: 0.5s;
    }

    .role-indicator {
        animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Effets de focus et d'accessibilité */
    .nav-link-modern:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }

    .nav-link-modern:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Amélioration des interactions */
    .nav-item:hover~.nav-item .nav-link-modern {
        opacity: 0.5;
        transform: translateX(0);
    }

    .nav-item:hover .nav-link-modern {
        opacity: 1 !important;
        transform: translateX(8px) !important;
    }

    /* États spéciaux */
    .nav-link-modern.disabled {
        opacity: 0.5;
        pointer-events: none;
        cursor: not-allowed;
    }

    .nav-link-modern.loading {
        position: relative;
        overflow: hidden;
    }

    .nav-link-modern.loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: shimmer 1.5s infinite;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    /* Améliorations supplémentaires */
    .nav-link-modern span {
        position: relative;
        z-index: 1;
    }

    .sidebar-modern {
        --sidebar-width: 280px;
        width: var(--sidebar-width);
    }

    /* Micro-interactions */
    .nav-link-modern:active {
        transform: translateX(6px) scale(0.98);
    }

    .role-icon:active {
        transform: translateY(-1px) scale(0.95);
    }

    /* Thème adaptatif selon l'heure */
    @media (prefers-color-scheme: light) {
        .sidebar-modern {
            background: rgba(255, 255, 255, 0.95);
        }
    }

    /* Optimisations de performance */
    .nav-link-modern {
        will-change: transform, box-shadow;
    }

    .nav-icon {
        will-change: transform, color;
    }

    .role-icon {
        will-change: transform, box-shadow;
    }
</style>
