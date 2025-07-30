<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-4">
                    <i class="fas fa-project-diagram mr-2 text-blue-800"></i>
                    Gestion des projets
                </h1>
                <a href="{{ route('projects.create') }}"
                    class="bg-gradient-to-r from-blue-800 to-purple-800 hover:from-blue-700 hover:to-purple-700 text-white font-medium px-4 py-2 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center text-sm">
                    <i class="fas fa-plus mr-2"></i>
                    Nouveau projet
                </a>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Projets -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-blue-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total projets</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-project-diagram text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $projects->total() }}</div>
                </div>

                <!-- Projets actifs -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-green-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Projets actifs</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $projects->where('status', 'active')->count() }}
                    </div>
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
                    <div class="text-2xl font-bold text-gray-900">
                        {{ App\Models\User::where('role', 'manager')->count() }}</div>
                </div>

                <!-- Testeurs Juniors -->
                <div
                    class="bg-white rounded-lg p-4 shadow-md border-l-4 border-indigo-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Testeurs Juniors</h3>
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-graduate text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">
                        {{ App\Models\User::where('role', 'testeur_junior')->count() }}</div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                <div class="p-4">
                    <form action="{{ route('projects.index') }}" method="GET"
                        class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-5">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Rechercher par nom, description..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <select name="status"
                                class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif
                                </option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivé
                                </option>
                            </select>
                        </div>

                        @if (isset($managers) && $managers->count())
                            <div class="md:col-span-3">
                                <select name="manager"
                                    class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Tous les managers</option>
                                    @foreach ($managers as $manager)
                                        <option value="{{ $manager->id }}"
                                            {{ request('manager') == $manager->id ? 'selected' : '' }}>
                                            {{ $manager->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="md:col-span-2">
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 bg-blue-800 hover:bg-blue-700 text-white font-medium px-3 py-2 text-sm rounded-md flex items-center justify-center">
                                    <i class="fas fa-filter mr-1 text-xs"></i>
                                    Filtrer
                                </button>

                                @if (request()->hasAny(['search', 'status', 'manager']))
                                    <a href="{{ route('projects.index') }}"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-2 py-2 text-sm rounded-md flex items-center justify-center">
                                        <i class="fas fa-times text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des projets --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list-ul mr-3 text-blue-600"></i>
                        Liste des projets ({{ $projects->total() }} projets)
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-project-diagram mr-1"></i> Nom
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-user-tie mr-1"></i> Manager
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-tasks mr-1"></i> Scénarios
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-users mr-1"></i> Testeurs
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-toggle-on mr-1"></i> Statut
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-calendar-alt mr-1"></i> Date création
                                </th>
                                <th
                                    class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-cogs mr-1"></i> Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($projects as $project)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-800 to-purple-800 flex items-center justify-center text-white font-semibold text-sm mr-2">
                                                {{ strtoupper(substr($project->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $project->name }}</div>
                                                @if ($project->version)
                                                    <small
                                                        class="text-gray-500 text-xs">v{{ $project->version }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-gray-900">{{ $project->creator->name }}</div>
                                                <small
                                                    class="text-gray-500 text-xs">{{ $project->creator->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $project->test_scenarios_count ?? $project->testScenarios->count() }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $project->testers_count ?? $project->testers->count() }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @switch($project->status)
                                            @case('active')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle mr-1"></i> Actif
                                                </span>
                                            @break

                                            @case('inactive')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-pause-circle mr-1"></i> En pause
                                                </span>
                                            @break

                                            @case('archived')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <i class="fas fa-archive mr-1"></i> Archivé
                                                </span>
                                            @break
                                        @endswitch
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-gray-600">
                                        {{ $project->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center space-x-1">
                                            {{-- Bouton Voir --}}
                                            <a href="{{ route('projects.show', $project->id) }}"
                                                class="inline-flex items-center justify-center w-7 h-7 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                title="Voir les détails">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>

                                            {{-- Bouton Modifier --}}
                                            <a href="{{ route('projects.edit', $project->id) }}"
                                                class="inline-flex items-center justify-center w-7 h-7 text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                title="Modifier">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            {{-- Bouton Supprimer --}}
                                            <button type="button"
                                                class="inline-flex items-center justify-center w-7 h-7 text-xs bg-red-100 hover:bg-red-200 text-red-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                title="Supprimer"
                                                onclick="confirmDelete('{{ $project->id }}', '{{ $project->name }}')">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-3 py-8">
                                            <div class="text-center">
                                                <i class="fas fa-project-diagram text-4xl text-gray-300 mb-3"></i>
                                                <h5 class="text-base font-semibold text-gray-600 mb-2">Aucun projet trouvé
                                                </h5>
                                                <p class="text-gray-500 text-sm">
                                                    @if (request()->hasAny(['search', 'status', 'manager']))
                                                        Aucun projet ne correspond à vos critères de recherche
                                                    @else
                                                        Commencez par créer votre premier projet
                                                    @endif
                                                </p>
                                                @if (!request()->hasAny(['search', 'status', 'manager']))
                                                    <a href="{{ route('projects.create') }}"
                                                        class="mt-3 inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-800 hover:bg-blue-700">
                                                        <i class="fas fa-plus mr-1"></i>Créer un projet
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        @if ($projects->hasPages())
                            <div class="px-3 py-3 border-t border-gray-200">
                                {{ $projects->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de confirmation de suppression --}}
        <div id="deleteProjectModal"
            class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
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
                    <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer le projet <strong
                            id="projectName"></strong> ?</p>
                    <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                        <div class="flex">
                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-0.5"></i>
                            <p class="text-sm text-yellow-700">Cette action est irréversible et supprimera également tous
                                les scénarios, cas de test et campagnes associés.</p>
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
            function confirmDelete(projectId, projectName) {
                document.getElementById('projectName').textContent = projectName;
                document.getElementById('deleteForm').action = `/projects/${projectId}`;
                document.getElementById('deleteProjectModal').classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('deleteProjectModal').classList.add('hidden');
            }

            // Fermer le modal en cliquant à l'extérieur
            document.getElementById('deleteProjectModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        </script>
    </x-app-layout>
