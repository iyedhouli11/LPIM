@extends('layouts.parent')

@section('title', 'Notes Enfant')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('parent.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Notes</li>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Notes de l'Enfant</h1>
    <p class="page-subtitle">Consultez les résultats scolaires</p>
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
                        <a href="{{ route('parent.notes', $eleve->id) }}" 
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
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar" style="width: 56px; height: 56px; font-size: 1.5rem;">
                                {{ strtoupper(substr($selectedEleve->user->name, 0, 1)) }}
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-0">{{ $selectedEleve->user->name }}</h4>
                                <p class="text-muted mb-0">{{ $selectedEleve->classe->nom ?? 'Non assigné' }} • Matricule: {{ $selectedEleve->matricule }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="stat-value text-primary">{{ isset($notesByMatiere) && $notesByMatiere->avg('avg_note') ? round($notesByMatiere->avg('avg_note'), 2) : '0' }}/20</div>
                        <small class="text-muted">Moyenne Générale</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Moyennes par matière -->
        @if(isset($notesByMatiere) && $notesByMatiere->count() > 0)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-bar-chart-fill text-info me-2"></i>Moyennes par Matière</h5>
                    <div class="row g-3">
                        @foreach($notesByMatiere as $noteMatiere)
                            <div class="col-md-6 col-lg-4">
                                <div class="p-3 border rounded">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $noteMatiere->matiere->nom }}</h6>
                                            <small class="text-muted">{{ $noteMatiere->count }} note(s)</small>
                                        </div>
                                        <div>
                                            @if($noteMatiere->avg_note >= 16)
                                                <span class="badge bg-success" style="font-size: 1rem; padding: 8px 12px;">{{ round($noteMatiere->avg_note, 2) }}/20</span>
                                            @elseif($noteMatiere->avg_note >= 12)
                                                <span class="badge bg-info" style="font-size: 1rem; padding: 8px 12px;">{{ round($noteMatiere->avg_note, 2) }}/20</span>
                                            @elseif($noteMatiere->avg_note >= 10)
                                                <span class="badge bg-warning" style="font-size: 1rem; padding: 8px 12px;">{{ round($noteMatiere->avg_note, 2) }}/20</span>
                                            @else
                                                <span class="badge bg-danger" style="font-size: 1rem; padding: 8px 12px;">{{ round($noteMatiere->avg_note, 2) }}/20</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Liste des notes -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Toutes les Notes</h5>

                @if($notes->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x" style="font-size: 4rem; opacity: 0.3;"></i>
                        <p class="mt-3">Aucune note disponible pour cet élève</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Matière</th>
                                    <th>Note</th>
                                    <th>Professeur</th>
                                    <th>Commentaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($notes as $note)
                                    <tr>
                                        <td><small>{{ $note->created_at->format('d/m/Y') }}</small></td>
                                        <td><strong>{{ $note->matiere->nom }}</strong></td>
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
                                        <td><small class="text-muted">{{ $note->professeur->user->name ?? 'N/A' }}</small></td>
                                        <td><small>{{ $note->commentaire ?? '-' }}</small></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $notes->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart des notes si nécessaire
</script>
@endpush
