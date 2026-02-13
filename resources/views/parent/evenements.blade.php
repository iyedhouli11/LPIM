@extends('layouts.parent')

@section('title', 'Événements')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('parent.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Événements</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Événements Scolaires</h1>
    <p class="page-subtitle">Calendrier et activités du lycée</p>
</div>

<!-- Événements à venir -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title mb-4">
            <i class="bi bi-calendar-check text-success me-2"></i>Événements à Venir
        </h5>

        @if($upcomingEvents->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-calendar-event" style="font-size: 4rem; opacity: 0.3;"></i>
                <p class="mt-3">Aucun événement à venir pour le moment</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($upcomingEvents as $event)
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid 
                            @if($event->type == 'reunion') #0d6efd
                            @elseif($event->type == 'examen') #dc3545
                            @elseif($event->type == 'sortie') #198754
                            @else #6c757d
                            @endif !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        @if($event->type == 'reunion')
                                            <span class="badge bg-primary mb-2"><i class="bi bi-people me-1"></i>Réunion</span>
                                        @elseif($event->type == 'examen')
                                            <span class="badge bg-danger mb-2"><i class="bi bi-pencil-square me-1"></i>Examen</span>
                                        @elseif($event->type == 'sortie')
                                            <span class="badge bg-success mb-2"><i class="bi bi-geo-alt me-1"></i>Sortie</span>
                                        @elseif($event->type == 'fete')
                                            <span class="badge bg-warning mb-2"><i class="bi bi-balloon me-1"></i>Fête</span>
                                        @else
                                            <span class="badge bg-secondary mb-2"><i class="bi bi-calendar-event me-1"></i>{{ ucfirst($event->type) }}</span>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2" style="width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                                            <div style="font-size: 1.3rem; font-weight: 700; line-height: 1;">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</div>
                                            <small style="font-size: 0.7rem; text-transform: uppercase;">{{ \Carbon\Carbon::parse($event->date)->format('M') }}</small>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="card-title mb-2" style="font-size: 1.1rem;">{{ $event->titre }}</h5>
                                
                                @if($event->description)
                                    <p class="card-text text-muted mb-3" style="font-size: 0.9rem;">
                                        {{ Str::limit($event->description, 100) }}
                                    </p>
                                @endif

                                <div class="d-flex align-items-center text-muted" style="font-size: 0.85rem;">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    <span>{{ \Carbon\Carbon::parse($event->date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
                                </div>

                                @if($event->lieu)
                                    <div class="d-flex align-items-center text-muted mt-2" style="font-size: 0.85rem;">
                                        <i class="bi bi-geo-alt me-2"></i>
                                        <span>{{ $event->lieu }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $upcomingEvents->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Événements passés -->
<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-4">
            <i class="bi bi-clock-history text-secondary me-2"></i>Événements Passés
        </h5>

        @if($pastEvents->isEmpty())
            <div class="text-center py-4 text-muted">
                <i class="bi bi-archive" style="font-size: 3rem; opacity: 0.3;"></i>
                <p class="mt-2">Aucun événement passé</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Titre</th>
                            <th>Lieu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pastEvents as $event)
                            <tr style="opacity: 0.7;">
                                <td><small>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</small></td>
                                <td>
                                    @if($event->type == 'reunion')
                                        <span class="badge bg-primary"><i class="bi bi-people me-1"></i>Réunion</span>
                                    @elseif($event->type == 'examen')
                                        <span class="badge bg-danger"><i class="bi bi-pencil-square me-1"></i>Examen</span>
                                    @elseif($event->type == 'sortie')
                                        <span class="badge bg-success"><i class="bi bi-geo-alt me-1"></i>Sortie</span>
                                    @elseif($event->type == 'fete')
                                        <span class="badge bg-warning"><i class="bi bi-balloon me-1"></i>Fête</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($event->type) }}</span>
                                    @endif
                                </td>
                                <td><strong>{{ $event->titre }}</strong></td>
                                <td><small class="text-muted">{{ $event->lieu ?? 'N/A' }}</small></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $pastEvents->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Info Box -->
<div class="alert alert-info mt-4">
    <div class="d-flex align-items-start">
        <i class="bi bi-info-circle-fill me-3" style="font-size: 1.5rem;"></i>
        <div>
            <h6 class="alert-heading mb-2">Information</h6>
            <p class="mb-0">Pour toute question concernant les événements, veuillez contacter l'administration du lycée.</p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12) !important;
    }
</style>
@endpush
