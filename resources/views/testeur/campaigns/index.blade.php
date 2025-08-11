{{-- resources/views/testeur/campaigns/index.blade.php --}}
<x-app-layout>
    <div class="container mx-auto">
        {{-- Header --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-clipboard-list text-blue-600 mr-3"></i>
                            Mes Campagnes de Test
                        </h1>
                        <p class="text-gray-600 mt-1">Campagnes où vous êtes assigné</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-user-check mr-1"></i>
                            {{ auth()->user()->name }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filtres et Recherche --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="p-6">
                <form method="GET" action="{{ route('testeur.campaigns.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- Recherche --}}
                        <div class="md:col-span-2">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search mr-1"></i>
                                Rechercher
                            </label>
                            <input type="text" 
                                   name="search" 
                                   id="search"
                                   value="{{ request('search') }}"
                                   placeholder="Nom de campagne, description ou projet..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        {{-- Statut --}}
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-filter mr-1"></i>
                                Statut
                            </label>
                            <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Tous les statuts</option>
                                <option value="planned" {{ request('status') == 'planned' ? 'selected' : '' }}>Planifiée</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En cours</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminée</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('testeur.campaigns.index') }}" 
                           class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                            Réinitialiser
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                            <i class="fas fa-search mr-2"></i>
                            Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Liste des campagnes --}}
        @if($campaigns->count() > 0)
            <div class="space-y-4">
                @foreach($campaigns as $campaign)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $campaign->name }}
                                        </h3>
                                        @if($campaign->status == 'planned')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-clock mr-1"></i>
                                                Planifiée
                                            </span>
                                        @elseif($campaign->status == 'in_progress')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-play mr-1"></i>
                                                En cours
                                            </span>
                                        @elseif($campaign->status == 'completed')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>
                                                Terminée
                                            </span>
                                        @endif
                                    </div>

                                    <div class="text-sm text-gray-600 mb-3">
                                        <i class="fas fa-project-diagram mr-1"></i>
                                        Projet: <span class="font-medium">{{ $campaign->project->name }}</span>
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-user mr-1"></i>
                                        Créé par: <span class="font-medium">{{ $campaign->project->creator->name }}</span>
                                    </div>

                                    @if($campaign->description)
                                        <p class="text-gray-700 mb-3 line-clamp-2">{{ $campaign->description }}</p>
                                    @endif

                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-list-check mr-2 text-blue-500"></i>
                                            <span>{{ $campaign->test_cases_count ?? 0 }} cas de test</span>
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-play-circle mr-2 text-green-500"></i>
                                            <span>{{ $campaign->executions_count ?? 0 }} exécutions</span>
                                        </div>
                                        @if($campaign->start_date)
                                            <div class="flex items-center text-sm text-gray-600">
                                                <i class="fas fa-calendar-start mr-2 text-purple-500"></i>
                                                <span>{{ $campaign->start_date->format('d/m/Y') }}</span>
                                            </div>
                                        @endif
                                        @if($campaign->end_date)
                                            <div class="flex items-center text-sm text-gray-600">
                                                <i class="fas fa-calendar-check mr-2 text-red-500"></i>
                                                <span>{{ $campaign->end_date->format('d/m/Y') }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Barre de progression --}}
                                    @php
                                        $totalTests = $campaign->test_cases_count ?? 0;
                                        $completedTests = $campaign->executions_count ?? 0;
                                        $progressPercentage = $totalTests > 0 ? round(($completedTests / $totalTests) * 100, 1) : 0;
                                    @endphp
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ $progressPercentage }}%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-500">
                                        <span>Progression: {{ $progressPercentage }}%</span>
                                        <span>{{ $completedTests }}/{{ $totalTests }}</span>
                                    </div>
                                </div>

                                <div class="ml-6">
                                    <a href="{{ route('testeur.campaigns.show', $campaign) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-eye mr-2"></i>
                                        Voir détails
                                    </a>
                                </div>
                            </div>

                            {{-- Informations supplémentaires --}}
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <div class="flex items-center space-x-4">
                                        <span>
                                            <i class="fas fa-calendar-plus mr-1"></i>
                                            Créée le {{ $campaign->created_at->format('d/m/Y à H:i') }}
                                        </span>
                                        @if($campaign->started_at)
                                            <span>
                                                <i class="fas fa-play mr-1"></i>
                                                Démarrée le {{ $campaign->started_at->format('d/m/Y à H:i') }}
                                            </span>
                                        @endif
                                        @if($campaign->completed_at)
                                            <span>
                                                <i class="fas fa-flag-checkered mr-1"></i>
                                                Terminée le {{ $campaign->completed_at->format('d/m/Y à H:i') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        @if($campaign->status == 'in_progress')
                                            <div class="flex items-center">
                                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-1"></div>
                                                <span class="text-green-600 font-medium">Active</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $campaigns->appends(request()->query())->links() }}
            </div>
        @else
            {{-- État vide --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="text-center py-16">
                    <div class="mx-auto h-24 w-24 text-gray-300 mb-6">
                        <i class="fas fa-clipboard-list text-6xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune campagne trouvée</h3>
                    <p class="text-gray-500 mb-6 max-w-md mx-auto">
                        @if(request()->hasAny(['search', 'status']))
                            Aucune campagne ne correspond à vos critères de recherche.
                        @else
                            Vous n'êtes assigné à aucune campagne pour le moment.
                        @endif
                    </p>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('testeur.campaigns.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-refresh mr-2"></i>
                            Voir toutes les campagnes
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        // Auto-submit du formulaire de recherche après une pause
        let searchTimeout;
        document.getElementById('search').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });

        // Amélioration UX pour les filtres
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
    @endpush
</x-app-layout>