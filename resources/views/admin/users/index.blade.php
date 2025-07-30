<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête modifié --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-5">
                    <i class="fas fa-users-cog mr-2 text-blue-800"></i>
                    Gestion des utilisateurs
                </h1>
                <a href="{{ route('admin.users.create') }}"
                    class="bg-gradient-to-r from-blue-800 to-purple-800 hover:from-blue-700 hover:to-purple-700 text-white font-medium px-4 py-2 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center text-sm">
                    <i class="fas fa-user-plus mr-1"></i>
                    Nouvel utilisateur
                </a>
            </div>

            {{-- Statistiques compactes --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total utilisateurs -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-blue-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total utilisateurs</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</div>
                </div>

                <!-- Nouveaux ce mois -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-purple-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Nouveaux ce mois</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $newUsers }}</div>
                </div>

                <!-- Managers -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-cyan-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Managers</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-tie text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $managerCount }}</div>
                </div>

                <!-- Testeurs Juniors -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-indigo-500 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Testeurs Juniors</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-graduate text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $juniorCount }}</div>
                </div>
            </div>

            {{-- Barre de recherche et filtres compacte --}}
            <div
                class="bg-white rounded-lg shadow-md border border-gray-200 mb-6 hover:shadow-lg transition-shadow duration-200">
                <div class="p-4">
                    <form action="{{ route('admin.users.index') }}" method="GET"
                        class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-5">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                    placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <select name="role"
                                class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                <option value="">Tous les rôles</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateur
                                </option>
                                <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager
                                </option>
                                <option value="testeur_junior"
                                    {{ request('role') == 'testeur_junior' ? 'selected' : '' }}>Testeur Junior</option>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <select name="status"
                                class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                    Inactif</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 bg-blue-800 hover:bg-blue-600 text-white font-medium px-3 py-2 text-sm rounded-md transition-colors duration-200 flex items-center justify-center">
                                    <i class="fas fa-filter mr-1 text-xs"></i>
                                    Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'role', 'status']))
                                    <a href="{{ route('admin.users.index') }}"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-2 py-2 text-sm rounded-md transition-colors duration-200 flex items-center justify-center">
                                        <i class="fas fa-times text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des utilisateurs --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list-ul mr-3 text-blue-600"></i>
                        Liste des utilisateurs
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-user mr-1"></i> Nom
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-envelope mr-1"></i> Email
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-user-tag mr-1"></i> Rôle
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-toggle-on mr-1"></i> Statut
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-calendar-alt mr-1"></i> Date
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-cogs mr-1"></i> Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="w-7 h-7 rounded-full bg-gradient-to-r from-blue-800 to-purple-800 flex items-center justify-center text-white font-semibold text-sm mr-2">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <span class="font-medium text-gray-900 text-sm">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-gray-600 text-sm">{{ $user->email }}
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @switch($user->role)
                                            @case('admin')
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <i class="fas fa-user-shield mr-1"></i> Admin
                                                </span>
                                            @break

                                            @case('manager')
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-cyan-100 text-cyan-800">
                                                    <i class="fas fa-user-tie mr-1"></i> Manager
                                                </span>
                                            @break

                                            @case('testeur_junior')
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                    <i class="fas fa-user-graduate mr-1"></i> Junior
                                                </span>
                                            @break

                                            @default
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    <i class="fas fa-user mr-1"></i> {{ ucfirst($user->role) }}
                                                </span>
                                        @endswitch
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if ($user->is_active)
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i> Actif
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-ban mr-1"></i> Inactif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-gray-600 text-sm">
                                        {{ $user->created_at->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center space-x-1">
                                            {{-- Bouton Voir --}}
                                            <a href="{{ route('admin.users.show', $user->id) }}"
                                                class="inline-flex items-center justify-center w-7 h-7 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                title="Voir les détails">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>

                                            {{-- Bouton Modifier --}}
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="inline-flex items-center justify-center w-7 h-7 text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                title="Modifier">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            {{-- Bouton Toggle Status --}}
                                            @if ($user->id !== auth()->id())
                                                <form method="POST"
                                                    action="{{ route('admin.users.toggle-status', $user->id) }}"
                                                    class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="inline-flex items-center justify-center w-7 h-7 text-xs bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                        title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}"
                                                        onclick="return confirm('Confirmer le changement de statut ?')">
                                                        <i
                                                            class="fas {{ $user->is_active ? 'fa-toggle-on text-green-600' : 'fa-toggle-off text-gray-500' }} text-xs"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Bouton Supprimer --}}
                                            @if ($user->id !== auth()->id())
                                                <button type="button"
                                                    class="inline-flex items-center justify-center w-7 h-7 text-xs bg-red-100 hover:bg-red-200 text-red-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                    title="Supprimer l'utilisateur"
                                                    onclick="confirmDelete('{{ $user->id }}','{{ $user->name }}')">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-8">
                                            <div class="text-center">
                                                <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
                                                <h5 class="text-base font-semibold text-gray-600 mb-2">Aucun utilisateur
                                                    trouvé</h5>
                                                <p class="text-gray-500 text-sm">
                                                    @if (request()->hasAny(['search', 'role', 'status']))
                                                        Aucun utilisateur ne correspond à vos critères de recherche
                                                    @else
                                                        Commencez par créer votre premier utilisateur
                                                    @endif
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        @if ($users->hasPages())
                            <div class="px-3 py-3 border-t border-gray-200">
                                {{ $users->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de confirmation de suppression --}}
        <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-lg font-semibold text-red-600 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Confirmer la suppression
                    </h5>
                    <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mb-4">
                    <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer l'utilisateur <strong
                            id="userName"></strong> ?</p>
                    <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                        <div class="flex">
                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-0.5"></i>
                            <p class="text-sm text-yellow-700">Cette action est irréversible et supprimera également toutes
                                les informations de l'utilisateur.</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition-colors duration-200"
                        onclick="closeModal()">
                        Annuler
                    </button>
                    <form id="deleteForm" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                            <i class="fas fa-trash mr-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function confirmDelete(userId, userName) {
                document.getElementById('userName').textContent = userName;
                document.getElementById('deleteForm').action = '{{ url('admin/users') }}/' + userId;
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }

            // Fermer le modal en cliquant à l'extérieur
            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        </script>
    </x-app-layout>
