<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\MatiereController;
use App\Http\Controllers\Admin\ProfesseurController;
use App\Http\Controllers\Admin\EleveController;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\Admin\EvenementController;
use App\Http\Controllers\Admin\CoursController as AdminCoursController;
use App\Http\Controllers\Admin\AbsenceController as AdminAbsenceController;
use App\Http\Controllers\Professeur\DashboardController as ProfesseurDashboardController;
use App\Http\Controllers\Professeur\CoursController as ProfesseurCoursController;
use App\Http\Controllers\Professeur\NoteController as ProfesseurNoteController;
use App\Http\Controllers\Professeur\AbsenceController as ProfesseurAbsenceController;
use App\Http\Controllers\Eleve\DashboardController as EleveDashboardController;
use App\Http\Controllers\Eleve\NoteController as EleveNoteController;
use App\Http\Controllers\Eleve\AbsenceController as EleveAbsenceController;
use App\Http\Controllers\Eleve\CoursController as EleveCoursController;
use App\Http\Controllers\Eleve\ActualiteController as EleveActualiteController;
use App\Http\Controllers\Eleve\EvenementController as EleveEvenementController;
use App\Http\Controllers\ParentSpace\DashboardController as ParentDashboardController;
use App\Http\Controllers\ParentSpace\EleveController as ParentEleveController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role) {
            switch ($user->role->slug) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'professeur':
                    return redirect()->route('professeur.dashboard');
                case 'eleve':
                    return redirect()->route('eleve.dashboard');
                case 'parent':
                    return redirect()->route('parent.dashboard');
            }
        }
    }
    return redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('users', UserController::class);
    Route::resource('classes', ClasseController::class)->parameters(['classes' => 'class']);
    Route::resource('matieres', MatiereController::class);
    Route::resource('professeurs', ProfesseurController::class);
    Route::resource('eleves', EleveController::class);
    Route::resource('actualites', ActualiteController::class);
    Route::resource('evenements', EvenementController::class);
    
    Route::get('cours', [AdminCoursController::class, 'index'])->name('cours.index');
    Route::delete('cours/{cour}', [AdminCoursController::class, 'destroy'])->name('cours.destroy');
    
    Route::get('absences', [AdminAbsenceController::class, 'index'])->name('absences.index');
    Route::delete('absences/{absence}', [AdminAbsenceController::class, 'destroy'])->name('absences.destroy');
});

// Routes Professeur
Route::middleware(['auth', 'role:professeur'])->prefix('professeur')->name('professeur.')->group(function () {
    Route::get('/dashboard', [ProfesseurDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('cours', ProfesseurCoursController::class);
    Route::get('cours/{cour}/download', [ProfesseurCoursController::class, 'download'])->name('cours.download');
    
    Route::resource('notes', ProfesseurNoteController::class);
    Route::get('notes/classe/{classe}', [ProfesseurNoteController::class, 'byClasse'])->name('notes.byClasse');
    
    Route::resource('absences', ProfesseurAbsenceController::class);
    Route::get('absences/classe/{classe}', [ProfesseurAbsenceController::class, 'byClasse'])->name('absences.byClasse');
});

// Routes Élève
Route::middleware(['auth', 'role:eleve'])->prefix('eleve')->name('eleve.')->group(function () {
    Route::get('/dashboard', [EleveDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('notes', [EleveNoteController::class, 'index'])->name('notes.index');
    Route::get('notes/bulletin', [EleveNoteController::class, 'bulletin'])->name('notes.bulletin');
    Route::get('notes/bulletin/pdf', [EleveNoteController::class, 'bulletinPdf'])->name('notes.bulletin.pdf');
    
    Route::get('absences', [EleveAbsenceController::class, 'index'])->name('absences.index');
    
    Route::get('cours', [EleveCoursController::class, 'index'])->name('cours.index');
    Route::get('cours/{cour}/download', [EleveCoursController::class, 'download'])->name('cours.download');
    
    Route::get('actualites', [EleveActualiteController::class, 'index'])->name('actualites.index');
    Route::get('actualites/{actualite}', [EleveActualiteController::class, 'show'])->name('actualites.show');
    
    Route::get('evenements', [EleveEvenementController::class, 'index'])->name('evenements.index');
    Route::get('evenements/{evenement}', [EleveEvenementController::class, 'show'])->name('evenements.show');
});

// Routes Parent
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('eleves', [ParentEleveController::class, 'index'])->name('eleves.index');
    Route::get('eleves/{eleve}', [ParentEleveController::class, 'show'])->name('eleves.show');
    Route::get('eleves/{eleve}/notes', [ParentEleveController::class, 'notes'])->name('eleves.notes');
    Route::get('eleves/{eleve}/absences', [ParentEleveController::class, 'absences'])->name('eleves.absences');
    Route::get('eleves/{eleve}/bulletin/pdf', [ParentEleveController::class, 'bulletinPdf'])->name('eleves.bulletin.pdf');
    
    Route::get('actualites', [EleveActualiteController::class, 'index'])->name('actualites.index');
    Route::get('actualites/{actualite}', [EleveActualiteController::class, 'show'])->name('actualites.show');
    
    Route::get('evenements', [EleveEvenementController::class, 'index'])->name('evenements.index');
    Route::get('evenements/{evenement}', [EleveEvenementController::class, 'show'])->name('evenements.show');
});

require __DIR__.'/auth.php';
