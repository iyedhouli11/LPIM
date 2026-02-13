@extends('layouts.eleve')

@section('title', 'Mes Absences')

@section('breadcrumb')
<li class="breadcrumb-item active">Mes Absences</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Mes Absences</h1>
    <p class="page-subtitle">Consultez l'historique de vos absences</p>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card info">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total'] }}</h3>
                    <p>Total Absences</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card success">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['justifiees'] }}</h3>
                    <p>Justifiées</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card danger">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['non_justifiees'] }}</h3>
                    <p>Non Justifiées</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Absences List -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Historique des Absences ({{ $absences->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($absences->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Matière</th>
                        <th>Professeur</th>
                        <th>Statut</th>
                        <th>Remarque</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($absences as $absence)
                    <tr>
                        <td>
                            <strong>{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</strong>
                            <br><small class="text-muted">{{ \Carbon\Carbon::parse($absence->date_absence)->format('l') }}</small>
                        </td>
                        <td>
                            <strong>{{ $absence->matiere->name ?? 'N/A' }}</strong>
                        </td>
                        <td>{{ $absence->professeur->user->name ?? 'N/A' }}</td>
                        <td>
                            @if($absence->type === 'justifiee')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Justifiée
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i>Non justifiée
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($absence->remarque)
                                <small class="text-muted">{{ $absence->remarque }}</small>
                            @else
                                <small class="text-muted fst-italic">-</small>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $absences->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-check-circle"></i>
            <h4>Aucune absence!</h4>
            <p>Excellent! Vous n'avez aucune absence enregistrée</p>
        </div>
        @endif
    </div>
</div>

@if($stats['non_justifiees'] > 0)
<div class="alert alert-warning mt-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Attention:</strong> Vous avez {{ $stats['non_justifiees'] }} absence(s) non justifiée(s). 
    Pensez à fournir les justificatifs nécessaires à l'administration.
</div>
@endif
@endsection
