# MODULE PARENT - LPIM

## 📋 Vue d'ensemble

Le module Parent permet aux parents d'élèves de suivre le parcours scolaire de leurs enfants à travers une interface moderne et intuitive.

---

## 🎯 Fonctionnalités

### 1. Dashboard Parent
- **Statistiques par enfant** : Moyenne générale et nombre d'absences
- **Dernières notes** : Affichage des 10 dernières notes de tous les enfants
- **Événements à venir** : 5 prochains événements scolaires
- **Accès rapide** : Liens directs vers les notes et absences par enfant

### 2. Notes Enfant
- **Sélection d'enfant** : Bascule entre plusieurs enfants
- **Moyenne générale** : Calcul automatique
- **Moyennes par matière** : Avec code couleur (vert ≥16, bleu ≥12, jaune ≥10, rouge <10)
- **Historique complet** : Liste paginée de toutes les notes
- **Détails** : Matière, note, date, professeur, commentaire

### 3. Absences Enfant
- **Sélection d'enfant** : Multi-enfants supporté
- **Statistiques** : Total, justifiées, non justifiées
- **Historique** : Liste complète avec statut
- **Alertes** : Notification si absences non justifiées
- **Détails** : Date, matière, professeur, motif

### 4. Événements
- **Événements à venir** : Cartes visuelles avec type et date
- **Événements passés** : Table récapitulative
- **Types d'événements** :
  - 🔵 Réunion
  - 🔴 Examen
  - 🟢 Sortie
  - 🟡 Fête
- **Informations** : Titre, description, date, lieu

### 5. Détail Élève (Bonus)
- **Profil complet** : Informations personnelles
- **Statistiques** : 4 cartes (moyenne, notes, absences, justifications)
- **Dernières notes** : Top 5
- **Dernières absences** : Top 5
- **Actions rapides** : Voir notes, voir absences

---

## 🗂️ Structure des fichiers

```
app/Http/Controllers/ParentSpace/
├── DashboardController.php   # Dashboard et navigation principale
└── EleveController.php        # Détail d'un élève spécifique

resources/views/
├── layouts/
│   └── parent.blade.php       # Layout principal (sidebar, navbar)
└── parent/
    ├── dashboard.blade.php    # Dashboard parent
    ├── notes.blade.php        # Notes des enfants
    ├── absences.blade.php     # Absences des enfants
    ├── evenements.blade.php   # Événements scolaires
    └── eleve-detail.blade.php # Détail d'un élève
```

---

## 🔐 Sécurité & Accès

### Middleware
- `auth` : Authentification requise
- `role:parent` : Seuls les parents ont accès

### Vérifications
- ✅ Vérification de l'existence du profil parent
- ✅ Vérification de la relation parent-enfant
- ✅ Blocage d'accès aux données des autres enfants
- ✅ Retour 403 si tentative d'accès non autorisé

---

## 🛣️ Routes

| Méthode | URI                        | Nom                    | Description                  |
|---------|----------------------------|------------------------|------------------------------|
| GET     | /parent/dashboard          | parent.dashboard       | Dashboard principal          |
| GET     | /parent/notes/{eleveId?}   | parent.notes           | Notes d'un enfant            |
| GET     | /parent/absences/{eleveId?}| parent.absences        | Absences d'un enfant         |
| GET     | /parent/evenements         | parent.evenements      | Événements scolaires         |
| GET     | /parent/eleve/{id}         | parent.eleve.show      | Détail d'un élève            |

---

## 🗄️ Base de données

### Tables utilisées
- `parents` : Profils parents
- `eleves` : Enfants liés au parent
- `notes` : Notes des élèves
- `absences` : Absences des élèves
- `evenements` : Événements scolaires
- `matieres` : Matières scolaires
- `classes` : Classes scolaires
- `users` : Utilisateurs (parent, élève)

### Relations Eloquent
```php
ParentModel -> hasMany(Eleve)
Eleve -> belongsTo(ParentModel)
Eleve -> hasMany(Note)
Eleve -> hasMany(Absence)
Note -> belongsTo(Eleve)
Note -> belongsTo(Matiere)
Absence -> belongsTo(Eleve)
Absence -> belongsTo(Matiere)
```

---

## 🎨 Design & UI/UX

### Thème
- **Style** : SaaS moderne et professionnel
- **Couleurs** : 
  - Primaire : #0d6efd (Bleu)
  - Succès : #198754 (Vert)
  - Danger : #dc3545 (Rouge)
  - Warning : #ffc107 (Jaune)
- **Sidebar** : Fond sombre (#1a1d29)
- **Background** : #f8f9fa

### Composants
- **Cards** : Arrondis 12px, ombres douces
- **Badges** : Code couleur selon performance
- **Tables** : Hover effect, responsive
- **Buttons** : Gradients, hover animations
- **Avatar** : Initiale avec gradient

### Responsive
- ✅ Mobile-first design
- ✅ Sidebar collapsible sur mobile
- ✅ Tables scroll horizontal
- ✅ Cards stack verticalement
- ✅ Boutons full-width sur petit écran

---

## 📊 Logique métier

### Dashboard
```php
// Récupérer le parent
$parent = ParentModel::where('user_id', Auth::id())->first();

// Récupérer les enfants
$eleves = $parent->eleves()->with(['classe', 'user'])->get();

// Calculer les stats
foreach ($eleves as $eleve) {
    $avg_grade = $eleve->notes()->avg('note');
    $absence_count = $eleve->absences()->count();
}

// Dernières notes (tous enfants)
$latestNotes = Note::whereIn('eleve_id', $eleveIds)
    ->orderBy('created_at', 'desc')
    ->limit(10)->get();
```

### Notes
```php
// Vérifier que l'élève appartient au parent
$selectedEleve = $parent->eleves()->find($eleveId);

// Notes avec relations
$notes = Note::where('eleve_id', $eleveId)
    ->with(['matiere', 'professeur.user'])
    ->orderBy('created_at', 'desc')
    ->paginate(20);

// Moyennes par matière
$notesByMatiere = Note::where('eleve_id', $eleveId)
    ->select('matiere_id', DB::raw('AVG(note) as avg_note'))
    ->groupBy('matiere_id')->get();
```

### Absences
```php
// Absences avec relations
$absences = Absence::where('eleve_id', $eleveId)
    ->with(['matiere', 'professeur.user'])
    ->orderBy('date', 'desc')
    ->paginate(20);

// Statistiques
$stats = [
    'total' => $absences->total(),
    'justified' => Absence::where('eleve_id', $eleveId)
        ->where('justifiee', true)->count(),
    'unjustified' => Absence::where('eleve_id', $eleveId)
        ->where('justifiee', false)->count(),
];
```

---

## 🧪 Tests

### Comptes de test
```
Email: parent1@lpim.tn
Password: password
```

### Scénarios à tester
1. ✅ Connexion parent
2. ✅ Affichage dashboard avec plusieurs enfants
3. ✅ Consultation notes d'un enfant
4. ✅ Consultation absences d'un enfant
5. ✅ Bascule entre plusieurs enfants
6. ✅ Affichage événements
7. ✅ Détail d'un élève
8. ✅ Vérification sécurité (accès autres enfants)
9. ✅ Responsive mobile
10. ✅ Pagination

---

## 🚀 Utilisation

### Démarrer le serveur
```bash
php artisan serve
```

### Accéder au module
```
URL: http://localhost:8000
1. Se connecter avec un compte parent
2. Accès automatique au dashboard parent
```

### Navigation
- **Dashboard** : Vue d'ensemble
- **Notes Enfant** : Consultation détaillée des notes
- **Absences Enfant** : Suivi des absences
- **Événements** : Calendrier scolaire

---

## 📝 Notes techniques

### Optimisations
- ✅ Eager Loading pour éviter N+1 queries
- ✅ Pagination sur listes longues
- ✅ Indexes sur colonnes fréquentes
- ✅ Cache des statistiques (à implémenter)

### Améliorations futures
- 📧 Notifications email automatiques
- 📱 Application mobile
- 📊 Graphiques Chart.js
- 💬 Messagerie avec professeurs
- 📄 Téléchargement bulletins PDF
- 📅 Calendrier interactif
- 🔔 Notifications push

---

## 🐛 Debugging

### Erreur 404
- Vérifier routes dans `routes/web.php`
- Vérifier namespace des controllers

### Erreur 403
- Vérifier que le parent existe dans la table `parents`
- Vérifier relation parent-élève

### Aucun enfant affiché
- Vérifier que `parent_id` est bien défini dans `eleves`
- Vérifier les seeders

---

## 👨‍💻 Développeur

Module créé pour le projet LPIM (Lycée Privé International Monastir)

**Stack:** Laravel 10 + Blade + Bootstrap 5 + MySQL

---

## ✅ Checklist complétude

- ✅ DashboardController complet
- ✅ EleveController complet
- ✅ Layout parent.blade.php
- ✅ Dashboard view
- ✅ Notes view
- ✅ Absences view
- ✅ Événements view
- ✅ Détail élève view
- ✅ Routes configurées
- ✅ Middleware sécurité
- ✅ Design moderne & responsive
- ✅ Optimisations Eloquent
- ✅ Documentation complète

---

**Statut:** ✅ MODULE PARENT 100% COMPLET ET FONCTIONNEL
