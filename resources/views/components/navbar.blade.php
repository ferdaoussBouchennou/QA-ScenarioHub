{{-- resources/views/components/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-glass shadow-lg">
    <div class="container-fluid">


        {{-- Bouton toggle pour mobile --}}
        <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- Partie droite de la navbar --}}
            <ul class="navbar-nav ms-auto">
                @if(auth()->user()->role === 'testeur' || auth()->user()->role==='manager')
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
                @endif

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
    --primary-color: #2563eb;
    --primary-light: #3b82f6;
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

/* Navbar principale */
.navbar-glass {
    background: var(--bg-white);
    border-bottom: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
    height: 68px;
    transition: var(--transition);
}

.navbar-glass .container-fluid {
    padding-left: 260px;
    padding-right: 24px;
    height: 100%;
    display: flex;
    align-items: center;
}

/* Toggle button pour mobile */
.custom-toggler {
    border: none;
    background: transparent;
    padding: 8px;
    border-radius: var(--border-radius);
    transition: var(--transition);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.custom-toggler:hover {
    background: var(--bg-hover);
}

.custom-toggler:focus {
    outline: none;
    box-shadow: 0 0 0 2px var(--primary-color);
}

.navbar-toggler-icon {
    background-image: none;
    width: 20px;
    height: 2px;
    background: var(--text-primary);
    border-radius: 1px;
    position: relative;
    transition: var(--transition);
}

.navbar-toggler-icon::before,
.navbar-toggler-icon::after {
    content: '';
    position: absolute;
    left: 0;
    width: 20px;
    height: 2px;
    background: var(--text-primary);
    border-radius: 1px;
    transition: var(--transition);
}

.navbar-toggler-icon::before {
    top: -6px;
}

.navbar-toggler-icon::after {
    bottom: -6px;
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
    padding: 8px 12px;
    color: var(--text-secondary);
    text-decoration: none;
    border-radius: var(--border-radius);
    transition: var(--transition);
    font-weight: 500;
    font-size: 14px;
}

.nav-link:hover {
    color: var(--text-primary);
    background: var(--bg-hover);
    text-decoration: none;
}

/* Notifications */
.nav-icon-hover {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    background: transparent;
    position: relative;
}

.nav-icon-hover:hover {
    background: var(--bg-hover);
}

.notification-wrapper {
    position: relative;
}

.notification-wrapper i {
    font-size: 18px;
    color: var(--text-secondary);
    transition: var(--transition);
}

.nav-icon-hover:hover .notification-wrapper i {
    color: var(--primary-color);
}

.notification-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #dc2626;
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 600;
    border: 2px solid var(--bg-white);
}

/* Profil utilisateur */
.profile-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 6px 12px;
    border-radius: var(--border-radius);
    transition: var(--transition);
    color: var(--text-primary);
    text-decoration: none;
}

.profile-link:hover {
    background: var(--bg-hover);
    color: var(--text-primary);
    text-decoration: none;
}

.profile-avatar {
    width: 36px;
    height: 36px;
    background: var(--primary-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
    flex-shrink: 0;
}

.profile-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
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
    line-height: 1.2;
}

/* Dropdowns */
.custom-dropdown {
    background: var(--bg-white);
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    padding: 4px 0;
    margin-top: 4px;
    min-width: 240px;
}

.dropdown-header-custom {
    padding: 12px 16px 8px;
    color: var(--text-primary);
    font-weight: 600;
    font-size: 13px;
    display: flex;
    align-items: center;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 4px;
}

.custom-dropdown-item {
    display: flex;
    align-items: center;
    padding: 10px 16px;
    color: var(--text-secondary);
    text-decoration: none;
    transition: var(--transition);
    font-size: 14px;
    border: none;
    background: transparent;
    width: 100%;
    text-align: left;
}

.custom-dropdown-item:hover {
    color: var(--text-primary);
    background: var(--bg-hover);
    text-decoration: none;
}

.custom-dropdown-item i {
    margin-right: 10px;
    width: 16px;
    text-align: center;
    transition: var(--transition);
}

.custom-dropdown-item:hover i {
    color: var(--primary-color);
}

.notification-item {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}

.notification-item span {
    flex: 1;
    font-size: 13px;
}

.custom-divider {
    border-top: 1px solid var(--border-color);
    margin: 4px 0;
}

.view-all {
    color: var(--primary-color) !important;
    font-weight: 600;
    justify-content: center;
    text-align: center;
}

.logout-btn {
    color: #dc2626 !important;
    cursor: pointer;
}

.logout-btn:hover {
    color: #b91c1c !important;
    background: rgba(220, 38, 38, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .navbar-glass .container-fluid {
        padding-left: 16px;
    }

    .profile-info {
        display: none;
    }

    .custom-dropdown {
        min-width: 200px;
    }
}

/* Focus states */
.nav-link:focus,
.custom-dropdown-item:focus {
    outline: none;
    box-shadow: 0 0 0 2px var(--primary-color);
}
</style>
