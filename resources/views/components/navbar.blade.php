{{-- resources/views/components/navbar.blade.php --}}
<nav class="bg-white border-b border-slate-200 shadow-sm fixed top-0 left-0 right-0 z-30 h-16">
    <div class="flex items-center justify-between h-full">

        {{-- Left side - Mobile toggle button with sidebar spacing --}}
        <div class="pl-64 flex items-center">
            <button
                class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>

        {{-- Right side navigation --}}
        <div class="flex items-center space-x-2 pr-6">
            @if (auth()->user()->role === 'testeur' || auth()->user()->role === 'manager')
                {{-- Notifications Dropdown --}}
                <div class="relative">
                    <button
                        class="relative p-2 rounded-full hover:bg-slate-100 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-slate-500"
                        onclick="toggleDropdown('notificationDropdown')">
                        <i class="fas fa-bell"></i>
                        {{-- Notification badge --}}
                        @if (($notificationCount ?? 0) > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold border-2 border-white">
                                {{ $notificationCount }}
                            </span>
                        @endif
                    </button>

                    {{-- Notifications dropdown --}}
                    <div id="notificationDropdown"
                        class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                        {{-- Header --}}
                        <div class="px-4 py-3 border-b border-slate-200">
                            <div class="flex items-center text-sm font-semibold text-slate-900">
                                <i class="fas fa-bell"></i>
                                Notifications
                            </div>
                        </div>

                        {{-- Notifications based on role --}}
                        @if (auth()->user()->role === 'manager')
                            <a href="#"
                                class="flex items-center px-4 py-3 hover:bg-slate-50 transition-colors duration-200">
                                <div class="flex items-center justify-center w-8 h-8 bg-green-100 rounded-full mr-3">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-slate-900">Nouveau résultat de test</p>
                                    <p class="text-xs text-slate-500">Il y a 2 minutes</p>
                                </div>
                            </a>
                            <a href="#"
                                class="flex items-center px-4 py-3 hover:bg-slate-50 transition-colors duration-200">
                                <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full mr-3">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-slate-900">Testeur assigné au projet</p>
                                    <p class="text-xs text-slate-500">Il y a 5 minutes</p>
                                </div>
                            </a>
                        @elseif(auth()->user()->role === 'testeur')
                            <a href="#"
                                class="flex items-center px-4 py-3 hover:bg-slate-50 transition-colors duration-200">
                                <div class="flex items-center justify-center w-8 h-8 bg-yellow-100 rounded-full mr-3">
                                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-slate-900">Nouveau scénario assigné</p>
                                    <p class="text-xs text-slate-500">Il y a 10 minutes</p>
                                </div>
                            </a>
                            <a href="#"
                                class="flex items-center px-4 py-3 hover:bg-slate-50 transition-colors duration-200">
                                <div class="flex items-center justify-center w-8 h-8 bg-red-100 rounded-full mr-3">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L5.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-slate-900">Test urgent à exécuter</p>
                                    <p class="text-xs text-slate-500">Il y a 15 minutes</p>
                                </div>
                            </a>
                        @endif

                        {{-- View all notifications --}}
                        <div class="border-t border-slate-200 mt-1">
                            <a href="#"
                                class="block px-4 py-3 text-center text-sm text-blue-600 hover:bg-slate-50 transition-colors duration-200 font-medium">
                                Voir toutes les notifications
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- User Profile Dropdown --}}
            <div class="relative">
                <button
                    class="flex items-center space-x-3 p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200 focus:outline-none focus:ring-2 "
                    onclick="toggleDropdown('profileDropdown')">
                    {{-- Avatar --}}
                    <div
                        class="w-8 h-8 bg-gradient-to-r from-blue-800 to-purple-800 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    {{-- User info --}}
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                    {{-- Dropdown arrow --}}
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                {{-- Profile dropdown --}}
                <div id="profileDropdown"
                    class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                    {{-- Header --}}
                    <div class="px-4 py-3 border-b border-slate-200">
                        <div class="flex items-center text-sm font-semibold text-slate-900">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Mon compte
                        </div>
                    </div>

                    {{-- Profile link --}}
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Mon profil
                    </a>

                    {{-- Divider --}}
                    <div class="border-t border-slate-200 my-1"></div>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- JavaScript for dropdown functionality --}}
<script>
    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const isHidden = dropdown.classList.contains('hidden');

        // Close all other dropdowns
        document.querySelectorAll('[id$="Dropdown"]').forEach(d => {
            if (d.id !== dropdownId) {
                d.classList.add('hidden');
            }
        });

        // Toggle current dropdown
        if (isHidden) {
            dropdown.classList.remove('hidden');
        } else {
            dropdown.classList.add('hidden');
        }
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        const dropdowns = document.querySelectorAll('[id$="Dropdown"]');
        const buttons = document.querySelectorAll('[onclick*="toggleDropdown"]');

        let clickedInsideDropdown = false;
        let clickedButton = false;

        // Check if clicked inside any dropdown
        dropdowns.forEach(dropdown => {
            if (dropdown.contains(event.target)) {
                clickedInsideDropdown = true;
            }
        });

        // Check if clicked on any dropdown button
        buttons.forEach(button => {
            if (button.contains(event.target)) {
                clickedButton = true;
            }
        });

        // Close all dropdowns if clicked outside
        if (!clickedInsideDropdown && !clickedButton) {
            dropdowns.forEach(dropdown => {
                dropdown.classList.add('hidden');
            });
        }
    });

    // Close dropdowns on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('[id$="Dropdown"]').forEach(dropdown => {
                dropdown.classList.add('hidden');
            });
        }
    });
</script>
