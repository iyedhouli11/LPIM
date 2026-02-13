@extends('layouts.professeur')

@section('title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Dashboard Professeur</h1>
    <p class="page-subtitle">Vue d'ensemble de votre activité pédagogique</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['classes'] }}</h3>
                    <p>Classes Assignées</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['etudiants'] }}</h3>
                    <p>Total Étudiants</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-card info">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['notes_mois'] }}</h3>
                    <p>Notes Ce Mois</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['absences_mois'] }}</h3>
                    <p>Absences Ce Mois</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-bar-chart me-2"></i>Notes Par Matière</h5>
            </div>
            <div class="card-body">
                <canvas id="notesChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-graph-up me-2"></i>Absences (6 derniers mois)</h5>
            </div>
            <div class="card-body">
                <canvas id="absencesChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-clock-history me-2"></i>Dernières Notes Ajoutées</h5>
            </div>
            <div class="card-body p-0">
                @if($dernieresNotes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Matière</th>
                                <th>Note</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dernieresNotes as $note)
                            <tr>
                                <td><strong>{{ $note->eleve->user->name ?? 'N/A' }}</strong></td>
                                <td>{{ $note->matiere->name ?? 'N/A' }}</td>
                                <td>
                                    @if($note->note >= 16)
                                        <span class="badge badge-excellent">{{ $note->note }}/20</span>
                                    @elseif($note->note >= 12)
                                        <span class="badge badge-good">{{ $note->note }}/20</span>
                                    @elseif($note->note >= 10)
                                        <span class="badge badge-average">{{ $note->note }}/20</span>
                                    @else
                                        <span class="badge badge-poor">{{ $note->note }}/20</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $note->created_at->diffForHumans() }}</small></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-clipboard"></i>
                    <h4>Aucune note</h4>
                    <p>Vous n'avez pas encore ajouté de notes</p>
                </div>
                @endif
            </div>
            @if($dernieresNotes->count() > 0)
            <div class="card-footer text-center">
                <a href="{{ route('professeur.notes.index') }}" class="btn btn-outline-primary btn-sm">
                    Voir Toutes Les Notes <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-exclamation-circle me-2"></i>Dernières Absences Marquées</h5>
            </div>
            <div class="card-body p-0">
                @if($dernieresAbsences->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Matière</th>
                                <th>Date</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dernieresAbsences as $absence)
                            <tr>
                                <td><strong>{{ $absence->eleve->user->name ?? 'N/A' }}</strong></td>
                                <td>{{ $absence->matiere->name ?? 'N/A' }}</td>
                                <td><small>{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</small></td>
                                <td>
                                    @if($absence->type === 'justifiee')
                                        <span class="badge bg-success">Justifiée</span>
                                    @else
                                        <span class="badge bg-danger">Non justifiée</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-calendar-check"></i>
                    <h4>Aucune absence</h4>
                    <p>Vous n'avez pas encore marqué d'absences</p>
                </div>
                @endif
            </div>
            @if($dernieresAbsences->count() > 0)
            <div class="card-footer text-center">
                <a href="{{ route('professeur.absences.index') }}" class="btn btn-outline-primary btn-sm">
                    Voir Toutes Les Absences <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-lightning me-2"></i>Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('professeur.notes.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter Note
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('professeur.absences.create') }}" class="btn btn-warning w-100">
                            <i class="bi bi-calendar-x me-2"></i>Marquer Absence
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('professeur.cours.create') }}" class="btn btn-success w-100">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Publier Cours
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('professeur.etudiants') }}" class="btn btn-info w-100">
                            <i class="bi bi-people me-2"></i>Voir Étudiants
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Notes Par Matière Chart
    const notesCtx = document.getElementById('notesChart');
    new Chart(notesCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($notesParMatiere as $item)
                    '{{ $item->matiere->name ?? "N/A" }}',
                @endforeach
            ],
            datasets: [{
                label: 'Nombre de notes',
                data: [
                    @foreach($notesParMatiere as $item)
                        {{ $item->total }},
                    @endforeach
                ],
                backgroundColor: 'rgba(5, 150, 105, 0.7)',
                borderColor: 'rgba(5, 150, 105, 1)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Absences Chart
    const absencesCtx = document.getElementById('absencesChart');
    new Chart(absencesCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($absencesParMois as $item)
                    '{{ $item["mois"] }}',
                @endforeach
            ],
            datasets: [{
                label: 'Absences',
                data: [
                    @foreach($absencesParMois as $item)
                        {{ $item["count"] }},
                    @endforeach
                ],
                backgroundColor: 'rgba(245, 158, 11, 0.2)',
                borderColor: 'rgba(245, 158, 11, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
