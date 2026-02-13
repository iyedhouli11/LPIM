@extends('layouts.eleve')

@section('title', 'Cours')

@section('breadcrumb')
<li class="breadcrumb-item active">Cours</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Cours Disponibles</h1>
    <p class="page-subtitle">Téléchargez les cours mis à disposition par vos professeurs</p>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>
            Tous les Cours ({{ $cours->total() ?? 0 }})
        </h5>
    </div>
    <div class="card-body">
        @if($cours->count() > 0)
        <div class="row g-4">
            @foreach($cours as $c)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="course-card">
                    <div class="course-icon">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <div class="course-title">{{ Str::limit($c->titre, 40) }}</div>
                    <div class="course-meta">
                        <small><strong>{{ $c->matiere->name ?? 'N/A' }}</strong></small>
                        <br><small class="text-muted">{{ $c->professeur->user->name ?? 'N/A' }}</small>
                        <br><small class="text-muted">{{ $c->created_at->format('d/m/Y') }}</small>
                    </div>
                    @if($c->description)
                    <p class="small text-muted mb-3">{{ Str::limit($c->description, 60) }}</p>
                    @endif
                    <a href="{{ route('eleve.cours.download', $c->id) }}" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-download me-1"></i> Télécharger
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $cours->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-file-earmark-text"></i>
            <h4>Aucun cours disponible</h4>
            <p>Les cours seront disponibles ici dès que vos professeurs les publieront</p>
        </div>
        @endif
    </div>
</div>

<div class="alert alert-info mt-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Info:</strong> Les cours sont au format PDF. Assurez-vous d'avoir un lecteur PDF installé sur votre appareil.
</div>
@endsection
