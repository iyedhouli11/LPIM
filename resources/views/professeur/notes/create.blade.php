@extends('layouts.professeur')

@section('title', 'Ajouter Note')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('professeur.notes.index') }}">Notes</a></li>
<li class="breadcrumb-item active">Ajouter</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Ajouter une Note</h1>
    <p class="page-subtitle">Enregistrez une nouvelle note pour un élève</p>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('professeur.notes.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="classe_id" class="form-label">Classe <span class="text-danger">*</span></label>
                            <select name="classe_id" id="classe_id" class="form-select @error('classe_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                        {{ $classe->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classe_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="eleve_id" class="form-label">Élève <span class="text-danger">*</span></label>
                            <select name="eleve_id" id="eleve_id" class="form-select @error('eleve_id') is-invalid @enderror" required>
                                <option value="">-- Choisir classe d'abord --</option>
                            </select>
                            @error('eleve_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="matiere_id" class="form-label">Matière <span class="text-danger">*</span></label>
                            <select name="matiere_id" id="matiere_id" class="form-select @error('matiere_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                        {{ $matiere->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="note" class="form-label">Note /20 <span class="text-danger">*</span></label>
                            <input type="number" name="note" id="note" class="form-control @error('note') is-invalid @enderror" 
                                   min="0" max="20" step="0.01" value="{{ old('note') }}" required>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="remarque" class="form-label">Remarque (optionnel)</label>
                        <textarea name="remarque" id="remarque" rows="3" class="form-control @error('remarque') is-invalid @enderror" 
                                  placeholder="Ajoutez une remarque...">{{ old('remarque') }}</textarea>
                        @error('remarque')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maximum 500 caractères</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Enregistrer Note
                        </button>
                        <a href="{{ route('professeur.notes.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Une notification sera automatiquement envoyée au parent de l'élève après l'ajout de la note.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Load students when classe is selected
    document.getElementById('classe_id').addEventListener('change', function() {
        const classeId = this.value;
        const eleveSelect = document.getElementById('eleve_id');
        
        eleveSelect.innerHTML = '<option value="">-- Chargement... --</option>';
        
        if (!classeId) {
            eleveSelect.innerHTML = '<option value="">-- Choisir classe d\'abord --</option>';
            return;
        }
        
        fetch(`/professeur/api/students-by-classe/${classeId}`)
            .then(response => response.json())
            .then(data => {
                eleveSelect.innerHTML = '<option value="">-- Sélectionner élève --</option>';
                data.forEach(eleve => {
                    const option = document.createElement('option');
                    option.value = eleve.id;
                    option.textContent = eleve.name;
                    eleveSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                eleveSelect.innerHTML = '<option value="">-- Erreur chargement --</option>';
            });
    });
</script>
@endpush
