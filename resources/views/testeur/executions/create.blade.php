<x-app-layout>
    <div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen p-3">
        <div class="max-w-6xl mx-auto">

            {{-- Header avec progression --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-700 to-indigo-700 px-4 py-5">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-3">
                        <div class="text-white">
                            <h1 class="text-2xl font-bold mb-2 flex items-center">
                                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-play-circle text-lg"></i>
                                </div>
                                Exécuter un Cas de Test
                            </h1>
                            <p class="text-purple-100">
                                Suivez chaque étape et documentez les résultats
                            </p>

                            {{-- Barre de progression --}}
                            <div class="mt-3" x-data="{ progress: 0 }">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs font-medium text-purple-100">Progression</span>
                                    <span class="text-xs font-bold text-white" x-text="progress + '%'">0%</span>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-1.5">
                                    <div class="bg-white h-1.5 rounded-full transition-all duration-500"
                                        :style="'width: ' + progress + '%'" x-ref="progressBar"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('testeur.executions.index') }}"
                                class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-md transition-all duration-300 flex items-center text-sm border border-white/20">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Retour
                            </a>

                            @if ($campaign)
                                <a href="{{ route('testeur.campaigns.show', $campaign->id) }}"
                                    class="bg-white/20 hover:bg-white/30 text-white font-medium px-4 py-2 rounded-md transition-all duration-300 flex items-center text-sm border border-white/20">
                                    <i class="fas fa-rocket mr-1"></i>
                                    Campagne
                                </a>
                            @endif

                            <button type="button" onclick="showHelpModal()"
                                class="bg-white/20 hover:bg-white/30 text-white font-medium px-3 py-2 rounded-md transition-all duration-300 flex items-center text-sm border border-white/20">
                                <i class="fas fa-question-circle"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations du cas de test --}}
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-list-check text-white text-sm"></i>
                            </div>
                            {{ $testCase->title }}
                        </h2>

                        <div class="flex items-center gap-2">
                            @switch($testCase->priority)
                                @case('high')
                                    <span
                                        class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Priorité Élevée
                                    </span>
                                @break

                                @case('medium')
                                    <span
                                        class="bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Priorité Moyenne
                                    </span>
                                @break

                                @case('low')
                                    <span
                                        class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center">
                                        <i class="fas fa-check-circle mr-1"></i>Priorité Faible
                                    </span>
                                @break
                            @endswitch

                            @if ($campaign)
                                <span
                                    class="bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center">
                                    <i class="fas fa-rocket mr-1"></i>{{ $campaign->name }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                        <div class="lg:col-span-3 space-y-4">
                            <div class="flex items-center gap-4 text-gray-600 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-blue-100 rounded-md flex items-center justify-center">
                                        <i class="fas fa-folder text-blue-600 text-xs"></i>
                                    </div>
                                    <span class="font-medium">{{ $testCase->scenario->project->name }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-purple-100 rounded-md flex items-center justify-center">
                                        <i class="fas fa-bookmark text-purple-600 text-xs"></i>
                                    </div>
                                    <span class="font-medium">{{ $testCase->scenario->title }}</span>
                                </div>
                            </div>

                            @if ($testCase->description)
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                    <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                                        <i class="fas fa-file-alt text-blue-600 mr-2"></i>
                                        Description
                                    </h4>
                                    <p class="text-gray-700 text-sm">{{ $testCase->description }}</p>
                                </div>
                            @endif

                            @if ($testCase->preconditions)
                                <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
                                    <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                                        <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                                        Préconditions
                                    </h4>
                                    <div class="text-orange-800 text-sm">{{ $testCase->preconditions }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4 border">
                            <h4 class="text-base font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                                Informations
                            </h4>

                            <div class="space-y-3">
                                @if ($testCase->test_data)
                                    <div class="bg-white p-3 rounded-md border">
                                        <span class="text-xs font-medium text-gray-500 block mb-1">Données de test
                                            :</span>
                                        <p class="text-gray-800 text-sm">{{ $testCase->test_data }}</p>
                                    </div>
                                @endif

                                @if ($testCase->expected_result)
                                    <div class="bg-green-50 p-3 rounded-md border border-green-200">
                                        <span class="text-xs font-medium text-green-700 block mb-1">Résultat attendu
                                            :</span>
                                        <p class="text-green-800 text-sm">{{ $testCase->expected_result }}</p>
                                    </div>
                                @endif

                                <div class="bg-white p-3 rounded-md border">
                                    <span class="text-xs font-medium text-gray-500 block mb-1">Étapes :</span>
                                    <span
                                        class="text-lg font-bold text-indigo-600">{{ $testCase->steps->count() }}</span>
                                </div>

                                <div class="bg-white p-3 rounded-md border" x-data="timer()">
                                    <span class="text-xs font-medium text-gray-500 block mb-2">Timer :</span>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-lg font-bold text-green-600"
                                            x-text="formatTime(seconds)">00:00</span>
                                        <button type="button" @click="toggleTimer()"
                                            class="px-2 py-1 rounded text-xs font-medium transition-colors"
                                            :class="isRunning ? 'bg-red-500 text-white' : 'bg-green-500 text-white'">
                                            <i class="fas" :class="isRunning ? 'fa-pause' : 'fa-play'"></i>
                                        </button>
                                    </div>
                                    <button type="button" @click="resetTimer()"
                                        class="w-full bg-gray-400 text-white px-2 py-1 rounded text-xs">
                                        <i class="fas fa-undo mr-1"></i>Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulaire d'exécution --}}
            <form action="{{ route('testeur.executions.store') }}" method="POST" enctype="multipart/form-data"
                x-data="executionForm()" @submit="onSubmit">
                @csrf
                <input type="hidden" name="test_case_id" value="{{ $testCase->id }}">
                @if ($campaign)
                    
                    <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                
                @endif

                {{-- Étapes d'exécution --}}
                <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
                    <div class="px-5 py-4 border-b border-gray-200 bg-green-50">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                                <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tasks text-white text-sm"></i>
                                </div>
                                Exécution des Étapes
                                <span
                                    class="ml-3 bg-green-200 text-green-800 px-2 py-1 rounded-full text-xs font-bold">
                                    {{ $testCase->steps->count() }} étapes
                                </span>
                            </h2>

                            <div class="flex gap-2">
                                <button type="button" @click="markAllStepsAs('passed')"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-medium">
                                    <i class="fas fa-check-double mr-1"></i>Tout réussir
                                </button>
                                <button type="button" @click="resetAllSteps()"
                                    class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm font-medium">
                                    <i class="fas fa-undo mr-1"></i>Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="space-y-5" id="steps-container">
                            @foreach ($testCase->steps as $step)
                                <div class="relative border rounded-lg p-5 step-card transition-all duration-300"
                                    :class="getStepCardClass({{ $loop->index }})"
                                    data-step="{{ $step->step_number }}" x-data="stepCard({{ $loop->index }})">

                                    <div class="absolute -top-3 left-5">
                                        <div class="relative">
                                            <div class="w-12 h-12 rounded-lg font-bold text-lg flex items-center justify-center shadow-md"
                                                :class="getStepNumberClass()">
                                                {{ $step->step_number }}
                                            </div>

                                        </div>
                                    </div>

                                    <div class="ml-6 mt-5">
                                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
                                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                                <h4 class="text-base font-bold text-gray-800 mb-2 flex items-center">
                                                    <i class="fas fa-play-circle text-blue-600 mr-2"></i>
                                                    Action à effectuer
                                                </h4>
                                                <p class="text-gray-700 text-sm">{{ $step->action }}</p>
                                            </div>

                                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                                <h4 class="text-base font-bold text-gray-800 mb-2 flex items-center">
                                                    <i class="fas fa-bullseye text-green-600 mr-2"></i>
                                                    Résultat attendu
                                                </h4>
                                                <p class="text-gray-700 text-sm">{{ $step->expected_result }}</p>
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 rounded-lg p-4 border">
                                            <h5 class="text-base font-bold text-gray-800 mb-3">
                                                Résultat de l'exécution
                                            </h5>

                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-2">Statut
                                                        *</label>
                                                    <div class="space-y-2">
                                                        <label
                                                            class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-green-50 transition-colors"
                                                            :class="status === 'passed' ? 'border-green-500 bg-green-50' :
                                                                'border-gray-200'">
                                                            <input type="radio" x-model="status"
                                                                name="step_executions[{{ $loop->index }}][status]"
                                                                value="passed" class="sr-only">
                                                            <div class="w-4 h-4 border rounded-full mr-2 flex items-center justify-center"
                                                                :class="status === 'passed' ?
                                                                    'border-green-500 bg-green-500' : 'border-gray-300'">
                                                                <div class="w-1 h-1 bg-white rounded-full"
                                                                    x-show="status === 'passed'"></div>
                                                            </div>
                                                            <div>
                                                                <div class="text-sm font-medium text-green-700">🟢
                                                                    Réussie</div>
                                                            </div>
                                                        </label>

                                                        <label
                                                            class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-red-50 transition-colors"
                                                            :class="status === 'failed' ? 'border-red-500 bg-red-50' :
                                                                'border-gray-200'">
                                                            <input type="radio" x-model="status"
                                                                name="step_executions[{{ $loop->index }}][status]"
                                                                value="failed" class="sr-only">
                                                            <div class="w-4 h-4 border rounded-full mr-2 flex items-center justify-center"
                                                                :class="status === 'failed' ? 'border-red-500 bg-red-500' :
                                                                    'border-gray-300'">
                                                                <div class="w-1 h-1 bg-white rounded-full"
                                                                    x-show="status === 'failed'"></div>
                                                            </div>
                                                            <div>
                                                                <div class="text-sm font-medium text-red-700">🔴
                                                                    Échouée</div>
                                                            </div>
                                                        </label>

                                                        <label
                                                            class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-yellow-50 transition-colors"
                                                            :class="status === 'blocked' ? 'border-yellow-500 bg-yellow-50' :
                                                                'border-gray-200'">
                                                            <input type="radio" x-model="status"
                                                                name="step_executions[{{ $loop->index }}][status]"
                                                                value="blocked" class="sr-only">
                                                            <div class="w-4 h-4 border rounded-full mr-2 flex items-center justify-center"
                                                                :class="status === 'blocked' ?
                                                                    'border-yellow-500 bg-yellow-500' :
                                                                    'border-gray-300'">
                                                                <div class="w-1 h-1 bg-white rounded-full"
                                                                    x-show="status === 'blocked'"></div>
                                                            </div>
                                                            <div>
                                                                <div class="text-sm font-medium text-yellow-700">🟡
                                                                    Bloquée</div>
                                                            </div>
                                                        </label>

                                                        <label
                                                            class="flex items-center p-2 border rounded-lg cursor-pointer hover:bg-blue-50 transition-colors"
                                                            :class="status === 'skipped' ? 'border-blue-500 bg-blue-50' :
                                                                'border-gray-200'">
                                                            <input type="radio" x-model="status"
                                                                name="step_executions[{{ $loop->index }}][status]"
                                                                value="skipped" class="sr-only">
                                                            <div class="w-4 h-4 border rounded-full mr-2 flex items-center justify-center"
                                                                :class="status === 'skipped' ? 'border-blue-500 bg-blue-500' :
                                                                    'border-gray-300'">
                                                                <div class="w-1 h-1 bg-white rounded-full"
                                                                    x-show="status === 'skipped'"></div>
                                                            </div>
                                                            <div>
                                                                <div class="text-sm font-medium text-blue-700">⚪
                                                                    Ignorée</div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <input type="hidden"
                                                        name="step_executions[{{ $loop->index }}][step_number]"
                                                        value="{{ $step->step_number }}">
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-2">Temps
                                                        (min)
                                                    </label>
                                                    <div class="relative">
                                                        <input type="number" x-model="executionTime"
                                                            name="step_executions[{{ $loop->index }}][execution_time]"
                                                            class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm"
                                                            placeholder="Temps" min="0" step="0.1">
                                                    </div>
                                                    <div class="flex gap-1 mt-1">
                                                        <button type="button" @click="executionTime = 1"
                                                            class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs">1</button>
                                                        <button type="button" @click="executionTime = 5"
                                                            class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs">5</button>
                                                        <button type="button" @click="executionTime = 10"
                                                            class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs">10</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="block text-sm font-bold text-gray-700 mb-2">Résultat
                                                    obtenu *</label>
                                                <textarea x-model="actualResult" name="step_executions[{{ $loop->index }}][actual_result]"
                                                    class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm resize-none"
                                                    rows="3" placeholder="Décrivez ce qui s'est passé..." required></textarea>
                                            </div>

                                            <div class="mb-4" x-show="status === 'failed' || status === 'blocked'"
                                                x-transition>
                                                <label class="block text-sm font-bold text-red-700 mb-2">
                                                    Problèmes rencontrés
                                                </label>
                                                <textarea name="step_executions[{{ $loop->index }}][issues]"
                                                    class="w-full bg-red-50 border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"
                                                    rows="2" placeholder="Décrivez les problèmes..."></textarea>
                                            </div>



                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 mb-2">Notes</label>
                                                <textarea name="step_executions[{{ $loop->index }}][notes]"
                                                    class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                                                    rows="2" placeholder="Observations..."></textarea>
                                            </div>
                                        </div>

                                        {{-- Bug reporting section --}}
                                        {{-- Bug reporting section - Version corrigée --}}
                                        <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg bug-section"
                                            x-show="status === 'failed'" x-transition>
                                            <h6 class="text-base font-bold text-red-800 mb-3 flex items-center">
                                                <i class="fas fa-bug text-red-600 mr-2"></i>
                                                Signaler un bug
                                            </h6>

                                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mb-3">
                                                <div>
                                                    <label
                                                        class="block text-xs font-bold text-red-700 mb-1">Sévérité</label>
                                                    <select name="bugs[{{ $loop->index }}][severity]"
                                                        class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                                                        <option value="">-- Sélectionner --</option>
                                                        <option value="low">Faible</option>
                                                        <option value="medium" selected>Moyenne</option>
                                                        <option value="high">Élevée</option>
                                                        <option value="critical">Critique</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label
                                                        class="block text-xs font-bold text-red-700 mb-1">Priorité</label>
                                                    <select name="bugs[{{ $loop->index }}][priority]"
                                                        class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                                                        <option value="">-- Sélectionner --</option>
                                                        <option value="low">Faible</option>
                                                        <option value="medium" selected>Moyenne</option>
                                                        <option value="high">Élevée</option>
                                                        <option value="urgent">Urgente</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="block text-xs font-bold text-red-700 mb-1">Titre du bug
                                                    *</label>
                                                <input type="text" name="bugs[{{ $loop->index }}][title]"
                                                    class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"
                                                    placeholder="Ex: Bouton non cliquable sur l'étape {{ $step->step_number }}">
                                                <!-- IMPORTANT : Ajouter le step_number pour le lien -->
                                                <input type="hidden" name="bugs[{{ $loop->index }}][step_number]"
                                                    value="{{ $step->step_number }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="block text-xs font-bold text-red-700 mb-1">Description
                                                    *</label>
                                                <textarea name="bugs[{{ $loop->index }}][description]"
                                                    class="w-full bg-white border border-red-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"
                                                    rows="3" placeholder="Décrivez précisément le problème rencontré..."></textarea>
                                            </div>

                                            <!-- Message d'aide -->
                                            <div
                                                class="bg-red-100 border border-red-200 rounded p-2 text-xs text-red-700">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                <strong>Astuce :</strong> Plus votre description est précise, plus il
                                                sera facile de reproduire et corriger le bug.
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                                Captures d'écran
                                            </label>
                                            <div class="border border-dashed border-gray-300 rounded-lg p-3 text-center hover:border-blue-400 transition-colors text-sm"
                                                x-data="fileUpload({{ $loop->index }})">

                                                <!-- Important: Utilisez un nom unique pour chaque input file -->
                                                <input type="file"
                                                    name="step_executions[{{ $loop->index }}][attachments][]"
                                                    multiple accept="image/*" class="hidden" x-ref="fileInput"
                                                    @change="handleFiles($event)">

                                                <div @click="$refs.fileInput.click()" class="cursor-pointer">
                                                    <i class="fas fa-cloud-upload-alt text-blue-600 mb-1"></i>
                                                    <p class="text-gray-600 text-xs">Cliquez pour ajouter des images
                                                    </p>
                                                </div>

                                                <div class="mt-2" x-show="files.length > 0">
                                                    <div class="flex flex-wrap gap-1">
                                                        <template x-for="(file, index) in files"
                                                            :key="index">
                                                            <div class="relative">
                                                                <span
                                                                    class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs"
                                                                    x-text="file.name.substring(0,15) + (file.name.length > 15 ? '...' : '')"></span>
                                                                <button type="button" @click="removeFile(index)"
                                                                    class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs">
                                                                    ×
                                                                </button>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Résumé de l'exécution --}}
                <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
                    <div class="px-5 py-4 border-b border-gray-200 bg-purple-50">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chart-line text-white text-sm"></i>
                            </div>
                            Résumé de l'Exécution
                        </h2>
                    </div>

                    <div class="p-5">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                            {{-- Formulaire de résumé --}}
                            <div class="space-y-4">
                                <div>
                                    <label for="status" class="block text-sm font-bold text-gray-700 mb-2">
                                        Statut global *
                                        <span class="ml-2 text-xs text-blue-600 font-normal" x-show="suggestedStatus"
                                            x-text="'(Suggestion: ' + suggestedStatus + ')'"></span>
                                    </label>
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-green-50 transition-colors"
                                            :class="overallStatus === 'passed' ? 'border-green-500 bg-green-50' :
                                                'border-gray-200'">
                                            <input type="radio" x-model="overallStatus" name="status"
                                                value="passed" class="sr-only">
                                            <div class="w-4 h-4 border rounded-full mr-3 flex items-center justify-center"
                                                :class="overallStatus === 'passed' ? 'border-green-500 bg-green-500' :
                                                    'border-gray-300'">
                                                <div class="w-1 h-1 bg-white rounded-full"
                                                    x-show="overallStatus === 'passed'"></div>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-green-700">🟢 Réussie</div>
                                                <div class="text-xs text-green-600">Toutes les étapes critiques ont
                                                    réussi</div>
                                            </div>
                                        </label>

                                        <label
                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-red-50 transition-colors"
                                            :class="overallStatus === 'failed' ? 'border-red-500 bg-red-50' :
                                                'border-gray-200'">
                                            <input type="radio" x-model="overallStatus" name="status"
                                                value="failed" class="sr-only">
                                            <div class="w-4 h-4 border rounded-full mr-3 flex items-center justify-center"
                                                :class="overallStatus === 'failed' ? 'border-red-500 bg-red-500' :
                                                    'border-gray-300'">
                                                <div class="w-1 h-1 bg-white rounded-full"
                                                    x-show="overallStatus === 'failed'"></div>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-red-700">🔴 Échouée</div>
                                                <div class="text-xs text-red-600">Une ou plusieurs étapes ont échoué
                                                </div>
                                            </div>
                                        </label>

                                        <label
                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-yellow-50 transition-colors"
                                            :class="overallStatus === 'blocked' ? 'border-yellow-500 bg-yellow-50' :
                                                'border-gray-200'">
                                            <input type="radio" x-model="overallStatus" name="status"
                                                value="blocked" class="sr-only">
                                            <div class="w-4 h-4 border rounded-full mr-3 flex items-center justify-center"
                                                :class="overallStatus === 'blocked' ? 'border-yellow-500 bg-yellow-500' :
                                                    'border-gray-300'">
                                                <div class="w-1 h-1 bg-white rounded-full"
                                                    x-show="overallStatus === 'blocked'"></div>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-yellow-700">🟡 Bloquée</div>
                                                <div class="text-xs text-yellow-600">L'exécution ne peut pas être
                                                    complétée</div>
                                            </div>
                                        </label>

                                        <label
                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition-colors"
                                            :class="overallStatus === 'skipped' ? 'border-blue-500 bg-blue-50' :
                                                'border-gray-200'">
                                            <input type="radio" x-model="overallStatus" name="status"
                                                value="skipped" class="sr-only">
                                            <div class="w-4 h-4 border rounded-full mr-3 flex items-center justify-center"
                                                :class="overallStatus === 'skipped' ? 'border-blue-500 bg-blue-500' :
                                                    'border-gray-300'">
                                                <div class="w-1 h-1 bg-white rounded-full"
                                                    x-show="overallStatus === 'skipped'"></div>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-blue-700">⚪ Ignorée</div>
                                                <div class="text-xs text-blue-600">L'exécution n'a pas été effectuée
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <label for="execution_time" class="block text-sm font-bold text-gray-700 mb-2">
                                        Temps total (min)
                                        <span class="ml-2 text-xs text-blue-600 font-normal"
                                            x-show="calculatedTime > 0"
                                            x-text="'(Calculé: ' + calculatedTime + ')'"></span>
                                    </label>
                                    <div class="relative">
                                        <input type="number" name="execution_time" id="execution_time"
                                            x-model="totalExecutionTime"
                                            class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm"
                                            placeholder="Temps total" min="0" step="0.1">
                                        <button type="button" @click="totalExecutionTime = calculatedTime"
                                            x-show="calculatedTime > 0"
                                            class="absolute right-2 top-2 text-blue-600 hover:text-blue-700 text-xs">
                                            Utiliser calculé
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">Notes
                                        globales</label>
                                    <textarea name="notes" id="notes" x-model="globalNotes"
                                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm"
                                        rows="3" placeholder="Commentaires généraux..."></textarea>
                                    <div class="flex gap-1 mt-1">
                                        <button type="button" @click="addSuggestion('Exécution réussie')"
                                            class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">
                                            OK
                                        </button>
                                        <button type="button" @click="addSuggestion('Problèmes mineurs')"
                                            class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">
                                            Mineurs
                                        </button>
                                        <button type="button" @click="addSuggestion('Bugs critiques')"
                                            class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">
                                            Critiques
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="environment_info" class="block text-sm font-bold text-gray-700 mb-2">
                                        Environnement
                                        <button type="button" @click="detectEnvironment()"
                                            class="ml-2 text-blue-600 hover:text-blue-700 text-xs">
                                            Détecter
                                        </button>
                                    </label>
                                    <textarea name="environment_info" id="environment_info" x-model="environmentInfo"
                                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm"
                                        rows="2" placeholder="Navigateur, OS..."></textarea>
                                </div>
                            </div>

                            {{-- Statistiques --}}
                            <div class="space-y-4">
                                <div class="bg-gray-50 rounded-lg p-4 border">
                                    <h4 class="text-base font-bold text-gray-800 mb-3 flex items-center">
                                        <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                                        Statistiques
                                    </h4>

                                    <div class="flex items-center justify-center mb-4">
                                        <canvas x-ref="statsChart" width="120" height="120"
                                            class="max-w-full"></canvas>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2" id="execution-stats">
                                        <div class="text-center p-2 bg-white rounded border">
                                            <div class="text-lg font-bold text-green-500" x-text="stats.passed">0
                                            </div>
                                            <div class="text-xs text-gray-600">🟢 Réussies</div>
                                        </div>
                                        <div class="text-center p-2 bg-white rounded border">
                                            <div class="text-lg font-bold text-red-500" x-text="stats.failed">0</div>
                                            <div class="text-xs text-gray-600">🔴 Échouées</div>
                                        </div>
                                        <div class="text-center p-2 bg-white rounded border">
                                            <div class="text-lg font-bold text-yellow-500" x-text="stats.blocked">0
                                            </div>
                                            <div class="text-xs text-gray-600">🟡 Bloquées</div>
                                        </div>
                                        <div class="text-center p-2 bg-white rounded border">
                                            <div class="text-lg font-bold text-blue-400" x-text="stats.skipped">0
                                            </div>
                                            <div class="text-xs text-gray-600">⚪ Ignorées</div>
                                        </div>
                                    </div>

                                    <div class="mt-3 p-2 bg-white rounded border">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-medium text-gray-700">Taux de réussite</span>
                                            <span class="text-sm font-bold text-indigo-600"
                                                x-text="successRate + '%'">0%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-500 h-2 rounded-full transition-all duration-500"
                                                :style="'width: ' + successRate + '%'"></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Alertes --}}
                                <div class="space-y-2">
                                    <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded text-sm"
                                        x-show="stats.failed > 1" x-transition>
                                        <div class="flex items-center">
                                            <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                            <div>
                                                <h5 class="text-red-800 font-bold text-sm">Plusieurs échecs</h5>
                                                <p class="text-red-700 text-xs">Considérez signaler un bug global</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-orange-50 border-l-4 border-orange-500 p-3 rounded text-sm"
                                        x-show="calculatedTime > 30" x-transition>
                                        <div class="flex items-center">
                                            <i class="fas fa-clock text-orange-600 mr-2"></i>
                                            <div>
                                                <h5 class="text-orange-800 font-bold text-sm">Temps élevé</h5>
                                                <p class="text-orange-700 text-xs">Exécution plus longue que prévue</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded text-sm"
                                        x-show="stats.passed === {{ $testCase->steps->count() }} && stats.failed === 0"
                                        x-transition>
                                        <div class="flex items-center">
                                            <i class="fas fa-check-double text-green-600 mr-2"></i>
                                            <div>
                                                <h5 class="text-green-800 font-bold text-sm">Parfait !</h5>
                                                <p class="text-green-700 text-xs">Toutes les étapes réussies</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="bg-white rounded-lg shadow-md border border-gray-200 sticky bottom-4">
                    <div class="px-5 py-4">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                            <div class="flex items-center gap-2 text-xs text-gray-600">
                                <div class="flex items-center gap-1">
                                    <div class="w-3 h-3 rounded-full"
                                        :class="allStepsCompleted ? 'bg-green-500' : 'bg-gray-300'"></div>
                                    <span>Étapes complétées</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <div class="w-3 h-3 rounded-full"
                                        :class="overallStatus !== '' ? 'bg-green-500' : 'bg-gray-300'"></div>
                                    <span>Statut défini</span>
                                </div>
                                <div class="flex items-center gap-1" x-show="hasCriticalBugs">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <span class="text-red-600 font-medium">Bugs critiques</span>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <a href="{{ route('testeur.executions.index') }}"
                                    class="bg-gray-400 hover:bg-gray-500 text-white font-medium px-4 py-2 rounded-lg transition-all duration-300 flex items-center text-sm">
                                    <i class="fas fa-times mr-1"></i>
                                    Annuler
                                </a>

                                <button type="submit" :disabled="!canSubmit"
                                    class="bg-purple-600 hover:bg-purple-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-medium px-6 py-2 rounded-lg transition-all duration-300 flex items-center text-sm">
                                    <span x-show="!isSubmitting">Enregistrer</span>
                                    <span x-show="isSubmitting" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                        Envoi...
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div class="mt-2" x-show="isSubmitting" x-transition>
                            <div class="w-full bg-gray-200 rounded-full h-1">
                                <div class="bg-purple-400 h-1 rounded-full transition-all duration-1000"
                                    :style="'width: ' + submitProgress + '%'"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal d'aide --}}
    <div id="helpModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-xl w-full max-h-[80vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-4 rounded-t-xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-question-circle mr-2"></i>
                        Guide d'Exécution
                    </h3>
                    <button onclick="hideHelpModal()" class="text-white hover:text-gray-200 text-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="p-4">
                <div class="space-y-4">
                    <div>
                        <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                            <i class="fas fa-play-circle text-blue-600 mr-2"></i>
                            Exécution
                        </h4>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Lisez
                                chaque étape attentivement</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Suivez
                                l'ordre exact</li>
                            <li class="flex items-start"><i
                                    class="fas fa-check text-green-500 mr-2 mt-1"></i>Documentez précisément</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Prenez
                                des captures si nécessaire</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                            <i class="fas fa-bug text-red-600 mr-2"></i>
                            Bugs
                        </h4>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Signalez
                                uniquement si l'étape échoue</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Soyez
                                précis dans la description</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>Ajoutez
                                des captures explicites</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-base font-semibold text-gray-800 mb-2 flex items-center">
                            <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>
                            Conseils
                        </h4>
                        <div class="bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                            <ul class="space-y-1 text-gray-700 text-xs">
                                <li><strong>Timer:</strong> Mesurez le temps d'exécution</li>
                                <li><strong>Navigation:</strong> Ctrl+S pour sauvegarder</li>
                                <li><strong>Validation:</strong> Le bouton devient vert quand prêt</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function showHelpModal() {
                document.getElementById('helpModal').classList.remove('hidden');
                document.getElementById('helpModal').classList.add('flex');
            }

            function hideHelpModal() {
                document.getElementById('helpModal').classList.add('hidden');
                document.getElementById('helpModal').classList.remove('flex');
            }

            function executionForm() {
                return {
                    overallStatus: '',
                    totalExecutionTime: 0,
                    globalNotes: '',
                    environmentInfo: '',
                    isSubmitting: false,
                    submitProgress: 0,

                    stats: {
                        passed: 0,
                        failed: 0,
                        blocked: 0,
                        skipped: 0
                    },

                    get calculatedTime() {
                        return Array.from(document.querySelectorAll('input[name*="execution_time"]'))
                            .reduce((total, input) => total + (parseFloat(input.value) || 0), 0);
                    },

                    get successRate() {
                        const total = this.stats.passed + this.stats.failed + this.stats.blocked + this.stats.skipped;
                        return total > 0 ? Math.round((this.stats.passed / total) * 100) : 0;
                    },

                    get allStepsCompleted() {
                        const totalSteps = {{ $testCase->steps->count() }};
                        const completedSteps = this.stats.passed + this.stats.failed + this.stats.blocked + this.stats
                            .skipped;
                        return completedSteps === totalSteps;
                    },

                    get canSubmit() {
                        return this.allStepsCompleted && this.overallStatus !== '';
                    },

                    get hasCriticalBugs() {
                        return Array.from(document.querySelectorAll('select[name*="[severity]"]'))
                            .some(select => select.value === 'critical');
                    },

                    get suggestedStatus() {
                        if (this.stats.failed > 0) return 'failed';
                        if (this.stats.blocked > 0) return 'blocked';
                        if (this.stats.skipped > 0 && this.stats.passed === 0) return 'skipped';
                        if (this.stats.passed > 0) return 'passed';
                        return '';
                    },

                    init() {
                        this.updateStats();
                        this.detectEnvironment();

                        document.addEventListener('step-status-changed', () => {
                            this.updateStats();
                            this.updateProgress();
                        });
                    },

                    updateStats() {
                        const statusSelects = document.querySelectorAll('input[name*="[status]"]:checked');
                        this.stats = {
                            passed: 0,
                            failed: 0,
                            blocked: 0,
                            skipped: 0
                        };

                        statusSelects.forEach(select => {
                            if (this.stats[select.value] !== undefined) {
                                this.stats[select.value]++;
                            }
                        });

                        this.$nextTick(() => this.updateChart());

                        if (!this.overallStatus && this.suggestedStatus) {
                            this.overallStatus = this.suggestedStatus;
                        }
                    },

                    updateProgress() {
                        const totalSteps = {{ $testCase->steps->count() }};
                        const completedSteps = this.stats.passed + this.stats.failed + this.stats.blocked + this.stats.skipped;
                        const progress = totalSteps > 0 ? Math.round((completedSteps / totalSteps) * 100) : 0;

                        const progressBar = document.querySelector('[x-ref="progressBar"]');
                        if (progressBar) {
                            progressBar.style.width = progress + '%';
                            progressBar.parentElement.previousElementSibling.querySelector('span:last-child').textContent =
                                progress + '%';
                        }
                    },

                    updateChart() {
                        const canvas = this.$refs.statsChart;
                        if (!canvas) return;

                        const ctx = canvas.getContext('2d');
                        const centerX = canvas.width / 2;
                        const centerY = canvas.height / 2;
                        const radius = 50;

                        ctx.clearRect(0, 0, canvas.width, canvas.height);

                        const total = this.stats.passed + this.stats.failed + this.stats.blocked + this.stats.skipped;
                        if (total === 0) {
                            ctx.beginPath();
                            ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI);
                            ctx.fillStyle = '#e5e7eb';
                            ctx.fill();
                            return;
                        }

                        const colors = {
                            passed: '#10b981',
                            failed: '#ef4444',
                            blocked: '#f59e0b',
                            skipped: '#6b7280'
                        };

                        let currentAngle = -Math.PI / 2;

                        Object.keys(this.stats).forEach(status => {
                            const count = this.stats[status];
                            if (count > 0) {
                                const sliceAngle = (count / total) * 2 * Math.PI;

                                ctx.beginPath();
                                ctx.moveTo(centerX, centerY);
                                ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
                                ctx.closePath();
                                ctx.fillStyle = colors[status];
                                ctx.fill();

                                currentAngle += sliceAngle;
                            }
                        });

                        ctx.beginPath();
                        ctx.arc(centerX, centerY, 25, 0, 2 * Math.PI);
                        ctx.fillStyle = '#ffffff';
                        ctx.fill();

                        ctx.fillStyle = '#374151';
                        ctx.font = 'bold 12px sans-serif';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(this.successRate + '%', centerX, centerY);
                    },

                    markAllStepsAs(status) {
                        const statusInputs = document.querySelectorAll('input[name*="[status]"][value="' + status + '"]');
                        statusInputs.forEach(input => {
                            input.checked = true;
                            input.dispatchEvent(new Event('change'));
                        });
                        this.updateStats();
                    },

                    resetAllSteps() {
                        if (confirm('Réinitialiser toutes les étapes ?')) {
                            const allInputs = document.querySelectorAll(
                                '#steps-container input, #steps-container textarea, #steps-container select');
                            allInputs.forEach(input => {
                                if (input.type === 'radio' || input.type === 'checkbox') {
                                    input.checked = false;
                                } else {
                                    input.value = '';
                                }
                            });
                            this.updateStats();
                        }
                    },

                    addSuggestion(text) {
                        if (this.globalNotes) {
                            this.globalNotes += '\n' + text;
                        } else {
                            this.globalNotes = text;
                        }
                    },

                    detectEnvironment() {
                        const userAgent = navigator.userAgent;
                        let browser = 'Inconnu';
                        let os = 'Inconnu';

                        if (userAgent.includes('Firefox')) browser = 'Firefox';
                        else if (userAgent.includes('Chrome') && !userAgent.includes('Edg')) browser = 'Chrome';
                        else if (userAgent.includes('Safari') && !userAgent.includes('Chrome')) browser = 'Safari';
                        else if (userAgent.includes('Edg')) browser = 'Edge';

                        if (userAgent.includes('Windows')) os = 'Windows';
                        else if (userAgent.includes('Mac')) os = 'macOS';
                        else if (userAgent.includes('Linux')) os = 'Linux';
                        else if (userAgent.includes('Android')) os = 'Android';
                        else if (userAgent.includes('iPhone') || userAgent.includes('iPad')) os = 'iOS';

                        this.environmentInfo =
                            `${browser} sur ${os}\n${screen.width}x${screen.height}\n${new Date().toLocaleString('fr-FR')}`;
                    },

                    onSubmit(event) {
                        if (!this.canSubmit) {
                            event.preventDefault();
                            this.showNotification('Veuillez compléter toutes les étapes', 'error');
                            return;
                        }

                        this.isSubmitting = true;
                        this.submitProgress = 0;

                        const interval = setInterval(() => {
                            this.submitProgress += 10;
                            if (this.submitProgress >= 90) {
                                clearInterval(interval);
                            }
                        }, 200);
                    },

                    showNotification(message, type = 'info') {
                        const notification = document.createElement('div');
                        notification.className = `fixed top-4 right-4 z-50 p-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 ${
                        type === 'success' ? 'bg-green-500 text-white' :
                        type === 'error' ? 'bg-red-500 text-white' :
                        'bg-blue-500 text-white'
                    }`;
                        notification.innerHTML = `
                        <div class="flex items-center text-sm">
                            <i class="fas ${type === 'success' ? 'fa-check' : type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle'} mr-2"></i>
                            ${message}
                        </div>
                    `;

                        document.body.appendChild(notification);

                        setTimeout(() => {
                            notification.classList.remove('translate-x-full');
                        }, 100);

                        setTimeout(() => {
                            notification.classList.add('translate-x-full');
                            setTimeout(() => {
                                document.body.removeChild(notification);
                            }, 300);
                        }, 3000);
                    }
                }
            }

            function stepCard(index) {
                return {
                    status: '',
                    executionTime: 0,
                    actualResult: '',

                    init() {
                        this.$watch('status', (value) => {
                            document.dispatchEvent(new CustomEvent('step-status-changed'));
                        });
                    },

                    getStepCardClass() {
                        switch (this.status) {
                            case 'passed':
                                return 'border-green-500 bg-green-50';
                            case 'failed':
                                return 'border-red-500 bg-red-50';
                            case 'blocked':
                                return 'border-yellow-500 bg-yellow-50';
                            case 'skipped':
                                return 'border-blue-500 bg-blue-50';
                            default:
                                return 'border-gray-200 hover:border-gray-300';
                        }
                    },

                    getStepNumberClass() {
                        switch (this.status) {
                            case 'passed':
                                return 'bg-green-600 text-white';
                            case 'failed':
                                return 'bg-red-600 text-white';
                            case 'blocked':
                                return 'bg-yellow-600 text-white';
                            case 'skipped':
                                return 'bg-blue-600 text-white';
                            default:
                                return 'bg-gray-600 text-white';
                        }
                    },

                    getStatusIconClass() {
                        switch (this.status) {
                            case 'passed':
                                return 'bg-green-500';
                            case 'failed':
                                return 'bg-red-500';
                            case 'blocked':
                                return 'bg-yellow-500';
                            case 'skipped':
                                return 'bg-blue-500';
                            default:
                                return 'bg-gray-500';
                        }
                    },

                    getStatusIcon() {
                        switch (this.status) {
                            case 'passed':
                                return 'fa-check';
                            case 'failed':
                                return 'fa-times';
                            case 'blocked':
                                return 'fa-ban';
                            case 'skipped':
                                return 'fa-forward';
                            default:
                                return 'fa-clock';
                        }
                    }
                }
            }

            function fileUpload(stepIndex) {
                return {
                    files: [],
                    stepIndex: stepIndex,

                    handleFiles(event) {
                        const newFiles = Array.from(event.target.files);
                        this.files = newFiles;

                        console.log(`Step ${this.stepIndex} files:`, newFiles.map(f => f.name));
                    },

                    removeFile(index) {
                        this.files.splice(index, 1);
                        // Recréer l'input file pour mettre à jour les fichiers
                        const input = this.$refs.fileInput;
                        const dt = new DataTransfer();
                        this.files.forEach(file => dt.items.add(file));
                        input.files = dt.files;
                    }
                }
            }

            function timer() {
                return {
                    seconds: 0,
                    isRunning: false,
                    interval: null,

                    toggleTimer() {
                        if (this.isRunning) {
                            clearInterval(this.interval);
                        } else {
                            this.interval = setInterval(() => {
                                this.seconds++;
                            }, 1000);
                        }
                        this.isRunning = !this.isRunning;
                    },

                    resetTimer() {
                        clearInterval(this.interval);
                        this.seconds = 0;
                        this.isRunning = false;
                    },

                    formatTime(seconds) {
                        const mins = Math.floor(seconds / 60);
                        const secs = seconds % 60;
                        return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                    }
                }
            }

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    hideHelpModal();
                }
            });
        </script>
    @endpush
</x-app-layout>
