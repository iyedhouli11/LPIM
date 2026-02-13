@extends('layouts.professeur')

@section('title', 'Marquer Absences')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('professeur.absences.index') }}">Absences</a></li>
<li class="breadcrumb-item active">Marquer</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Marquer des Absences</h1>
    <p class="page-subtitle">Sélectionnez les élèves absents</p>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('professeur.absences.store') }}" method="POST" id="absenceForm">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="classe_id" class="form-label">Classe <span class="text-danger">*</span></label>
                            <select name="classe_id" id="classe_id" class="form-select @error('classe_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}">{{ $classe->name }}</option>
                                @endforeach
                            </select>
                            @error('classe_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="matiere_id" class="form-label">Matière <span class="text-danger">*</span></label>
                            <select name="matiere_id" id="matiere_id" class="form-select @error('matiere_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}">{{ $matiere->name }}</option>
                                @endforeach
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="date_absence" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date_absence" id="date_absence" class="form-control @error('date_absence') is-invalid @enderror" 
                                   value="{{ old('date_absence', date('Y-m-d')) }}" required>
                            @error('date_absence')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Liste des Élèves <span class="text-danger">*</span></label>
                        <div id="studentsList" class="border rounded p-3" style="min-height: 200px; max-height: 400px; overflow-y: auto;">
                            <p class="text-muted text-center">Sélectionnez une classe pour voir les élèves</p>
                        </div>
                        @error('eleves')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="non_justifiee">Non justifiée</option>
                                <option value="justifiee">Justifiée</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="remarque" class="form-label">Remarque</label>
                            <input type="text" name="remarque" id="remarque" class="form-control" placeholder="Optionnel">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning" id="submitBtn" disabled>
                            <i class="bi bi-check-circle me-2"></i>Enregistrer Absences
                        </button>
                        <a href="{{ route('professeur.absences.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Une notification sera automatiquement envoyée aux parents des élèves absents.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('classe_id').addEventListener('change', function() {
        const classeId = this.value;
        const studentsListDiv = document.getElementById('studentsList');
        const submitBtn = document.getElementById('submitBtn');
        
        if (!classeId) {
            studentsListDiv.innerHTML = '<p class="text-muted text-center">Sélectionnez une classe pour voir les élèves</p>';
            submitBtn.disabled = true;
            return;
        }
        
        studentsListDiv.innerHTML = '<p class="text-center"><i class="bi bi-hourglass-split"></i> Chargement...</p>';
        
        fetch(`/professeur/api/students-by-classe/${classeId}`)
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                    studentsListDiv.innerHTML = '<p class="text-muted text-center">Aucun élève dans cette classe</p>';
                    return;
                }
                
                let html = '<div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="selectAll"><label class="form-check-label fw-bold" for="selectAll">Tout sélectionner</label></div><hr>';
                
                data.forEach(eleve => {
                    html += `
                        <div class="form-check mb-2">
                            <input type="checkbox" name="eleves[]" value="${eleve.id}" class="form-check-input student-checkbox" id="eleve_${eleve.id}">
                            <label class="form-check-label" for="eleve_${eleve.id}">${eleve.name}</label>
                        </div>
                    `;
                });
                
                studentsListDiv.innerHTML = html;
                
                // Select All functionality
                document.getElementById('selectAll').addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('.student-checkbox');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                    updateSubmitButton();
                });
                
                // Update submit button when checkboxes change
                document.querySelectorAll('.student-checkbox').forEach(cb => {
                    cb.addEventListener('change', updateSubmitButton);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                studentsListDiv.innerHTML = '<p class="text-danger text-center">Erreur de chargement</p>';
            });
    });
    
    function updateSubmitButton() {
        const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = checkedBoxes.length === 0;
    }
</script>
@endpush
