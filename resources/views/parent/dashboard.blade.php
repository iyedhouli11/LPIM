@extends('layouts.parent')

@section('title', 'Dashboard Parent')

@section('breadcrumbs')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Suivi Scolaire</h1>
    <p class="page-subtitle">Vue d'ensemble du parcours scolaire de vos enfants</p>
</div>

@if(empty($eleves) || count($eleves) == 0)
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Aucun enfant n'est associé à votre compte. Veuillez contacter l'administration.
    </div>
@else
    <!-- Cartes statistiques par enfant -->
    <div class="row g-4 mb-4">
        @foreach($stats as $stat)
            <div class="col-md-6 col-xl-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar" style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                {{ strtoupper(substr($stat['eleve']->user->name, 0, 1)) }}
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0" style="font-size: 1.1rem;">{{ $stat['eleve']->user->name }}</h5>
                                <small class="text-muted">{{ $stat['eleve']->classe->nom ?? 'Non assigné' }}</small>
                            </div>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon bg-success bg-opacity-10 text-success me-2" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="bi bi-trophy-fill"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 1.4rem; font-weight: 700; color: #198754;">{{ $stat['avg_grade'] }}/20</div>
                                        <small class="text-muted">Moyenne</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon bg-danger bg-opacity-10 text-danger me-2" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="bi bi-calendar-x-fill"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 1.4rem; font-weight: 700; color: #dc3545;">{{ $stat['absence_count'] }}</div>
                                        <small class="text-muted">Absences</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('parent.eleve.show', $stat['eleve']->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                <i class="bi bi-eye me-2"></i>Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Dernières notes -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0"><i class="bi bi-journal-text text-primary me-2"></i>Dernières Notes</h5>
                        <a href="{{ route('parent.notes') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>

                    @if($latestNotes->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-journal-x" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2">Aucune note disponible</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Élève</th>
                                        <th>Matière</th>
                                        <th>Note</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($latestNotes as $note)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                        {{ strtoupper(substr($note->eleve->user->name, 0, 1)) }}
                                                    </div>
                                                    <span class="ms-2">{{ $note->eleve->user->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $note->matiere->nom }}</td>
                                            <td>
                                                @if($note->note >= 16)
                                                    <span class="badge bg-success">{{ $note->note }}/20</span>
                                                @elseif($note->note >= 12)
                                                    <span class="badge bg-info">{{ $note->note }}/20</span>
                                                @elseif($note->note >= 10)
                                                    <span class="badge bg-warning">{{ $note->note }}/20</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $note->note }}/20</span>
                                                @endif
                                            </td>
                                            <td><small class="text-muted">{{ $note->created_at->format('d/m/Y') }}</small></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Événements à venir -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0"><i class="bi bi-calendar-event text-warning me-2"></i>Événements</h5>
                        <a href="{{ route('parent.evenements') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>

                    @if($upcomingEvents->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2">Aucun événement</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($upcomingEvents as $event)
                                <div class="list-group-item px-0">
                                    <div class="d-flex align-items-start">
                                        <div class="me-3">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded p-2" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                                                <div style="font-size: 1rem; font-weight: 700; line-height: 1;">{{ \Carbon\Carbon::parse($event->date_debut)->format('d') }}</div>
                                                <small style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($event->date_debut)->format('M') }}</small>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1" style="font-size: 0.9rem;">{{ $event->titre }}</h6>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($event->date_debut)->format('d/m/Y') }}</small>
                                            @if($event->type)
                                                <div class="mt-1">
                                                    @if($event->type == 'reunion')
                                                        <span class="badge bg-primary">Réunion</span>
                                                    @elseif($event->type == 'examen')
                                                        <span class="badge bg-danger">Examen</span>
                                                    @elseif($event->type == 'sortie')
                                                        <span class="badge bg-success">Sortie</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst($event->type) }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sélecteur d'enfant rapide -->
    @if(count($eleves) > 1)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="bi bi-person-lines-fill text-info me-2"></i>Accès Rapide</h5>
                        <div class="row g-3">
                            @foreach($eleves as $eleve)
                                <div class="col-md-6 col-lg-3">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('parent.notes', $eleve->id) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-journal-text me-2"></i>Notes - {{ $eleve->user->name }}
                                        </a>
                                        <a href="{{ route('parent.absences', $eleve->id) }}" class="btn btn-outline-danger">
                                            <i class="bi bi-calendar-x me-2"></i>Absences - {{ $eleve->user->name }}
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection
