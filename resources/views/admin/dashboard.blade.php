@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Bienvenue sur votre tableau de bord administrateur</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total_eleves'] }}</h3>
                    <p>Élèves</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-person-video3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total_professeurs'] }}</h3>
                    <p>Professeurs</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ $stats['total_classes'] }}</h3>
                    <p>Classes</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-door-open"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card danger">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ number_format($stats['global_average'], 2) }}</h3>
                    <p>Moyenne Générale</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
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
                    Moyenne des Notes par Classe
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="classAverageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-x me-2"></i>
                    Absences (6 derniers mois)
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="absencesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest Activities & Events -->
<div class="row g-4 mb-4">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Activités Récentes
                </h5>
                <a href="#" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($latestActivities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <tbody>
                            @foreach($latestActivities as $activity)
                            <tr>
                                <td style="width: 50px;">
                                    @if($activity['status'] == 'success')
                                    <div class="bg-success bg-opacity-10 text-success rounded p-2 text-center">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    @elseif($activity['status'] == 'warning')
                                    <div class="bg-warning bg-opacity-10 text-warning rounded p-2 text-center">
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </div>
                                    @elseif($activity['status'] == 'danger')
                                    <div class="bg-danger bg-opacity-10 text-danger rounded p-2 text-center">
                                        <i class="bi bi-x-circle"></i>
                                    </div>
                                    @else
                                    <div class="bg-info bg-opacity-10 text-info rounded p-2 text-center">
                                        <i class="bi bi-info-circle"></i>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $activity['description'] }}</div>
                                    <small class="text-muted">Par {{ $activity['actor'] }}</small>
                                </td>
                                <td class="text-end text-muted" style="width: 150px;">
                                    <small>{{ $activity['created_at']->diffForHumans() }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Aucune activité</h4>
                    <p>Les activités récentes apparaîtront ici</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    Événements à Venir
                </h5>
                <a href="{{ route('admin.evenements.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($latestEvents->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <tbody>
                            @foreach($latestEvents as $event)
                            <tr>
                                <td style="width: 50px;">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2 text-center">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $event->titre }}</div>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i> {{ $event->date_debut->format('d/m/Y') }}
                                        @if($event->lieu)
                                        • <i class="bi bi-geo-alt"></i> {{ $event->lieu }}
                                        @endif
                                    </small>
                                </td>
                                <td class="text-end" style="width: 100px;">
                                    <a href="#" class="btn btn-sm btn-light">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <h4>Aucun événement</h4>
                    <p>Les événements à venir apparaîtront ici</p>
                    <a href="{{ route('admin.evenements.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Créer un événement
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Latest News -->
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-newspaper me-2"></i>
                    Dernières Actualités
                </h5>
                <a href="{{ route('admin.actualites.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body">
                @if($latestNews->count() > 0)
                <div class="row g-3">
                    @foreach($latestNews as $news)
                    <div class="col-md-4">
                        <div class="card border h-100">
                            @if($news->image)
                            <img src="{{ Storage::url($news->image) }}" class="card-img-top" alt="{{ $news->titre }}" style="height: 200px; object-fit: cover;">
                            @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image" style="font-size: 48px; color: #cbd5e1;"></i>
                            </div>
                            @endif
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($news->titre, 60) }}</h6>
                                <p class="card-text small text-muted">{{ Str::limit($news->contenu, 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i> {{ $news->created_at->format('d/m/Y') }}
                                    </small>
                                    <a href="#" class="btn btn-sm btn-outline-primary">Lire</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-newspaper"></i>
                    <h4>Aucune actualité</h4>
                    <p>Les actualités publiées apparaîtront ici</p>
                    <a href="{{ route('admin.actualites.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Publier une actualité
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Class Average Chart
const classAverageCtx = document.getElementById('classAverageChart').getContext('2d');
const classAverageChart = new Chart(classAverageCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($classesAverage->pluck('name')) !!},
        datasets: [{
            label: 'Moyenne',
            data: {!! json_encode($classesAverage->pluck('average')) !!},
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
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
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
                        size: 12
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    }
});

// Absences Chart
const absencesCtx = document.getElementById('absencesChart').getContext('2d');
const absencesChart = new Chart(absencesCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($absencesPerMonth->pluck('month')) !!},
        datasets: [{
            label: 'Absences',
            data: {!! json_encode($absencesPerMonth->pluck('total')) !!},
            backgroundColor: 'rgba(239, 68, 68, 0.1)',
            borderColor: 'rgba(239, 68, 68, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(239, 68, 68, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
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
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        size: 12
                    },
                    stepSize: 1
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
</script>
@endpush
