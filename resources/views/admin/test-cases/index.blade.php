{{-- resources/views/admin/test-cases/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-gray-800 mb-0">
                {{ __('Gestion des Cas de Test') }}
            </h2>
            <a href="{{ route('test-cases.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouveau Cas de Test
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <!-- Filtres et Recherche -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('test-cases.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Recherche</label>
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Titre, description...">
                    </div>
                    <div class="col-md-2">
                    </x-app-layout>