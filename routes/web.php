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
use App\Http\Controllers\Admin\CoursController;
use App\Http\Controllers\Admin\AbsenceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root based on user role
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

// Generic dashboard redirect (after login)
Route::get('/dashboard', function () {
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
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Users
    Route::resource('users', UserController::class);
    
    // Classes
    Route::resource('classes', ClasseController::class)->parameters(['classes' => 'class']);
    
    // Matieres
    Route::resource('matieres', MatiereController::class);
    
    // Professeurs
    Route::resource('professeurs', ProfesseurController::class);
    
    // Eleves
    Route::resource('eleves', EleveController::class);
    
    // Actualites
    Route::resource('actualites', ActualiteController::class);
    
    // Evenements
    Route::resource('evenements', EvenementController::class);
    
    // Cours (read only for admin)
    Route::get('cours', [CoursController::class, 'index'])->name('cours.index');
    Route::delete('cours/{cours}', [CoursController::class, 'destroy'])->name('cours.destroy');
    
    // Absences (read only for admin)
    Route::get('absences', [AbsenceController::class, 'index'])->name('absences.index');
    Route::delete('absences/{absence}', [AbsenceController::class, 'destroy'])->name('absences.destroy');
});

// Élève Routes
Route::middleware(['auth'])->prefix('eleve')->name('eleve.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Eleve\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notes', [\App\Http\Controllers\Eleve\NoteController::class, 'index'])->name('notes');
    Route::get('/absences', [\App\Http\Controllers\Eleve\AbsenceController::class, 'index'])->name('absences');
    Route::get('/cours', [\App\Http\Controllers\Eleve\CoursController::class, 'index'])->name('cours');
    Route::get('/cours/{id}/download', [\App\Http\Controllers\Eleve\CoursController::class, 'download'])->name('cours.download');
    Route::get('/evenements', [\App\Http\Controllers\Eleve\EvenementController::class, 'index'])->name('evenements');
    Route::get('/actualites', [\App\Http\Controllers\Eleve\ActualiteController::class, 'index'])->name('actualites');
});

require __DIR__.'/auth.php';
