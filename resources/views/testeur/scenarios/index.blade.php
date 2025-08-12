<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-xl shadow-md border border-gray-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-800 to-purple-800 px-6 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-list-check text-lg"></i>
                                </div>
                                Scénarios de Test
                            </h1>
                            <p class="text-indigo-100">
                                Gérez et exécutez les scénarios de test de vos projets assignés
                            </p>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('testeur.scenarios.create') }}"
                                class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center border border-white/20">
                                <i class="fas fa-plus mr-2"></i>
                                Créer un Scénario
                            </a>
                            
                            <div class="bg-white/10 rounded-lg px-4 py-3 text-white border border-white/20">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-sm">Testeur Junior</div>
                                        <div class="text-indigo-100 text-xs">Niveau d'accès</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- Total Scénarios -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Total Scénarios</p>
                            <p class="text-xl font-bold text-indigo-800">{{ $scenarios->total() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-list-check text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Scénarios Validés -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Validés</p>
                            <p class="text-xl font-bold text-green-600">
                                {{ $scenarios->where('validation_status', 'validated')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                </div>

                <!-- En Attente -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">En Attente</p>
                            <p class="text-xl font-bold text-amber-600">
                                {{ $scenarios->where('validation_status', 'pending')->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-amber-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Mes Scénarios -->
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-xs font-medium uppercase tracking-wider mb-1">Mes Scénarios</p>
                            <p class="text-xl font-bold text-blue-600">
                                {{ $scenarios->where('created_by', auth()->id())->count() }}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-edit text-blue-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-6 h-6 bg-indigo-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-filter text-white text-xs"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Filtres & Recherche</h3>
                    </div>

                    <form action="{{ route('testeur.scenarios.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900 placeholder-gray-400"
                                    placeholder="Rechercher un scénario, description ou projet..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 rounded-lg transition-colors flex items-center shadow-sm">
                                <i class="fas fa-search mr-2"></i>
                                Rechercher
                            </button>

                            @if(request()->hasAny(['search']))
                                <a href="{{ route('testeur.scenarios.index') }}"
                                    class="bg-white hover:bg-gray-50 text-gray-700 font-medium px-3 py-2 rounded-lg transition-colors flex items-center border border-gray-300">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des scénarios --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-list-check text-white text-sm"></i>
                            </div>
                            Scénarios de Test
                            <span class="ml-2 bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full text-xs font-medium">{{ $scenarios->total() }}</span>
                        </h2>
                    </div>
                </div>

                <div class="p-6">
                    @forelse($scenarios as $scenario)
                        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition-shadow">
                            <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        <div class="relative">
                                            <div class="w-12 h-12 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-sm">
                                                <i class="fas fa-play text-lg"></i>
                                            </div>
                                            @if($scenario->created_by === auth()->id())
                                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-blue-500 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-user text-white text-xs"></i>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h3 class="text-lg font-bold text-gray-800">{{ $scenario->title }}</h3>
                                                
                                                @switch($scenario->validation_status)
                                                    @case('validated')
                                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-check-circle mr-1"></i>Validé
                                                        </span>
                                                        @break
                                                    @case('pending')
                                                        <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-clock mr-1"></i>En attente
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium flex items-center">
                                                            <i class="fas fa-times-circle mr-1"></i>Rejeté
                                                        </span>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            @if($scenario->description)
                                                <p class="text-gray-600 mb-3 text-sm line-clamp-2">{{ Str::limit($scenario->description, 120) }}</p>
                                            @endif
                                            
                                            <div class="flex items-center gap-4 mb-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-folder text-blue-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-700 text-sm font-medium">{{ $scenario->project->name }}</span>
                                                </div>
                                                
                                                @if($scenario->module)
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-puzzle-piece text-purple-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-700 text-sm">{{ $scenario->module->name }}</span>
                                                </div>
                                                @endif
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                                <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                    <i class="fas fa-user mr-1 text-gray-500"></i>
                                                    {{ $scenario->creator->name }}
                                                </span>
                                                <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                    <i class="fas fa-calendar mr-1 text-blue-500"></i>
                                                    {{ $scenario->created_at->format('d/m/Y') }}
                                                </span>
                                                @if($scenario->validated_at)
                                                    <span class="flex items-center bg-gray-50 rounded px-2 py-1">
                                                        <i class="fas fa-check mr-1 text-green-500"></i>
                                                        Validé le {{ \Carbon\Carbon::parse($scenario->validated_at)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                            </div>

                                            @if($scenario->validation_status === 'rejected' && $scenario->rejection_reason)
                                                <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                                    <div class="flex items-start gap-2">
                                                        <i class="fas fa-exclamation-triangle text-red-500 mt-0.5"></i>
                                                        <div>
                                                            <div class="text-red-800 font-medium text-sm">Raison du rejet :</div>
                                                            <div class="text-red-700 text-sm">{{ $scenario->rejection_reason }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-3">
                                    <div class="flex items-center gap-6">
                                        <div class="text-center">
                                            <div class="text-sm font-bold text-indigo-800">{{ $scenario->test_cases_count ?? $scenario->testCases->count() }}</div>
                                            <div class="text-xs text-gray-500">Cas de test</div>
                                        </div>
                                        @if($scenario->validated_by)
                                            <div class="text-center">
                                                <div class="text-xs text-gray-500">Validé par</div>
                                                <div class="text-sm font-medium text-gray-800">{{ $scenario->validator->name ?? 'N/A' }}</div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('testeur.scenarios.show', $scenario->id) }}"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </a>
                                        
                                        @if($scenario->created_by === auth()->id() && $scenario->validation_status === 'pending')
                                            <a href="{{ route('testeur.scenarios.edit', $scenario->id) }}"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-edit mr-1"></i>Modifier
                                            </a>
                                        @endif
                                        
                                        @if($scenario->testCases->count() > 0)
                                            <a href="{{ route('testeur.test-cases.index', ['scenario' => $scenario->id]) }}"
                                                class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-tasks mr-1"></i>Tests
                                            </a>
                                        @else
                                            <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $scenario->id]) }}"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center shadow-sm">
                                                <i class="fas fa-plus mr-1"></i>Ajouter Test
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-list-check text-3xl text-indigo-500"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Aucun scénario trouvé</h3>
                            <p class="text-gray-600 mb-6 text-sm max-w-md mx-auto">
                                @if(request()->has('search'))
                                    Aucun scénario ne correspond à vos critères de recherche.
                                @else
                                    Vous n'avez pas encore de scénarios de test dans vos projets assignés.
                                @endif
                            </p>
                            @if(!request()->has('search'))
                                <a href="{{ route('testeur.scenarios.create') }}"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2 rounded-lg transition-colors inline-flex items-center shadow-sm">
                                    <i class="fas fa-plus mr-2"></i>
                                    Créer mon premier scénario
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                @if($scenarios->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $scenarios->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>