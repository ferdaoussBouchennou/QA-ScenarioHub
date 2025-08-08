<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <div class="flex gap-2 justify-end mb-6">
                <a href="{{ route('admin.scenarios.index') }}"
                    class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour à la liste
                </a>
            </div>
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Colonne principale -->
                <div class="lg:w-2/3 space-y-4">
                    <!-- Carte d'informations principales -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                            <h5 class="font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                                Informations du Scénario
                            </h5>
                            <div>
                                @if ($testScenario->validation_status === 'validated')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i> Validé
                                    </span>
                                @elseif($testScenario->validation_status === 'rejected')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times mr-1"></i> Rejeté
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i> En attente
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <h6 class="font-medium text-gray-900">Titre</h6>
                                    <p class="text-gray-600">{{ $testScenario->title }}</p>
                                </div>
                                <div>
                                    <h6 class="font-medium text-gray-900">Projet</h6>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-project-diagram mr-1"></i>
                                        {{ $testScenario->project->name }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <h6 class="font-medium text-gray-900">Module fonctionnel</h6>
                                    @if ($testScenario->module)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            <i class="fas fa-cube mr-1"></i>
                                            {{ $testScenario->module->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">
                                            <i class="fas fa-minus mr-1"></i>
                                            Non spécifié
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="font-medium text-gray-900">Statut</h6>
                                    @switch($testScenario->validation_status)
                                        @case('validated')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i> Validé
                                            </span>
                                        @break

                                        @case('rejected')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i> Rejeté
                                            </span>
                                        @break

                                        @default
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-clock mr-1"></i> En attente
                                            </span>
                                    @endswitch
                                </div>
                            </div>

                            @if ($testScenario->description)
                                <div class="mb-3">
                                    <h6 class="font-medium text-gray-900">Description</h6>
                                    <div class="bg-gray-50 p-3 rounded">
                                        {!! nl2br(e($testScenario->description)) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Carte des cas de test -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                            <h5 class="font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-list-check mr-2 text-blue-600"></i>
                                Cas de Test Associés ({{ $testScenario->testCases->count() }})
                            </h5>
                            <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-1"></i> Nouveau cas
                            </a>
                        </div>
                        <div class="p-0">
                            @if ($testScenario->testCases->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col"
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Titre</th>
                                                <th scope="col"
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Priorité</th>
                                                <th scope="col"
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Module</th>
                                                <th scope="col"
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Étapes</th>
                                                <th scope="col"
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Statut</th>
                                                <th scope="col"
                                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($testScenario->testCases as $testCase)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <a href="{{ route('admin.test-cases.show', $testCase) }}"
                                                            class="font-medium text-blue-600 hover:text-blue-900">
                                                            {{ $testCase->title }}
                                                        </a>
                                                        @if ($testCase->description)
                                                            <div class="text-sm text-gray-500">
                                                                {{ Str::limit($testCase->description, 60) }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        @switch($testCase->priority)
                                                            @case('high')
                                                                <span
                                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Haute</span>
                                                            @break

                                                            @case('medium')
                                                                <span
                                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Moyenne</span>
                                                            @break

                                                            @default
                                                                <span
                                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Basse</span>
                                                        @endswitch
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        @if ($testCase->module)
                                                            <span
                                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                                                {{ $testCase->module->name }}
                                                            </span>
                                                        @else
                                                            <span class="text-gray-500">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span
                                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                            {{ $testCase->steps->count() }} étapes
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        @if ($testCase->is_active)
                                                            <span
                                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                                                        @else
                                                            <span
                                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Inactif</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        <div class="flex space-x-2">
                                                            <a href="{{ route('admin.test-cases.show', $testCase) }}"
                                                                class="text-blue-600 hover:text-blue-900"
                                                                title="Voir">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('admin.test-cases.edit', $testCase) }}"
                                                                class="text-gray-600 hover:text-gray-900"
                                                                title="Modifier">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-clipboard-list text-4xl text-gray-400 mb-3"></i>
                                    <h6 class="text-gray-500">Aucun cas de test associé</h6>
                                    <p class="text-gray-500 mb-4">Commencez par créer votre premier cas de test pour ce
                                        scénario</p>
                                    <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-plus mr-1"></i> Créer un cas de test
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:w-1/3 space-y-4">
                    <!-- Carte de validation -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h6 class="font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-check-circle mr-2 text-blue-600"></i>
                                Validation
                            </h6>
                        </div>
                        <div class="p-6">
                            @if ($testScenario->validation_status === 'validated')
                                <div class="rounded-md bg-green-50 p-4 mb-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="h-5 w-5 text-green-400 fas fa-check-circle"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-green-800">Validé</h3>
                                            <div class="mt-2 text-sm text-green-700">
                                                <p>Par {{ $testScenario->validator->name }}</p>
                                                <p>Le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($testScenario->validation_status === 'rejected')
                                <div class="rounded-md bg-red-50 p-4 mb-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="h-5 w-5 text-red-400 fas fa-times-circle"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-red-800">Rejeté</h3>
                                            <div class="mt-2 text-sm text-red-700">
                                                <p>Par {{ $testScenario->validator->name }}</p>
                                                <p>Le {{ $testScenario->validated_at->format('d/m/Y à H:i') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if ($testScenario->rejection_reason)
                                    <div class="rounded-md bg-yellow-50 p-4">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <i class="h-5 w-5 text-yellow-400 fas fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="ml-3">
                                                <h3 class="text-sm font-medium text-yellow-800">Raison du rejet :</h3>
                                                <div class="mt-2 text-sm text-yellow-700">
                                                    <p>{{ $testScenario->rejection_reason }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="rounded-md bg-yellow-50 p-4 mb-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="h-5 w-5 text-yellow-400 fas fa-clock"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-yellow-800">En attente de validation
                                            </h3>
                                            <div class="mt-2 text-sm text-yellow-700">
                                                <p>Ce scénario n'a pas encore été validé</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @can('validate', $testScenario)
                                    <div class="space-y-2">
                                        <form method="POST"
                                            action="{{ route('admin.scenarios.validate', $testScenario) }}">
                                            @csrf
                                            <button type="submit"
                                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                                                onclick="return confirm('Valider ce scénario ?')">
                                                <i class="fas fa-check mr-2"></i> Valider
                                            </button>
                                        </form>

                                        <!-- Bouton de rejet avec modal -->
                                        <div x-data="{ openRejectModal: false }">
                                            <button @click="openRejectModal = true" type="button"
                                                class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <i class="fas fa-times mr-2"></i> Rejeter
                                            </button>

                                            <!-- Modal de rejet -->
                                            <div x-show="openRejectModal" class="fixed z-10 inset-0 overflow-y-auto"
                                                aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                                <div
                                                    class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                                    <!-- Fond flouté -->
                                                    <div x-show="openRejectModal"
                                                        x-transition:enter="ease-out duration-300"
                                                        x-transition:enter-start="opacity-0"
                                                        x-transition:enter-end="opacity-100"
                                                        x-transition:leave="ease-in duration-200"
                                                        x-transition:leave-start="opacity-100"
                                                        x-transition:leave-end="opacity-0"
                                                        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                                                        aria-hidden="true" @click="openRejectModal = false"></div>

                                                    <!-- Contenu du modal -->
                                                    <div x-show="openRejectModal"
                                                        x-transition:enter="ease-out duration-300"
                                                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                        x-transition:leave="ease-in duration-200"
                                                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                        <form method="POST"
                                                            action="{{ route('admin.scenarios.reject', $testScenario) }}">
                                                            @csrf
                                                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                                <div class="sm:flex sm:items-start">
                                                                    <div
                                                                        class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                                        <i class="fas fa-times-circle text-red-600"></i>
                                                                    </div>
                                                                    <div
                                                                        class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                                        <h3 class="text-lg leading-6 font-medium text-gray-900"
                                                                            id="modal-title">
                                                                            Rejeter le Scénario
                                                                        </h3>
                                                                        <div class="mt-2">
                                                                            <div class="rounded-md bg-yellow-50 p-4 mb-4">
                                                                                <div class="flex">
                                                                                    <div class="flex-shrink-0">
                                                                                        <i
                                                                                            class="h-5 w-5 text-yellow-400 fas fa-exclamation-triangle"></i>
                                                                                    </div>
                                                                                    <div class="ml-3">
                                                                                        <p class="text-sm text-yellow-700">
                                                                                            Vous êtes sur le point de
                                                                                            rejeter le scénario
                                                                                            <strong>"{{ $testScenario->title }}"</strong>.
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                <label for="rejection_reason"
                                                                                    class="block text-sm font-medium text-gray-700">
                                                                                    <strong>Raison du rejet <span
                                                                                            class="text-red-500">*</span></strong>
                                                                                </label>
                                                                                <textarea
                                                                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                                                    id="rejection_reason" name="rejection_reason" rows="4" required
                                                                                    placeholder="Expliquez pourquoi ce scénario est rejeté. Cette information sera visible par le créateur du scénario."></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                                <button type="submit"
                                                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                                    <i class="fas fa-times mr-2"></i> Rejeter le scénario
                                                                </button>
                                                                <button @click="openRejectModal = false" type="button"
                                                                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                                    Annuler
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endcan
                            @endif
                        </div>
                    </div>

                    <!-- Carte des métadonnées -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h6 class="font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-history mr-2 text-blue-600"></i>
                                Historique
                            </h6>
                        </div>
                        <div class="p-6">
                            <div class="relative pl-8 space-y-6">
                                <!-- Item Création -->
                                <div class="relative pb-6">
                                    <div class="absolute left-0 top-0 h-full w-0.5 bg-gray-200" aria-hidden="true">
                                    </div>
                                    <div class="relative flex space-x-3">
                                        <div
                                            class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                            <i class="fas fa-plus text-white text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5">
                                            <h6 class="text-sm font-medium text-gray-900">Création</h6>
                                            <p class="text-sm text-gray-500">
                                                Par {{ $testScenario->creator->name }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                {{ $testScenario->created_at->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item Modification -->
                                <div class="relative pb-6">
                                    <div class="absolute left-0 top-0 h-full w-0.5 bg-gray-200" aria-hidden="true">
                                    </div>
                                    <div class="relative flex space-x-3">
                                        <div
                                            class="h-8 w-8 rounded-full bg-blue-400 flex items-center justify-center ring-8 ring-white">
                                            <i class="fas fa-edit text-white text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5">
                                            <h6 class="text-sm font-medium text-gray-900">Dernière modification</h6>
                                            <p class="text-sm text-gray-500">
                                                {{ $testScenario->updated_at->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if ($testScenario->validated_at)
                                    <!-- Item Validation/Rejet -->
                                    <div class="relative">
                                        <div class="relative flex space-x-3">
                                            <div
                                                class="h-8 w-8 rounded-full {{ $testScenario->validation_status === 'validated' ? 'bg-green-500' : 'bg-red-500' }} flex items-center justify-center ring-8 ring-white">
                                                <i
                                                    class="fas {{ $testScenario->validation_status === 'validated' ? 'fa-check' : 'fa-times' }} text-white text-sm"></i>
                                            </div>
                                            <div class="min-w-0 flex-1 pt-1.5">
                                                <h6 class="text-sm font-medium text-gray-900">
                                                    {{ $testScenario->validation_status === 'validated' ? 'Validation' : 'Rejet' }}
                                                </h6>
                                                <p class="text-sm text-gray-500">
                                                    Par {{ $testScenario->validator->name }}
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ $testScenario->validated_at->format('d/m/Y à H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Carte des actions rapides -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4">
                            <h6 class="font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-bolt mr-2 text-blue-600"></i>
                                Actions Rapides
                            </h6>
                        </div>
                        <div class="p-6">
                            <div class="space-y-2">
                                <a href="{{ route('admin.test-cases.create', ['scenario_id' => $testScenario->id]) }}"
                                    class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-plus mr-2"></i> Nouveau cas de test
                                </a>
                                <a href="{{ route('admin.scenarios.edit', $testScenario) }}"
                                    class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-edit mr-2"></i> Modifier ce scénario
                                </a>
                                <a href="{{ route('admin.projects.show', $testScenario->project) }}"
                                    class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-folder mr-2"></i> Voir le projet
                                </a>

                                <!-- Bouton de suppression avec modal -->
                                @can('delete', $testScenario)
                                    <div x-data="{ openDeleteModal: false }">
                                        <button @click="openDeleteModal = true" type="button"
                                            class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <i class="fas fa-trash mr-2"></i> Supprimer
                                        </button>

                                        <!-- Modal de suppression -->
                                        <div x-show="openDeleteModal" class="fixed z-10 inset-0 overflow-y-auto"
                                            aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                            <div
                                                class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                                <!-- Fond flouté -->
                                                <div x-show="openDeleteModal" x-transition:enter="ease-out duration-300"
                                                    x-transition:enter-start="opacity-0"
                                                    x-transition:enter-end="opacity-100"
                                                    x-transition:leave="ease-in duration-200"
                                                    x-transition:leave-start="opacity-100"
                                                    x-transition:leave-end="opacity-0"
                                                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                                                    aria-hidden="true" @click="openDeleteModal = false"></div>

                                                <!-- Contenu du modal -->
                                                <div x-show="openDeleteModal" x-transition:enter="ease-out duration-300"
                                                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                    x-transition:leave="ease-in duration-200"
                                                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                        <div class="sm:flex sm:items-start">
                                                            <div
                                                                class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                                                            </div>
                                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                                <h3 class="text-lg leading-6 font-medium text-gray-900"
                                                                    id="modal-title">
                                                                    Confirmer la suppression
                                                                </h3>
                                                                <div class="mt-2">
                                                                    <p class="text-sm text-gray-500">
                                                                        Êtes-vous sûr de vouloir supprimer définitivement le
                                                                        scénario
                                                                        <strong>"{{ $testScenario->title }}"</strong> ?
                                                                    </p>
                                                                    <p class="text-sm text-red-600 mt-2">
                                                                        Cette action supprimera également tous les cas de
                                                                        test associés.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                        <form method="POST"
                                                            action="{{ route('admin.scenarios.destroy', $testScenario) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                                <i class="fas fa-trash mr-2"></i> Supprimer
                                                            </button>
                                                        </form>
                                                        <button @click="openDeleteModal = false" type="button"
                                                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                            Annuler
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @endpush
</x-app-layout>
