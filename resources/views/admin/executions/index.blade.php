<x-app-layout>
    <div class="bg-gray-50 min-h-screen p-2">
        <div class="max-w-7xl mx-auto py-0">
            {{-- En-tête --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-3">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center mb-4">
                    <i class="fas fa-tasks mr-2 text-blue-800"></i>
                    Gestion des Exécutions
                </h1>
                <div class="flex gap-2">
                    <button onclick="showExportModal()" 
                        class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-medium px-4 py-2 rounded-lg shadow hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200 flex items-center text-sm">
                        <i class="fas fa-download mr-2"></i>
                        Exporter
                    </button>
                </div>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                <!-- Total exécutions -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-blue-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tasks text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $executions->total() }}</div>
                </div>
                
                <!-- Réussies -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-green-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Réussies</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $executions->where('status', 'passed')->count() }}</div>
                </div>
                
                <!-- Échouées -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-red-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Échouées</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $executions->where('status', 'failed')->count() }}</div>
                </div>
                
                <!-- Bloquées -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-orange-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Bloquées</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $executions->where('status', 'blocked')->count() }}</div>
                </div>
                
                <!-- Ignorées -->
                <div class="bg-white rounded-lg p-4 shadow-md border-l-4 border-gray-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Ignorées</h3>
                        <div class="w-8 h-8 bg-gradient-to-r from-gray-500 to-gray-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-minus-circle text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $executions->where('status', 'skipped')->count() }}</div>
                </div>
            </div>

            {{-- Barre de recherche et filtres --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-6">
                <div class="p-4">
                    <form method="GET" action="{{ route('admin.executions.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-3">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Rechercher..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <select name="status" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les statuts</option>
                                <option value="passed" {{ request('status') == 'passed' ? 'selected' : '' }}>Réussie</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échouée</option>
                                <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Bloquée</option>
                                <option value="skipped" {{ request('status') == 'skipped' ? 'selected' : '' }}>Ignorée</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <select name="campaign_id" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Toutes les campagnes</option>
                                @foreach ($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}"
                                        {{ request('campaign_id') == $campaign->id ? 'selected' : '' }}>
                                        {{ $campaign->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <select name="executed_by" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tous les exécuteurs</option>
                                @foreach ($executors as $executor)
                                    <option value="{{ $executor->id }}"
                                        {{ request('executed_by') == $executor->id ? 'selected' : '' }}>
                                        {{ $executor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <input type="date" name="date_from"
                                class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Date début"
                                value="{{ request('date_from') }}">
                        </div>

                        <div class="md:col-span-1">
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="flex-1 bg-blue-800 hover:bg-blue-700 text-white font-medium px-3 py-2 text-sm rounded-md flex items-center justify-center">
                                    <i class="fas fa-filter mr-1 text-xs"></i>
                                    Filtrer
                                </button>
                                @if (request()->hasAny(['search', 'status', 'campaign_id', 'executed_by', 'date_from']))
                                    <a href="{{ route('admin.executions.index') }}"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-2 py-2 text-sm rounded-md flex items-center justify-center">
                                        <i class="fas fa-times text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des exécutions --}}
            <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200 w-1/4">
                                    Cas de test
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Campagne
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Statut
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Exécuteur
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Date
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Durée
                                </th>
                                <th class="px-2 py-2 text-left font-medium text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($executions as $execution)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-2 py-2">
                                        <input type="checkbox" name="execution_ids[]" value="{{ $execution->id }}" class="execution-checkbox rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    </td>

                                    {{-- Cas de test --}}
                                    <td class="px-2 py-2">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-green-100 rounded-lg flex items-center justify-center mr-2">
                                                <i class="fas fa-vial text-green-600 text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.executions.show', $execution) }}"
                                                   class="font-semibold text-gray-900 hover:text-blue-600 truncate block">
                                                    {{ Str::limit($execution->testCase->title, 25) }}
                                                </a>
                                                <div class="text-gray-500 truncate text-xxs">
                                                    {{ Str::limit($execution->testCase->scenario->title, 25) }}
                                                </div>
                                                <div class="text-gray-400 truncate text-xxs">
                                                    {{ Str::limit($execution->testCase->scenario->project->name, 20) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Campagne --}}
                                    <td class="px-2 py-2">
                                        @if($execution->campaign)
                                            <div class="text-gray-900 truncate" title="{{ $execution->campaign->name }}">
                                                {{ Str::limit($execution->campaign->name, 15) }}
                                            </div>
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xxs font-medium
                                                @switch($execution->campaign->status)
                                                    @case('planned') bg-yellow-100 text-yellow-800 @break
                                                    @case('in_progress') bg-blue-100 text-blue-800 @break
                                                    @case('completed') bg-green-100 text-green-800 @break
                                                    @default bg-gray-100 text-gray-800
                                                @endswitch
                                            ">
                                                {{ $execution->campaign->getStatusName() }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">Test isolé</span>
                                        @endif
                                    </td>

                                    {{-- Statut --}}
                                    <td class="px-2 py-2">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            @switch($execution->status)
                                                @case('passed') bg-green-100 text-green-800 @break
                                                @case('failed') bg-red-100 text-red-800 @break
                                                @case('blocked') bg-orange-100 text-orange-800 @break
                                                @case('skipped') bg-gray-100 text-gray-800 @break
                                                @default bg-gray-100 text-gray-800
                                            @endswitch
                                        ">
                                            @switch($execution->status)
                                                @case('passed')
                                                    <i class="fas fa-check mr-1"></i>Réussie
                                                    @break
                                                @case('failed')
                                                    <i class="fas fa-times mr-1"></i>Échouée
                                                    @break
                                                @case('blocked')
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>Bloquée
                                                    @break
                                                @case('skipped')
                                                    <i class="fas fa-minus mr-1"></i>Ignorée
                                                    @break
                                                @default
                                                    {{ $execution->status }}
                                            @endswitch
                                        </span>
                                        
                                        @if($execution->bugs_count > 0)
                                            <div class="mt-1">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xxs font-medium bg-red-100 text-red-800">
                                                    <i class="fas fa-bug mr-1"></i>{{ $execution->bugs_count }} bug(s)
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Exécuteur --}}
                                    <td class="px-2 py-2">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-6 w-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                <span class="text-blue-600 font-semibold text-xs">
                                                    {{ substr($execution->executor->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-gray-900 truncate">{{ Str::limit($execution->executor->name, 12) }}</div>
                                                <div class="text-gray-500 text-xxs">
                                                    @switch($execution->executor->role)
                                                        @case('admin') Admin @break
                                                        @case('manager') Manager @break  
                                                        @case('testeur_junior') Testeur @break
                                                        @default {{ $execution->executor->role }}
                                                    @endswitch
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Date --}}
                                    <td class="px-2 py-2">
                                        <div class="text-gray-900">{{ $execution->executed_at->format('d/m/Y') }}</div>
                                        <div class="text-gray-500 text-xxs">{{ $execution->executed_at->format('H:i') }}</div>
                                        <div class="text-gray-400 text-xxs">{{ $execution->executed_at->diffForHumans() }}</div>
                                    </td>

                                    {{-- Durée --}}
                                    <td class="px-2 py-2">
                                        @if($execution->execution_time)
                                            <div class="text-gray-900">
                                                {{ $execution->execution_time_formatted ?? $execution->execution_time . 's' }}
                                            </div>
                                        @else
                                            <span class="text-gray-400">--</span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-2 py-2">
                                        <div class="flex items-center space-x-1">
                                            <a href="{{ route('admin.executions.show', $execution) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-indigo-100 hover:bg-indigo-200 text-indigo-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Voir les détails">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>

                                            <a href="{{ route('admin.executions.edit', $execution) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Modifier">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            <a href="{{ route('executions.clone', $execution) }}"
                                               class="inline-flex items-center justify-center w-7 h-7 text-xs bg-green-100 hover:bg-green-200 text-green-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                               title="Cloner">
                                                <i class="fas fa-copy text-xs"></i>
                                            </a>

                                            <button onclick="confirmDelete('{{ $execution->id }}','{{ $execution->testCase->title }}')"
                                                    class="inline-flex items-center justify-center w-7 h-7 text-xs bg-red-100 hover:bg-red-200 text-red-800 rounded-full transition-all duration-200 shadow-sm hover:shadow-md"
                                                    title="Supprimer">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                        <i class="fas fa-tasks text-3xl text-gray-300 mb-2"></i>
                                        <p>Aucune exécution trouvée</p>
                                        @if (request()->hasAny(['search', 'status', 'campaign_id', 'executed_by', 'date_from']))
                                            <a href="{{ route('admin.executions.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                                Réinitialiser les filtres
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Actions en lot --}}
                <div id="bulkActions" class="hidden px-3 py-2 bg-blue-50 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-blue-800">
                            <span id="selectedCount">0</span> élément(s) sélectionné(s)
                        </span>
                        <div class="flex gap-2">
                            <button onclick="bulkAction('export')" 
                                class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-md">
                                <i class="fas fa-download mr-1"></i>Exporter
                            </button>
                            <button onclick="bulkAction('delete')" 
                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded-md">
                                <i class="fas fa-trash mr-1"></i>Supprimer
                            </button>
                        </div>
                    </div>
                </div>

                @if ($executions->hasPages())
                    <div class="px-3 py-2 border-t border-gray-200">
                        {{ $executions->appends(request()->query())->links() }}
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
                <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer l'exécution du cas de test <strong id="executionName"></strong> ?</p>
                <div class="mt-3 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                    <div class="flex">
                        <i class="fas fa-exclamation-triangle text-yellow-400 mr-2 mt-0.5"></i>
                        <p class="text-sm text-yellow-700">Cette action est irréversible et supprimera tous les résultats associés.</p>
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

    {{-- Modal d'export --}}
    <div id="exportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-lg font-semibold text-indigo-600 flex items-center">
                    <i class="fas fa-download mr-2"></i>Exporter les exécutions
                </h5>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeExportModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="GET" action="{{ route('admin.executions.export') }}">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Format d'export</label>
                    <select name="format" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="csv">CSV</option>
                        <option value="excel">Excel</option>
                        <option value="pdf">PDF</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" name="date_from" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Date début">
                        <input type="date" name="date_to" class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Date fin">
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button"
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition-colors duration-200"
                            onclick="closeExportModal()">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-download mr-2"></i>Exporter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Gestion des cases à cocher
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.execution-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });

        document.querySelectorAll('.execution-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

        function updateBulkActions() {
            const checkedBoxes = document.querySelectorAll('.execution-checkbox:checked');
            const bulkActionsDiv = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            
            if (checkedBoxes.length > 0) {
                bulkActionsDiv.classList.remove('hidden');
                selectedCount.textContent = checkedBoxes.length;
            } else {
                bulkActionsDiv.classList.add('hidden');
            }
        }

        

        function confirmDelete(executionId, testCaseName) {
            document.getElementById('executionName').textContent = testCaseName;
            document.getElementById('deleteForm').action = '{{ url('admin/executions') }}/' + executionId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        function showExportModal() {
            document.getElementById('exportModal').classList.remove('hidden');
        }

        function closeExportModal() {
            document.getElementById('exportModal').classList.add('hidden');
        }

        // Fermer les modals en cliquant à l'extérieur
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.getElementById('exportModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeExportModal();
            }
        });
    </script>
</x-app-layout>