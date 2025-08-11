{{-- resources/views/testeur/executions/index.blade.php --}}
<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="md:flex md:items-center md:justify-between mb-6">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        <i class="fas fa-play-circle text-blue-600 mr-2"></i>
                        Mes Exécutions de Tests
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Consultez l'historique de vos exécutions de tests
                    </p>
                </div>
            </div>

            {{-- Filtres et Recherche --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('testeur.executions.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            {{-- Recherche --}}
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                    <input type="text" name="search" id="search" 
                                           value="{{ request('search') }}"
                                           placeholder="Cas de test, scénario..." 
                                           class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            {{-- Statut --}}
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                                <select name="status" id="status" 
                                        class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Tous les statuts</option>
                                    <option value="passed" {{ request('status') == 'passed' ? 'selected' : '' }}>Réussi</option>
                                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échoué</option>
                                    <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Bloqué</option>
                                    <option value="skipped" {{ request('status') == 'skipped' ? 'selected' : '' }}>Ignoré</option>
                                </select>
                            </div>

                            {{-- Date de début --}}
                            <div>
                                <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Du</label>
                                <input type="date" name="date_from" id="date_from" 
                                       value="{{ request('date_from') }}"
                                       class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            {{-- Date de fin --}}
                            <div>
                                <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Au</label>
                                <input type="date" name="date_to" id="date_to" 
                                       value="{{ request('date_to') }}"
                                       class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <div class="flex space-x-3">
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-filter mr-2"></i>
                                    Filtrer
                                </button>
                                <a href="{{ route('testeur.executions.index') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-times mr-2"></i>
                                    Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Statistiques rapides --}}
            @if($executions->total() > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                @php
                    $stats = [
                        'total' => $executions->total(),
                        'passed' => $executions->where('status', 'passed')->count(),
                        'failed' => $executions->where('status', 'failed')->count(),
                        'blocked' => $executions->where('status', 'blocked')->count(),
                    ];
                    $successRate = $stats['total'] > 0 ? round(($stats['passed'] / $stats['total']) * 100, 1) : 0;
                @endphp

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-list-check text-2xl text-gray-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Exécutions</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['total'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-2xl text-green-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Réussies</dt>
                                    <dd class="text-lg font-medium text-green-600">{{ $stats['passed'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle text-2xl text-red-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Échouées</dt>
                                    <dd class="text-lg font-medium text-red-600">{{ $stats['failed'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-percentage text-2xl text-blue-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Taux de Réussite</dt>
                                    <dd class="text-lg font-medium text-blue-600">{{ $successRate }}%</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Liste des exécutions --}}
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                @if($executions->count() > 0)
                    <ul class="divide-y divide-gray-200">
                        @foreach($executions as $execution)
                            <li class="hover:bg-gray-50 transition-colors duration-150">
                                <div class="px-4 py-4 flex items-center justify-between">
                                    <div class="flex items-center flex-1 min-w-0">
                                        {{-- Statut --}}
                                        <div class="flex-shrink-0 mr-4">
                                            @php
                                                $statusConfig = match($execution->status) {
                                                    'passed' => ['icon' => 'check-circle', 'color' => 'text-green-500', 'bg' => 'bg-green-100'],
                                                    'failed' => ['icon' => 'times-circle', 'color' => 'text-red-500', 'bg' => 'bg-red-100'],
                                                    'blocked' => ['icon' => 'exclamation-circle', 'color' => 'text-yellow-500', 'bg' => 'bg-yellow-100'],
                                                    'skipped' => ['icon' => 'minus-circle', 'color' => 'text-gray-500', 'bg' => 'bg-gray-100'],
                                                    default => ['icon' => 'question-circle', 'color' => 'text-gray-500', 'bg' => 'bg-gray-100']
                                                };
                                            @endphp
                                            <div class="w-10 h-10 rounded-full {{ $statusConfig['bg'] }} flex items-center justify-center">
                                                <i class="fas fa-{{ $statusConfig['icon'] }} {{ $statusConfig['color'] }}"></i>
                                            </div>
                                        </div>

                                        {{-- Informations principales --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-3">
                                                <p class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $execution->testCase->title }}
                                                </p>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusConfig['bg'] }} {{ $statusConfig['color'] }}">
                                                    {{ $execution->status_name }}
                                                </span>
                                            </div>
                                            <div class="mt-1 flex items-center space-x-4 text-sm text-gray-500">
                                                <span class="flex items-center">
                                                    <i class="fas fa-project-diagram mr-1"></i>
                                                    {{ $execution->testCase->scenario->title }}
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="fas fa-folder mr-1"></i>
                                                    {{ $execution->testCase->scenario->project->name }}
                                                </span>
                                                @if($execution->campaign)
                                                <span class="flex items-center">
                                                    <i class="fas fa-flag mr-1"></i>
                                                    {{ $execution->campaign->name }}
                                                </span>
                                                @endif
                                            </div>
                                            <div class="mt-1 flex items-center space-x-4 text-sm text-gray-500">
                                                <span class="flex items-center">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    {{ $execution->executed_at->format('d/m/Y H:i') }}
                                                </span>
                                                @if($execution->execution_time)
                                                <span class="flex items-center">
                                                    <i class="fas fa-stopwatch mr-1"></i>
                                                    {{ $execution->execution_time_formatted }}
                                                </span>
                                                @endif
                                                @if($execution->hasStepExecutions())
                                                <span class="flex items-center">
                                                    <i class="fas fa-list-ol mr-1"></i>
                                                    {{ $execution->stepExecutions->count() }} étapes
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex items-center space-x-2 ml-4">
                                        <a href="{{ route('testeur.executions.show', $execution) }}" 
                                           class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <i class="fas fa-eye mr-1"></i>
                                            Voir
                                        </a>
                                        <a href="{{ route('testeur.executions.edit', $execution) }}" 
                                           class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <i class="fas fa-edit mr-1"></i>
                                            Modifier
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Pagination --}}
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $executions->appends(request()->query())->links() }}
                    </div>
                @else
                    {{-- État vide --}}
                    <div class="text-center py-12">
                        <div class="mx-auto h-12 w-12 text-gray-400">
                            <i class="fas fa-play-circle text-4xl"></i>
                        </div>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune exécution trouvée</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                                Aucune exécution ne correspond à vos critères de recherche.
                            @else
                                Vous n'avez pas encore d'exécutions de tests.
                            @endif
                        </p>
                        @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                        <div class="mt-6">
                            <a href="{{ route('executions.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-times mr-2"></i>
                                Réinitialiser les filtres
                            </a>
                        </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Auto-submit form on filter change
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
    @endpush
</x-app-layout>