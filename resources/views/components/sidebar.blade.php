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
                <li class="nav-item">
                    <a class="nav-link-modern {{ request()->routeIs('test-scenarios*') ? 'active' : '' }}"
                        href="{{ route('admin.scenarios.index') }}">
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
                            <i class="fas fa-download"></i>
                        </div>
                        <span>Export</span>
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
        --primary-color: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --primary-light: linear-gradient(135deg, #051897 0%, #5e017d 100%);
        --primary-dark: #1d4ed8;
        --secondary-color: #64748b;
        --accent-color: #10b981;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --text-muted: #94a3b8;
        --bg-white: #ffffff;
        --bg-light: #f8fafc;
        --bg-hover: #f1f5f9;
        --border-color: #e2e8f0;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --border-radius: 8px;
        --transition: all 0.2s ease-in-out;
    }

    /* Sidebar principale */
    .sidebar-modern {
        background: var(--bg-white);
        border-right: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        overflow-y: auto;
        transition: var(--transition);
        z-index: 1040;
        width: 260px;
    }

    .sidebar-modern::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-modern::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-modern::-webkit-scrollbar-thumb {
        background: var(--border-color);
        border-radius: 2px;
    }

    .sidebar-modern::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    /* Header de la sidebar */
    .sidebar-header {
        padding: 20px;
        border-bottom: 1px solid var(--border-color);
        background: var(--bg-white);
    }

    /* Logo dans la sidebar */
    .sidebar-logo {
        margin-bottom: 20px;
    }

    .logo-link {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: var(--text-primary);
        transition: var(--transition);
    }

    .logo-link:hover {
        color: var(--text-primary);
        text-decoration: none;
    }

    .brand-icon {
        background: var(--primary-color);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.8rem;
    }

    .brand-text {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
    }

    /* Role indicator */
    .role-indicator {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .role-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    .role-icon.admin {
        background: var(--primary-color);
    }

    .role-icon.manager {
        background: var(--secondary-color);
    }

    .role-icon.testeur {
        background: var(--accent-color);
    }

    .role-text h6 {
        margin: 0 0 2px 0;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 15px;
    }

    .role-text span {
        color: var(--text-secondary);
        font-size: 12px;
    }

    /* Navigation */
    .sidebar-nav {
        padding: 16px 0;
    }

    .nav-item {
        margin: 0 12px 4px 12px;
    }

    .nav-link-modern {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: var(--border-radius);
        transition: var(--transition);
        font-weight: 500;
        font-size: 14px;
    }

    .nav-link-modern:hover {
        color: var(--text-primary);
        background: var(--bg-hover);
        text-decoration: none;
    }

    .nav-link-modern.active {
        background: var(--primary-color);
        color: white;
    }

    .nav-link-modern.active:hover {
        background: var(--primary-light);
        color: white;
    }

    .nav-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 16px;
        color: inherit;
        flex-shrink: 0;
    }

    .nav-link-modern span {
        flex: 1;
    }

    .nav-arrow {
        margin-left: auto;
        font-size: 12px;
        color: var(--text-muted);
        opacity: 0;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .nav-link-modern:hover .nav-arrow {
        opacity: 1;
    }

    .nav-badge {
        margin-left: auto;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .badge-count {
        background: var(--secondary-color);
        color: white;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 11px;
        font-weight: 600;
        min-width: 18px;
        text-align: center;
    }

    .badge-new {
        background: var(--accent-color);
        color: white;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar-modern {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 1050;
        }

        .sidebar-modern.show {
            transform: translateX(0);
        }
    }

    /* Focus states */
    .nav-link-modern:focus {
        outline: none;
        box-shadow: 0 0 0 2px var(--primary-color);
    }

    .logo-link:focus {
        outline: none;
        box-shadow: 0 0 0 2px var(--primary-color);
        border-radius: var(--border-radius);
    }

    /* Amélioration des transitions */
    .nav-link-modern {
        position: relative;
        overflow: hidden;
    }

    .nav-link-modern::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 0;
        background: var(--primary-color);
        transition: var(--transition);
        z-index: -1;
    }

    .nav-link-modern:hover::before {
        width: 3px;
    }

    .nav-link-modern.active::before {
        width: 3px;
        background: rgba(255, 255, 255, 0.3);
    }
</style>
