{{-- resources/views/components/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-glass shadow-lg">
    <div class="container-fluid">
        {{-- Logo et nom de l'application --}}
        <a class="navbar-brand d-flex align-items-center brand-hover" href="{{ route('dashboard') }}">
            <div class="brand-icon">
                <i class="fas fa-vial"></i>
            </div>
            <span class="brand-text">QA-ScenarioHub</span>
        </a>

        {{-- Bouton toggle pour mobile --}}
        <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- Partie droite de la navbar --}}
            <ul class="navbar-nav ms-auto">
                {{-- Notifications --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle position-relative nav-icon-hover" href="#"
                        id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                        <div class="notification-wrapper">
                            <i class="fas fa-bell"></i>
                            {{-- Badge de notification --}}
                            <span class="notification-badge">
                                {{ $notificationCount ?? 0 }}
                            </span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                        <li>
                            <div class="dropdown-header-custom">
                                <i class="fas fa-bell me-2"></i>
                                Notifications
                            </div>
                        </li>
                        {{-- Notifications selon le rôle --}}
                        @if (auth()->user()->role === 'manager')
                            <li><a class="dropdown-item custom-dropdown-item" href="#">
                                    <div class="notification-item">
                                        <i class="fas fa-check-circle text-success"></i>
                                        <span>Nouveau résultat de test</span>
                                    </div>
                                </a></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="#">
                                    <div class="notification-item">
                                        <i class="fas fa-user-plus text-info"></i>
                                        <span>Testeur assigné au projet</span>
                                    </div>
                                </a></li>
                        @elseif(auth()->user()->role === 'testeur')
                            <li><a class="dropdown-item custom-dropdown-item" href="#">
                                    <div class="notification-item">
                                        <i class="fas fa-clipboard-list text-warning"></i>
                                        <span>Nouveau scénario assigné</span>
                                    </div>
                                </a></li>
                            <li><a class="dropdown-item custom-dropdown-item" href="#">
                                    <div class="notification-item">
                                        <i class="fas fa-exclamation-triangle text-danger"></i>
                                        <span>Test urgent à exécuter</span>
                                    </div>
                                </a></li>
                        @endif
                        <li>
                            <hr class="dropdown-divider custom-divider">
                        </li>
                        <li><a class="dropdown-item custom-dropdown-item text-center view-all" href="#">
                                Voir toutes les notifications
                            </a></li>
                    </ul>
                </li>

                {{-- Profil utilisateur --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center profile-link" href="#"
                        id="profileDropdown" role="button" data-bs-toggle="dropdown">
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="profile-info">
                            <span class="profile-name">{{ auth()->user()->name }}</span>
                            <small class="profile-role">{{ ucfirst(auth()->user()->role) }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                        <li>
                            <div class="dropdown-header-custom">
                                <i class="fas fa-user-circle me-2"></i>
                                Mon compte
                            </div>
                        </li>
                        <li><a class="dropdown-item custom-dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-cog me-2"></i>Mon profil
                            </a></li>

                        <li>
                            <hr class="dropdown-divider custom-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item custom-dropdown-item logout-btn">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Navbar Moderne - QA-ScenarioHub */
    :root {
        --primary-color: #4f46e5;
        --primary-light: #6366f1;
        --secondary-color: #06b6d4;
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

    /* Navbar principale */
    .navbar-glass {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border-light);
        box-shadow: var(--shadow-lg);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        height: 76px;
        transition: var(--transition);
    }

    .navbar-glass::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(180deg,
                rgba(255, 255, 255, 0.9) 0%,
                rgba(248, 250, 252, 0.8) 100%);
        z-index: -1;
        pointer-events: none;
    }

    .navbar-glass::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--gradient-primary);
        opacity: 0.6;
    }

    .navbar-glass .container-fluid {
        padding: 0 32px;
        height: 100%;
        display: flex;
        align-items: center;
    }

    /* Brand/Logo */
    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
        color: var(--text-primary);
        font-weight: 700;
        font-size: 20px;
        letter-spacing: -0.025em;
        transition: var(--transition);
        padding: 12px 0;
        position: relative;
        overflow: hidden;
    }

    .navbar-brand::before {
        content: '';
        position: absolute;
        inset: -8px;
        background: var(--gradient-light);
        border-radius: var(--border-radius);
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .brand-icon i {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.6rem;
    }

    .brand-text {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark) !important;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .navbar-brand:hover {
    transform: translatey(-1px);
}

    /* Toggle button pour mobile */
    .custom-toggler {
        border: none;
        background: transparent;
        padding: 8px;
        border-radius: var(--border-radius-sm);
        transition: var(--transition);
        position: relative;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-toggler:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }

    .custom-toggler:hover {
        background: var(--bg-hover);
        transform: scale(1.05);
    }

    .navbar-toggler-icon {
        background-image: none;
        width: 24px;
        height: 18px;
        position: relative;
        transition: var(--transition);
    }

    .navbar-toggler-icon::before,
    .navbar-toggler-icon::after,
    .navbar-toggler-icon {
        background: var(--text-primary);
        height: 2px;
        border-radius: 1px;
        transition: var(--transition);
    }

    .navbar-toggler-icon::before,
    .navbar-toggler-icon::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
    }

    .navbar-toggler-icon::before {
        top: -8px;
    }

    .navbar-toggler-icon::after {
        bottom: -8px;
    }

    .custom-toggler:hover .navbar-toggler-icon,
    .custom-toggler:hover .navbar-toggler-icon::before,
    .custom-toggler:hover .navbar-toggler-icon::after {
        background: var(--primary-color);
    }

    /* Navigation items */
    .navbar-nav {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: var(--border-radius);
        transition: var(--transition);
        font-weight: 500;
        font-size: 14px;
        position: relative;
        overflow: hidden;
        background: transparent;
        border: 1px solid transparent;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--bg-hover);
        border-radius: var(--border-radius);
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .nav-link:hover {
        color: var(--text-primary);
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--border-light);
    }

    .nav-link:hover::before {
        opacity: 1;
    }

    /* Notifications */
    .nav-icon-hover {
        position: relative;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        background: transparent;
        border: 1px solid transparent;
    }

    .nav-icon-hover::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--bg-hover);
        border-radius: 50%;
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .nav-icon-hover:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--border-light);
    }

    .nav-icon-hover:hover::before {
        opacity: 1;
    }

    .notification-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .notification-wrapper i {
        font-size: 18px;
        color: var(--text-secondary);
        transition: var(--transition);
    }

    .nav-icon-hover:hover .notification-wrapper i {
        color: var(--primary-color);
        transform: scale(1.1);
    }

    .notification-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: var(--gradient-accent);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
        box-shadow: var(--shadow-sm);
        border: 2px solid var(--bg-white);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.8;
            transform: scale(1.05);
        }
    }

    /* Profil utilisateur */
    .profile-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 16px;
        border-radius: var(--border-radius);
        transition: var(--transition);
        color: var(--text-primary);
        text-decoration: none;
        border: 1px solid transparent;
        background: transparent;
        position: relative;
        overflow: hidden;
    }

    .profile-link::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--bg-hover);
        border-radius: var(--border-radius);
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .profile-link:hover {
        color: var(--text-primary);
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--border-light);
    }

    .profile-link:hover::before {
        opacity: 1;
    }

    .profile-avatar {
        width: 40px;
        height: 40px;
        background: var(--gradient-secondary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        position: relative;
        flex-shrink: 0;
    }

    .profile-avatar::before {
        content: '';
        position: absolute;
        inset: -2px;
        background: var(--gradient-light);
        border-radius: 50%;
        z-index: -1;
        opacity: 0.5;
    }

    .profile-link:hover .profile-avatar {
        transform: scale(1.1);
        box-shadow: var(--shadow-md);
    }

    .profile-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
    }

    .profile-name {
        font-weight: 600;
        font-size: 14px;
        color: var(--text-primary);
        line-height: 1.2;
    }

    .profile-role {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 500;
        line-height: 1.2;
    }

    /* Dropdowns */
    .custom-dropdown {
        background: var(--bg-white);
        border: 1px solid var(--border-light);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-xl);
        padding: 8px 0;
        margin-top: 8px;
        min-width: 280px;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        animation: fadeInDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-header-custom {
        padding: 12px 20px 8px;
        color: var(--text-primary);
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid var(--border-subtle);
        margin-bottom: 8px;
        letter-spacing: -0.025em;
    }

    .custom-dropdown-item {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: var(--text-secondary);
        text-decoration: none;
        transition: var(--transition);
        font-size: 14px;
        font-weight: 500;
        border: none;
        background: transparent;
        width: 100%;
        text-align: left;
        position: relative;
        overflow: hidden;
    }

    .custom-dropdown-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 0;
        background: var(--gradient-primary);
        transition: var(--transition);
        z-index: -1;
    }

    .custom-dropdown-item::after {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--bg-hover);
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .custom-dropdown-item:hover {
        color: var(--text-primary);
        text-decoration: none;
        transform: translateX(8px);
    }

    .custom-dropdown-item:hover::before {
        width: 4px;
    }

    .custom-dropdown-item:hover::after {
        opacity: 1;
    }

    .custom-dropdown-item:hover i {
        color: var(--primary-color);
        transform: scale(1.1);
    }

    .custom-dropdown-item i {
        margin-right: 12px;
        width: 18px;
        text-align: center;
        transition: var(--transition);
    }

    .notification-item {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .notification-item i {
        font-size: 16px;
        margin: 0;
        width: 20px;
        text-align: center;
    }

    .notification-item span {
        flex: 1;
        font-size: 13px;
        line-height: 1.4;
    }

    .custom-divider {
        border-top: 1px solid var(--border-subtle);
        margin: 8px 0;
    }

    .view-all {
        color: var(--primary-color) !important;
        font-weight: 600;
        justify-content: center;
        text-align: center;
    }

    .view-all:hover {
        color: var(--primary-light) !important;
    }

    .logout-btn {
        color: #dc2626 !important;
        border: none;
        cursor: pointer;
    }

    .logout-btn:hover {
        color: #b91c1c !important;
        background: rgba(220, 38, 38, 0.1);
    }

    .logout-btn:hover::before {
        background: #dc2626;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .navbar-glass .container-fluid {
            padding: 0 16px;
        }

        .brand-text {
            font-size: 18px;
        }

        .profile-info {
            display: none;
        }

        .custom-dropdown {
            min-width: 250px;
        }
    }

    @media (max-width: 576px) {
        .navbar-glass .container-fluid {
            padding: 0 12px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .brand-text {
            font-size: 16px;
        }

        .custom-dropdown {
            min-width: 220px;
        }
    }

    /* Améliorations d'accessibilité */
    .nav-link:focus,
    .custom-dropdown-item:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }

    .nav-link:focus-visible,
    .custom-dropdown-item:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Animations d'entrée */
    .navbar-nav .nav-item {
        animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .navbar-nav .nav-item:nth-child(1) {
        animation-delay: 0.1s;
    }

    .navbar-nav .nav-item:nth-child(2) {
        animation-delay: 0.2s;
    }

    .navbar-nav .nav-item:nth-child(3) {
        animation-delay: 0.3s;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Effets de performance */
    .navbar-glass,
    .nav-link,
    .custom-dropdown-item,
    .brand-icon,
    .profile-avatar {
        will-change: transform, box-shadow;
    }

    /* Thème sombre adaptatif */
    @media (prefers-color-scheme: dark) {
        .navbar-glass {
            background: rgba(15, 23, 42, 0.95);
            border-bottom-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-glass::before {
            background: linear-gradient(180deg,
                    rgba(15, 23, 42, 0.9) 0%,
                    rgba(30, 41, 59, 0.8) 100%);
        }
    }
</style>
