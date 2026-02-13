@extends('layouts.professeur')

@section('title', 'Mes Classes')

@section('breadcrumb')
<li class="breadcrumb-item active">Mes Classes</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Mes Classes</h1>
    <p class="page-subtitle">Toutes les classes dans lesquelles vous enseignez</p>
</div>

<div class="row g-4">
    @forelse($classes as $classe)
    <div class="col-lg-4 col-md-6">
        <div class="card border h-100">
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                        <i class="bi bi-people" style="font-size: 32px;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="card-title mb-1">{{ $classe->name }}</h4>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-person"></i> {{ $classe->eleves->count() }} élèves
                        </p>
                    </div>
                </div>

                @if($classe->description)
                <p class="card-text text-muted small">{{ Str::limit($classe->description, 100) }}</p>
                @endif

                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('professeur.notes.create') }}?classe_id={{ $classe->id }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter Note
                    </a>
                    <a href="{{ route('professeur.absences.create') }}?classe_id={{ $classe->id }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-calendar-x me-1"></i> Marquer Absence
                    </a>
                    <a href="{{ route('professeur.cours.create') }}?classe_id={{ $classe->id }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Publier Cours
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h4>Aucune classe</h4>
                    <p>Vous n'êtes affecté à aucune classe pour le moment</p>
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
