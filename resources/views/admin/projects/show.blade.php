<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- En-tête avec actions -->
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $project->name }}</h1>
                    @if($project->description)
                        <p class="text-lg text-gray-600">{{ $project->description }}</p>
                    @endif
                </div>
                <div class="flex gap-2">
                    @if(auth()->user()->isAdmin() || (auth()->user()->isManager() && $project->created_by === auth()->id()))
                        <a href="{{ route('projects.edit', $project) }}" class="flex items-center px-4 py-2 bg-purple-700 border border-purple-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-purple-600">
                            <i class="fas fa-edit mr-2"></i>
                            Modifier
                        </a>
                    @endif
                    <a href="{{ route('projects.index') }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>
                    @if(auth()->user()->isAdmin())
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center px-4 py-2 bg-red-600 border border-red-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-red-700">
                                <i class="fas fa-trash mr-2"></i>
                                Supprimer
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Métriques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-project-diagram text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Statut</p>
                        <div class="flex items-center mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($project->status === 'active') bg-green-100 text-green-800
                                @elseif($project->status === 'inactive') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                <div class="w-1.5 h-1.5 rounded-full mr-1
                                    @if($project->status === 'active') bg-green-400
                                    @elseif($project->status === 'inactive') bg-yellow-400
                                    @else bg-gray-400 @endif"></div>
                                @if($project->status === 'active') Actif
                                @elseif($project->status === 'inactive') Inactif
                                @else Archivé @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Testeurs</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $project->testers->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-list-check text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Scénarios</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $project->testScenarios->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-rocket text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Campagnes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $project->campaigns->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Colonne principale -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Informations du projet -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-gray-500"></i>
                            Informations du projet
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Responsable</dt>
                                <dd class="text-sm text-gray-900 flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-white text-xs font-semibold">
                                            {{ strtoupper(substr($project->creator->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ $project->creator->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $project->creator->email }}</p>
                                    </div>
                                </dd>
                            </div>
                            
                            @if($project->version)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Version</dt>
                                <dd class="text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ $project->version }}
                                    </span>
                                </dd>
                            </div>
                            @endif
                            
                            @if($project->start_date)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Date de début</dt>
                                <dd class="text-sm text-gray-900">
                                    <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                                    {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                                </dd>
                            </div>
                            @endif
                            
                            @if($project->end_date)
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Date de fin</dt>
                                <dd class="text-sm text-gray-900">
                                    <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                                    {{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }}
                                </dd>
                            </div>
                            @endif
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Créé le</dt>
                                <dd class="text-sm text-gray-900">
                                    <i class="fas fa-clock mr-2 text-gray-400"></i>
                                    {{ $project->created_at->format('d/m/Y à H:i') }}
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Modifié le</dt>
                                <dd class="text-sm text-gray-900">
                                    <i class="fas fa-edit mr-2 text-gray-400"></i>
                                    {{ $project->updated_at->format('d/m/Y à H:i') }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Modules -->
                @if($project->modules->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-cubes mr-2 text-gray-500"></i>
                            Modules ({{ $project->modules->count() }})
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($project->modules as $module)
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 border border-blue-200 hover:shadow-md transition-shadow">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-900">{{ $module->name }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Scénarios de test -->
                @if($project->testScenarios->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-list-check mr-2 text-gray-500"></i>
                            Scénarios de test ({{ $project->testScenarios->count() }})
                        </h3>
                        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                        <a href="{{ route('admin.scenarios.create', ['project_id' => $project->id]) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus mr-1"></i>
                            Nouveau
                        </a>
                        @endif
                    </div>
                    <div class="divide-y divide-gray-200">
                        @foreach($project->testScenarios->take(5) as $scenario)
                        <div class="px-6 py-4 hover:bg-gray-50 transition-colors cursor-pointer">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $scenario->name }}</h4>
                                        <div class="ml-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-vial mr-1"></i>
                                                Test
                                            </span>
                                        </div>
                                    </div>
                                    @if($scenario->description)
                                    <p class="text-sm text-gray-500">{{ Str::limit($scenario->description, 100) }}</p>
                                    @endif
                                    <div class="flex items-center mt-2 text-xs text-gray-400">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $scenario->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <i class="fas fa-chevron-right text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        @if($project->testScenarios->count() > 5)
                        <div class="px-6 py-4 bg-gray-50 text-center">
                            <a href="{{ route('admin.scenarios.index', ['project_id' => $project->id]) }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Voir tous les {{ $project->testScenarios->count() }} scénarios
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-list-check text-gray-300 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun scénario de test</h3>
                        <p class="text-gray-500 mb-6">Commencez par créer votre premier scénario de test.</p>
                        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                        <a href="{{ route('admin.scenarios.create', ['project_id' => $project->id]) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>
                            Créer un scénario
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Équipe -->
                @if($project->testers->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-users mr-2 text-gray-500"></i>
                            Équipe ({{ $project->testers->count() }})
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <div class="space-y-4">
                            @foreach($project->testers as $tester)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-semibold">
                                        {{ strtoupper(substr($tester->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $tester->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $tester->email }}</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-circle text-green-400 mr-1" style="font-size: 6px;"></i>
                                        Actif
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-8 text-center">
                        <i class="fas fa-user-plus text-gray-300 text-3xl mb-3"></i>
                        <h3 class="text-sm font-medium text-gray-900 mb-2">Aucun testeur assigné</h3>
                        <p class="text-xs text-gray-500">Assignez des testeurs à ce projet.</p>
                    </div>
                </div>
                @endif

                <!-- Campagnes récentes -->
                @if($project->campaigns && $project->campaigns->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-rocket mr-2 text-gray-500"></i>
                            Campagnes récentes
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @foreach($project->campaigns->take(3) as $campaign)
                        <div class="px-6 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-sm font-medium text-gray-900 truncate">{{ $campaign->name }}</h4>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ml-2
                                    @if($campaign->status === 'completed') bg-green-100 text-green-800
                                    @elseif($campaign->status === 'running') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $campaign->status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $campaign->created_at->diffForHumans() }}
                            </p>
                        </div>
                        @endforeach
                        
                        @if($project->campaigns->count() > 3)
                        <div class="px-6 py-3 bg-gray-50 text-center">
                            <a href="{{ route('admin.campaigns.index', ['project_id' => $project->id]) }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                Voir toutes les campagnes
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Actions rapides -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Actions rapides</h3>
                    </div>
                    <div class="px-6 py-6">
                        <div class="space-y-3">
                            @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                            <a href="{{ route('admin.scenarios.create', ['project_id' => $project->id]) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Nouveau scénario
                            </a>
                            <a href="{{ route('admin.campaigns.create', ['project_id' => $project->id]) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-rocket mr-2"></i>
                                Nouvelle campagne
                            </a>
                            @endif
                            <a href="#" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-file-pdf mr-2"></i>
                                Générer rapport
                            </a>
                            <a href="#" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-download mr-2"></i>
                                Exporter données
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>