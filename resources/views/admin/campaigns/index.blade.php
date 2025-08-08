<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-4">
                    <i class="fas fa-play-circle mr-2 text-blue-800"></i>
                    Gestion des Campagnes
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
                
                <!-- Planifiées -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-yellow-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Planifiées</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->where('status', \App\Models\TestCampaign::STATUS_PLANNED)->count() }}</div>
                </div>
                
                <!-- En cours -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-green-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">En cours</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-play text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->where('status', \App\Models\TestCampaign::STATUS_IN_PROGRESS)->count() }}</div>
                </div>
                
                <!-- Terminées -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-indigo-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Terminées</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $campaigns->where('status', \App\Models\TestCampaign::STATUS_COMPLETED)->count() }}</div>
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
                                    placeholder="Rechercher par nom, projet..."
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
                                <option value="planned" {{ request('status') == 'planned' ? 'selected' : '' }}>Planifiée</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En cours</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminée</option>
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

            {{-- Tableau compact --}}
            <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200 w-1/4">
                                    Campagne
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Projet
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Statut
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Tests
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Résultats
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($campaigns as $campaign)
                                <tr class="hover:bg-gray-50">
                                    {{-- Campagne --}}
                                    <td class="px-2 py-2">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center mr-2">
                                                <i class="fas fa-play-circle text-blue-600 text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.campaigns.show', $campaign) }}"
                                                   class="font-semibold text-gray-900 hover:text-blue-600 truncate block">
                                                    {{ Str::limit($campaign->name, 20) }}
                                                </a>
                                                <div class="text-gray-500 truncate">
                                                    {{ $campaign->start_date ? $campaign->start_date->format('d/m/Y') : '--' }} 
                                                    @if($campaign->end_date)
                                                        → {{ $campaign->end_date->format('d/m/Y') }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Projet --}}
                                    <td class="px-2 py-2">
                                        <div class="text-gray-900 truncate" title="{{ $campaign->project->name }}">
                                            {{ Str::limit($campaign->project->name, 15) }}
                                        </div>
                                        <div class="text-gray-500 text-xxs">
                                            {{ $campaign->creator->name ?? 'N/A' }}
                                        </div>
                                    </td>

                                    {{-- Statut --}}
                                    <td class="px-2 py-2">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium
                                            @switch($campaign->status)
                                                @case('planned') bg-yellow-100 text-yellow-800 @break
                                                @case('in_progress') bg-blue-100 text-blue-800 @break
                                                @case('completed') bg-green-100 text-green-800 @break
                                                @default bg-gray-100 text-gray-800
                                            @endswitch
                                        ">
                                            {{ $campaign->getStatusName() }}
                                        </span>
                                    </td>

                                    {{-- Tests --}}
                                    <td class="px-2 py-2">
                                        <div class="flex items-center">
                                            <div class="text-center mr-2">
                                                <div class="font-semibold">{{ $campaign->test_cases_count ?? 0 }}</div>
                                                <div class="text-xxs text-gray-500">Cas</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-semibold">{{ $campaign->executions_count ?? 0 }}</div>
                                                <div class="text-xxs text-gray-500">Exéc.</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Résultats --}}
                                    <td class="px-2 py-2">
                                        @php
                                            $total = $campaign->test_cases_count ?? 0;
                                            $executed = $campaign->executions_count ?? 0;
                                            $passed = $campaign->passed_test_cases ?? 0;
                                            $successRate = $executed > 0 ? round(($passed / $executed) * 100, 0) : 0;
                                        @endphp
                                        
                                        @if($total > 0)
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 relative mr-2">
                                                    <svg class="w-full h-full" viewBox="0 0 36 36">
                                                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-gray-200" stroke-width="2"></circle>
                                                        <circle cx="18" cy="18" r="16" fill="none" 
                                                            class="stroke-green-500" 
                                                            stroke-width="2"
                                                            stroke-dasharray="{{ $successRate * 0.01 * 100.53 }} 100.53"
                                                            stroke-dashoffset="0"
                                                            stroke-linecap="round"
                                                            transform="rotate(-90 18 18)"></circle>
                                                    </svg>
                                                    <div class="absolute inset-0 flex items-center justify-center text-xs font-semibold text-gray-700">
                                                        {{ $successRate }}%
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="flex items-center text-xxs">
                                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-1"></div>
                                                        {{ $passed }} passés
                                                    </div>
                                                    <div class="flex items-center text-xxs">
                                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-1"></div>
                                                        {{ $executed - $passed }} échoués
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-gray-400">--</span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-2 py-2">
                                        <div class="flex items-center space-x-1">
                                            <a href="{{ route('admin.campaigns.show', $campaign) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Voir les détails">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>

                                            @if($campaign->canBeEdited())
                                                <a href="{{ route('admin.campaigns.edit', $campaign) }}"
                                                   class="inline-flex items-center justify-center w-7 h-7 text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                   title="Modifier">
                                                    <i class="fas fa-pencil-alt text-xs"></i>
                                                </a>
                                            @endif

                                            <button onclick="confirmDelete('{{ $campaign->id }}','{{ $campaign->name }}')"
                                                    class="inline-flex items-center justify-center w-7 h-7 text-xs bg-red-100 hover:bg-red-200 text-red-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                    title="Supprimer">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        <i class="fas fa-play-circle text-3xl text-gray-300 mb-2"></i>
                                        <p>Aucune campagne trouvée</p>
                                        @if (request()->hasAny(['search', 'project_id', 'status']))
                                            <a href="{{ route('admin.campaigns.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                                Réinitialiser les filtres
                                            </a>
                                        @else
                                            <a href="{{ route('admin.campaigns.create') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                                Créer une campagne
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($campaigns->hasPages())
                    <div class="px-3 py-2 border-t border-gray-200">
                        {{ $campaigns->appends(request()->query())->links('vendor.pagination.simple-tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal de suppression --}}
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
                        <p class="text-sm text-yellow-700">Cette action est irréversible.</p>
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