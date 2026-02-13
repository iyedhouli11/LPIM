@extends('layouts.parent')

@section('title', 'Absences Enfant')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('parent.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Absences</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Absences de l'Enfant</h1>
    <p class="page-subtitle">Suivi des absences scolaires</p>
</div>

@if(empty($eleves) || count($eleves) == 0)
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Aucun enfant n'est associé à votre compte.
    </div>
@else
    <!-- Sélecteur d'enfant -->
    @if(count($eleves) > 1)
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-person-circle me-2"></i>Sélectionner un enfant</h6>
                <div class="btn-group" role="group">
                    @foreach($eleves as $eleve)
                        <a href="{{ route('parent.absences', $eleve->id) }}" 
                           class="btn {{ $selectedEleve && $selectedEleve->id == $eleve->id ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $eleve->user->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if($selectedEleve)
        <!-- Informations élève -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar" style="width: 56px; height: 56px; font-size: 1.5rem;">
                                {{ strtoupper(substr($selectedEleve->user->name, 0, 1)) }}
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-0">{{ $selectedEleve->user->name }}</h4>
                                <p class="text-muted mb-0">{{ $selectedEleve->classe->nom ?? 'Non assigné' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row g-3 mt-3 mt-md-0">
                            <div class="col-4">
                                <div class="text-center p-2 border rounded">
                                    <div class="stat-value text-danger">{{ $absenceStats['total'] }}</div>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-center p-2 border rounded">
                                    <div class="stat-value text-success">{{ $absenceStats['justified'] }}</div>
                                    <small class="text-muted">Justifiées</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-center p-2 border rounded">
                                    <div class="stat-value text-warning">{{ $absenceStats['unjustified'] }}</div>
                                    <small class="text-muted">Non justifiées</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des absences -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="bi bi-calendar-x text-danger me-2"></i>Historique des Absences</h5>

                @if($absences->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-check" style="font-size: 4rem; opacity: 0.3;"></i>
                        <p class="mt-3">Aucune absence enregistrée</p>
                        <p class="text-success mb-0"><i class="bi bi-emoji-smile me-2"></i>Excellent! Continuez ainsi!</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Matière</th>
                                    <th>Statut</th>
                                    <th>Professeur</th>
                                    <th>Motif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($absences as $absence)
                                    <tr>
                                        <td><strong>{{ \Carbon\Carbon::parse($absence->date)->format('d/m/Y') }}</strong></td>
                                        <td>{{ $absence->matiere->nom ?? 'N/A' }}</td>
                                        <td>
                                            @if($absence->justifiee)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Justifiée
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Non justifiée
                                                </span>
                                            @endif
                                        </td>
                                        <td><small class="text-muted">{{ $absence->professeur->user->name ?? 'N/A' }}</small></td>
                                        <td>
                                            @if($absence->motif)
                                                <small>{{ $absence->motif }}</small>
                                            @else
                                                <small class="text-muted fst-italic">Aucun motif</small>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $absences->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Recommandations -->
        @if(isset($absenceStats) && $absenceStats['unjustified'] > 0)
            <div class="alert alert-warning mt-4">
                <div class="d-flex align-items-start">
                    <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h6 class="alert-heading mb-2">Attention</h6>
                        <p class="mb-0">Votre enfant a <strong>{{ $absenceStats['unjustified'] }} absence(s) non justifiée(s)</strong>. Veuillez fournir un justificatif à l'administration dans les plus brefs délais.</p>
                    </div>
                </div>
            </div>
        @endif
    @endif
@endif
@endsection

@push('styles')
<style>
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
    }
</style>
@endpush
