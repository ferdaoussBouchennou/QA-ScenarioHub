<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen p-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Header avec style testeur --}}
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-cyan-500 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-clipboard-list mr-3"></i>
                                Mes Scénarios de Test
                            </h1>
                            <p class="text-blue-100 text-lg">
                                Gérez et créez vos scénarios de test
                            </p>
                        </div>
                        
                        {{-- Bouton de création --}}
                        <div class="flex gap-3">
                            <a href="{{ route('testeur.scenarios.create') }}"
                                class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center border border-white/20">
                                <i class="fas fa-plus mr-2"></i>
                                Nouveau Scénario
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau de bord statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Scénarios -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Total Scénarios</p>
                            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $scenarios->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Scénarios Validés -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Validés</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-2">
                                {{ $scenarios->where('validation_status', 'validated')->count() }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- En Attente -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">En Attente</p>
                            <p class="text-3xl font-bold text-amber-600 mt-2">
                                {{ $scenarios->where('validation_status', 'pending')->count() }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Rejetés -->
                <div class="bg-white rounded-xl p-6 shadow-lg border border-slate-200 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-500 text-sm font-medium uppercase tracking-wide">Rejetés</p>
                            <p class="text-3xl font-bold text-red-600 mt-2">
                                {{ $scenarios->where('validation_status', 'rejected')->count() }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-times-circle text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres et recherche --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 mb-6">
                <div class="p-6">
                    <form action="{{ route('testeur.scenarios.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
                        
                        {{-- Barre de recherche --}}
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-slate-400"></i>
                                </div>
                                <input type="text" name="search"
                                    class="block w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-slate-900 placeholder-slate-500"
                                    placeholder="Rechercher un scénario par titre ou description..." 
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Filtre par statut de validation --}}
                        <div class="lg:w-48">
                            <select name="validation_status"
                                class="block w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-slate-900">
                                <option value="">Tous les statuts</option>
                                <option value="pending" {{ request('validation_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="validated" {{ request('validation_status') == 'validated' ? 'selected' : '' }}>Validés</option>
                                <option value="rejected" {{ request('validation_status') == 'rejected' ? 'selected' : '' }}>Rejetés</option>
                            </select>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex gap-3">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 flex items-center">
                                <i class="fas fa-filter mr-2"></i>
                                Filtrer
                            </button>

                            @if(request()->hasAny(['search', 'validation_status']))
                                <a href="{{ route('testeur.scenarios.index') }}"
                                    class="bg-blue-100 hover:bg-blue-200 text-slate-700 font-medium px-4 py-3 rounded-xl transition-all duration-200 flex items-center">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Liste des scénarios --}}
            <div class="bg-white rounded-xl shadow-lg border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center">
                            <i class="fas fa-clipboard-list mr-3 text-blue-600"></i>
                            Scénarios ({{ $scenarios->total() }})
                        </h2>
                    </div>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($scenarios as $scenario)
                        <div class="p-6 hover:bg-slate-50 transition-all duration-200">
                            <div class="flex items-start gap-4">
                                
                                {{-- Icône de statut --}}
                                <div class="flex-shrink-0 pt-1">
                                    @if($scenario->validation_status === 'validated')
                                        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-emerald-600"></i>
                                        </div>
                                    @elseif($scenario->validation_status === 'pending')
                                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-clock text-amber-600"></i>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-times text-red-600"></i>
                                        </div>
                                    @endif
                                </div>

                                {{-- Contenu principal --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                                        
                                        {{-- Informations du scénario --}}
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-lg font-semibold text-slate-800 hover:text-blue-600 transition-colors">
                                                    <a href="{{ route('testeur.scenarios.show', $scenario) }}">
                                                        {{ $scenario->title }}
                                                    </a>
                                                </h3>
                                                
                                                {{-- Badge de statut --}}
                                                @if($scenario->validation_status === 'validated')
                                                    <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium">
                                                        <i class="fas fa-check mr-1"></i>Validé
                                                    </span>
                                                @elseif($scenario->validation_status === 'pending')
                                                    <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">
                                                        <i class="fas fa-clock mr-1"></i>En attente
                                                    </span>
                                                @else
                                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                                                        <i class="fas fa-times mr-1"></i>Rejeté
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($scenario->description)
                                                <p class="text-slate-600 mb-3 line-clamp-2">{{ $scenario->description }}</p>
                                            @endif
                                            
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 mb-3">
                                                <span class="flex items-center">
                                                    <i class="fas fa-project-diagram mr-2"></i>
                                                    {{ $scenario->project->name }}
                                                </span>
                                                
                                                @if($scenario->module)
                                                    <span class="flex items-center">
                                                        <i class="fas fa-cube mr-2"></i>
                                                        {{ $scenario->module->name }}
                                                    </span>
                                                @endif
                                                
                                                <span class="flex items-center">
                                                    <i class="fas fa-calendar mr-2"></i>
                                                    {{ $scenario->created_at->format('d/m/Y') }}
                                                </span>

                                                <span class="flex items-center">
                                                    <i class="fas fa-list mr-2"></i>
                                                    {{ $scenario->test_cases_count }} cas de test
                                                </span>
                                            </div>

                                            {{-- Message de rejet --}}
                                            @if($scenario->validation_status === 'rejected' && $scenario->rejection_reason)
                                                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-3">
                                                    <p class="text-sm text-red-700">
                                                        <strong>Raison du rejet:</strong> {{ $scenario->rejection_reason }}
                                                    </p>
                                                </div>
                                            @endif

                                            {{-- Informations de validation --}}
                                            @if($scenario->validated_at && $scenario->validator)
                                                <div class="text-xs text-slate-500">
                                                    @if($scenario->validation_status === 'validated')
                                                        Validé par {{ $scenario->validator->name }} le {{ $scenario->validated_at->format('d/m/Y à H:i') }}
                                                    @elseif($scenario->validation_status === 'rejected')
                                                        Rejeté par {{ $scenario->validator->name }} le {{ $scenario->validated_at->format('d/m/Y à H:i') }}
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Actions --}}
                                        <div class="flex flex-col gap-2">
                                            <div class="flex gap-2">
                                                <a href="{{ route('testeur.scenarios.show', $scenario) }}"
                                                    class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                    <i class="fas fa-eye mr-2"></i>Voir
                                                </a>
                                                
                                                {{-- Bouton d'édition (seulement pour les scénarios en attente) --}}
                                                @if($scenario->validation_status === 'pending')
                                                    <a href="{{ route('testeur.scenarios.edit', $scenario) }}"
                                                        class="bg-amber-100 hover:bg-amber-200 text-amber-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                        <i class="fas fa-edit mr-2"></i>Modifier
                                                    </a>
                                                    
                                                    <form action="{{ route('testeur.scenarios.destroy', $scenario) }}" method="POST" class="inline"
                                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce scénario ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                            <i class="fas fa-trash mr-2"></i>Supprimer
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                {{-- Lien vers les cas de test --}}
                                                @if($scenario->test_cases_count > 0)
                                                    <a href="{{ route('testeur.test-cases.index', ['scenario_id' => $scenario->id]) }}"
                                                        class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                        <i class="fas fa-tasks mr-2"></i>Cas de test
                                                    </a>
                                                @else
                                                    <a href="{{ route('testeur.test-cases.create', ['scenario_id' => $scenario->id]) }}"
                                                        class="bg-green-100 hover:bg-green-200 text-green-700 px-3 py-2 rounded-lg transition-all duration-200 flex items-center text-sm font-medium">
                                                        <i class="fas fa-plus mr-2"></i>Ajouter cas
                                                    </a>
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
                            <div class="w-24 h-24 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-clipboard-list text-4xl text-blue-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-800 mb-2">Aucun scénario trouvé</h3>
                            <p class="text-slate-600 mb-6">
                                @if(request()->hasAny(['search', 'validation_status']))
                                    Aucun scénario ne correspond à vos critères de recherche
                                @else
                                    Vous n'avez pas encore créé de scénarios de test
                                @endif
                            </p>
                            @if(!request()->hasAny(['search', 'validation_status']))
                                <a href="{{ route('testeur.scenarios.create') }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-xl transition-all duration-200 inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i>
                                    Créer mon premier scénario
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($scenarios->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $scenarios->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-emerald-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.fixed.top-4.right-4').remove();
            }, 5000);
        </script>
    @endif

    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.fixed.top-4.right-4').remove();
            }, 5000);
        </script>
    @endif
</x-app-layout>