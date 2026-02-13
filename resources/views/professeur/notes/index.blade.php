@extends('layouts.professeur')

@section('title', 'Gestion des Notes')

@section('breadcrumb')
<li class="breadcrumb-item active">Gestion Notes</li>
@endsection

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Gestion des Notes</h1>
            <p class="page-subtitle">Toutes les notes que vous avez ajoutées</p>
        </div>
        <a href="{{ route('professeur.notes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Ajouter Note
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Toutes les Notes ({{ $notes->total() }})</h5>
    </div>
    <div class="card-body p-0">
        @if($notes->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Classe</th>
                        <th>Matière</th>
                        <th>Note</th>
                        <th>Remarque</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notes as $note)
                    <tr>
                        <td><strong>{{ $note->eleve->user->name ?? 'N/A' }}</strong></td>
                        <td>{{ $note->eleve->classe->name ?? 'N/A' }}</td>
                        <td>{{ $note->matiere->name ?? 'N/A' }}</td>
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
                        <td>
                            @if($note->remarque)
                                <small>{{ Str::limit($note->remarque, 50) }}</small>
                            @else
                                <small class="text-muted fst-italic">-</small>
                            @endif
                        </td>
                        <td><small class="text-muted">{{ $note->created_at->format('d/m/Y H:i') }}</small></td>
                        <td>
                            <a href="{{ route('professeur.notes.edit', $note->id) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('professeur.notes.destroy', $note->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette note?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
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
            {{ $notes->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-clipboard"></i>
            <h4>Aucune note</h4>
            <p>Vous n'avez pas encore ajouté de notes</p>
            <a href="{{ route('professeur.notes.create') }}" class="btn btn-primary mt-3">
                <i class="bi bi-plus-circle me-2"></i>Ajouter Première Note
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
