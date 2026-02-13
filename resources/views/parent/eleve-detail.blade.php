@extends('layouts.parent')

@section('title', 'Détail Élève')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('parent.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">{{ $eleve->user->name }}</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Profil de l'Élève</h1>
    <p class="page-subtitle">Vue détaillée du parcours scolaire</p>
</div>

<!-- Carte profil -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="user-avatar" style="width: 80px; height: 80px; font-size: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        {{ strtoupper(substr($eleve->user->name, 0, 1)) }}
                    </div>
                    <div class="ms-4">
                        <h3 class="mb-1">{{ $eleve->user->name }}</h3>
                        <p class="text-muted mb-2">{{ $eleve->user->email }}</p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-primary">{{ $eleve->classe->nom ?? 'Non assigné' }}</span>
                            <span class="badge bg-secondary">Matricule: {{ $eleve->matricule }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="{{ route('parent.notes', $eleve->id) }}" class="btn btn-primary mb-2 w-100">
                    <i class="bi bi-journal-text me-2"></i>Voir Notes
                </a>
                <a href="{{ route('parent.absences', $eleve->id) }}" class="btn btn-outline-danger w-100">
                    <i class="bi bi-calendar-x me-2"></i>Voir Absences
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="stat-value text-success">{{ $stats['avg_grade'] }}/20</div>
                <div class="stat-label">Moyenne Générale</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div class="stat-value text-primary">{{ $stats['note_count'] }}</div>
                <div class="stat-label">Notes Totales</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-calendar-x-fill"></i>
                </div>
                <div class="stat-value text-danger">{{ $stats['absence_count'] }}</div>
                <div class="stat-label">Absences Totales</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-value text-warning">{{ $stats['justified_absences'] }}</div>
                <div class="stat-label">Absences Justifiées</div>
            </div>
        </div>
    </div>
</div>

<!-- Dernières notes -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-journal-text text-primary me-2"></i>Dernières Notes
                </h5>

                @if($eleve->notes->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-journal-x" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="mt-2">Aucune note disponible</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Matière</th>
                                    <th>Note</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($eleve->notes->sortByDesc('created_at')->take(5) as $note)
                                    <tr>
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
                                        <td><small>{{ $note->created_at->format('d/m/Y') }}</small></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Dernières absences -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-calendar-x text-danger me-2"></i>Dernières Absences
                </h5>

                @if($eleve->absences->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-check" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="mt-2 text-success">Aucune absence!</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Matière</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($eleve->absences->sortByDesc('date')->take(5) as $absence)
                                    <tr>
                                        <td><small>{{ \Carbon\Carbon::parse($absence->date)->format('d/m/Y') }}</small></td>
                                        <td>{{ $absence->matiere->nom ?? 'N/A' }}</td>
                                        <td>
                                            @if($absence->justifiee)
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
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Informations complémentaires -->
<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3">
            <i class="bi bi-info-circle text-info me-2"></i>Informations Complémentaires
        </h5>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Date de naissance:</strong> {{ $eleve->date_naissance ? \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') : 'N/A' }}</p>
                <p><strong>Lieu de naissance:</strong> {{ $eleve->lieu_naissance ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Classe:</strong> {{ $eleve->classe->nom ?? 'Non assigné' }}</p>
                <p><strong>Matricule:</strong> {{ $eleve->matricule }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
