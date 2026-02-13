@extends('layouts.eleve')

@section('title', 'Mes Notes')

@section('breadcrumb')
<li class="breadcrumb-item active">Mes Notes</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Mes Notes</h1>
    <p class="page-subtitle">Consultez toutes vos notes par matière</p>
</div>

<!-- Overall Average -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card primary">
            <div class="stat-card-content">
                <div class="stat-card-data">
                    <h3>{{ number_format($moyenneGenerale, 2) }}/20</h3>
                    <p>Moyenne Générale</p>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-trophy"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notes by Subject -->
@if($moyennesParMatiere->count() > 0)
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-graph-up me-2"></i>
            Moyennes par Matière
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Matière</th>
                        <th>Nombre de notes</th>
                        <th>Moyenne</th>
                        <th>Appréciation</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($moyennesParMatiere as $matiere)
                    <tr>
                        <td><strong>{{ $matiere->matiere->name ?? 'N/A' }}</strong></td>
                        <td>{{ $matiere->nombre }}</td>
                        <td>
                            <strong>{{ number_format($matiere->moyenne, 2) }}/20</strong>
                        </td>
                        <td>
                            @if($matiere->moyenne >= 16)
                                <span class="badge badge-excellent">Excellent</span>
                            @elseif($matiere->moyenne >= 14)
                                <span class="badge badge-good">Très Bien</span>
                            @elseif($matiere->moyenne >= 12)
                                <span class="badge badge-good">Bien</span>
                            @elseif($matiere->moyenne >= 10)
                                <span class="badge badge-average">Passable</span>
                            @else
                                <span class="badge badge-poor">Insuffisant</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- All Notes Grouped by Subject -->
@if($notes->count() > 0)
    @foreach($notes as $matiere => $notesList)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-book me-2"></i>
                {{ $matiere }}
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Note</th>
                            <th>Professeur</th>
                            <th>Date</th>
                            <th>Remarque</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notesList as $note)
                        <tr>
                            <td>
                                @if($note->note >= 16)
                                    <span class="badge badge-excellent fs-6">{{ $note->note }}/20</span>
                                @elseif($note->note >= 12)
                                    <span class="badge badge-good fs-6">{{ $note->note }}/20</span>
                                @elseif($note->note >= 10)
                                    <span class="badge badge-average fs-6">{{ $note->note }}/20</span>
                                @else
                                    <span class="badge badge-poor fs-6">{{ $note->note }}/20</span>
                                @endif
                            </td>
                            <td>{{ $note->professeur->user->name ?? 'N/A' }}</td>
                            <td class="text-muted">
                                <small>{{ $note->created_at->format('d/m/Y à H:i') }}</small>
                            </td>
                            <td>
                                @if($note->remarque)
                                    <small class="text-muted">{{ $note->remarque }}</small>
                                @else
                                    <small class="text-muted fst-italic">Aucune remarque</small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach
@else
<div class="card">
    <div class="card-body">
        <div class="empty-state">
            <i class="bi bi-clipboard"></i>
            <h4>Aucune note</h4>
            <p>Vos notes apparaîtront ici dès que vos professeurs les ajouteront</p>
        </div>
    </div>
</div>
@endif
@endsection
