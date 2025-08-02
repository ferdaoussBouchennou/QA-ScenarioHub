<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-users mr-3"></i>
                                Gestion des Testeurs
                            </h1>
                            <p class="text-purple-100 text-lg">
                                Assignez et gérez vos testeurs sur vos projets
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Testeurs -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Total Testeurs</p>
                            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $testers->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Testeurs Assignés -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Assignés</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $testers->where('total_projects_count', '>', 0)->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-check text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Non Assignés -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Disponibles</p>
                            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $testers->where('total_projects_count', 0)->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-clock text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Mes Projets -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Mes Projets</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $managerProjects->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-project-diagram text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6">
                <div class="p-6">
                    <form action="{{ route('manager.testers.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
                        
                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-slate-900 placeholder-slate-500"
                                    placeholder="Rechercher un testeur par nom ou email..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par projet --}}
                        <div class="lg:w-56">
                            <select name="project_filter"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-slate-900">
                                <option value="">Tous les projets</option>
                                @foreach($managerProjects as $project)
                                    <option value="{{ $project->id }}" {{ request('project_filter') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filtre par statut d'assignment --}}
                        <div class="lg:w-48">
                            <select name="assignment_status"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-slate-900">
                                <option value="">Tous les statuts</option>
                                <option value="assigned" {{ request('assignment_status') == 'assigned' ? 'selected' : '' }}>Assignés au projet</option>
                                <option value="not_assigned" {{ request('assignment_status') == 'not_assigned' ? 'selected' : '' }}>Non assignés</option>
                            </select>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-filter mr-2"></i>
                                Filtrer
                            </button>

                            @if(request()->hasAny(['search', 'project_filter', 'assignment_status']))
                                <a href="{{ route('manager.testers.index') }}"
                                    class="bg-purple-100 hover:bg-purple-200 text-slate-700 font-medium px-4 py-3 rounded-xl transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Actions en lot --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6" id="bulkActions" style="display: none;">
                <div class="p-6">
                    <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="text-sm font-medium text-slate-700">
                                <span id="selectedCount">0</span> testeur(s) sélectionné(s)
                            </span>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="button" onclick="showBulkAssignModal()"
                                class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 flex items-center">
                                <i class="fas fa-plus mr-2"></i>Assigner au projet
                            </button>
                            
                            <button type="button" onclick="showBulkUnassignModal()"
                                class="bg-amber-100 hover:bg-amber-200 text-amber-700 font-medium px-4 py-2 rounded-lg transition-all duration-200 flex items-center">
                                <i class="fas fa-minus mr-2"></i>Retirer du projet
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Liste des testeurs --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                            <i class="fas fa-users mr-3 text-purple-600"></i>
                            Testeurs Disponibles ({{ $testers->total() }})
                        </h2>
                        
                        <div class="flex items-center gap-4">
                            <label class="flex items-center text-sm text-slate-600">
                                <input type="checkbox" id="selectAll" class="mr-2 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                Tout sélectionner
                            </label>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($testers as $tester)
                        <div class="p-6 hover:bg-slate-50 transition-all duration-200">
                            <div class="flex items-start gap-4">
                                
                                {{-- Checkbox de sélection --}}
                                <div class="pt-2">
                                    <input type="checkbox" name="tester_ids[]" value="{{ $tester->id }}" 
                                        class="tester-checkbox rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                </div>

                                {{-- Avatar --}}
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center">
                                        <span class="text-white font-semibold text-lg">
                                            {{ strtoupper(substr($tester->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $tester->name)[1] ?? '', 0, 1)) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Contenu principal --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                        
                                        {{-- Informations du testeur --}}
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-lg font-semibold text-slate-800">{{ $tester->name }}</h3>
                                                @if($tester->is_active)
                                                    <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                        <i class="fas fa-circle mr-1 text-xs"></i>Actif
                                                    </span>
                                                @else
                                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                        <i class="fas fa-circle mr-1 text-xs"></i>Inactif
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <p class="text-slate-600 mb-3">{{ $tester->email }}</p>
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 mb-3">
                                                <span class="flex items-center">
                                                    <i class="fas fa-briefcase mr-2"></i>
                                                    Testeur Junior
                                                </span>
                                                
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar mr-2"></i>
                                                    Rejoint le {{ $tester->created_at->format('d/m/Y') }}
                                                </span>
                                            </div>

                                            {{-- Projets assignés --}}
                                            @if($tester->projects->count() > 0)
                                                <div class="flex items-center gap-2 text-sm mb-3">
                                                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-medium">
                                                        <i class="fas fa-project-diagram mr-1"></i>
                                                        {{ $tester->projects->count() }} projet(s) assigné(s)
                                                    </span>
                                                </div>

                                                {{-- Liste des projets --}}
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach($tester->projects as $project)
                                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-lg text-xs">
                                                            {{ $project->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="flex items-center gap-2 text-sm mb-3">
                                                    <span class="bg-yellow-200 text-slate-700 px-3 py-1 rounded-full font-medium">
                                                        <i class="fas fa-user-clock mr-1"></i>
                                                        Disponible
                                                    </span>
                                                </div>
                                                <p class="text-sm text-slate-500">Aucun projet assigné</p>
                                            @endif
                                        </div>

                                        {{-- Actions --}}
                                        <div class="flex flex-col gap-2">
                                            <div class="flex gap-2">
                                                <a href="{{ route('manager.testers.show', $tester) }}"
                                                    class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-eye mr-2"></i>Voir
                                                </a>
                                                
                                                <button onclick="showAssignModal({{ $tester->id }}, '{{ addslashes($tester->name) }}')"
                                                    class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-plus mr-2"></i>Assigner
                                                </button>
                                                
                                                @if($tester->projects->count() > 0)
                                                    <button onclick="showUnassignModal({{ $tester->id }}, '{{ addslashes($tester->name) }}')"
                                                        class="bg-amber-100 hover:bg-amber-200 text-amber-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                        <i class="fas fa-minus mr-2"></i>Retirer
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- État vide --}}
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-r from-purple-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-users text-4xl text-purple-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Aucun testeur trouvé</h3>
                            <p class="text-slate-600 mb-6">
                                @if(request()->hasAny(['search', 'project_filter', 'assignment_status']))
                                    Aucun testeur ne correspond à vos critères de recherche
                                @else
                                    Aucun testeur disponible pour le moment
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($testers->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $testers->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal d'assignation individuelle --}}
    <div id="assignModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-emerald-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Assigner un testeur</h3>
                <p class="text-slate-600 mb-6">
                    Testeur: <span id="testerNameToAssign" class="font-semibold"></span>
                </p>
                
                <form id="assignForm" method="POST" action="{{ route('manager.testers.assign') }}">
                    @csrf
                    <input type="hidden" name="tester_id" id="testerIdToAssign">
                    <div class="mb-6">
                        <label for="projectSelect" class="block text-sm font-medium text-slate-700 mb-2">
                            Sélectionner un projet
                        </label>
                        <select id="projectSelect" name="project_id" required
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">-- Choisir un projet --</option>
                            @foreach($managerProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeAssignModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Assigner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal de désassignation individuelle --}}
    <div id="unassignModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-minus text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Retirer un testeur</h3>
                <p class="text-slate-600 mb-6">
                    Testeur: <span id="testerNameToUnassign" class="font-semibold"></span>
                </p>
                
                <form id="unassignForm" method="POST" action="{{ route('manager.testers.unassign') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="tester_id" id="testerIdToUnassign">
                    <div class="mb-6">
                        <label for="projectSelectUnassign" class="block text-sm font-medium text-slate-700 mb-2">
                            Sélectionner le projet à retirer
                        </label>
                        <select id="projectSelectUnassign" name="project_id" required
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                            <option value="">-- Choisir un projet --</option>
                            @foreach($managerProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeUnassignModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-amber-600 hover:bg-amber-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Retirer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal d'assignation en lot --}}
    <div id="bulkAssignModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-emerald-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Assignation en lot</h3>
                <p class="text-slate-600 mb-6">
                    Assigner <span id="bulkSelectedCount">0</span> testeur(s) sélectionné(s)
                </p>
                
                <form id="bulkAssignForm" method="POST" action="{{ route('manager.testers.bulk-assign') }}">
                    @csrf
                    <div class="mb-6">
                        <label for="bulkProjectSelect" class="block text-sm font-medium text-slate-700 mb-2">
                            Sélectionner un projet
                        </label>
                        <select id="bulkProjectSelect" name="project_id" required
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">-- Choisir un projet --</option>
                            @foreach($managerProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeBulkAssignModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Assigner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal de désassignation en lot --}}
    <div id="bulkUnassignModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-minus text-amber-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Désassignation en lot</h3>
                <p class="text-slate-600 mb-6">
                    Retirer <span id="bulkUnassignSelectedCount">0</span> testeur(s) du projet
                </p>
                
                <form id="bulkUnassignForm" method="POST" action="{{ route('manager.testers.bulk-unassign') }}">
                    @csrf
                    @method('DELETE')
                    <div class="mb-6">
                        <label for="bulkProjectSelectUnassign" class="block text-sm font-medium text-slate-700 mb-2">
                            Sélectionner le projet
                        </label>
                        <select id="bulkProjectSelectUnassign" name="project_id" required
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                            <option value="">-- Choisir un projet --</option>
                            @foreach($managerProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeBulkUnassignModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-amber-600 hover:bg-amber-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Retirer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        // Gestion des checkboxes
        const selectAllCheckbox = document.getElementById('selectAll');
        const testerCheckboxes = document.querySelectorAll('.tester-checkbox');
        const bulkActionsDiv = document.getElementById('bulkActions');
        const selectedCountSpan = document.getElementById('selectedCount');

        selectAllCheckbox.addEventListener('change', function() {
            testerCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });

        testerCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

        function updateBulkActions() {
            const selectedBoxes = document.querySelectorAll('.tester-checkbox:checked');
            const count = selectedBoxes.length;
            
            selectedCountSpan.textContent = count;
            document.getElementById('bulkSelectedCount').textContent = count;
            document.getElementById('bulkUnassignSelectedCount').textContent = count;
            
            if (count > 0) {
                bulkActionsDiv.style.display = 'block';
            } else {
                bulkActionsDiv.style.display = 'none';
            }
            
            // Mettre à jour le checkbox "Tout sélectionner"
            if (count === testerCheckboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else if (count > 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
        }

        // Gestion des modaux d'assignation individuelle
        function showAssignModal(testerId, testerName) {
            document.getElementById('testerIdToAssign').value = testerId;
            document.getElementById('testerNameToAssign').textContent = testerName;
            document.getElementById('assignModal').classList.remove('hidden');
        }

        function closeAssignModal() {
            document.getElementById('assignModal').classList.add('hidden');
        }

        function showUnassignModal(testerId, testerName) {
            document.getElementById('testerIdToUnassign').value = testerId;
            document.getElementById('testerNameToUnassign').textContent = testerName;
            document.getElementById('unassignModal').classList.remove('hidden');
        }

        function closeUnassignModal() {
            document.getElementById('unassignModal').classList.add('hidden');
        }

        // Gestion des modaux d'assignation en lot
        function showBulkAssignModal() {
            const selectedBoxes = document.querySelectorAll('.tester-checkbox:checked');
            if (selectedBoxes.length === 0) {
                alert('Veuillez sélectionner au moins un testeur');
                return;
            }

            // Ajouter les IDs sélectionnés au formulaire
            const form = document.getElementById('bulkAssignForm');
            
            // Supprimer les anciens inputs
            const existingInputs = form.querySelectorAll('input[name="testers[]"]');
            existingInputs.forEach(input => input.remove());
            
            // Ajouter les nouveaux inputs
            selectedBoxes.forEach(checkbox => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'testers[]';
                input.value = checkbox.value;
                form.appendChild(input);
            });

            document.getElementById('bulkAssignModal').classList.remove('hidden');
        }

        function closeBulkAssignModal() {
            document.getElementById('bulkAssignModal').classList.add('hidden');
        }

        function showBulkUnassignModal() {
            const selectedBoxes = document.querySelectorAll('.tester-checkbox:checked');
            if (selectedBoxes.length === 0) {
                alert('Veuillez sélectionner au moins un testeur');
                return;
            }

            // Ajouter les IDs sélectionnés au formulaire
            const form = document.getElementById('bulkUnassignForm');
            
            // Supprimer les anciens inputs
            const existingInputs = form.querySelectorAll('input[name="testers[]"]');
            existingInputs.forEach(input => input.remove());
            
            // Ajouter les nouveaux inputs
            selectedBoxes.forEach(checkbox => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'testers[]';
                input.value = checkbox.value;
                form.appendChild(input);
            });

            document.getElementById('bulkUnassignModal').classList.remove('hidden');
        }

        function closeBulkUnassignModal() {
            document.getElementById('bulkUnassignModal').classList.add('hidden');
        }

        // Fermer les modaux en cliquant à l'extérieur
        document.querySelectorAll('[id$="Modal"]').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });
        });

        // Fermer les modaux avec la touche Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id$="Modal"]').forEach(modal => {
                    modal.classList.add('hidden');
                });
            }
        });
    </script>
</x-app-layout>