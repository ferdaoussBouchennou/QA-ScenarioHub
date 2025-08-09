<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-play-circle mr-3"></i>
                                Mes Campagnes de Test
                            </h1>
                            <p class="text-blue-100 text-lg">
                                Gérez et surveillez vos campagnes de test
                            </p>
                        </div>
                        <a href="{{ route('manager.campaigns.create') }}"
                            class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Nouvelle Campagne
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Campagnes -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Total Campagnes</p>
                            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $campaigns->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-play-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Planifiées -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Planifiées</p>
                            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $campaigns->where('status', \App\Models\TestCampaign::STATUS_PLANNED)->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- En cours -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">En Cours</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $campaigns->where('status', \App\Models\TestCampaign::STATUS_IN_PROGRESS)->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-play text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Terminées -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Terminées</p>
                            <p class="text-3xl font-bold text-purple-600 mt-2">{{ $campaigns->where('status', \App\Models\TestCampaign::STATUS_COMPLETED)->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6">
                <div class="p-6">
                    <form action="{{ route('manager.campaigns.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
                        
                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 placeholder-slate-500"
                                    placeholder="Rechercher une campagne, projet..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par projet --}}
                        <div class="lg:w-56">
                            <select name="project_id"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900">
                                <option value="">Tous les projets</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filtre par statut --}}
                        <div class="lg:w-48">
                            <select name="status"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900">
                                <option value="">Tous les statuts</option>
                                <option value="planned" {{ request('status') == 'planned' ? 'selected' : '' }}>Planifiée</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En cours</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminée</option>
                            </select>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-filter mr-2"></i>
                                Filtrer
                            </button>

                            @if(request()->hasAny(['search', 'project_id', 'status']))
                                <a href="{{ route('manager.campaigns.index') }}"
                                    class="bg-indigo-100 hover:bg-indigo-200 text-slate-700 font-medium px-4 py-3 rounded-xl transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des campagnes --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                        <i class="fas fa-list mr-3 text-indigo-600"></i>
                        Mes Campagnes ({{ $campaigns->total() }})
                    </h2>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($campaigns as $campaign)
                        <div class="p-6 hover:bg-slate-50 transition-all duration-200">
                            <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                
                                {{-- Informations principales --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start gap-4">
                                        {{-- Icône de campagne --}}
                                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-indigo-100 to-blue-100 rounded-xl flex items-center justify-center">
                                            <i class="fas fa-play-circle text-indigo-600 text-xl"></i>
                                        </div>

                                        {{-- Détails --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-xl font-semibold text-slate-800 hover:text-indigo-600 transition-colors">
                                                    <a href="{{ route('manager.campaigns.show', $campaign) }}">
                                                        {{ $campaign->name }}
                                                    </a>
                                                </h3>
                                                
                                                {{-- Statut --}}
                                                @switch($campaign->status)
                                                    @case('planned')
                                                        <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-calendar-alt mr-1"></i>Planifiée
                                                        </span>
                                                        @break
                                                    @case('in_progress')
                                                        <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-play mr-1"></i>En cours
                                                        </span>
                                                        @break
                                                    @case('completed')
                                                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                                            <i class="fas fa-check-circle mr-1"></i>Terminée
                                                        </span>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            @if($campaign->description)
                                                <p class="text-slate-600 mb-3 line-clamp-2">{{ $campaign->description }}</p>
                                            @endif
                                            
                                            {{-- Méta-informations --}}
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 mb-4">
                                                <span class="flex items-center bg-slate-100 px-3 py-1 rounded-full">
                                                    <i class="fas fa-folder mr-2"></i>
                                                    {{ $campaign->project->name }}
                                                </span>
                                                
                                                @if($campaign->start_date)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-calendar-start mr-2"></i>
                                                        {{ $campaign->start_date->format('d/m/Y') }}
                                                        @if($campaign->end_date)
                                                            → {{ $campaign->end_date->format('d/m/Y') }}
                                                        @endif
                                                    </span>
                                                @endif
                                                
                                                <span class="flex items-center">
                                                    <i class="fas fa-clock mr-2"></i>
                                                    Créée {{ $campaign->created_at->diffForHumans() }}
                                                </span>
                                            </div>

                                            {{-- Statistiques de test --}}
                                            <div class="flex flex-wrap items-center gap-4">
                                                <div class="bg-blue-50 px-3 py-2 rounded-lg">
                                                    <div class="text-sm text-blue-600 font-medium">
                                                        <i class="fas fa-vial mr-1"></i>
                                                        {{ $campaign->test_cases_count ?? 0 }} cas de test
                                                    </div>
                                                </div>
                                                
                                                <div class="bg-purple-50 px-3 py-2 rounded-lg">
                                                    <div class="text-sm text-purple-600 font-medium">
                                                        <i class="fas fa-play mr-1"></i>
                                                        {{ $campaign->executions_count ?? 0 }} exécutions
                                                    </div>
                                                </div>

                                                @php
                                                    $total = $campaign->test_cases_count ?? 0;
                                                    $executed = $campaign->executions_count ?? 0;
                                                    $passed = $campaign->passed_test_cases ?? 0;
                                                    $completionRate = $total > 0 ? round(($executed / $total) * 100) : 0;
                                                    $successRate = $executed > 0 ? round(($passed / $executed) * 100) : 0;
                                                @endphp

                                                @if($total > 0)
                                                    <div class="bg-emerald-50 px-3 py-2 rounded-lg">
                                                        <div class="text-sm text-emerald-600 font-medium">
                                                            <i class="fas fa-chart-line mr-1"></i>
                                                            {{ $completionRate }}% complété
                                                        </div>
                                                    </div>

                                                    @if($executed > 0)
                                                        <div class="bg-green-50 px-3 py-2 rounded-lg">
                                                            <div class="text-sm text-green-600 font-medium">
                                                                <i class="fas fa-check mr-1"></i>
                                                                {{ $successRate }}% succès
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Progress bar et actions --}}
                                <div class="flex flex-col items-end gap-4 lg:min-w-48">
                                    {{-- Progress bar circulaire --}}
                                    @if($total > 0)
                                        <div class="flex items-center gap-3">
                                            <div class="relative w-16 h-16">
                                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                                    <circle cx="18" cy="18" r="16" fill="none" stroke="#e5e7eb" stroke-width="2"></circle>
                                                    <circle cx="18" cy="18" r="16" fill="none" 
                                                        stroke="{{ $completionRate >= 75 ? '#10b981' : ($completionRate >= 50 ? '#f59e0b' : '#ef4444') }}" 
                                                        stroke-width="2"
                                                        stroke-dasharray="{{ $completionRate * 0.01 * 100.53 }} 100.53"
                                                        stroke-linecap="round"></circle>
                                                </svg>
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                    <span class="text-sm font-bold text-slate-700">{{ $completionRate }}%</span>
                                                </div>
                                            </div>
                                            <div class="text-sm">
                                                <div class="text-slate-600">{{ $executed }}/{{ $total }}</div>
                                                <div class="text-slate-500">exécutés</div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Actions --}}
                                    <div class="flex flex-wrap gap-2 justify-end">
                                        <a href="{{ route('manager.campaigns.show', $campaign) }}"
                                            class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-eye mr-2"></i>Voir
                                        </a>
                                        
                                        @if($campaign->canBeEdited())
                                            <a href="{{ route('manager.campaigns.edit', $campaign) }}"
                                                class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                <i class="fas fa-edit mr-2"></i>Modifier
                                            </a>
                                        @endif

                                        {{-- Actions de statut --}}
                                        @if($campaign->status === 'planned')
                                            <button onclick="startCampaign({{ $campaign->id }})"
                                                class="bg-green-100 hover:bg-green-200 text-green-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                <i class="fas fa-play mr-2"></i>Démarrer
                                            </button>
                                        @elseif($campaign->status === 'in_progress')
                                            <button onclick="closeCampaign({{ $campaign->id }})"
                                                class="bg-purple-100 hover:bg-purple-200 text-purple-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                <i class="fas fa-check mr-2"></i>Clôturer
                                            </button>
                                        @endif

                                        <button onclick="confirmDelete({{ $campaign->id }}, '{{ addslashes($campaign->name) }}')"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-trash mr-2"></i>Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Barre de progression linéaire en bas --}}
                            @if($total > 0 && $executed > 0)
                                <div class="mt-4 pt-4 border-t border-slate-100">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm font-medium text-slate-600">Résultats des tests</span>
                                        <span class="text-sm text-slate-500">{{ $executed }} / {{ $total }} exécutés</span>
                                    </div>
                                    <div class="w-full bg-slate-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-emerald-500 to-green-500 h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ $successRate }}%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-slate-500 mt-1">
                                        <span>{{ $passed }} réussis ({{ $successRate }}%)</span>
                                        <span>{{ $executed - $passed }} échoués</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        {{-- État vide --}}
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-r from-indigo-100 to-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-play-circle text-4xl text-indigo-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Aucune campagne trouvée</h3>
                            <p class="text-slate-600 mb-6">
                                @if(request()->hasAny(['search', 'project_id', 'status']))
                                    Aucune campagne ne correspond à vos critères de recherche
                                @else
                                    Vous n'avez pas encore créé de campagne de test
                                @endif
                            </p>
                            @if(!request()->hasAny(['search', 'project_id', 'status']))
                                <a href="{{ route('manager.campaigns.create') }}"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i>Créer votre première campagne
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($campaigns->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $campaigns->appends(request()->query())->links() }}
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
                    Êtes-vous sûr de vouloir supprimer la campagne "<span id="campaignNameToDelete" class="font-semibold"></span>" ?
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

    {{-- JavaScript --}}
    <script>
        // Suppression
        function confirmDelete(campaignId, campaignName) {
            document.getElementById('campaignNameToDelete').textContent = campaignName;
            document.getElementById('deleteForm').action = `/manager/campaigns/${campaignId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Actions de statut
        function startCampaign(campaignId) {
            if (confirm('Êtes-vous sûr de vouloir démarrer cette campagne ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/manager/campaigns/${campaignId}/start`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        function closeCampaign(campaignId) {
            if (confirm('Êtes-vous sûr de vouloir clôturer cette campagne ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/manager/campaigns/${campaignId}/close`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Fermer les modaux
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</x-app-layout>