<x-app-layout>
    <x-slot name="header">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            .progress-ring {
                transition: stroke-dasharray 0.35s;
                transform: rotate(-90deg);
                transform-origin: 50% 50%;
            }
        </style>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">
        {{-- Boutons de navigation --}}
        <div class="flex gap-2 justify-end mb-6">
            <a href="{{ route('admin.scenarios.index') }}"
                class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
        

            {{-- Actions selon les permissions --}}
            <div class="flex space-x-2">
                {{-- Boutons de validation pour Admin/Manager --}}
                @if ((auth()->user()->isAdmin() || auth()->user()->isManager()) && $testScenario->validation_status === 'pending')
                    <form action="{{ route(auth()->user()->isAdmin() ? 'admin.scenarios.validate' : 'manager.scenarios.validate', $testScenario) }}" 
                          method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            <i class="fas fa-check mr-2"></i>Valider
                        </button>
                    </form>

                    <button onclick="openRejectModal()"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-times mr-2"></i>Rejeter
                    </button>
                @endif

                
            </div>
        </div>

        {{-- En-tête du scénario --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $testScenario->title }}</h1>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold 
                            @if ($testScenario->validation_status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($testScenario->validation_status === 'validated') bg-green-100 text-green-800
                            @elseif($testScenario->validation_status === 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            @if ($testScenario->validation_status === 'pending') En attente
                            @elseif($testScenario->validation_status === 'validated') Validé
                            @elseif($testScenario->validation_status === 'rejected') Rejeté
                            @else {{ ucfirst($testScenario->validation_status) }} @endif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600 mb-4">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-project-diagram text-gray-400"></i>
                            <span><strong>Projet :</strong> {{ $testScenario->project->name }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user text-gray-400"></i>
                            <span><strong>Créé par :</strong> {{ $testScenario->creator->name }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-calendar text-gray-400"></i>
                            <span><strong>Créé le :</strong> {{ $testScenario->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        @if ($testScenario->validated_by)
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-check-circle text-gray-400"></i>
                                <span><strong>Validé par :</strong> {{ $testScenario->validator->name }}</span>
                            </div>
                        @endif
                        @if ($testScenario->validated_at)
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span><strong>Date validation :</strong> {{ $testScenario->validated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        @endif
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-tasks text-gray-400"></i>
                            <span><strong>Cas de test :</strong> {{ $testScenario->testCases->count() }}</span>
                        </div>
                    </div>

                    @if ($testScenario->description)
                        <div class="mt-4">
                            <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $testScenario->description }}</p>
                        </div>
                    @endif

                    {{-- Message de rejet --}}
                    @if ($testScenario->validation_status === 'rejected' && $testScenario->rejection_reason)
                        <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <h4 class="font-semibold text-red-800 mb-2">Raison du rejet</h4>
                            <p class="text-red-700">{{ $testScenario->rejection_reason }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Statistiques des cas de test --}}
        @if ($testScenario->testCases->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-list-alt text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total cas de test</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $testScenario->testCases->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-check text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Cas validés</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $testScenario->testCases->where('validation_status', 'validated')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">En attente</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $testScenario->testCases->where('validation_status', 'pending')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600">
                            <i class="fas fa-times text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Rejetés</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $testScenario->testCases->where('validation_status', 'rejected')->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Liste des cas de test --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Cas de test ({{ $testScenario->testCases->count() }})</h3>
                    @if (auth()->user()->isAdmin() || auth()->user()->isManager() || 
                         (auth()->user()->isTesteurJunior() && $testScenario->project->testers()->where('user_id', auth()->user()->id)->exists()))
                        <a href="{{ route(auth()->user()->isAdmin() ? 'admin.test-cases.create' : (auth()->user()->isManager() ? 'manager.test-cases.create' : 'testeur.test-cases.create')) }}?scenario_id={{ $testScenario->id }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors text-sm">
                            <i class="fas fa-plus mr-2"></i>Nouveau cas de test
                        </a>
                    @endif
                </div>
            </div>

            <div class="p-6">
                @if ($testScenario->testCases->count() > 0)
                    <div class="space-y-4">
                        @foreach ($testScenario->testCases as $testCase)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3 mb-2">
                                            <h4 class="font-semibold text-gray-900 text-lg">{{ $testCase->title }}</h4>
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                                @if ($testCase->validation_status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($testCase->validation_status === 'validated') bg-green-100 text-green-800
                                                @elseif($testCase->validation_status === 'rejected') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                @if ($testCase->validation_status === 'pending') En attente
                                                @elseif($testCase->validation_status === 'validated') Validé
                                                @elseif($testCase->validation_status === 'rejected') Rejeté
                                                @else {{ ucfirst($testCase->validation_status) }} @endif
                                            </span>
                                        </div>
                                        
                                        @if ($testCase->description)
                                            <p class="text-gray-600 text-sm mb-2">{{ $testCase->description }}</p>
                                        @endif

                                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                                            <span><i class="fas fa-user mr-1"></i>{{ $testCase->creator->name }}</span>
                                            <span><i class="fas fa-calendar mr-1"></i>{{ $testCase->created_at->format('d/m/Y') }}</span>
                                            @if ($testCase->module)
                                                <span><i class="fas fa-cube mr-1"></i>{{ $testCase->module->name }}</span>
                                            @endif
                                            <span><i class="fas fa-list-ol mr-1"></i>{{ $testCase->steps->count() }} étapes</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-2">
                                        <a href="{{ route(auth()->user()->isAdmin() ? 'admin.test-cases.show' : (auth()->user()->isManager() ? 'manager.test-cases.show' : 'testeur.test-cases.show'), $testCase) }}"
                                            class="text-blue-600 hover:text-blue-800 text-sm">
                                            <i class="fas fa-eye mr-1"></i>Voir
                                        </a>
                                        
                                        @if (
                                            (auth()->user()->isAdmin()) ||
                                            (auth()->user()->isManager() && $testCase->created_by === auth()->user()->id) ||
                                            (auth()->user()->isTesteurJunior() && $testCase->created_by === auth()->user()->id && $testCase->validation_status === 'pending')
                                        )
                                            <a href="{{ route(auth()->user()->isAdmin() ? 'admin.test-cases.edit' : (auth()->user()->isManager() ? 'manager.test-cases.edit' : 'testeur.test-cases.edit'), $testCase) }}"
                                                class="text-gray-600 hover:text-gray-800 text-sm">
                                                <i class="fas fa-edit mr-1"></i>Modifier
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-list-alt text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun cas de test</h3>
                        <p class="text-gray-500 mb-6">Ce scénario ne contient pas encore de cas de test.</p>
                        @if (auth()->user()->isAdmin() || auth()->user()->isManager() || 
                             (auth()->user()->isTesteurJunior() && $testScenario->project->testers()->where('user_id', auth()->user()->id)->exists()))
                            <a href="{{ route(auth()->user()->isAdmin() ? 'admin.test-cases.create' : (auth()->user()->isManager() ? 'manager.test-cases.create' : 'testeur.test-cases.create')) }}?scenario_id={{ $testScenario->id }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                <i class="fas fa-plus mr-2"></i>Créer le premier cas de test
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal de rejet --}}
    <div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Rejeter le scénario</h3>
            </div>
            <form action="{{ route(auth()->user()->isAdmin() ? 'admin.scenarios.reject' : 'manager.scenarios.reject', $testScenario) }}" 
                  method="POST">
                @csrf
                <div class="px-6 py-4">
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Raison du rejet *
                    </label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="4" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Expliquez pourquoi ce scénario est rejeté..."></textarea>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()"
                        class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Rejeter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal de suppression --}}
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Supprimer le scénario</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer le scénario <strong>"{{ $testScenario->title }}"</strong> ?</p>
                <p class="text-red-600 text-sm mt-2">Cette action est irréversible.</p>
            </div>
            <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    Annuler
                </button>
                <form action="{{ route(auth()->user()->isAdmin() ? 'admin.scenarios.destroy' : 'manager.scenarios.destroy', $testScenario) }}" 
                      method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function openRejectModal() {
                document.getElementById('rejectModal').classList.remove('hidden');
                document.getElementById('rejectModal').classList.add('flex');
            }

            function closeRejectModal() {
                document.getElementById('rejectModal').classList.add('hidden');
                document.getElementById('rejectModal').classList.remove('flex');
            }

            function openDeleteModal() {
                document.getElementById('deleteModal').classList.remove('hidden');
                document.getElementById('deleteModal').classList.add('flex');
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
                document.getElementById('deleteModal').classList.remove('flex');
            }

            // Fermer les modals avec Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeRejectModal();
                    closeDeleteModal();
                }
            });

            // Fermer les modals en cliquant à l'extérieur
            document.getElementById('rejectModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeRejectModal();
                }
            });

            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDeleteModal();
                }
            });
        </script>
    @endpush
</x-app-layout>