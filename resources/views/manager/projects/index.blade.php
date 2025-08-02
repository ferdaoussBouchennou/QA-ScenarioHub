<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-briefcase mr-3"></i>
                                Mes Projets
                            </h1>
                            <p class="text-purple-100 text-lg">
                                Gérez et suivez vos projets en tant que Manager
                            </p>
                        </div>
                        <a href="{{ route('projects.create') }}"
                            class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Créer un Projet
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Mes Projets -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Mes Projets</p>
                            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $projects->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-800 to-purple-700 rounded-xl flex items-center justify-center">
                            <i class="fas fa-folder text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Projets Actifs -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Actifs</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $projects->where('status', 'active')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-play-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Scénarios -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Scénarios</p>
                            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $projects->sum('test_scenarios_count') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-indigo-400 to-indigo-700 rounded-xl flex items-center justify-center">
                            <i class="fas fa-tasks text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Équipe -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Mon Équipe</p>
                            <p class="text-3xl font-bold text-purple-800 mt-2">{{ $projects->sum('testers_count') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-slate-400 to-purple-800 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6">
                <div class="p-6">
                    <form action="{{ route('projects.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
                        
                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-emerald-500 text-slate-900 placeholder-slate-500"
                                    placeholder="Rechercher un projet..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par statut --}}
                        <div class="lg:w-48">
                            <select name="status"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-emerald-500 text-slate-900">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>En pause</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivé</option>
                            </select>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-filter mr-2"></i>
                                Filtrer
                            </button>

                            @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('projects.index') }}"
                                    class="bg-indigo-100 hover:bg-indigo-200 text-slate-700 font-medium px-4 py-3 rounded-xl transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des projets --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-list mr-3 text-indigo-600"></i>
                        Mes Projets ({{ $projects->total() }})
                    </h2>
                </div>

                <div class="p-6">
                    @forelse($projects as $project)
                        <div class="border border-indigo-200 rounded-xl p-6 mb-4 hover:shadow-lg transition-all duration-300 hover:border-indigo-300">
                            <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                
                                {{-- Informations principales --}}
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        {{-- Avatar du projet --}}
                                        <div class="w-16 h-16 rounded-xl bg-gradient-to-r from-indigo-400 to-indigo-700 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                            {{ strtoupper(substr($project->name, 0, 2)) }}
                                        </div>
                                        
                                        {{-- Détails --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-xl font-semibold text-slate-800">{{ $project->name }}</h3>
                                                @if($project->version)
                                                    <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-sm font-medium">
                                                        v{{ $project->version }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($project->description)
                                                <p class="text-slate-600 mb-3 line-clamp-2">{{ $project->description }}</p>
                                            @endif
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500">
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar-alt mr-2"></i>
                                                    Créé le {{ $project->created_at->format('d/m/Y') }}
                                                </span>
                                                @if($project->start_date)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-play mr-2"></i>
                                                        Début: {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                                @if($project->end_date)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-flag-checkered mr-2"></i>
                                                        Fin: {{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Métriques et actions --}}
                                <div class="flex flex-col items-end gap-4">
                                    
                                    {{-- Statut --}}
                                    <div class="flex items-center gap-3">
                                        @switch($project->status)
                                            @case('active')
                                                <span class="bg-emerald-100 text-emerald-800 px-3 py-2 rounded-full text-sm font-medium flex items-center">
                                                    <i class="fas fa-check-circle mr-2"></i>Actif
                                                </span>
                                                @break
                                            @case('inactive')
                                                <span class="bg-amber-100 text-amber-800 px-3 py-2 rounded-full text-sm font-medium flex items-center">
                                                    <i class="fas fa-pause-circle mr-2"></i>En pause
                                                </span>
                                                @break
                                            @case('archived')
                                                <span class="bg-slate-100 text-slate-800 px-3 py-2 rounded-full text-sm font-medium flex items-center">
                                                    <i class="fas fa-archive mr-2"></i>Archivé
                                                </span>
                                                @break
                                        @endswitch
                                    </div>

                                    {{-- Métriques --}}
                                    <div class="flex gap-4">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-purple-600">{{ $project->test_scenarios_count ?? $project->testScenarios->count() }}</div>
                                            <div class="text-xs text-slate-500 uppercase tracking-wide">Scénarios</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-blue-600">{{ $project->testers_count ?? $project->testers->count() }}</div>
                                            <div class="text-xs text-slate-500 uppercase tracking-wide">Testeurs</div>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex gap-2">
                                        <a href="{{ route('projects.show', $project->id) }}"
                                            class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-eye mr-2"></i>Voir
                                        </a>
                                        <a href="{{ route('projects.edit', $project->id) }}"
                                            class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-edit mr-2"></i>Modifier
                                        </a>
                                        {{-- Bouton supprimer avec confirmation --}}
                                        <button onclick="confirmDelete('{{ $project->id }}', '{{ addslashes($project->name) }}')"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-trash mr-2"></i>Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- État vide --}}
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-r from-emerald-100 to-teal-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-briefcase text-4xl text-emerald-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Aucun projet trouvé</h3>
                            <p class="text-slate-600 mb-6">
                                @if(request()->hasAny(['search', 'status']))
                                    Aucun projet ne correspond à vos critères de recherche
                                @else
                                    Vous n'avez pas encore créé de projet
                                @endif
                            </p>
                            @if(!request()->hasAny(['search', 'status']))
                                <a href="{{ route('projects.create') }}"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i>Créer votre premier projet
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($projects->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $projects->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression --}}
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Confirmer la suppression</h3>
                <p class="text-slate-600 mb-6">
                    Êtes-vous sûr de vouloir supprimer le projet "<span id="projectNameToDelete" class="font-semibold"></span>" ?
                    <br><span class="text-sm text-red-600 mt-2 block">Cette action est irréversible.</span>
                </p>
                <div class="flex gap-4 justify-center">
                    <button onclick="closeDeleteModal()"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                        Annuler
                    </button>
                    <form id="deleteForm" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript pour la gestion du modal --}}
    <script>
        function confirmDelete(projectId, projectName) {
            document.getElementById('projectNameToDelete').textContent = projectName;
            document.getElementById('deleteForm').action = `/projects/${projectId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Fermer le modal avec la touche Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</x-app-layout>