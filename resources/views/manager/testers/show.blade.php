<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec navigation --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <div class="flex items-center mb-4">
                                <a href="{{ route('manager.testers.index') }}" 
                                   class="bg-white/20 hover:bg-white/30 text-white p-2 rounded-lg transition-all duration-200 mr-4">
                                    <i class="fas fa-arrow-left"></i>
                                </a>
                                <div>
                                    <h1 class="text-3xl font-bold mb-2 flex items-center">
                                        <i class="fas fa-user-graduate mr-3"></i>
                                        Profil du Testeur
                                    </h1>
                                    <p class="text-purple-100 text-lg">
                                        Détails et gestion des assignations
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('manager.testers.index') }}"
                                class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-list mr-2"></i>
                                Liste des testeurs
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                {{-- Informations principales du testeur --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden mb-6">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-900 flex items-center">
                                <i class="fas fa-user-circle mr-2 text-purple-600"></i>
                                Informations personnelles
                            </h3>
                        </div>
                        <div class="p-6">
                            {{-- Avatar et informations principales --}}
                            <div class="text-center mb-6">
                                <div class="w-24 h-24 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span class="text-white font-semibold text-3xl">
                                        {{ strtoupper(substr($tester->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $tester->name)[1] ?? '', 0, 1)) }}
                                    </span>
                                </div>
                                <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $tester->name }}</h3>
                                <p class="text-slate-600 mb-4">{{ $tester->email }}</p>
                                
                                {{-- Badges de statut --}}
                                <div class="flex flex-wrap justify-center gap-2 mb-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-user-graduate mr-1"></i>
                                        Testeur Junior
                                    </span>
                                    
                                    @if($tester->is_active)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800">
                                            <i class="fas fa-circle mr-1 text-xs"></i>
                                            Actif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-circle mr-1 text-xs"></i>
                                            Inactif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Détails supplémentaires --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-slate-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-slate-500 mb-1">
                                        <i class="fas fa-calendar-plus mr-1"></i>
                                        Rejoint le
                                    </label>
                                    <p class="text-sm font-medium text-slate-900">{{ $tester->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                
                                <div class="bg-slate-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-slate-500 mb-1">
                                        <i class="fas fa-calendar-edit mr-1"></i>
                                        Dernière activité
                                    </label>
                                    <p class="text-sm font-medium text-slate-900">{{ $tester->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                
                                <div class="bg-slate-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-slate-500 mb-1">
                                        <i class="fas fa-hashtag mr-1"></i>
                                        ID Testeur
                                    </label>
                                    <p class="text-sm font-medium text-slate-900">#{{ $tester->id }}</p>
                                </div>
                                
                                <div class="bg-slate-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-slate-500 mb-1">
                                        <i class="fas fa-envelope mr-1"></i>
                                        Contact
                                    </label>
                                    <p class="text-sm font-medium text-purple-600">
                                        <a href="mailto:{{ $tester->email }}">{{ $tester->email }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Projets assignés --}}
                    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-slate-900 flex items-center">
                                    <i class="fas fa-project-diagram mr-2 text-purple-600"></i>
                                    Projets assignés ({{ $assignedProjects->count() }})
                                </h3>
                            </div>
                        </div>
                        
                        <div class="divide-y divide-slate-200">
                            @forelse($assignedProjects as $project)
                                <div class="p-6 hover:bg-slate-50 transition-all duration-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-semibold text-slate-800">{{ $project->name }}</h4>
                                                
                                                @switch($project->status)
                                                    @case('active')
                                                        <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium">
                                                            <i class="fas fa-circle mr-1 text-xs"></i>Actif
                                                        </span>
                                                        @break
                                                    @case('completed')
                                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                                            <i class="fas fa-check mr-1 text-xs"></i>Terminé
                                                        </span>
                                                        @break
                                                    @case('paused')
                                                        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">
                                                            <i class="fas fa-pause mr-1 text-xs"></i>En pause
                                                        </span>
                                                        @break
                                                    @default
                                                        <span class="bg-slate-100 text-slate-800 px-3 py-1 rounded-full text-sm font-medium">
                                                            {{ ucfirst($project->status) }}
                                                        </span>
                                                @endswitch
                                            </div>
                                            
                                            <div class="flex items-center gap-4 text-sm text-slate-500 mb-3">
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    Assigné le {{ \Carbon\Carbon::parse($project->pivot->joined_at)->format('d/m/Y') }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="flex gap-2">
                                            <button onclick="showUnassignModal({{ $tester->id }}, '{{ addslashes($tester->name) }}', {{ $project->id }}, '{{ addslashes($project->name) }}')"
                                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                <i class="fas fa-minus mr-1"></i>Retirer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-project-diagram text-2xl text-slate-400"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-slate-800 mb-2">Aucun projet assigné</h4>
                                    <p class="text-slate-600 mb-4">Ce testeur n'est assigné à aucun de vos projets</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Sidebar avec actions et projets disponibles --}}
                <div class="space-y-6">
                    
                    {{-- Actions rapides --}}
                    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-900 flex items-center">
                                <i class="fas fa-bolt mr-2 text-purple-600"></i>
                                Actions rapides
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @if($availableProjects->count() > 0)
                                    <button onclick="showQuickAssignModal({{ $tester->id }}, '{{ addslashes($tester->name) }}')"
                                        class="w-full flex items-center justify-center px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-all duration-200">
                                        <i class="fas fa-plus mr-2"></i>
                                        Assigner à un projet
                                    </button>
                                @endif
                                
                                <a href="mailto:{{ $tester->email }}"
                                    class="w-full flex items-center justify-center px-4 py-3 bg-blue-100 hover:bg-blue-200 text-blue-700 font-medium rounded-xl transition-all duration-200">
                                    <i class="fas fa-envelope mr-2"></i>
                                    Contacter par email
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Statistiques --}}
                    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-900 flex items-center">
                                <i class="fas fa-chart-bar mr-2 text-purple-600"></i>
                                Statistiques
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-slate-500">Projets assignés</span>
                                    <span class="text-2xl font-bold text-purple-600">{{ $assignedProjects->count() }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-slate-500">Projets disponibles</span>
                                    <span class="text-2xl font-bold text-emerald-600">{{ $availableProjects->count() }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-slate-500">Ancienneté</span>
                                    <span class="text-sm font-medium text-slate-900">{{ $tester->created_at->diffForHumans() }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-slate-500">Statut</span>
                                    <span class="text-sm font-medium {{ $tester->is_active ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ $tester->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Projets disponibles --}}
                    @if($availableProjects->count() > 0)
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
                            <div class="px-6 py-4 border-b border-slate-200">
                                <h3 class="text-lg font-semibold text-slate-900 flex items-center">
                                    <i class="fas fa-plus-circle mr-2 text-purple-600"></i>
                                    Projets disponibles ({{ $availableProjects->count() }})
                                </h3>
                            </div>
                            <div class="divide-y divide-slate-200 max-h-80 overflow-y-auto">
                                @foreach($availableProjects as $project)
                                    <div class="p-4 hover:bg-slate-50 transition-all duration-200">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-sm font-semibold text-slate-800 truncate">{{ $project->name }}</h4>
                                                <p class="text-xs text-slate-500 mt-1">
                                                    Statut: {{ ucfirst($project->status) }}
                                                </p>
                                            </div>
                                            <button onclick="assignToProject({{ $tester->id }}, {{ $project->id }}, '{{ addslashes($project->name) }}')"
                                                class="ml-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-2 py-1 rounded text-xs font-medium transition-all duration-200">
                                                <i class="fas fa-plus mr-1"></i>Assigner
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal d'assignation rapide --}}
    <div id="quickAssignModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-emerald-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Assigner à un projet</h3>
                <p class="text-slate-600 mb-6">
                    Testeur: <span id="quickAssignTesterName" class="font-semibold"></span>
                </p>
                
                <form id="quickAssignForm" method="POST" action="{{ route('manager.testers.assign') }}">
                    @csrf
                    <input type="hidden" name="tester_id" id="quickAssignTesterId">
                    
                    <div class="mb-6">
                        <label for="quickAssignProjectSelect" class="block text-sm font-medium text-slate-700 mb-2">
                            Sélectionner un projet
                        </label>
                        <select id="quickAssignProjectSelect" name="project_id" required
                            class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">-- Choisir un projet --</option>
                            @foreach($availableProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeQuickAssignModal()"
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

    {{-- Modal de désassignation --}}
    <div id="unassignModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-minus text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Retirer du projet</h3>
                <p class="text-slate-600 mb-2">
                    Testeur: <span id="unassignTesterName" class="font-semibold"></span>
                </p>
                <p class="text-slate-600 mb-6">
                    Projet: <span id="unassignProjectName" class="font-semibold"></span>
                </p>
                
                <form id="unassignForm" method="POST" action="{{ route('manager.testers.unassign') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="tester_id" id="unassignTesterId">
                    <input type="hidden" name="project_id" id="unassignProjectId">
                    
                    <div class="flex gap-4 justify-center">
                        <button type="button" onclick="closeUnassignModal()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Annuler
                        </button>
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200">
                            Retirer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        // Modal d'assignation rapide
        function showQuickAssignModal(testerId, testerName) {
            document.getElementById('quickAssignTesterId').value = testerId;
            document.getElementById('quickAssignTesterName').textContent = testerName;
            document.getElementById('quickAssignModal').classList.remove('hidden');
        }

        function closeQuickAssignModal() {
            document.getElementById('quickAssignModal').classList.add('hidden');
        }

        // Modal de désassignation
        function showUnassignModal(testerId, testerName, projectId, projectName) {
            document.getElementById('unassignTesterId').value = testerId;
            document.getElementById('unassignTesterName').textContent = testerName;
            document.getElementById('unassignProjectId').value = projectId;
            document.getElementById('unassignProjectName').textContent = projectName;
            document.getElementById('unassignModal').classList.remove('hidden');
        }

        function closeUnassignModal() {
            document.getElementById('unassignModal').classList.add('hidden');
        }

        // Assignation directe depuis la sidebar
        function assignToProject(testerId, projectId, projectName) {
            if (confirm(`Voulez-vous vraiment assigner ce testeur au projet "${projectName}" ?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("manager.testers.assign") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const testerIdInput = document.createElement('input');
                testerIdInput.type = 'hidden';
                testerIdInput.name = 'tester_id';
                testerIdInput.value = testerId;
                
                const projectIdInput = document.createElement('input');
                projectIdInput.type = 'hidden';
                projectIdInput.name = 'project_id';
                projectIdInput.value = projectId;
                
                form.appendChild(csrfToken);
                form.appendChild(testerIdInput);
                form.appendChild(projectIdInput);
                
                document.body.appendChild(form);
                form.submit();
            }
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