{{-- resources/views/components/sidebar.blade.php --}}
<div class="fixed top-0 left-0 h-screen w-64 bg-white border-r border-slate-200 shadow-sm overflow-y-auto z-40">
    <!-- Sidebar Header -->
    <div class="p-5 border-b border-slate-200 bg-white">
        <!-- Logo -->
        <div class="mb-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-slate-900 hover:text-slate-900 no-underline group">
                <div class="text-2xl bg-gradient-to-r from-blue-800 to-purple-800 bg-clip-text text-transparent">
                    <i class="fas fa-vial"></i>
                </div>
                <span class="text-lg font-bold text-slate-900">QA-ScenarioHub</span>
            </a>
        </div>
        
        <!-- Role Indicator -->
        <div class="flex items-center gap-3">
            @if (auth()->user()->role === 'admin')
                <div class="w-11 h-11 rounded-lg bg-gradient-to-r from-blue-800 to-purple-800 flex items-center justify-center text-white text-lg">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h6 class="text-sm font-semibold text-slate-900 mb-0">Administration</h6>
                    <span class="text-xs text-slate-500">Contrôle total</span>
                </div>
            @elseif(auth()->user()->role === 'manager')
                <div class="w-11 h-11 rounded-lg bg-slate-500 flex items-center justify-center text-white text-lg">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <h6 class="text-sm font-semibold text-slate-900 mb-0">Manager</h6>
                    <span class="text-xs text-slate-500">Gestion de projets</span>
                </div>
            @else
                <div class="w-11 h-11 rounded-lg bg-emerald-500 flex items-center justify-center text-white text-lg">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <h6 class="text-sm font-semibold text-slate-900 mb-0">Testeur</h6>
                    <span class="text-xs text-slate-500">Exécution de tests</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Navigation -->
    <nav class="py-4">
        <ul class="space-y-1 px-3">
            {{-- Navigation pour Admin --}}
            @if (auth()->user()->role === 'admin')
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('admin.dashboard') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <span class="flex-1">Tableau de bord</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-80' }}"
                        href="{{ route('admin.users.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="flex-1">Utilisateurs</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.projects.*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-80' }}" 
                        href="{{ route('admin.projects.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <span class="flex-1">Tous les projets</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.scenarios.*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('admin.scenarios.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-vial"></i>
                        </div>
                        <span class="flex-1">Scénarios de test</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.campaigns.*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('test-campaigns.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span class="flex-1">Campagnes de test</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.results*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('testeur.results.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span class="flex-1">Résultats</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-download"></i>
                        </div>
                        <span class="flex-1">Export</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                {{-- Navigation pour Manager --}}
            @elseif(auth()->user()->role === 'manager')
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('manager.dashboard') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('manager.dashboard') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-home"></i>
                        </div>
                        <span class="flex-1">Tableau de bord</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span class="flex-1">Créer un projet</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('projects.index') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('projects.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-folder"></i>
                        </div>
                        <span class="flex-1">Mes projets</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('test-scenarios*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('test-scenarios.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-vial"></i>
                        </div>
                        <span class="flex-1">Scénarios de test</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('manager.testers*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('manager.testers.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="flex-1">Gérer les testeurs</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('test-campaigns*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('test-campaigns.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span class="flex-1">Campagnes de test</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-bell"></i>
                        </div>
                        <span class="flex-1">Notifications</span>
                        <div class="ml-auto">
                            <span class="inline-flex items-center justify-center w-5 h-5 bg-slate-500 text-white rounded-full text-xs font-semibold"></span>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-robot"></i>
                        </div>
                        <span class="flex-1">Assistant AI</span>
                        <div class="ml-auto">
                            <span class="inline-flex items-center px-2 py-1 bg-emerald-500 text-white rounded-full text-xs font-semibold uppercase">Nouveau</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-download"></i>
                        </div>
                        <span class="flex-1">Export</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                {{-- Navigation pour Testeur --}}
            @else
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('testeur.dashboard') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('testeur.dashboard') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-home"></i>
                        </div>
                        <span class="flex-1">Tableau de bord</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('testeur.projects*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('testeur.projects.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <span class="flex-1">Projets assignés</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('testeur.scenarios*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('testeur.scenarios.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <span class="flex-1">Mes scénarios</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('testeur.execute*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('testeur.execute.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <span class="flex-1">Exécuter un test</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('testeur.results*') ? 'bg-gradient-to-r from-blue-800 to-purple-800 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}"
                        href="{{ route('testeur.results.index') }}">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <span class="flex-1">Résultats</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>

                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-bell"></i>
                        </div>
                        <span class="flex-1">Notifications</span>
                        <div class="ml-auto">
                            <span class="inline-flex items-center justify-center w-5 h-5 bg-slate-500 text-white rounded-full text-xs font-semibold"></span>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-robot"></i>
                        </div>
                        <span class="flex-1">Assistant AI</span>
                        <div class="ml-auto">
                            <span class="inline-flex items-center px-2 py-1 bg-emerald-500 text-white rounded-full text-xs font-semibold uppercase">Nouveau</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a class="group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-slate-500 hover:text-slate-900 hover:bg-slate-50" href="#">
                        <div class="w-5 h-5 mr-3 flex items-center justify-center">
                            <i class="fas fa-download"></i>
                        </div>
                        <span class="flex-1">Export</span>
                        <div class="ml-auto text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
</div>

<!-- Responsive sidebar overlay for mobile -->
<div class="fixed inset-0 bg-gray-600 bg-opacity-75 transition-opacity lg:hidden hidden" id="sidebar-overlay"></div>