<x-app-layout>
    <div class="min-h-screen bg-gray-50 p-2">
        <div class="max-w-7xl mx-auto py-0">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-5 gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-user mr-3 text-blue-800"></i>
                    Profil de {{ $user->name }}
                </h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="flex items-center px-4 py-2 bg-purple-700 border border-purple-800 rounded-lg shadow-sm text-sm font-medium text-white hover:bg-purple-600">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Informations principales -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-user-circle mr-2 text-blue-600"></i>
                                Informations personnelles
                            </h3>
                        </div>
                        <div class="p-6">
                            <!-- Avatar et nom principal -->
                            <div class="text-center mb-6">
                                <div class="w-24 h-24 rounded-full bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center text-white text-4xl font-bold mx-auto mb-4">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $user->name }}</h3>
                                <p class="text-gray-500 mb-4">{{ $user->email }}</p>
                                
                                <!-- Rôle et statut -->
                                <div class="flex flex-wrap justify-center gap-2 mb-4">
                                    @switch($user->role)
                                        @case('admin')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-user-shield mr-1"></i> Administrateur
                                            </span>
                                        @break
                                        @case('manager')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                <i class="fas fa-user-tie mr-1"></i> Manager
                                            </span>
                                        @break
                                        @case('testeur_junior')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-user-graduate mr-1"></i> Testeur Junior
                                            </span>
                                        @break
                                        @default
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-user mr-1"></i> {{ ucfirst($user->role) }}
                                            </span>
                                    @endswitch

                                    @if ($user->is_active)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Actif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-ban mr-1"></i> Inactif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Détails supplémentaires -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">
                                        <i class="fas fa-calendar-plus mr-1"></i>
                                        Date de création
                                    </label>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">
                                        <i class="fas fa-calendar-edit mr-1"></i>
                                        Dernière modification
                                    </label>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">
                                        <i class="fas fa-hashtag mr-1"></i>
                                        ID Utilisateur
                                    </label>
                                    <p class="text-sm font-medium text-gray-900">#{{ $user->id }}</p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">
                                        <i class="fas fa-envelope mr-1"></i>
                                        Email de contact
                                    </label>
                                    <p class="text-sm font-medium text-blue-600">
                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions et statistiques -->
                <div class="space-y-6">
                    <!-- Actions rapides -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-bolt mr-2 text-blue-600"></i>
                                Actions rapides
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <!-- Modifier -->
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="flex items-center justify-center px-4 py-2 bg-purple-700 border border-purple-800 rounded-md shadow-sm text-sm font-medium text-white hover:bg-purple-600">
                                    <i class="fas fa-edit mr-2"></i>
                                    Modifier les informations
                                </a>

                                <!-- Toggle Status -->
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="w-full flex items-center justify-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium {{ $user->is_active ? 'border-red-300 text-red-700 bg-red-50 hover:bg-red-100' : 'border-green-300 text-green-700 bg-green-50 hover:bg-green-100' }}"
                                            onclick="return confirm('Confirmer le changement de statut ?')">
                                            <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }} mr-2"></i>
                                            {{ $user->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
                                        </button>
                                    </form>
                                @endif

                                <!-- Supprimer -->
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full flex items-center justify-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                            <i class="fas fa-trash-alt mr-2"></i>
                                            Supprimer l'utilisateur
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Avertissement pour son propre compte -->
                            @if ($user->id === auth()->id())
                                <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-exclamation-triangle text-yellow-400 mt-0.5"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-yellow-700">
                                                Vous consultez votre propre profil. Certaines actions sont limitées pour des raisons de sécurité.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                                Statistiques
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <h6 class="text-sm font-medium text-gray-500">Ancienneté</h6>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex justify-between items-center">
                                    <h6 class="text-sm font-medium text-gray-500">Statut du compte</h6>
                                    <p class="text-sm font-medium {{ $user->is_active ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>