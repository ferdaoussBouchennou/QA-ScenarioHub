<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white flex-1">
                            <div class="flex items-center mb-3">
                                <a href="{{ route('testeur.scenarios.index') }}" 
                                   class="bg-white/20 hover:bg-white/30 rounded-lg p-2 mr-3 transition-colors">
                                    <i class="fas fa-arrow-left"></i>
                                </a>
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-play text-lg"></i>
                                </div>
                                <div>
                                    <h1 class="text-2xl font-bold">{{ $testScenario->title }}</h1>
                                    <p class="text-indigo-100 text-sm">Scénario de test - {{ $testScenario->project->name }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            @if($testScenario->created_by === auth()->id() && $testScenario->validation_status === 'pending')
                                <a href="{{ route('testeur.scenarios.edit', $testScenario->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
                                    <i class="fas fa-edit mr-2"></i>
                                    Modifier
                                </a>
                            @endif
                            
                            @if($testScenario->testCases->count() > 0)
                                <a href="{{ route('testeur.test-cases.index', ['scenario' => $testScenario->id]) }}"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
                                    <i class="fas fa-tasks mr-2"></i>
                                    Voir les Tests ({{ $testScenario->testCases->count() }})
                                </a>
                            @else
                                <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center">
                                    <i class="fas fa-plus mr-2"></i>
                                    Ajouter un Test
                                </a>
                            @endif

                            <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                                @switch($testScenario->validation_status)
                                    @case('validated')
                                        <div class="flex items-center">
                                            <i class="fas fa-check-circle text-green-300 mr-2"></i>
                                            <span class="font-medium">Validé</span>
                                        </div>
                                        @break
                                    @case('pending')
                                        <div class="flex items-center">
                                            <i class="fas fa-clock text-amber-300 mr-2"></i>
                                            <span class="font-medium">En attente</span>
                                        </div>
                                        @break
                                    @case('rejected')
                                        <div class="flex items-center">
                                            <i class="fas fa-times-circle text-red-300 mr-2"></i>
                                            <span class="font-medium">Rejeté</span>
                                        </div>
                                        @break
                                @endswitch
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations du scénario --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                {{-- Informations principales --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-info-circle text-white text-sm"></i>
                                </div>
                                Détails du Scénario
                            </h2>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-6">
                                {{-- Titre --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                        <p class="text-gray-900 font-medium">{{ $testScenario->title }}</p>
                                    </div>
                                </div>

                                {{-- Description --}}
                                @if($testScenario->description)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                            <p class="text-gray-900 whitespace-pre-wrap">{{ $testScenario->description }}</p>
                                        </div>
                                    </div>
                                @endif

                                {{-- Projet et Module --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Projet</label>
                                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-folder text-white text-xs"></i>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-blue-900">{{ $testScenario->project->name }}</p>
                                                    <p class="text-xs text-blue-700">Créé par {{ $testScenario->project->creator->name }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($testScenario->module)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Module</label>
                                            <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                                        <i class="fas fa-puzzle-piece text-white text-xs"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-medium text-purple-900">{{ $testScenario->module->name }}</p>
                                                        @if($testScenario->module->description)
                                                            <p class="text-xs text-purple-700">{{ Str::limit($testScenario->module->description, 50) }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Raison du rejet --}}
                                @if($testScenario->validation_status === 'rejected' && $testScenario->rejection_reason)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Raison du rejet</label>
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                            <div class="flex items-start">
                                                <i class="fas fa-exclamation-triangle text-red-500 mt-0.5 mr-3"></i>
                                                <p class="text-red-800">{{ $testScenario->rejection_reason }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar - Métadonnées --}}
                <div class="space-y-6">
                    {{-- Statistiques --}}
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-base font-bold text-gray-800 flex items-center">
                                <div class="w-6 h-6 bg-green-600 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-chart-bar text-white text-xs"></i>
                                </div>
                                Statistiques
                            </h3>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-3 bg-indigo-50 rounded-lg border border-indigo-200">
                                    <span class="text-sm font-medium text-indigo-800">Cas de test</span>
                                    <span class="text-lg font-bold text-indigo-600">{{ $testScenario->testCases->count() }}</span>
                                </div>

                                @if($testScenario->testCases->count() > 0)
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-2 bg-green-50 rounded-lg text-center border border-green-200">
                                            <div class="text-xs font-medium text-green-800">Réussis</div>
                                            <div class="text-sm font-bold text-green-600">
                                                {{ $testScenario->testCases->where('status', 'passed')->count() }}
                                            </div>
                                        </div>
                                        <div class="p-2 bg-red-50 rounded-lg text-center border border-red-200">
                                            <div class="text-xs font-medium text-red-800">Échoués</div>
                                            <div class="text-sm font-bold text-red-600">
                                                {{ $testScenario->testCases->where('status', 'failed')->count() }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Métadonnées --}}
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-base font-bold text-gray-800 flex items-center">
                                <div class="w-6 h-6 bg-gray-600 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-info text-white text-xs"></i>
                                </div>
                                Informations
                            </h3>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Créé par</label>
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-blue-600 text-xs"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $testScenario->creator->name }}</p>
                                            <p class="text-xs text-gray-600">{{ ucfirst($testScenario->creator->role) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Date de création</label>
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-calendar-plus text-blue-500 mr-2"></i>
                                        <span class="text-sm">{{ $testScenario->created_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Dernière modification</label>
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-calendar-edit text-amber-500 mr-2"></i>
                                        <span class="text-sm">{{ $testScenario->updated_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>

                                @if($testScenario->validated_at)
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">
                                            {{ $testScenario->validation_status === 'validated' ? 'Validé' : 'Rejeté' }}
                                        </label>
                                        <div class="space-y-2">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-{{ $testScenario->validation_status === 'validated' ? 'green' : 'red' }}-100 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-user-check text-{{ $testScenario->validation_status === 'validated' ? 'green' : 'red' }}-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-800">{{ $testScenario->validator->name }}</p>
                                                    <p class="text-xs text-gray-600">{{ ucfirst($testScenario->validator->role) }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center text-gray-700">
                                                <i class="fas fa-calendar-check text-green-500 mr-2"></i>
                                                <span class="text-sm">{{ $testScenario->validated_at->format('d/m/Y à H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Actions rapides --}}
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-base font-bold text-gray-800 flex items-center">
                                <div class="w-6 h-6 bg-purple-600 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-bolt text-white text-xs"></i>
                                </div>
                                Actions rapides
                            </h3>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-3">
                                @if($testScenario->testCases->count() === 0)
                                    <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                        class="w-full bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center justify-center">
                                        <i class="fas fa-plus mr-2"></i>
                                        Créer le premier test
                                    </a>
                                @else
                                    <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                        class="w-full bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center justify-center">
                                        <i class="fas fa-plus mr-2"></i>
                                        Ajouter un test
                                    </a>
                                @endif

                                @if($testScenario->created_by === auth()->id() && $testScenario->validation_status === 'pending')
                                    <a href="{{ route('testeur.scenarios.edit', $testScenario->id) }}"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center justify-center">
                                        <i class="fas fa-edit mr-2"></i>
                                        Modifier le scénario
                                    </a>

                                    <form action="{{ route('testeur.scenarios.destroy', $testScenario->id) }}" method="POST" 
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce scénario ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center justify-center">
                                            <i class="fas fa-trash mr-2"></i>
                                            Supprimer le scénario
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Liste des cas de test --}}
            @if($testScenario->testCases->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tasks text-white text-sm"></i>
                                </div>
                                Cas de Test
                                <span class="ml-2 bg-purple-100 text-purple-800 px-2 py-0.5 rounded-full text-xs font-medium">
                                    {{ $testScenario->testCases->count() }}
                                </span>
                            </h2>
                            <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center text-sm">
                                <i class="fas fa-plus mr-2"></i>
                                Ajouter un test
                            </a>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($testScenario->testCases as $testCase)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 hover:shadow-sm transition-shadow">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-vial text-white text-xs"></i>
                                                </div>
                                                <h4 class="font-semibold text-gray-800">{{ $testCase->title }}</h4>
                                                
                                                @if($testCase->status)
                                                    @switch($testCase->status)
                                                        @case('passed')
                                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                                <i class="fas fa-check mr-1"></i>Réussi
                                                            </span>
                                                            @break
                                                        @case('failed')
                                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                                <i class="fas fa-times mr-1"></i>Échoué
                                                            </span>
                                                            @break
                                                        @case('pending')
                                                            <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                                <i class="fas fa-clock mr-1"></i>En attente
                                                            </span>
                                                            @break
                                                    @endswitch
                                                @endif
                                            </div>
                                            
                                            @if($testCase->description)
                                                <p class="text-gray-600 text-sm mb-2">{{ Str::limit($testCase->description, 100) }}</p>
                                            @endif

                                            <div class="flex items-center gap-4 text-xs text-gray-500">
                                                @if($testCase->module)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-puzzle-piece mr-1"></i>
                                                        {{ $testCase->module->name }}
                                                    </span>
                                                @endif
                                                <span class="flex items-center">
                                                    <i class="fas fa-user mr-1"></i>
                                                    {{ $testCase->creator->name }}
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    {{ $testCase->created_at->format('d/m/Y') }}
                                                </span>
                                                @if($testCase->steps && $testCase->steps->count() > 0)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-list-ol mr-1"></i>
                                                        {{ $testCase->steps->count() }} étapes
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex gap-2">
                                            <a href="{{ route('testeur.test-cases.show', $testCase->id) }}"
                                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center">
                                                <i class="fas fa-eye mr-1"></i>Voir
                                            </a>
                                            @if($testCase->created_by === auth()->id())
                                                <a href="{{ route('testeur.test-cases.edit', $testCase->id) }}"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center">
                                                    <i class="fas fa-edit mr-1"></i>Modifier
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-tasks text-3xl text-purple-500"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Aucun cas de test</h3>
                        <p class="text-gray-600 mb-6 text-sm max-w-md mx-auto">
                            Ce scénario n'a pas encore de cas de test. Créez le premier cas de test pour commencer les tests.
                        </p>
                        <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                            class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-2 rounded-lg transition-colors inline-flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Créer le premier cas de test
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>