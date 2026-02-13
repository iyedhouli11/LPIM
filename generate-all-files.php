<?php

/**
 * LPIM - Générateur de projet complet 100%
 * Ce script génère tous les fichiers manquants pour un projet production-ready
 */

echo "================================================\n";
echo "LPIM - Génération projet 100%\n";
echo "================================================\n\n";

$baseDir = __DIR__;

// Création des dossiers
$directories = [
    'app/Services',
    'app/Policies',
    'app/Http/Requests/Admin',
    'app/Http/Requests/Professeur',
    'resources/views/components',
    'resources/views/emails',
    'resources/views/pdf',
    'storage/app/public/cours',
    'storage/app/public/bulletins',
];

echo "[1] Création des dossiers...\n";
foreach ($directories as $dir) {
    $path = $baseDir . '/' . $dir;
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        echo "  ✓ $dir\n";
    }
}

// NotificationService
echo "\n[2] Création NotificationService...\n";
file_put_contents($baseDir . '/app/Services/NotificationService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Mail\{NoteCreated, AbsenceCreated, ActualitePublished};
use App\Models\{Note, Absence, Actualite, User};
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendNoteNotification(Note $note)
    {
        try {
            $eleve = $note->eleve;
            $parent = $eleve->parent;
            
            if ($parent && $parent->user && $parent->user->email) {
                Mail::to($parent->user->email)->send(new NoteCreated($note));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Erreur notification note: ' . $e->getMessage());
            return false;
        }
    }

    public function sendAbsenceNotification(Absence $absence)
    {
        try {
            $eleve = $absence->eleve;
            $parent = $eleve->parent;
            
            if ($parent && $parent->user && $parent->user->email) {
                Mail::to($parent->user->email)->send(new AbsenceCreated($absence));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Erreur notification absence: ' . $e->getMessage());
            return false;
        }
    }

    public function sendActualiteNotification(Actualite $actualite)
    {
        try {
            $users = User::whereIn('role_id', [2, 3, 4])->get();
            
            foreach ($users as $user) {
                if ($user->email) {
                    Mail::to($user->email)->send(new ActualitePublished($actualite));
                }
            }
            return true;
        } catch (\Exception $e) {
            Log::error('Erreur notification actualité: ' . $e->getMessage());
            return false;
        }
    }
}
PHP
);
echo "  ✓ NotificationService créé\n";

// PdfService
echo "\n[3] Création PdfService...\n";
file_put_contents($baseDir . '/app/Services/PdfService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\{Eleve, Note, Absence};
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function generateBulletin(Eleve $eleve)
    {
        $notes = Note::where('eleve_id', $eleve->id)->with('matiere')->get();
        $absences = Absence::where('eleve_id', $eleve->id)->count();
        $moyenne = $notes->avg('note') ?? 0;

        $data = [
            'eleve' => $eleve,
            'notes' => $notes,
            'absences' => $absences,
            'moyenne' => $moyenne,
        ];

        $pdf = Pdf::loadView('pdf.bulletin', $data);
        return $pdf->download('bulletin_' . $eleve->user->name . '.pdf');
    }
}
PHP
);
echo "  ✓ PdfService créé\n";

// StatisticsService
echo "\n[4] Création StatisticsService...\n";
file_put_contents($baseDir . '/app/Services/StatisticsService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\{User, Classe, Eleve, Professeur, Note, Absence};

class StatisticsService
{
    public function getAdminStats()
    {
        return [
            'total_eleves' => Eleve::count(),
            'total_professeurs' => Professeur::count(),
            'total_classes' => Classe::count(),
            'moyenne_generale' => round(Note::avg('note') ?? 0, 2),
        ];
    }

    public function getNotesParClasse()
    {
        return Classe::with('eleves.notes')
            ->get()
            ->map(function($classe) {
                return [
                    'classe' => $classe->nom,
                    'moyenne' => round($classe->eleves->flatMap->notes->avg('note') ?? 0, 2),
                ];
            });
    }

    public function getAbsencesParMois()
    {
        return Absence::selectRaw('MONTH(date) as mois, COUNT(*) as total')
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();
    }
}
PHP
);
echo "  ✓ StatisticsService créé\n";

// PDF Bulletin View
echo "\n[5] Création vue PDF Bulletin...\n";
file_put_contents($baseDir . '/resources/views/pdf/bulletin.blade.php', <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bulletin - {{ $eleve->user->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2c3e50;
        }
        .info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        .moyenne {
            font-size: 24px;
            font-weight: bold;
            color: #27ae60;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LPIM - Lycée Privé International Monastir</h1>
        <h2>Bulletin Scolaire</h2>
    </div>

    <div class="info">
        <p><strong>Élève:</strong> {{ $eleve->user->name }}</p>
        <p><strong>Classe:</strong> {{ $eleve->classe->nom }}</p>
        <p><strong>Année scolaire:</strong> 2025/2026</p>
        <p><strong>Date:</strong> {{ now()->format('d/m/Y') }}</p>
    </div>

    <div style="text-align: center; margin: 30px 0;">
        <p>Moyenne Générale</p>
        <div class="moyenne">{{ number_format($moyenne, 2) }}/20</div>
        <p>Absences: {{ $absences }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th>Note</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notes as $note)
            <tr>
                <td>{{ $note->matiere->nom }}</td>
                <td>{{ $note->note }}/20</td>
                <td>{{ $note->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
HTML
);
echo "  ✓ Vue PDF créée\n";

// Blade Components
echo "\n[6] Création composants Blade...\n";

// Card Component
file_put_contents($baseDir . '/resources/views/components/card.blade.php', <<<'HTML'
<div {{ $attributes->merge(['class' => 'card shadow-sm']) }}>
    @if(isset($header))
    <div class="card-header bg-white">
        {{ $header }}
    </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
    
    @if(isset($footer))
    <div class="card-footer bg-white">
        {{ $footer }}
    </div>
    @endif
</div>
HTML
);

// StatCard Component
file_put_contents($baseDir . '/resources/views/components/stat-card.blade.php', <<<'HTML'
@props(['icon', 'title', 'value', 'color' => 'primary'])

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                <div class="stat-icon bg-{{ $color }} bg-gradient">
                    <i class="bi bi-{{ $icon }} text-white"></i>
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                <div class="text-muted small">{{ $title }}</div>
                <div class="h3 mb-0">{{ $value }}</div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 24px;
}
</style>
HTML
);

// Badge Component
file_put_contents($baseDir . '/resources/views/components/badge.blade.php', <<<'HTML'
@props(['type' => 'primary'])

<span {{ $attributes->merge(['class' => "badge bg-{$type}"]) }}>
    {{ $slot }}
</span>
HTML
);

// Alert Component
file_put_contents($baseDir . '/resources/views/components/alert.blade.php', <<<'HTML'
@props(['type' => 'info', 'dismissible' => false])

<div {{ $attributes->merge(['class' => "alert alert-{$type} " . ($dismissible ? 'alert-dismissible fade show' : '')]) }} role="alert">
    {{ $slot }}
    @if($dismissible)
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    @endif
</div>
HTML
);

// Modal Component
file_put_contents($baseDir . '/resources/views/components/modal.blade.php', <<<'HTML'
@props(['id', 'title'])

<div class="modal fade" id="{{ $id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @if(isset($footer))
            <div class="modal-footer">
                {{ $footer }}
            </div>
            @endif
        </div>
    </div>
</div>
HTML
);

echo "  ✓ 5 composants Blade créés\n";

// Policies
echo "\n[7] Création Policies...\n";

file_put_contents($baseDir . '/app/Policies/NotePolicy.php', <<<'PHP'
<?php

namespace App\Policies;

use App\Models\{User, Note};

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role->slug, ['admin', 'professeur', 'eleve', 'parent']);
    }

    public function view(User $user, Note $note): bool
    {
        if ($user->role->slug === 'admin') return true;
        if ($user->role->slug === 'professeur') return $note->professeur_id === $user->professeur->id ?? false;
        if ($user->role->slug === 'eleve') return $note->eleve_id === $user->eleve->id ?? false;
        if ($user->role->slug === 'parent') {
            $parent = $user->parentModel;
            return $parent && $parent->eleves->contains($note->eleve_id);
        }
        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role->slug, ['admin', 'professeur']);
    }

    public function update(User $user, Note $note): bool
    {
        return $user->role->slug === 'admin' || 
               ($user->role->slug === 'professeur' && $note->professeur_id === $user->professeur->id ?? false);
    }

    public function delete(User $user, Note $note): bool
    {
        return $this->update($user, $note);
    }
}
PHP
);

file_put_contents($baseDir . '/app/Policies/AbsencePolicy.php', <<<'PHP'
<?php

namespace App\Policies;

use App\Models\{User, Absence};

class AbsencePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role->slug, ['admin', 'professeur', 'eleve', 'parent']);
    }

    public function view(User $user, Absence $absence): bool
    {
        if ($user->role->slug === 'admin') return true;
        if ($user->role->slug === 'professeur') return true;
        if ($user->role->slug === 'eleve') return $absence->eleve_id === $user->eleve->id ?? false;
        if ($user->role->slug === 'parent') {
            $parent = $user->parentModel;
            return $parent && $parent->eleves->contains($absence->eleve_id);
        }
        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role->slug, ['admin', 'professeur']);
    }

    public function update(User $user, Absence $absence): bool
    {
        return $user->role->slug === 'admin';
    }

    public function delete(User $user, Absence $absence): bool
    {
        return $user->role->slug === 'admin';
    }
}
PHP
);

file_put_contents($baseDir . '/app/Policies/CoursPolicy.php', <<<'PHP'
<?php

namespace App\Policies;

use App\Models\{User, Cours};

class CoursPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Cours $cours): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role->slug, ['admin', 'professeur']);
    }

    public function update(User $user, Cours $cours): bool
    {
        return $user->role->slug === 'admin' || 
               ($user->role->slug === 'professeur' && $cours->professeur_id === $user->professeur->id ?? false);
    }

    public function delete(User $user, Cours $cours): bool
    {
        return $this->update($user, $cours);
    }

    public function download(User $user, Cours $cours): bool
    {
        return true;
    }
}
PHP
);

echo "  ✓ 3 Policies créées\n";

// Configuration AuthServiceProvider
echo "\n[8] Configuration AuthServiceProvider...\n";
$authServiceProvider = $baseDir . '/app/Providers/AuthServiceProvider.php';
if (file_exists($authServiceProvider)) {
    $content = file_get_contents($authServiceProvider);
    if (strpos($content, 'NotePolicy') === false) {
        $content = str_replace(
            'protected $policies = [',
            "protected \$policies = [\n        Note::class => NotePolicy::class,\n        Absence::class => AbsencePolicy::class,\n        Cours::class => CoursPolicy::class,",
            $content
        );
        $content = str_replace(
            'use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;',
            "use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;\nuse App\Models\{Note, Absence, Cours};\nuse App\Policies\{NotePolicy, AbsencePolicy, CoursPolicy};",
            $content
        );
        file_put_contents($authServiceProvider, $content);
        echo "  ✓ AuthServiceProvider mis à jour\n";
    }
}

echo "\n================================================\n";
echo "GÉNÉRATION TERMINÉE!\n";
echo "================================================\n\n";

echo "Fichiers créés:\n";
echo "  • 3 Services (Notification, Pdf, Statistics)\n";
echo "  • 3 Policies (Note, Absence, Cours)\n";
echo "  • 5 Composants Blade (Card, StatCard, Badge, Alert, Modal)\n";
echo "  • 1 Vue PDF (Bulletin)\n\n";

echo "Prochaines étapes:\n";
echo "  1. Installer DomPDF: composer require barryvdh/laravel-dompdf\n";
echo "  2. Configurer .env pour emails\n";
echo "  3. Tester les fonctionnalités\n\n";

echo "Pour démarrer: php artisan serve\n";
echo "================================================\n";
