@extends('layouts.professeur')

@section('title', 'Mes Étudiants')

@section('breadcrumb')
<li class="breadcrumb-item active">Étudiants</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Mes Étudiants</h1>
    <p class="page-subtitle">Liste de tous les élèves dans vos classes</p>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Tous les Étudiants ({{ $eleves->total() }})</h5>
    </div>
    <div class="card-body p-0">
        @if($eleves->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nom Complet</th>
                        <th>Matricule</th>
                        <th>Classe</th>
                        <th>Email</th>
                        <th>Actions Rapides</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($eleves as $eleve)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #059669, #10b981); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 12px;">
                                        {{ strtoupper(substr($eleve->user->name ?? 'E', 0, 2)) }}
                                    </div>
                                </div>
                                <strong>{{ $eleve->user->name ?? 'N/A' }}</strong>
                            </div>
                        </td>
                        <td><span class="badge bg-secondary">{{ $eleve->matricule }}</span></td>
                        <td>{{ $eleve->classe->name ?? 'N/A' }}</td>
                        <td><small class="text-muted">{{ $eleve->user->email ?? 'N/A' }}</small></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('professeur.notes.create') }}?eleve_id={{ $eleve->id }}" class="btn btn-sm btn-outline-primary" title="Ajouter note">
                                    <i class="bi bi-clipboard-plus"></i>
                                </a>
                                <a href="{{ route('professeur.absences.create') }}?eleve_id={{ $eleve->id }}" class="btn btn-sm btn-outline-warning" title="Marquer absence">
                                    <i class="bi bi-calendar-x"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $eleves->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-person-x"></i>
            <h4>Aucun étudiant</h4>
            <p>Aucun étudiant trouvé dans vos classes</p>
        </div>
        @endif
    </div>
</div>
@endsection
