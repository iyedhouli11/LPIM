@extends('layouts.eleve')

@section('title', 'Actualités')

@section('breadcrumb')
<li class="breadcrumb-item active">Actualités</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Actualités</h1>
    <p class="page-subtitle">Restez informé des dernières nouvelles de l'établissement</p>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-newspaper me-2"></i>
            Toutes les Actualités ({{ $actualites->total() }})
        </h5>
    </div>
    <div class="card-body">
        @if($actualites->count() > 0)
        <div class="row g-4">
            @foreach($actualites as $news)
            <div class="col-lg-4 col-md-6">
                <div class="card border h-100">
                    @if($news->image)
                    <img src="{{ Storage::url($news->image) }}" class="card-img-top" alt="{{ $news->titre }}" style="height: 200px; object-fit: cover;">
                    @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image" style="font-size: 64px; color: #cbd5e1;"></i>
                    </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $news->titre }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($news->contenu, 150) }}</p>
                        <div class="mt-auto">
                            <small class="text-muted">
                                <i class="bi bi-calendar3"></i> {{ $news->created_at->format('d/m/Y') }}
                                <br>
                                <i class="bi bi-person"></i> {{ $news->user->name ?? 'LPIM' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $actualites->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-newspaper"></i>
            <h4>Aucune actualité</h4>
            <p>Aucune actualité n'a été publiée pour le moment</p>
        </div>
        @endif
    </div>
</div>
@endsection
