<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
             {{-- Header avec style manager --}}
            <div class="bg-white rounded-2xl shadow-xl border border-indigo-200 mb-6 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-600 px-6 py-8">
                    <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                        <div class="text-white">
                            <h1 class="text-3xl font-bold mb-2 flex items-center">
                                <i class="fas fa-plus-circle mr-3"></i>
                                @if(isset($project))
                                    Modifier le projet
                                @else
                                    Créer un nouveau projet
                                @endif
                            </h1>
                            <p class="text-indigo-100 text-lg">
                                @if(isset($project))
                                    Modifiez les paramètres de votre projet
                                @else
                                    Configurez votre nouveau projet de test
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('projects.index') }}"
                            class="bg-white hover:bg-gray-50 text-purple-600 font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            <!-- Messages d'erreur -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <strong class="text-red-800">Erreurs de validation</strong>
                    </div>
                    <ul class="text-red-700 pl-5 list-disc">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Formulaire principal -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <form action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}" method="POST" id="projectForm" novalidate>
                                @csrf
                                @if(isset($project))
                                    @method('PUT')
                                @endif

                                <!-- Informations générales -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-info-circle mr-2 text-indigo-500"></i>
                                            Informations générales
                                        </h3>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div class="md:col-span-1">
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                                Nom du projet <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" id="name" name="name" value="{{ old('name', isset($project) ? $project->name : '') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror"
                                                placeholder="Nom du projet" required maxlength="255">
                                            @error('name')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">
                                                <span id="name-counter">0</span>/255 caractères
                                            </p>
                                        </div>

                                        <div>
                                            <label for="version" class="block text-sm font-medium text-gray-700 mb-1">
                                                Version
                                            </label>
                                            <input type="text" id="version" name="version" value="{{ old('version', isset($project) ? $project->version : '1.0.0') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('version') border-red-500 @enderror"
                                                placeholder="1.0.0" pattern="^\d+\.\d+\.\d+$">
                                            @error('version')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                            <p class="mt-1 text-xs text-gray-500">Format: X.Y.Z</p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                            Description
                                        </label>
                                        <textarea id="description" name="description" rows="4"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror"
                                            placeholder="Description détaillée du projet..." maxlength="1000">{{ old('description', isset($project) ? $project->description : '') }}</textarea>
                                        @error('description')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <span id="description-counter">0</span>/1000 caractères
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                                Statut <span class="text-red-500">*</span>
                                            </label>
                                            <select id="status" name="status" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('status') border-red-500 @enderror">
                                                <option value="">Choisir...</option>
                                                <option value="active" {{ old('status', isset($project) ? $project->status : '') == 'active' ? 'selected' : '' }}>🟢 Actif</option>
                                                <option value="inactive" {{ old('status', isset($project) ? $project->status : '') == 'inactive' ? 'selected' : '' }}>🟡 Inactif</option>
                                                <option value="archived" {{ old('status', isset($project) ? $project->status : '') == 'archived' ? 'selected' : '' }}>🔴 Archivé</option>
                                            </select>
                                            @error('status')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">
                                                Date de début
                                            </label>
                                            <input type="date" id="start_date" name="start_date"
                                                value="{{ old('start_date', isset($project) ? $project->start_date : date('Y-m-d')) }}"
                                                min="{{ date('Y-m-d') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('start_date') border-red-500 @enderror">
                                            @error('start_date')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">
                                                Date de fin
                                            </label>
                                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', isset($project) ? $project->end_date : '') }}"
                                                min="{{ date('Y-m-d') }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('end_date') border-red-500 @enderror">
                                            @error('end_date')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Responsable du projet (Info Manager actuel) -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-user-tie mr-2 text-indigo-500"></i>
                                            Responsable du projet
                                        </h3>
                                    </div>

                                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 rounded-full bg-gradient-to-r from-purple-700 to-indigo-600 flex items-center justify-center text-white font-semibold text-lg mr-4">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ auth()->user()->email }}</p>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-500 text-slate-200">
                                                    Manager responsable
                                                </span>
                                            </div>
                                        </div>
                                        <p class="mt-2 text-sm text-indigo-600">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            @if(isset($project))
                                                Vous êtes le responsable de ce projet.
                                            @else
                                                Vous serez automatiquement défini comme responsable de ce projet.
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <!-- Testeurs assignés -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-users mr-2 text-indigo-500"></i>
                                            Testeurs assignés
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800" id="selected-testers-count">0</span>
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <div class="flex justify-between items-center mb-3">
                                            <label class="block text-sm font-medium text-gray-700">Sélectionner les testeurs</label>
                                            <div class="flex gap-2">
                                                <button type="button" id="select-all-testers" class="inline-flex items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    <i class="fas fa-check-double mr-1"></i>Tout sélectionner
                                                </button>
                                                <button type="button" id="deselect-all-testers" class="inline-flex items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    <i class="fas fa-times mr-1"></i>Tout désélectionner
                                                </button>
                                            </div>
                                        </div>

                                        <div class="relative mb-3">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-search text-gray-400"></i>
                                            </div>
                                            <input type="text" id="testers-search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Rechercher un testeur...">
                                        </div>

                                        <div class="border border-gray-200 rounded-lg p-2 max-h-96 overflow-y-auto" id="testers-grid">
                                            @foreach ($testeurs as $testeur)
                                                <div class="tester-item-wrapper mb-2 last:mb-0" data-name="{{ strtolower($testeur->name) }}" data-email="{{ strtolower($testeur->email) }}">
                                                    <div class="relative flex items-start py-2 px-3 hover:bg-gray-50 rounded-lg">
                                                        <div class="flex items-center h-5">
                                                            <input id="tester_{{ $testeur->id }}" name="testers[]" type="checkbox" value="{{ $testeur->id }}"
                                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" 
                                                                {{ in_array($testeur->id, old('testers', isset($project) ? $project->testers->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="ml-3 flex items-center w-full">
                                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-r from-purple-700 to-indigo-600 flex items-center justify-center text-white font-semibold text-lg mr-3">
                                                                {{ strtoupper(substr($testeur->name, 0, 1)) }}
                                                            </div>
                                                            <div class="flex-grow">
                                                                <label for="tester_{{ $testeur->id }}" class="block text-sm font-medium text-gray-700 cursor-pointer">
                                                                    {{ $testeur->name }}
                                                                </label>
                                                                <p class="text-xs text-gray-500">{{ $testeur->email }}</p>
                                                                @if ($testeur->department)
                                                                    <p class="text-xs text-indigo-600">{{ $testeur->department }}</p>
                                                                @endif
                                                            </div>
                                                            <div class="tester-status">
                                                                <i class="fas fa-check-circle text-green-500 hidden"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div id="no-testers-found" class="text-center py-4 hidden">
                                            <i class="fas fa-search fa-2x text-gray-400 mb-2"></i>
                                            <p class="text-gray-500">Aucun testeur trouvé</p>
                                        </div>

                                        @error('testers')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Modules fonctionnels -->
                                <div class="mb-8">
                                    <div class="flex items-center border-b border-gray-200 pb-3 mb-4">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                            <i class="fas fa-cubes mr-2 text-indigo-500"></i>
                                            Modules fonctionnels
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800" id="modules-count">1</span>
                                        </h3>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Modules du projet</label>
                                        <div id="modules-container">
                                            @if(isset($project) && $project->modules->count() > 0)
                                                @foreach($project->modules as $module)
                                                    <div class="module-input-group mb-3">
                                                        <div class="flex rounded-md shadow-sm">
                                                            <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">
                                                                <i class="fas fa-cube"></i>
                                                            </span>
                                                            <input type="text" class="module-input flex-1 min-w-0 block w-full px-3 py-2 rounded-none border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border" name="modules[]" placeholder="Nom du module..." maxlength="100" value="{{ $module->name }}">
                                                            <button type="button" class="remove-module inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 hover:text-red-500 focus:outline-none">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                        <p class="mt-1 text-xs text-gray-500">
                                                            <span class="module-counter">{{ strlen($module->name) }}</span>/100 caractères
                                                        </p>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="module-input-group mb-3">
                                                    <div class="flex rounded-md shadow-sm">
                                                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">
                                                            <i class="fas fa-cube"></i>
                                                        </span>
                                                        <input type="text" class="module-input flex-1 min-w-0 block w-full px-3 py-2 rounded-none border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border" name="modules[]" placeholder="Nom du module..." maxlength="100">
                                                        <button type="button" class="remove-module inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 hover:text-red-500 focus:outline-none" disabled>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    <p class="mt-1 text-xs text-gray-500">
                                                        <span class="module-counter">0</span>/100 caractères
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" id="add-module" class="mt-2 inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
                                            <i class="fas fa-plus mr-1"></i> Ajouter un module
                                        </button>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                                    <a href="{{ route('projects.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-times mr-2"></i>Annuler
                                    </a>
                                    
                                    {{-- Bouton supprimer - uniquement pour les projets créés par le manager lui-même --}}
                                    @if(isset($project) && auth()->user()->isManager() && $project->created_by === auth()->user()->id)
                                        <button type="button" 
                                                onclick="confirmDelete('{{ $project->name }}', '{{ route('projects.destroy', $project) }}')"
                                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <i class="fas fa-trash mr-2"></i>Supprimer le projet
                                        </button>
                                    @endif
                                    
                                    
                                    <button type="submit" id="submit-btn" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-purple-700 to-indigo-600 hover:from-indigo-700 hover:to-indigo-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <span class="spinner-border spinner-border-sm mr-2 hidden"></span>
                                        <i class="fas fa-save mr-2"></i>
                                        @if(isset($project))
                                            Mettre à jour le projet
                                        @else
                                            Créer le projet
                                        @endif
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Aide et conseils -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                        <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                            Conseils & Aide
                        </h5>
                        <div class="space-y-4">
                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-project-diagram mr-2 text-slate-500"></i>Nom du projet
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Choisissez un nom descriptif et unique. Il sera visible par tous les membres de l'équipe.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-purple-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-user-tie mr-2 text-purple-500"></i>Responsabilité
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    En tant que manager, vous aurez tous les droits sur ce projet : modification, gestion des testeurs, suivi des tests.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-green-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-users mr-2 text-green-500"></i>Sélection des testeurs
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Utilisez la barre de recherche pour trouver rapidement les testeurs.
                                    Vous pouvez modifier cette liste après création.
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-indigo-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-cubes mr-2 text-indigo-500"></i>Organisation en modules
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Les modules permettent d'organiser vos tests par fonctionnalités.
                                    Exemple : "Connexion", "Profil utilisateur", "Paiements".
                                </p>
                            </div>

                            <div class="p-3 bg-white border-l-4 border-yellow-500 rounded-lg shadow-sm">
                                <h6 class="font-medium text-gray-900 flex items-center">
                                    <i class="fas fa-calendar-alt mr-2 text-yellow-500"></i>Planification
                                </h6>
                                <p class="text-sm text-gray-600 mt-1">
                                    Définissez des dates réalistes. Elles vous aideront à suivre l'avancement du projet.
                                </p>
                            </div>

                            @if(isset($project) && auth()->user()->isManager() && $project->created_by === auth()->user()->id)
                                <div class="p-3 bg-white border-l-4 border-red-500 rounded-lg shadow-sm">
                                    <h6 class="font-medium text-gray-900 flex items-center">
                                        <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>Suppression
                                    </h6>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Vous pouvez supprimer ce projet car vous en êtes le créateur. Cette action est irréversible.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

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
                        Êtes-vous sûr de vouloir supprimer le projet "<span id="project-name-to-delete" class="font-semibold"></span>" ?
                    </p>
                    <p class="text-sm text-red-600 mt-2">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Cette action est irréversible et supprimera toutes les données associées.
                    </p>
                </div>
                <div class="flex justify-center gap-3 mt-4">
                    <button type="button" 
                            onclick="closeDeleteModal()"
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments du DOM
            const elements = {
                form: document.getElementById('projectForm'),
                nameInput: document.getElementById('name'),
                nameCounter: document.getElementById('name-counter'),
                descriptionInput: document.getElementById('description'),
                descriptionCounter: document.getElementById('description-counter'),
                statusSelect: document.getElementById('status'),
                startDateInput: document.getElementById('start_date'),
                endDateInput: document.getElementById('end_date'),
                testersGrid: document.getElementById('testers-grid'),
                testersSearch: document.getElementById('testers-search'),
                selectedTestersCount: document.getElementById('selected-testers-count'),
                selectAllBtn: document.getElementById('select-all-testers'),
                deselectAllBtn: document.getElementById('deselect-all-testers'),
                noTestersFound: document.getElementById('no-testers-found'),
                modulesContainer: document.getElementById('modules-container'),
                addModuleBtn: document.getElementById('add-module'),
                modulesCount: document.getElementById('modules-count'),
                submitBtn: document.getElementById('submit-btn')
            };

            // Variables d'état
            let moduleCount = document.querySelectorAll('.module-input-group').length || 1;

            // Initialisation
            init();

            function init() {
                setupCharacterCounters();
                setupDateValidation();
                setupTestersSearch();
                setupTestersSelection();
                setupModulesManagement();
                setupFormValidation();
                updateRemoveButtons();
                updateTestersCount();
                updateModulesCount();
            }

            // Compteurs de caractères
            function setupCharacterCounters() {
                if (elements.nameInput && elements.nameCounter) {
                    elements.nameInput.addEventListener('input', function() {
                        elements.nameCounter.textContent = this.value.length;
                    });
                    elements.nameCounter.textContent = elements.nameInput.value.length;
                }

                if (elements.descriptionInput && elements.descriptionCounter) {
                    elements.descriptionInput.addEventListener('input', function() {
                        elements.descriptionCounter.textContent = this.value.length;
                    });
                    elements.descriptionCounter.textContent = elements.descriptionInput.value.length;
                }
            }

            // Validation des dates
            function setupDateValidation() {
                if (elements.startDateInput && elements.endDateInput) {
                    elements.startDateInput.addEventListener('change', function() {
                        const startDate = this.value;
                        if (startDate) {
                            elements.endDateInput.min = startDate;

                            if (elements.endDateInput.value && elements.endDateInput.value < startDate) {
                                elements.endDateInput.value = '';
                                showToast(
                                    'La date de fin a été réinitialisée car elle était antérieure à la date de début.',
                                    'warning');
                            }
                        }
                    });
                }
            }

            // Recherche de testeurs
            function setupTestersSearch() {
                if (elements.testersSearch) {
                    elements.testersSearch.addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase();
                        const testerItems = document.querySelectorAll('.tester-item-wrapper');
                        let visibleCount = 0;

                        testerItems.forEach(item => {
                            const name = item.dataset.name;
                            const email = item.dataset.email;
                            const isVisible = name.includes(searchTerm) || email.includes(searchTerm);

                            item.style.display = isVisible ? 'block' : 'none';
                            if (isVisible) visibleCount++;
                        });

                        elements.noTestersFound.style.display = visibleCount === 0 ? 'block' : 'none';
                    });
                }
            }

            // Sélection des testeurs
            function setupTestersSelection() {
                // Sélectionner tous
                if (elements.selectAllBtn) {
                    elements.selectAllBtn.addEventListener('click', function() {
                        const visibleCheckboxes = document.querySelectorAll(
                            '.tester-item-wrapper:not([style*="display: none"]) input[type="checkbox"]');
                        visibleCheckboxes.forEach(checkbox => {
                            checkbox.checked = true;
                            updateTesterStatus(checkbox);
                        });
                        updateTestersCount();
                    });
                }

                // Désélectionner tous
                if (elements.deselectAllBtn) {
                    elements.deselectAllBtn.addEventListener('click', function() {
                        const checkboxes = document.querySelectorAll('.tester-item-wrapper input[type="checkbox"]');
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = false;
                            updateTesterStatus(checkbox);
                        });
                        updateTestersCount();
                    });
                }

                // Événements sur les checkboxes
                document.addEventListener('change', function(e) {
                    if (e.target.matches('.tester-item-wrapper input[type="checkbox"]')) {
                        updateTesterStatus(e.target);
                        updateTestersCount();
                    }
                });

                // Initialiser les statuts et le compteur
                document.querySelectorAll('.tester-item-wrapper input[type="checkbox"]').forEach(checkbox => {
                    updateTesterStatus(checkbox);
                });
                updateTestersCount();
            }

            function updateTesterStatus(checkbox) {
                const statusIcon = checkbox.closest('.tester-item-wrapper').querySelector('.tester-status i');
                if (statusIcon) {
                    statusIcon.style.display = checkbox.checked ? 'inline-block' : 'none';
                }
            }

            function updateTestersCount() {
                const selectedCount = document.querySelectorAll('.tester-item-wrapper input[type="checkbox"]:checked').length;
                if (elements.selectedTestersCount) {
                    elements.selectedTestersCount.textContent = selectedCount;
                }
            }

            // Gestion des modules
            function setupModulesManagement() {
                if (elements.addModuleBtn) {
                    elements.addModuleBtn.addEventListener('click', function() {
                        if (moduleCount < 20) { // Limite de 20 modules
                            addNewModule();
                        } else {
                            showToast('Vous ne pouvez pas ajouter plus de 20 modules.', 'warning');
                        }
                    });
                }

                // Supprimer un module
                document.addEventListener('click', function(e) {
                    if (e.target.closest('.remove-module')) {
                        e.target.closest('.module-input-group').remove();
                        moduleCount--;
                        updateModulesCount();
                        updateRemoveButtons();
                    }
                });

                // Compteurs de caractères pour les modules
                document.addEventListener('input', function(e) {
                    if (e.target.classList.contains('module-input')) {
                        const counter = e.target.closest('.module-input-group').querySelector('.module-counter');
                        if (counter) {
                            counter.textContent = e.target.value.length;
                        }
                    }
                });

                updateModulesCount();
            }

            function addNewModule() {
                moduleCount++;
                const newModule = document.createElement('div');
                newModule.className = 'module-input-group mb-3';
                newModule.innerHTML = `
                    <div class="flex rounded-md shadow-sm">
                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">
                            <i class="fas fa-cube"></i>
                        </span>
                        <input type="text" class="module-input flex-1 min-w-0 block w-full px-3 py-2 rounded-none border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border" name="modules[]" placeholder="Nom du module..." maxlength="100">
                        <button type="button" class="remove-module inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 hover:text-red-500 focus:outline-none">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                        <span class="module-counter">0</span>/100 caractères
                    </p>
                `;
                elements.modulesContainer.appendChild(newModule);
                updateModulesCount();
                updateRemoveButtons();

                // Focus sur le nouveau champ
                const newInput = newModule.querySelector('.module-input');
                newInput.focus();
            }

            function updateModulesCount() {
                if (elements.modulesCount) {
                    elements.modulesCount.textContent = moduleCount;
                }
            }

            function updateRemoveButtons() {
                const removeButtons = document.querySelectorAll('.remove-module');
                removeButtons.forEach(button => {
                    button.disabled = moduleCount <= 1; // Toujours garder au moins 1 module
                });
            }

            // Validation du formulaire
            function setupFormValidation() {
                if (elements.form) {
                    elements.form.addEventListener('submit', function(e) {
                        if (!validateForm()) {
                            e.preventDefault();
                        } else {
                            // Show loading state
                            elements.submitBtn.disabled = true;
                            elements.submitBtn.querySelector('.spinner-border').classList.remove('hidden');
                        }
                    });
                }
            }

            function validateForm() {
                let isValid = true;
                const errors = [];

                // Validation du nom
                if (!elements.nameInput.value.trim()) {
                    errors.push('Le nom du projet est obligatoire.');
                    elements.nameInput.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.nameInput.classList.remove('border-red-500');
                }

                // Validation du statut
                if (!elements.statusSelect.value) {
                    errors.push('Le statut est obligatoire.');
                    elements.statusSelect.classList.add('border-red-500');
                    isValid = false;
                } else {
                    elements.statusSelect.classList.remove('border-red-500');
                }

                // Validation des dates
                if (elements.startDateInput.value && elements.endDateInput.value) {
                    if (new Date(elements.startDateInput.value) >= new Date(elements.endDateInput.value)) {
                        errors.push('La date de fin doit être postérieure à la date de début.');
                        elements.endDateInput.classList.add('border-red-500');
                        isValid = false;
                    } else {
                        elements.endDateInput.classList.remove('border-red-500');
                    }
                }

                // Validation de la version
                const versionInput = document.getElementById('version');
                if (versionInput.value) {
                    const versionPattern = /^\d+\.\d+\.\d+$/;
                    if (!versionPattern.test(versionInput.value)) {
                        errors.push('Le format de la version doit être X.Y.Z (ex: 1.0.0).');
                        versionInput.classList.add('border-red-500');
                        isValid = false;
                    } else {
                        versionInput.classList.remove('border-red-500');
                    }
                }

                // Afficher les erreurs
                if (!isValid) {
                    showToast(errors.join('<br>'), 'error');
                    // Scroll vers la première erreur
                    const firstError = document.querySelector('.border-red-500');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstError.focus();
                    }
                }

                return isValid;
            }

            // Système de notifications toast
            function showToast(message, type = 'info', duration = 5000) {
                const toast = document.createElement('div');
                toast.className = `flex items-center p-4 w-full max-w-xs text-white rounded-lg shadow ${type === 'error' ? 'bg-red-600' : type === 'warning' ? 'bg-yellow-500' : 'bg-indigo-600'}`;
                toast.setAttribute('role', 'alert');

                toast.innerHTML = `
                    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg">
                        <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'} text-white"></i>
                    </div>
                    <div class="ml-3 text-sm font-normal">${message}</div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-white hover:text-gray-100 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                const toastContainer = document.getElementById('toast-container');
                toastContainer.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, duration);
            }
        });

        // Fonction pour afficher le modal de confirmation de suppression
        function confirmDelete(projectName, deleteUrl) {
            document.getElementById('project-name-to-delete').textContent = projectName;
            document.getElementById('delete-form').action = deleteUrl;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        // Fonction pour fermer le modal
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Fermer le modal avec la touche Échap
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</x-app-layout>