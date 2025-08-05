<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- En-tête avec actions -->
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center mb-2">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $testScenario->title }}</h1>
                        @php
                            $statusConfig = [
                                'pending' => [
                                    'class' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'icon' => 'fa-clock',
                                    'text' => 'En attente',
                                ],
                                'validated' => [
                                    'class' => 'bg-green-100 text-green-800 border-green-200',
                                    'icon' => 'fa-check-circle',
                                    'text' => 'Validé',
                                ],
                                'rejected' => [
                                    'class' => 'bg-red-100 text-red-800 border-red-200',
                                    'icon' => 'fa-times-circle',
                                    'text' => 'Rejeté',
                                ],
                            ];
                            $currentStatus =
                                $statusConfig[$testScenario->validation_status] ?? $statusConfig['pending'];
                        @endphp
                        <span
                            class="ml-4 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border {{ $currentStatus['class'] }}">
                            <i class="fas {{ $currentStatus['icon'] }} mr-2"></i>
                            {{ $currentStatus['text'] }}
                        </span>
                    </div>
                    @if ($testScenario->description)
                        <p class="text-lg text-gray-600">{{ $testScenario->description }}</p>
                    @endif
                    <div class="flex items-center mt-3 text-sm text-gray-500">
                        <a href="{{ route('manager.projects.show', $testScenario->project) }}"
                            class="hover:text-indigo-600 flex items-center">
                            <i class="fas fa-project-diagram mr-1"></i>
                            Projet: {{ $testScenario->project->name }}
                        </a>
                        @if ($testScenario->module)
                            <span class="mx-2">•</span>
                            <span class="flex items-center">
                                <i class="fas fa-cube mr-1"></i>
                                Module: {{ $testScenario->module->name }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    {{-- Actions selon le rôle et les permissions --}}
                    @if (auth()->user()->isManager() &&
                            ($testScenario->created_by === auth()->id() || $testScenario->project->created_by === auth()->id()))
                        <a href="{{ route('manager.scenarios.edit', $testScenario) }}"
                            class="flex items-center px-4 py-2 bg-purple-700 border border-purple-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-purple-600 transition-colors">
                            <i class="fas fa-edit mr-2"></i>
                            Modifier
                        </a>
                    @endif

                    {{-- Validation/Rejet pour manager --}}
                    @if (auth()->user()->isManager() &&
                            $testScenario->validation_status === 'pending' &&
                            $testScenario->creator &&
                            $testScenario->creator->isTesteurJunior() &&
                            $testScenario->project->created_by === auth()->id())
                        <button type="button" onclick="validateScenario()"
                            class="flex items-center px-4 py-2 bg-green-600 border border-green-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-green-700 transition-colors">
                            <i class="fas fa-check mr-2"></i>
                            Valider
                        </button>
                        <button type="button" onclick="showRejectModal()"
                            class="flex items-center px-4 py-2 bg-red-600 border border-red-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-red-700 transition-colors">
                            <i class="fas fa-times mr-2"></i>
                            Rejeter
                        </button>
                    @endif

                    <a href="{{ route('manager.scenarios.index') }}"
                        class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>

                    {{-- Suppression pour manager --}}
                    @if (auth()->user()->isManager() &&
                            ($testScenario->created_by === auth()->id() ||
                                ($testScenario->creator &&
                                    $testScenario->creator->isTesteurJunior() &&
                                    $testScenario->project->created_by === auth()->id())))
                        <button type="button"
                            onclick="confirmDelete('{{ $testScenario->title }}', '{{ route('manager.scenarios.destroy', $testScenario) }}')"
                            class="flex items-center px-4 py-2 bg-red-600 border border-red-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>
                            Supprimer
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Métriques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Statut</p>
                        <div class="flex items-center mt-1">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $currentStatus['class'] }}">
                                <div
                                    class="w-1.5 h-1.5 rounded-full mr-1
                                    @if ($testScenario->validation_status === 'validated') bg-green-400
                                    @elseif($testScenario->validation_status === 'rejected') bg-red-400
                                    @else bg-yellow-400 @endif">
                                </div>
                                {{ $currentStatus['text'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clipboard-list text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Cas de test</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $testScenario->testCases->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-list-ol text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Étapes totales</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $testScenario->testCases->sum('steps_count') ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-play-circle text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Exécutions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $testScenario->executions_count ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Colonne principale -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Informations du scénario -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-gray-500"></i>
                            Informations du scénario
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Créé par</dt>
                                <dd class="text-sm text-gray-900 flex items-center">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-white text-xs font-semibold">
                                            {{ strtoupper(substr($testScenario->creator->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ $testScenario->creator->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $testScenario->creator->email }}</p>
                                    </div>
                                </dd>
                            </div>

                            @if ($testScenario->validator)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 mb-1">Validé par</dt>
                                    <dd class="text-sm text-gray-900 flex items-center">
                                        <div
                                            class="w-8 h-8 bg-gradient-to-br from-green-500 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white text-xs font-semibold">
                                                {{ strtoupper(substr($testScenario->validator->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="font-medium">{{ $testScenario->validator->name }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $testScenario->validated_at->format('d/m/Y à H:i') }}</p>
                                        </div>
                                    </dd>
                                </div>
                            @endif

                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Projet</dt>
                                <dd class="text-sm text-gray-900">
                                    <a href="{{ route('manager.projects.show', $testScenario->project) }}"
                                        class="flex items-center hover:text-indigo-600">
                                        <i class="fas fa-project-diagram mr-2 text-gray-400"></i>
                                        {{ $testScenario->project->name }}
                                        <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                                    </a>
                                </dd>
                            </div>

                            @if ($testScenario->module)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 mb-1">Module fonctionnel</dt>
                                    <dd class="text-sm text-gray-900">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-cube mr-1"></i>
                                            {{ $testScenario->module->name }}
                                        </span>
                                    </dd>
                                </div>
                            @endif

                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Créé le</dt>
                                <dd class="text-sm text-gray-900">
                                    <i class="fas fa-clock mr-2 text-gray-400"></i>
                                    {{ $testScenario->created_at->format('d/m/Y à H:i') }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-1">Modifié le</dt>
                                <dd class="text-sm text-gray-900">
                                    <i class="fas fa-edit mr-2 text-gray-400"></i>
                                    {{ $testScenario->updated_at->format('d/m/Y à H:i') }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Raison de rejet si applicable -->
                @if ($testScenario->validation_status === 'rejected' && $testScenario->rejection_reason)
                    <div class="bg-white rounded-xl shadow-sm border border-red-200">
                        <div class="px-6 py-5 border-b border-red-200 bg-red-50">
                            <h3 class="text-lg font-semibold text-red-900 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>
                                Raison du rejet
                            </h3>
                        </div>
                        <div class="px-6 py-6">
                            <p class="text-sm text-gray-700">{{ $testScenario->rejection_reason }}</p>
                            @if ($testScenario->validated_at)
                                <div class="mt-4 flex items-center text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    Rejeté le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                    @if ($testScenario->validator)
                                        par {{ $testScenario->validator->name }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Cas de test -->
                @if ($testScenario->testCases->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-clipboard-list mr-2 text-gray-500"></i>
                                Cas de test ({{ $testScenario->testCases->count() }})
                            </h3>
                            <a href="{{ route('manager.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-1"></i>
                                Nouveau
                            </a>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @foreach ($testScenario->testCases as $testCase)
                                <div class="px-6 py-4 hover:bg-gray-50 transition-colors cursor-pointer"
                                    onclick="window.location.href='{{ route('manager.test-cases.show', $testCase) }}'">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center mb-2">
                                                <h4 class="text-sm font-medium text-gray-900">{{ $testCase->title }}
                                                </h4>
                                                <div class="ml-2 flex items-center space-x-1">
                                                    @if ($testCase->priority)
                                                        <span
                                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                    @if ($testCase->priority === 'high') bg-red-100 text-red-800
                                                    @elseif($testCase->priority === 'medium') bg-yellow-100 text-yellow-800
                                                    @else bg-green-100 text-green-800 @endif">
                                                            {{ ucfirst($testCase->priority) }}
                                                        </span>
                                                    @endif
                                                    @if ($testCase->module)
                                                        <span
                                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            {{ $testCase->module->name }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if ($testCase->description)
                                                <p class="text-sm text-gray-500">
                                                    {{ Str::limit($testCase->description, 100) }}</p>
                                            @endif
                                            <div class="flex items-center mt-2 text-xs text-gray-400 space-x-4">
                                                <span class="flex items-center">
                                                    <i class="fas fa-list-ol mr-1"></i>
                                                    {{ $testCase->steps->count() }} étape(s)
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    {{ $testCase->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <i class="fas fa-chevron-right text-gray-400"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-12 text-center">
                            <i class="fas fa-clipboard-list text-gray-300 text-4xl mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun cas de test</h3>
                            <p class="text-gray-500 mb-6">Commencez par créer votre premier cas de test pour ce
                                scénario.</p>
                            <a href="{{ route('manager.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Créer un cas de test
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Projet parent -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-project-diagram mr-2 text-gray-500"></i>
                            Projet parent
                        </h3>
                    </div>
                    <div class="px-6 py-6">
                        <div class="flex items-center space-x-3 mb-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-project-diagram text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $testScenario->project->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $testScenario->project->creator->name }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('manager.projects.show', $testScenario->project) }}"
                            class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                            <i class="fas fa-eye mr-2"></i>
                            Voir le projet
                        </a>
                    </div>
                </div>

                <!-- Historique des validations -->
                @if ($testScenario->validation_status !== 'pending')
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="px-6 py-5 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-history mr-2 text-gray-500"></i>
                                Historique
                            </h3>
                        </div>
                        <div class="px-6 py-6">
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-plus text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Scénario créé</p>
                                        <p class="text-xs text-gray-500">
                                            {{ $testScenario->created_at->format('d/m/Y à H:i') }}</p>
                                        <p class="text-xs text-gray-500">par {{ $testScenario->creator->name }}</p>
                                    </div>
                                </div>

                                @if ($testScenario->validated_at)
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-8 h-8 {{ $testScenario->validation_status === 'validated' ? 'bg-green-100' : 'bg-red-100' }} rounded-full flex items-center justify-center">
                                            <i
                                                class="fas {{ $testScenario->validation_status === 'validated' ? 'fa-check text-green-600' : 'fa-times text-red-600' }} text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">
                                                Scénario
                                                {{ $testScenario->validation_status === 'validated' ? 'validé' : 'rejeté' }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $testScenario->validated_at->format('d/m/Y à H:i') }}</p>
                                            @if ($testScenario->validator)
                                                <p class="text-xs text-gray-500">par
                                                    {{ $testScenario->validator->name }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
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
                            <a href="{{ route('manager.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Nouveau cas de test
                            </a>
                            <a href="#"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-play mr-2"></i>
                                Exécuter les tests
                            </a>
                            <a href="#"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-file-pdf mr-2"></i>
                                Générer rapport
                            </a>
                            <a href="#"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <i class="fas fa-download mr-2"></i>
                                Exporter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation de suppression --}}
    <div id="delete-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-3">Confirmer la suppression</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Êtes-vous sûr de vouloir supprimer le scénario "<span id="scenario-name-to-delete"
                            class="font-semibold"></span>" ?
                    </p>
                    <p class="text-sm text-red-600 mt-2">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Cette action supprimera également tous les cas de test associés.
                    </p>
                </div>
                <div class="flex justify-center gap-3 mt-4">
                    <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        <i class="fas fa-times mr-1"></i>Annuler
                    </button>
                    <form id="delete-form" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                            <i class="fas fa-trash mr-1"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de rejet --}}
    <div id="reject-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-times text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 text-center mb-4">Rejeter le scénario</h3>
                <form id="reject-form" action="{{ route('manager.scenarios.reject', $testScenario) }}"
                    method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                            Raison du rejet <span class="text-red-500">*</span>
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="4" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500"
                            placeholder="Expliquez pourquoi ce scénario est rejeté..."></textarea>
                    </div>
                    <div class="flex justify-center gap-3">
                        <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            <i class="fas fa-times mr-1"></i>Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                            <i class="fas fa-times mr-1"></i>Rejeter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <script>
        // Fonction pour afficher le modal de confirmation de suppression
        function confirmDelete(scenarioName, deleteUrl) {
            document.getElementById('scenario-name-to-delete').textContent = scenarioName;
            document.getElementById('delete-form').action = deleteUrl;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        // Fonction pour fermer le modal de suppression
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        // Fonction pour afficher le modal de rejet
        function showRejectModal() {
            document.getElementById('reject-modal').classList.remove('hidden');
        }

        // Fonction pour fermer le modal de rejet
        function closeRejectModal() {
            document.getElementById('reject-modal').classList.add('hidden');
            document.getElementById('rejection_reason').value = '';
        }

        // Fonction pour valider le scénario
        function validateScenario() {
            if (confirm('Êtes-vous sûr de vouloir valider ce scénario ?')) {
                // Créer un formulaire pour soumettre la validation
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('manager.scenarios.validate', $testScenario) }}';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Fermer les modals en cliquant à l'extérieur
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        document.getElementById('reject-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });

        // Fermer les modals avec la touche Échap
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
                closeRejectModal();
            }
        });

        // Système de notifications toast
        function showToast(message, type = 'info', duration = 5000) {
            const toast = document.createElement('div');
            toast.className = `flex items-center p-4 w-full max-w-xs text-white rounded-lg shadow transform transition-all duration-300 translate-x-full ${
                type === 'error' ? 'bg-red-600' : 
                type === 'warning' ? 'bg-yellow-500' : 
                type === 'success' ? 'bg-green-600' : 
                'bg-blue-600'
            }`;
            toast.setAttribute('role', 'alert');

            toast.innerHTML = `
                <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg">
                    <i class="fas ${
                        type === 'error' ? 'fa-exclamation-circle' : 
                        type === 'warning' ? 'fa-exclamation-triangle' : 
                        type === 'success' ? 'fa-check-circle' : 
                        'fa-info-circle'
                    } text-white"></i>
                </div>
                <div class="ml-3 text-sm font-normal">${message}</div>
                <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-white hover:text-gray-100 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;

            const toastContainer = document.getElementById('toast-container');
            toastContainer.appendChild(toast);

            // Animation d'entrée
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
                toast.classList.add('translate-x-0');
            }, 100);

            // Auto-suppression
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                }, 300);
            }, duration);
        }

        // Animation des compteurs dans les métriques
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.text-2xl.font-bold');

            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                if (isNaN(target)) return;

                const duration = 2000; // 2 secondes
                const increment = target / (duration / 16); // 60 FPS
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 16);
            });

            // Animation d'apparition des éléments au scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observer les cartes principales
            document.querySelectorAll('.bg-white').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
                observer.observe(el);
            });

            // Validation du formulaire de rejet
            document.getElementById('reject-form').addEventListener('submit', function(e) {
                const reason = document.getElementById('rejection_reason').value.trim();
                if (!reason) {
                    e.preventDefault();
                    showToast('La raison du rejet est obligatoire.', 'error');
                    document.getElementById('rejection_reason').focus();
                }
            });
        });
    </script>
</x-app-layout>
