@extends('layouts.eleve')

@section('title', 'Événements')

@section('breadcrumb')
<li class="breadcrumb-item active">Événements</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Événements</h1>
    <p class="page-subtitle">Consultez tous les événements organisés par l'établissement</p>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-calendar-event me-2"></i>
            Tous les Événements ({{ $evenements->total() }})
        </h5>
    </div>
    <div class="card-body">
        @if($evenements->count() > 0)
        <div class="row g-4">
            @foreach($evenements as $event)
            <div class="col-lg-4 col-md-6">
                <div class="card border h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                                <i class="bi bi-calendar-event" style="font-size: 24px;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-2">{{ $event->titre }}</h5>
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i> 
                                        {{ $event->date_debut->format('d/m/Y') }}
                                        @if($event->date_fin && $event->date_fin != $event->date_debut)
                                        - {{ $event->date_fin->format('d/m/Y') }}
                                        @endif
                                    </small>
                                </div>
                                @if($event->lieu)
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="bi bi-geo-alt"></i> {{ $event->lieu }}
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        @if($event->description)
                        <p class="card-text text-muted small">{{ Str::limit($event->description, 150) }}</p>
                        @endif

                        <div class="mt-3">
                            @if($event->date_debut > now())
                                <span class="badge bg-info">
                                    <i class="bi bi-clock"></i> À venir
                                </span>
                            @elseif($event->date_fin && $event->date_fin < now())
                                <span class="badge bg-secondary">
                                    <i class="bi bi-check"></i> Terminé
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="bi bi-play"></i> En cours
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $evenements->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-calendar-x"></i>
            <h4>Aucun événement</h4>
            <p>Aucun événement n'est programmé pour le moment</p>
        </div>
        @endif
    </div>
</div>
@endsection
