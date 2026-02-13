@extends('layouts.eleve')

@section('title', 'Dashboard Élève')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-subtitle">Bienvenue {{ Auth::user()->name }}, voici votre résumé académique</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ number_format($stats['moyenne_generale'], 2) }}/20</h3>
                    <p>Moyenne Générale</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card {{ $stats['total_absences'] > 10 ? 'danger' : 'success' }}">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total_absences'] }}</h3>
                    <p>Absences</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card info">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total_notes'] }}</h3>
                    <p>Notes Reçues</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total_cours'] }}</h3>
                    <p>Cours Disponibles</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-bar-chart-line me-2"></i>
                    Mes Moyennes par Matière
                </h5>
            </div>
            <div class="card-body">
                @if($moyennesParMatiere->count() > 0)
                <div style="position: relative; height: 300px;">
                    <canvas id="moyennesChart"></canvas>
                </div>
                @else
                <div class="empty-state py-4">
                    <i class="bi bi-graph-up"></i>
                    <h4>Aucune note</h4>
                    <p>Vos moyennes apparaîtront ici dès que vos professeurs ajouteront vos notes</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    Événements à Venir
                </h5>
            </div>
            <div class="card-body p-0">
                @if($evenements->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($evenements as $event)
                    <div class="list-group-item">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $event->titre }}</h6>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3"></i> {{ $event->date_debut->format('d/m/Y') }}
                                    @if($event->lieu)
                                    • <i class="bi bi-geo-alt"></i> {{ $event->lieu }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('eleve.evenements') }}" class="btn btn-sm btn-outline-primary">
                        Voir tous les événements
                    </a>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <h4>Aucun événement</h4>
                    <p>Les événements à venir apparaîtront ici</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Latest Notes & Absences -->
<div class="row g-4 mb-4">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Dernières Notes
                </h5>
                <a href="{{ route('eleve.notes') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($dernieresNotes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Matière</th>
                                <th>Note</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dernieresNotes as $note)
                            <tr>
                                <td>
                                    <strong>{{ $note->matiere->name ?? 'N/A' }}</strong>
                                    <br><small class="text-muted">{{ $note->professeur->user->name ?? 'N/A' }}</small>
                                </td>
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
                                <td class="text-muted">
                                    <small>{{ $note->created_at->format('d/m/Y') }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-clipboard"></i>
                    <h4>Aucune note</h4>
                    <p>Vos notes apparaîtront ici</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-x me-2"></i>
                    Dernières Absences
                </h5>
                <a href="{{ route('eleve.absences') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($dernieresAbsences->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Matière</th>
                                <th>Date</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dernieresAbsences as $absence)
                            <tr>
                                <td>
                                    <strong>{{ $absence->matiere->name ?? 'N/A' }}</strong>
                                    <br><small class="text-muted">{{ $absence->professeur->user->name ?? 'N/A' }}</small>
                                </td>
                                <td class="text-muted">
                                    <small>{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</small>
                                </td>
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
                    <i class="bi bi-check-circle"></i>
                    <h4>Aucune absence</h4>
                    <p>Excellent! Continuez comme ça!</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Available Courses -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Cours Récents
                </h5>
                <a href="{{ route('eleve.cours') }}" class="btn btn-sm btn-outline-primary">Voir tous les cours</a>
            </div>
            <div class="card-body">
                @if($cours->count() > 0)
                <div class="row g-3">
                    @foreach($cours as $c)
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <div class="course-card">
                            <div class="course-icon">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </div>
                            <div class="course-title">{{ Str::limit($c->titre, 30) }}</div>
                            <div class="course-meta">
                                <small>{{ $c->matiere->name ?? 'N/A' }}</small>
                            </div>
                            <a href="{{ route('eleve.cours.download', $c->id) }}" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-download me-1"></i> Télécharger
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-file-earmark-text"></i>
                    <h4>Aucun cours</h4>
                    <p>Les cours seront disponibles ici</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Latest News -->
@if($actualites->count() > 0)
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-newspaper me-2"></i>
                    Dernières Actualités
                </h5>
                <a href="{{ route('eleve.actualites') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($actualites as $news)
                    <div class="col-md-4">
                        <div class="card border h-100">
                            @if($news->image)
                            <img src="{{ Storage::url($news->image) }}" class="card-img-top" alt="{{ $news->titre }}" style="height: 180px; object-fit: cover;">
                            @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                <i class="bi bi-image" style="font-size: 48px; color: #cbd5e1;"></i>
                            </div>
                            @endif
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($news->titre, 50) }}</h6>
                                <p class="card-text small text-muted">{{ Str::limit($news->contenu, 80) }}</p>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3"></i> {{ $news->created_at->format('d/m/Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
@if($moyennesParMatiere->count() > 0)
// Moyennes Chart
const moyennesCtx = document.getElementById('moyennesChart').getContext('2d');
const moyennesChart = new Chart(moyennesCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($moyennesParMatiere->pluck('matiere')) !!},
        datasets: [{
            label: 'Moyenne',
            data: {!! json_encode($moyennesParMatiere->pluck('moyenne')) !!},
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 2,
            borderRadius: 8,
            hoverBackgroundColor: 'rgba(59, 130, 246, 1)',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                borderRadius: 8,
                callbacks: {
                    label: function(context) {
                        return 'Moyenne: ' + context.parsed.y.toFixed(2) + '/20';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 20,
                ticks: {
                    font: {
                        size: 12
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                ticks: {
                    font: {
                        size: 11
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    }
});
@endif
</script>
@endpush
