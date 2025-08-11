{{-- resources/views/testeur/campaigns/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('testeur.campaigns.index') }}" 
                   class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-arrow-left text-lg"></i>
                </a>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ $campaign->name }}
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        <i class="fas fa-folder-open mr-1"></i>
                        {{ $campaign->project->name }}
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                @if($campaign->status === 'planned')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-clock mr-2"></i>
                        Planifiée
                    </span>
                @elseif($campaign->status === 'in_progress')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-play mr-2"></i>
                        En cours
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check mr-2"></i>
                        Terminée
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Informations générales -->
            <div class="bg-white shadow-sm rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Informations générales
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                                    <dd class="text-sm text-gray-900 mt-1">
                                        {{ $campaign->description ?: 'Aucune description' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Période</dt>
                                    <dd class="text-sm text-gray-900 mt-1">
                                        @if($campaign->start_date)
                                            Du {{ $campaign->start_date->format('d/m/Y') }}
                                            @if($campaign->end_date)
                                                au {{ $campaign->end_date->format('d/m/Y') }}
                                            @endif
                                        @else
                                            Dates non définies
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                        <div>
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Créé par</dt>
                                    <dd class="text-sm text-gray-900 mt-1 flex items-center">
                                        <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center mr-2">
                                            <i class="fas fa-user text-gray-500 text-xs"></i>
                                        </div>
                                        {{ $campaign->project->creator->name }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Créé le</dt>
                                    <dd class="text-sm text-gray-900 mt-1">
                                        {{ $campaign->created_at->format('d/m/Y à H:i') }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques globales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-list-check text-blue-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total des tests</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $results['total_test_cases'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Exécutés</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $results['executed'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-percentage text-purple-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Taux de réussite</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($results['success_rate'], 1) }}%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-pie text-orange-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Progression</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($results['completion_rate'], 1) }}%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Répartition des résultats -->
            <div class="bg-white shadow-sm rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-chart-bar text-green-600 mr-2"></i>
                        Répartition des résultats
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-2xl font-bold text-green-600">{{ $results['passed'] }}</div>
                            <div class="text-sm text-gray-600">Réussis</div>
                        </div>
                        <div class="text-center p-4 bg-red-50 rounded-lg">
                            <div class="text-2xl font-bold text-red-600">{{ $results['failed'] }}</div>
                            <div class="text-sm text-gray-600">Échoués</div>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <div class="text-2xl font-bold text-yellow-600">{{ $results['blocked'] }}</div>
                            <div class="text-sm text-gray-600">Bloqués</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">{{ $results['skipped'] }}</div>
                            <div class="text-sm text-gray-600">Ignorés</div>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-gray-600">{{ $results['not_executed'] }}</div>
                            <div class="text-sm text-gray-600">Non exécutés</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mes cas de test à exécuter -->
            @php
                $myTestCases = collect();
                // Récupérer les cas de test assignés à l'utilisateur connecté
                if(isset($campaign->testCases)) {
                    foreach($campaign->testCases as $testCase) {
                        // Vérifier si le testeur est assigné à ce cas de test via les assignations
                        $isAssigned = DB::table('campaign_test_case_assignments')
                            ->where('campaign_id', $campaign->id)
                            ->where('test_case_id', $testCase->id)
                            ->where('user_id', auth()->id())
                            ->exists();
                        
                        if($isAssigned) {
                            $myTestCases->push($testCase);
                        }
                    }
                }
            @endphp

            @if($myTestCases->count() > 0)
                <div class="bg-white shadow-sm rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-tasks text-blue-600 mr-2"></i>
                            Mes cas de test assignés
                        </h3>
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                            {{ $myTestCases->count() }} cas de test
                        </span>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @foreach($myTestCases as $testCase)
                            @php
                                $latestExecution = $testCase->executions->where('executed_by', auth()->id())
                                    ->where('campaign_id', $campaign->id)->first();
                            @endphp
                            <div class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <h4 class="text-base font-medium text-gray-900">
                                                {{ $testCase->title }}
                                            </h4>
                                            @if($latestExecution)
                                                @if($latestExecution->status === 'passed')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check mr-1"></i>
                                                        Réussi
                                                    </span>
                                                @elseif($latestExecution->status === 'failed')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-times mr-1"></i>
                                                        Échoué
                                                    </span>
                                                @elseif($latestExecution->status === 'blocked')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                                        Bloqué
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <i class="fas fa-forward mr-1"></i>
                                                        Ignoré
                                                    </span>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Non exécuté
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <p class="text-sm text-gray-600 mt-2">
                                            <i class="fas fa-flask mr-1"></i>
                                            {{ $testCase->scenario->title }}
                                            @if($testCase->module)
                                                <span class="text-gray-400">•</span>
                                                <i class="fas fa-cube mr-1"></i>
                                                {{ $testCase->module->name }}
                                            @endif
                                        </p>
                                        
                                        @if($testCase->description)
                                            <p class="text-xs text-gray-500 mt-2">
                                                {{ Str::limit($testCase->description, 100) }}
                                            </p>
                                        @endif

                                        @if($latestExecution)
                                            <div class="mt-3 text-xs text-gray-500">
                                                <i class="fas fa-clock mr-1"></i>
                                                Exécuté le {{ $latestExecution->executed_at->format('d/m/Y à H:i') }}
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="flex items-center space-x-3">
                                        @if(!$latestExecution)
                                            <a href="{{ route('testeur.executions.create', ['test_case_id' => $testCase->id, 'campaign_id' => $campaign->id]) }}" 
                                               class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                                                <i class="fas fa-play mr-2"></i>
                                                Exécuter
                                            </a>
                                        @else
                                            <a href="{{ route('testeur.executions.show', $latestExecution) }}" 
                                               class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition">
                                                <i class="fas fa-eye mr-2"></i>
                                                Voir résultat
                                            </a>
                                            <a href="{{ route('testeur.executions.create', ['test_case_id' => $testCase->id, 'campaign_id' => $campaign->id]) }}" 
                                               class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                                                <i class="fas fa-redo mr-2"></i>
                                                Ré-exécuter
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Tous les cas de test de la campagne -->
            @if(isset($campaign->testCases) && $campaign->testCases->count() > 0)
                <div class="bg-white shadow-sm rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-list text-gray-600 mr-2"></i>
                            Tous les cas de test de la campagne
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Cas de test
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Scénario
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Assigné à
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Statut
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Dernière exécution
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($campaign->testCases as $testCase)
                                    @php
                                        $assignments = DB::table('campaign_test_case_assignments')
                                            ->join('users', 'campaign_test_case_assignments.user_id', '=', 'users.id')
                                            ->where('campaign_id', $campaign->id)
                                            ->where('test_case_id', $testCase->id)
                                            ->select('users.name', 'users.id')
                                            ->get();
                                        
                                        $latestExecution = $testCase->executions->where('campaign_id', $campaign->id)->first();
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $testCase->title }}
                                                </div>
                                                @if($testCase->module)
                                                    <div class="text-xs text-gray-500">
                                                        {{ $testCase->module->name }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $testCase->scenario->title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($assignments->count() > 0)
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($assignments as $assignment)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                            {{ $assignment->id === auth()->id() ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                                            @if($assignment->id === auth()->id())
                                                                <i class="fas fa-user-check mr-1"></i>
                                                            @endif
                                                            {{ $assignment->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400">Non assigné</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($latestExecution)
                                                @if($latestExecution->status === 'passed')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check mr-1"></i>
                                                        Réussi
                                                    </span>
                                                @elseif($latestExecution->status === 'failed')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-times mr-1"></i>
                                                        Échoué
                                                    </span>
                                                @elseif($latestExecution->status === 'blocked')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                                        Bloqué
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <i class="fas fa-forward mr-1"></i>
                                                        Ignoré
                                                    </span>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Non exécuté
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($latestExecution)
                                                <div>{{ $latestExecution->executed_at->format('d/m/Y') }}</div>
                                                <div class="text-xs">par {{ $latestExecution->executor->name }}</div>
                                            @else
                                                <span class="text-gray-400">Aucune</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Actions rapides -->
            @if($campaign->status === 'in_progress' && $myTestCases->count() > 0)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-rocket text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-base font-medium text-blue-900">
                                Actions rapides
                            </h3>
                            <p class="text-sm text-blue-700 mt-1">
                                Vous avez {{ $myTestCases->where(function($tc) use ($campaign) { 
                                    return !$tc->executions->where('campaign_id', $campaign->id)->where('executed_by', auth()->id())->count(); 
                                })->count() }} cas de test en attente d'exécution.
                            </p>
                        </div>
                        <div class="ml-4">
                            <a href="{{ route('testeur.executions.index', ['campaign_id' => $campaign->id]) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                                <i class="fas fa-play mr-2"></i>
                                Commencer les tests
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>