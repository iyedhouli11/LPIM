@extends('layouts.professeur')

@section('title', 'Mes Cours')

@section('breadcrumb')
<li class="breadcrumb-item active">Mes Cours</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Mes Cours Publiés</h1>
            <p class="page-subtitle">Gérez vos cours et ressources pédagogiques</p>
        </div>
        <a href="{{ route('professeur.cours.create') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-pdf me-2"></i>Publier Cours
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-folder me-2"></i>Tous les Cours ({{ $cours->total() }})</h5>
    </div>
    <div class="card-body">
        @if($cours->count() > 0)
        <div class="row g-4">
            @foreach($cours as $c)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card border h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 64px;"></i>
                        </div>
                        <h6 class="card-title">{{ Str::limit($c->titre, 40) }}</h6>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-book"></i> {{ $c->matiere->name ?? 'N/A' }}
                        </p>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-people"></i> {{ $c->classe->name ?? 'N/A' }}
                        </p>
                        <p class="small text-muted">
                            <i class="bi bi-calendar"></i> {{ $c->created_at->format('d/m/Y') }}
                        </p>
                        @if($c->description)
                        <p class="small text-muted mb-3">{{ Str::limit($c->description, 60) }}</p>
                        @endif
                        <div class="d-flex gap-2">
                            <a href="{{ route('professeur.cours.download', $c->id) }}" class="btn btn-sm btn-outline-primary flex-fill" title="Télécharger">
                                <i class="bi bi-download"></i>
                            </a>
                            <a href="{{ route('professeur.cours.edit', $c->id) }}" class="btn btn-sm btn-outline-warning flex-fill" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('professeur.cours.destroy', $c->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Supprimer ce cours?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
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
            <h4>Aucun cours publié</h4>
            <p>Vous n'avez pas encore publié de cours</p>
            <a href="{{ route('professeur.cours.create') }}" class="btn btn-success mt-3">
                <i class="bi bi-file-earmark-pdf me-2"></i>Publier Premier Cours
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
