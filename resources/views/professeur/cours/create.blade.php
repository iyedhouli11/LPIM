@extends('layouts.professeur')

@section('title', 'Publier Cours')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('professeur.cours.index') }}">Cours</a></li>
<li class="breadcrumb-item active">Publier</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Publier un Cours</h1>
    <p class="page-subtitle">Téléversez un nouveau cours PDF pour vos élèves</p>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('professeur.cours.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="titre" class="form-label">Titre du Cours <span class="text-danger">*</span></label>
                        <input type="text" name="titre" id="titre" class="form-control @error('titre') is-invalid @enderror" 
                               value="{{ old('titre') }}" required placeholder="Ex: Chapitre 1 - Introduction">
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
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
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Ajoutez une description du cours...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maximum 1000 caractères</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Fichier PDF <span class="text-danger">*</span></label>
                        <div class="upload-area" id="uploadArea">
                            <i class="bi bi-cloud-upload d-block"></i>
                            <h5>Glissez-déposez votre fichier PDF ici</h5>
                            <p>ou cliquez pour sélectionner (Max 10 MB)</p>
                            <input type="file" name="file" id="file" accept=".pdf" class="d-none @error('file') is-invalid @enderror" required>
                        </div>
                        @error('file')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        <div id="filePreview" class="mt-3" style="display: none;">
                            <div class="alert alert-success">
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                <strong>Fichier sélectionné:</strong> <span id="fileName"></span>
                                <button type="button" class="btn-close float-end" id="removeFile"></button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-2"></i>Publier Cours
                        </button>
                        <a href="{{ route('professeur.cours.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-warning mt-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Important:</strong> Seuls les fichiers PDF sont acceptés. Taille maximum: 10 MB.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('file');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const removeFile = document.getElementById('removeFile');

    // Click to select file
    uploadArea.addEventListener('click', () => fileInput.click());

    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            showFilePreview(files[0]);
        }
    });

    // File input change
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            showFilePreview(e.target.files[0]);
        }
    });

    // Remove file
    removeFile.addEventListener('click', () => {
        fileInput.value = '';
        filePreview.style.display = 'none';
    });

    function showFilePreview(file) {
        fileName.textContent = file.name;
        filePreview.style.display = 'block';
    }
</script>
@endpush
