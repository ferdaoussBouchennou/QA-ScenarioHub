{{-- resources/views/admin/campaigns/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 mb-1">Modifier la Campagne</h2>
                <p class="text-muted mb-0">{{ $campaign->name }}</p>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.campaigns.show', $campaign) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
                <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary">
                    Liste des campagnes
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informations de la Campagne</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.campaigns.update', $campaign) }}">
                            @csrf
                            @method('PUT')

                            {{-- Nom --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom de la campagne <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $campaign->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" 
                                          placeholder="Description détaillée de la campagne...">{{ old('description', $campaign->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Projet (Admin peut changer) --}}
                            <div class="mb-3">
                                <label for="project_id" class="form-label">Projet <span class="text-danger">*</span></label>
                                <select class="form-select @error('project_id') is-invalid @enderror" 
                                        id="project_id" name="project_id" required>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" 
                                                {{ (old('project_id', $campaign->project_id) == $project->id) ? 'selected' : '' }}>
                                            {{ $project->name }} 
                                            <small>(par {{ $project->creator->name }})</small>
                                        </option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($campaign->testCases->count() > 0)
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Attention : Changer de projet supprimera tous les cas de test actuels de cette campagne.
                                    </div>
                                @endif
                            </div>

                            {{-- Statut --}}
                            <div class="mb-4">
                                <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="draft" {{ old('status', $campaign->status) == 'draft' ? 'selected' : '' }}>
                                        Brouillon
                                    </option>
                                    <option value="active" {{ old('status', $campaign->status) == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="completed" {{ old('status', $campaign->status) == 'completed' ? 'selected' : '' }}>
                                        Terminée
                                    </option>
                                    <option value="archived" {{ old('status', $campaign->status) == 'archived' ? 'selected' : '' }}>
                                        Archivée
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Informations sur la campagne --}}
                            <div class="mb-4 p-3 bg-light rounded">
                                <h6 class="mb-2">Informations actuelles</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">Créée le :</small>
                                        <br><strong>{{ $campaign->created_at->format('d/m/Y à H:i') }}</strong>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">Cas de test :</small>
                                        <br><strong>{{ $campaign->testCases->count() }} cas</strong>
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons --}}
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.campaigns.show', $campaign) }}" class="btn btn-secondary">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Actions supplémentaires --}}
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Zone de Danger</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Supprimer cette campagne</h6>
                                <p class="text-muted mb-0">
                                    Cette action est irréversible. Tous les cas de test et résultats d'exécution seront perdus.
                                </p>
                            </div>
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i>Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de suppression --}}
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Attention !</strong> Cette action est irréversible.
                    </div>
                    <p>Êtes-vous absolument sûr de vouloir supprimer la campagne <strong>"{{ $campaign->name }}"</strong> ?</p>
                    <ul class="text-muted">
                        <li>{{ $campaign->testCases->count() }} cas de test seront supprimés de cette campagne</li>
                        <li>Tous les résultats d'exécution seront perdus</li>
                        <li>Cette action ne peut pas être annulée</li>
                    </ul>
                    <div class="mb-3">
                        <label for="confirmName" class="form-label">
                            Pour confirmer, tapez le nom de la campagne : <strong>{{ $campaign->name }}</strong>
                        </label>
                        <input type="text" class="form-control" id="confirmName" placeholder="Nom de la campagne">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                            <i class="fas fa-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Confirmation de suppression
            const confirmNameInput = document.getElementById('confirmName');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            const campaignName = '{{ $campaign->name }}';

            if (confirmNameInput && confirmDeleteBtn) {
                confirmNameInput.addEventListener('input', function() {
                    confirmDeleteBtn.disabled = this.value !== campaignName;
                });
            }

            // Alerte changement de projet
            const projectSelect = document.getElementById('project_id');
            const originalProjectId = '{{ $campaign->project_id }}';
            const testCasesCount = {{ $campaign->testCases->count() }};

            if (projectSelect && testCasesCount > 0) {
                projectSelect.addEventListener('change', function() {
                    if (this.value != originalProjectId) {
                        if (!confirm('Changer de projet supprimera tous les cas de test actuels. Continuer ?')) {
                            this.value = originalProjectId;
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>