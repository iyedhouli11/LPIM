@extends('layouts.professeur')

@section('title', 'Gestion Absences')

@section('breadcrumb')
<li class="breadcrumb-item active">Absences</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Gestion des Absences</h1>
            <p class="page-subtitle">Toutes les absences que vous avez marquées</p>
        </div>
        <a href="{{ route('professeur.absences.create') }}" class="btn btn-warning">
            <i class="bi bi-calendar-x me-2"></i>Marquer Absence
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Toutes les Absences ({{ $absences->total() }})</h5>
    </div>
    <div class="card-body p-0">
        @if($absences->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Classe</th>
                        <th>Matière</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Remarque</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($absences as $absence)
                    <tr>
                        <td><strong>{{ $absence->eleve->user->name ?? 'N/A' }}</strong></td>
                        <td>{{ $absence->eleve->classe->name ?? 'N/A' }}</td>
                        <td>{{ $absence->matiere->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</td>
                        <td>
                            @if($absence->type === 'justifiee')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Justifiée</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Non justifiée</span>
                            @endif
                        </td>
                        <td>
                            @if($absence->remarque)
                                <small>{{ Str::limit($absence->remarque, 40) }}</small>
                            @else
                                <small class="text-muted fst-italic">-</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('professeur.absences.edit', $absence->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('professeur.absences.destroy', $absence->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette absence?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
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
            <i class="bi bi-calendar-check"></i>
            <h4>Aucune absence</h4>
            <p>Vous n'avez pas encore marqué d'absences</p>
            <a href="{{ route('professeur.absences.create') }}" class="btn btn-warning mt-3">
                <i class="bi bi-calendar-x me-2"></i>Marquer Première Absence
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
