<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-4">
                    <i class="fas fa-play-circle mr-2 text-blue-800"></i>
                    Gestion des Campagnes de Test
                </h1>
                <a href="{{ route('admin.campaigns.create') }}"
                    class="bg-gradient-to-r from-blue-800 to-purple-800 hover:from-blue-700 hover:to-purple-700 text-white font-medium px-4 py-2 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center text-sm">
                    <i class="fas fa-plus mr-2"></i>
                    Nouvelle Campagne
                </a>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total campagnes -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-blue-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total campagnes</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->total() }}</div>
                </div>

                <!-- Prévues -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-gray-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Prévues</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-gray-500 to-gray-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-edit text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->where('status', 'planned')->count() }}</div>
                </div>

                <!-- Actives -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-green-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Actives</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->where('status', 'in_progress')->count() }}</div>
                </div>

                <!-- Terminées -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-indigo-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Terminées</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->where('status', 'completed')->count() }}</div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                <div class="p-4">
                    <form method="GET" action="{{ route('admin.campaigns.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-4">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Rechercher par nom, description, projet..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <select name="project_id" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les projets</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <select name="status" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les statuts</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminée</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivée</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 bg-blue-800 hover:bg-blue-700 text-white font-medium px-3 py-2 text-sm rounded-md flex items-center justify-center">
                                    <i class="fas fa-filter mr-1 text-xs"></i>
                                    Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'project_id', 'status']))
                                    <a href="{{ route('admin.campaigns.index') }}"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-2 py-2 text-sm rounded-md flex items-center justify-center">
                                        <i class="fas fa-times text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des campagnes --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list-ul mr-3 text-blue-600"></i>
                        Liste des campagnes de test
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-file-alt mr-1"></i> Nom
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-project-diagram mr-1"></i> Projet
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-toggle-on mr-1"></i> Statut
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-list-check mr-1"></i> Cas de Test
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-chart-line mr-1"></i> Progression
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-calendar-alt mr-1"></i> Créée le
                                </th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                                    <i class="fas fa-cogs mr-1"></i> Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($campaigns as $campaign)
                                @php
                                    $stats = $campaign->getExecutionStats();
                                    $statusColors = [
                                        'draft' => 'gray',
                                        'active' => 'blue',
                                        'completed' => 'green',
                                        'archived' => 'gray',
                                        'planned' => 'yellow',
                                        'in_progress' => 'blue',
                                    ];
                                    $statusLabels = [
                                        'draft' => 'Brouillon',
                                        'active' => 'Active',
                                        'completed' => 'Terminée',
                                        'archived' => 'Archivée',
                                        'planned' => 'Prévue',
                                        'in_progress' => 'En cours',
                                    ];
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <a href="{{ route('admin.campaigns.show', $campaign) }}"
                                                   class="font-semibold text-gray-900 hover:text-blue-600 text-sm">
                                                    {{ Str::limit($campaign->name, 25) }}
                                                </a>
                                                @if ($campaign->description)
                                                    <div class="text-gray-500 text-xs">
                                                        {{ Str::limit($campaign->description, 30) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ Str::limit($campaign->project->name, 15) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $statusColors[$campaign->status] ?? 'gray' }}-100 text-{{ $statusColors[$campaign->status] ?? 'gray' }}-800">
                                            {{ $statusLabels[$campaign->status] ?? $campaign->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $campaign->test_cases_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if ($stats['total'] > 0)
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-green-500 h-2 rounded-full" 
                                                     style="width: {{ ($stats['passed'] / $stats['total']) * 100 }}%"
                                                     title="Passés: {{ $stats['passed'] }}"></div>
                                                <div class="bg-red-500 h-2 rounded-full" 
                                                     style="width: {{ ($stats['failed'] / $stats['total']) * 100 }}%"
                                                     title="Échoués: {{ $stats['failed'] }}"></div>
                                                <div class="bg-yellow-500 h-2 rounded-full" 
                                                     style="width: {{ ($stats['blocked'] / $stats['total']) * 100 }}%"
                                                     title="Bloqués: {{ $stats['blocked'] }}"></div>
                                            </div>
                                            <div class="text-gray-500 text-xs mt-1">
                                                {{ $stats['progress'] }}% ({{ $stats['executed'] }}/{{ $stats['total'] }})
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-xs">Aucun cas</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-gray-500 text-sm">
                                        {{ $campaign->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <div class="flex items-center space-x-1">
                                            {{-- Bouton Voir --}}
                                            <a href="{{ route('admin.campaigns.show', $campaign) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Voir les détails">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>

                                            {{-- Bouton Modifier --}}
                                            <a href="{{ route('admin.campaigns.edit', $campaign) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Modifier">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            {{-- Bouton Supprimer --}}
                                            <button type="button"
                                                    class="inline-flex items-center justify-center w-7 h-7 text-xs bg-red-100 hover:bg-red-200 text-red-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                    title="Supprimer"
                                                    onclick="confirmDelete('{{ $campaign->id }}','{{ $campaign->name }}')">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-8">
                                        <div class="text-center">
                                            <i class="fas fa-play-circle text-4xl text-gray-300 mb-3"></i>
                                            <h5 class="text-base font-semibold text-gray-600 mb-2">Aucune campagne trouvée</h5>
                                            @if (request()->hasAny(['search', 'project_id', 'status']))
                                                <p class="text-gray-500 text-sm">Aucune campagne ne correspond à vos critères de recherche.</p>
                                            @else
                                                <p class="text-gray-500 text-sm">Commencez par créer votre première campagne de test.</p>
                                                <a href="{{ route('admin.campaigns.create') }}" 
                                                   class="mt-3 inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-800 hover:bg-blue-700">
                                                    <i class="fas fa-plus mr-1"></i>Créer une campagne
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($campaigns->hasPages())
                        <div class="px-3 py-3 border-t border-gray-200">
                            {{ $campaigns->appends(request()->query())->links() }}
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
                <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer la campagne <strong id="campaignName"></strong> ?</p>
                <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                    <div class="flex">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-0.5"></i>
                        <p class="text-sm text-yellow-700">Cette action est irréversible et supprimera également toutes les données d'exécution associées.</p>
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
        function confirmDelete(campaignId, campaignName) {
            document.getElementById('campaignName').textContent = campaignName;
            document.getElementById('deleteForm').action = '{{ url('admin/campaigns') }}/' + campaignId;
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