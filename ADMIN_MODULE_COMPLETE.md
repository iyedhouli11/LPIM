# LPIM - MODULE ADMIN COMPLET - GUIDE D'IMPLEMENTATION

## ✅ FICHIERS DÉJÀ CRÉÉS

### Layouts
- ✅ `resources/views/layouts/admin.blade.php` - Layout principal avec sidebar

### Controllers
- ✅ `app/Http/Controllers/Admin/DashboardController.php` - Dashboard avec stats et graphiques
- ✅ `app/Http/Controllers/Admin/UserController.php` - CRUD Users complet

### Views
- ✅ `resources/views/admin/dashboard.blade.php` - Dashboard avec Chart.js
- ✅ `resources/views/admin/users/index.blade.php` - Liste users
- ✅ `resources/views/admin/users/create.blade.php` - Créer user
- ✅ `resources/views/admin/users/edit.blade.php` - Modifier user

---

## 📋 FICHIERS À COMPLÉTER

### 1. ROUTES (routes/web.php)

Ajouter après les routes auth existantes:

```php
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\MatiereController;
use App\Http\Controllers\Admin\ProfesseurController;
use App\Http\Controllers\Admin\EleveController;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\Admin\EvenementController;
use App\Http\Controllers\Admin\CoursController;
use App\Http\Controllers\Admin\AbsenceController;

// Redirection après login selon le rôle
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

// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('users', UserController::class);
    Route::resource('classes', ClasseController::class)->parameters(['classes' => 'class']);
    Route::resource('matieres', MatiereController::class);
    Route::resource('professeurs', ProfesseurController::class);
    Route::resource('eleves', EleveController::class);
    Route::resource('actualites', ActualiteController::class);
    Route::resource('evenements', EvenementController::class);
    
    Route::get('cours', [CoursController::class, 'index'])->name('cours.index');
    Route::delete('cours/{cour}', [CoursController::class, 'destroy'])->name('cours.destroy');
    
    Route::get('absences', [AbsenceController::class, 'index'])->name('absences.index');
    Route::delete('absences/{absence}', [AbsenceController::class, 'destroy'])->name('absences.destroy');
});
```

---

### 2. MODÈLE USER (app/Models/User.php)

Ajouter la relation role:

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // AJOUTER CETTE RELATION
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
```

---

### 3. MODÈLE ROLE (app/Models/Role.php)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'slug'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
```

---

### 4. CONTROLLERS RESTANTS

#### ClasseController (DÉJÀ FAIT)

#### MatiereController

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::paginate(15);
        return view('admin.matieres.index', compact('matieres'));
    }

    public function create()
    {
        return view('admin.matieres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:matieres|max:10',
            'coefficient' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Matiere::create($validated);

        return redirect()->route('admin.matieres.index')->with('success', 'Matière créée avec succès');
    }

    public function edit(Matiere $matiere)
    {
        return view('admin.matieres.edit', compact('matiere'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:matieres,code,' . $matiere->id,
            'coefficient' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $matiere->update($validated);

        return redirect()->route('admin.matieres.index')->with('success', 'Matière modifiée avec succès');
    }

    public function destroy(Matiere $matiere)
    {
        $matiere->delete();
        return redirect()->route('admin.matieres.index')->with('success', 'Matière supprimée avec succès');
    }
}
```

#### ProfesseurController

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\User;
use App\Models\Role;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::with('user')->paginate(15);
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        $matieres = Matiere::all();
        return view('admin.professeurs.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'specialite' => 'required|string|max:255',
            'date_embauche' => 'required|date',
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id',
        ]);

        $professeurRole = Role::where('slug', 'professeur')->first();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role_id' => $professeurRole->id,
        ]);

        $professeur = Professeur::create([
            'user_id' => $user->id,
            'specialite' => $validated['specialite'],
            'date_embauche' => $validated['date_embauche'],
        ]);

        if (isset($validated['matieres'])) {
            $professeur->matieres()->sync($validated['matieres']);
        }

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur créé avec succès');
    }

    public function edit(Professeur $professeur)
    {
        $matieres = Matiere::all();
        $professeur->load('user', 'matieres');
        return view('admin.professeurs.edit', compact('professeur', 'matieres'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $professeur->user_id,
            'password' => 'nullable|min:8|confirmed',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'specialite' => 'required|string|max:255',
            'date_embauche' => 'required|date',
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $professeur->user->update($userData);

        $professeur->update([
            'specialite' => $validated['specialite'],
            'date_embauche' => $validated['date_embauche'],
        ]);

        if (isset($validated['matieres'])) {
            $professeur->matieres()->sync($validated['matieres']);
        }

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur modifié avec succès');
    }

    public function destroy(Professeur $professeur)
    {
        $professeur->user->delete();
        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur supprimé avec succès');
    }
}
```

---

### 5. VUES CLASSES

#### resources/views/admin/classes/index.blade.php

```blade
@extends('layouts.admin')

@section('title', 'Classes')

@section('breadcrumb')
<li class="breadcrumb-item active">Classes</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Classes</h1>
        <p class="page-subtitle">Gérer toutes les classes de l'établissement</p>
    </div>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle Classe
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Liste des Classes ({{ $classes->total() }})</h5>
    </div>
    <div class="card-body p-0">
        @if($classes->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Niveau</th>
                        <th>Capacité</th>
                        <th>Élèves inscrits</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $class)
                    <tr>
                        <td><strong>#{{ $class->id }}</strong></td>
                        <td><strong>{{ $class->name }}</strong></td>
                        <td>
                            <span class="badge bg-info">{{ $class->level }}</span>
                        </td>
                        <td>{{ $class->capacity }}</td>
                        <td>
                            <span class="badge {{ $class->eleves_count >= $class->capacity ? 'bg-danger' : 'bg-success' }}">
                                {{ $class->eleves_count }} / {{ $class->capacity }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette classe ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $classes->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="bi bi-door-open"></i>
            <h4>Aucune classe</h4>
            <p>Commencez par créer une classe</p>
            <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Créer une classe
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
```

---

## 🚀 INSTALLATION RAPIDE

### 1. Copier tous les controllers ci-dessus dans leurs fichiers respectifs

### 2. Exécuter les commandes:

```bash
cd C:\xampp\htdocs\LPIM

# Nettoyer cache
php artisan config:clear
php artisan route:clear

# Vérifier les routes
php artisan route:list --name=admin

# Démarrer le serveur
php artisan serve
```

### 3. Tester le module Admin

Accéder à: `http://localhost:8000/admin/dashboard`

Login: `admin@lpim.tn` / `password`

---

## 📦 TEMPLATE BLADE RÉUTILISABLE

Pour créer rapidement les autres vues, utilisez ce template:

### index.blade.php (Liste)

```blade
@extends('layouts.admin')
@section('title', 'TITRE')
@section('breadcrumb')
<li class="breadcrumb-item active">TITRE</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">TITRE</h1>
        <p class="page-subtitle">Description</p>
    </div>
    <a href="{{ route('admin.MODULE.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouveau
    </a>
</div>

<div class="card">
    <!-- TABLE ICI -->
</div>
@endsection
```

### create.blade.php (Créer)

```blade
@extends('layouts.admin')
@section('title', 'Créer')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.MODULE.index') }}">MODULE</a></li>
<li class="breadcrumb-item active">Créer</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.MODULE.store') }}" method="POST">
            @csrf
            <!-- FORMULAIRE ICI -->
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</div>
@endsection
```

---

## ✅ CHECKLIST COMPLÈTE

- [x] Layout admin créé
- [x] Dashboard avec stats
- [x] CRUD Users complet
- [x] Controller Classes fait
- [ ] Vues Classes (index, create, edit)
- [ ] Controller + Vues Matières
- [ ] Controller + Vues Professeurs
- [ ] Controller + Vues Élèves
- [ ] Controller + Vues Actualités
- [ ] Controller + Vues Événements
- [ ] Routes configurées

---

## 🎯 PROCHAINES ÉTAPES

1. Compléter les controllers restants (copier/coller le code ci-dessus)
2. Créer les vues en suivant le pattern users/
3. Configurer les routes dans web.php
4. Tester chaque module

**Le système est structuré et prêt à être complété!**
