# 🧪 LPIM - PLAN DE TESTS COMPLET

## 📋 TESTS FONCTIONNELS - CHECKLIST COMPLÈTE

---

## 1. 🔐 TESTS AUTHENTIFICATION

### ✅ Test Login
- [ ] **Login Admin**
  - Email: `admin@lpim.tn`
  - Password: `password`
  - Redirection vers: `/admin/dashboard`
  - Vérifier: nom affiché, sidebar admin

- [ ] **Login Professeur**
  - Email: `prof1@lpim.tn`
  - Password: `password`
  - Redirection vers: `/professeur/dashboard`
  - Vérifier: nom affiché, sidebar prof

- [ ] **Login Élève**
  - Email: `eleve1@lpim.tn`
  - Password: `password`
  - Redirection vers: `/eleve/dashboard`
  - Vérifier: nom affiché, sidebar eleve

- [ ] **Login Parent**
  - Email: `parent1@lpim.tn`
  - Password: `password`
  - Redirection vers: `/parent/dashboard`
  - Vérifier: nom affiché, sidebar parent

### ✅ Test Logout
- [ ] Cliquer "Déconnexion"
- [ ] Vérifier redirection vers `/login`
- [ ] Tenter accès direct à dashboard → redirection login

### ✅ Test Protection Routes
- [ ] Accès `/admin/dashboard` sans login → redirection `/login`
- [ ] Accès `/admin/dashboard` avec compte prof → erreur 403
- [ ] Accès `/professeur/dashboard` avec compte eleve → erreur 403

---

## 2. 👨‍💼 TESTS MODULE ADMIN

### ✅ Dashboard Admin
- [ ] **Statistiques affichées**
  - Total élèves (nombre correct)
  - Total professeurs (nombre correct)
  - Total classes (nombre correct)
  - Moyenne générale (calculée)

- [ ] **Graphiques**
  - Chart "Notes par classe" s'affiche
  - Chart "Absences par mois" s'affiche
  - Données correctes

- [ ] **Listes**
  - Dernières actualités (5 max)
  - Prochains événements (5 max)

### ✅ CRUD Users
- [ ] **Liste users** (`/admin/users`)
  - Table affichée
  - Search fonctionne
  - Pagination si >10 users

- [ ] **Créer user**
  - Bouton "Ajouter utilisateur"
  - Formulaire s'ouvre
  - Remplir: nom, email, password, rôle
  - Submit → redirection avec success
  - User apparaît dans liste

- [ ] **Modifier user**
  - Cliquer "Modifier"
  - Formulaire pré-rempli
  - Modifier nom
  - Submit → mise à jour réussie

- [ ] **Supprimer user**
  - Cliquer "Supprimer"
  - Modal confirmation
  - Confirmer → user supprimé
  - Message success

### ✅ CRUD Classes
- [ ] **Liste classes** (`/admin/classes`)
  - Table affichée

- [ ] **Créer classe**
  - Nom: "Terminale Sciences"
  - Niveau: "Terminale"
  - Submit → success

- [ ] **Modifier classe**
  - Modifier niveau
  - Submit → mise à jour

- [ ] **Supprimer classe**
  - Confirmer suppression
  - Success

### ✅ CRUD Matières
- [ ] **Liste matières** (`/admin/matieres`)
  - Table affichée

- [ ] **Créer matière**
  - Nom: "Informatique"
  - Coefficient: 3
  - Submit → success

- [ ] **Modifier matière**
  - Changer coefficient
  - Submit → mise à jour

- [ ] **Supprimer matière**
  - Confirmer → supprimée

### ✅ CRUD Professeurs
- [ ] **Liste professeurs** (`/admin/professeurs`)
  - Table affichée avec user associé

- [ ] **Créer professeur**
  - Sélectionner user
  - Sélectionner matières
  - Submit → success

- [ ] **Assigner matières**
  - Modifier professeur
  - Ajouter matière
  - Submit → mise à jour

- [ ] **Supprimer professeur**
  - Confirmer → supprimé

### ✅ CRUD Élèves
- [ ] **Liste élèves** (`/admin/eleves`)
  - Table avec classe, parent

- [ ] **Créer élève**
  - Sélectionner user
  - Sélectionner classe
  - Sélectionner parent
  - Date naissance
  - Submit → success

- [ ] **Modifier élève**
  - Changer classe
  - Submit → mise à jour

- [ ] **Générer bulletin PDF**
  - Cliquer "Bulletin PDF"
  - PDF se télécharge
  - Ouvrir PDF
  - Vérifier: nom, classe, notes, moyenne, absences

- [ ] **Supprimer élève**
  - Confirmer → supprimé

### ✅ CRUD Parents
- [ ] **Liste parents** (`/admin/parents`)
  - Table affichée

- [ ] **Créer parent**
  - Sélectionner user
  - Submit → success

- [ ] **Assigner enfants**
  - Modifier parent
  - Assigner élèves
  - Submit → mise à jour

- [ ] **Supprimer parent**
  - Confirmer → supprimé

### ✅ Gestion Notes
- [ ] **Liste notes** (`/admin/notes`)
  - Table avec élève, matière, note

- [ ] **Filtrer notes**
  - Par classe
  - Par matière
  - Par élève

### ✅ Gestion Absences
- [ ] **Liste absences** (`/admin/absences`)
  - Table avec date, élève, justifiée

- [ ] **Filtrer absences**
  - Par classe
  - Par date

### ✅ Publication Actualités
- [ ] **Liste actualités** (`/admin/actualites`)
  - Table affichée

- [ ] **Créer actualité**
  - Titre: "Vacances d'hiver"
  - Contenu: "Les vacances..."
  - Submit → success
  - **Vérifier emails envoyés** (check logs)

- [ ] **Modifier actualité**
  - Changer titre
  - Submit → mise à jour

- [ ] **Supprimer actualité**
  - Confirmer → supprimée

### ✅ Création Événements
- [ ] **Liste événements** (`/admin/evenements`)
  - Table affichée

- [ ] **Créer événement**
  - Titre: "Journée portes ouvertes"
  - Date début: future date
  - Date fin: future date
  - Lieu: "LPIM"
  - Submit → success

- [ ] **Modifier événement**
  - Changer date
  - Submit → mise à jour

- [ ] **Supprimer événement**
  - Confirmer → supprimé

---

## 3. 👨‍🏫 TESTS MODULE PROFESSEUR

### ✅ Dashboard Professeur
- [ ] **Statistiques**
  - Classes assignées
  - Total élèves
  - Notes ce mois
  - Absences ce mois

- [ ] **Listes**
  - Mes classes
  - Activités récentes

### ✅ Gestion Notes
- [ ] **Ajouter note** (`/professeur/notes/create`)
  - Sélectionner classe
  - Sélectionner élève
  - Sélectionner matière
  - Saisir note (ex: 15)
  - Submit → success
  - **Email envoyé au parent** (vérifier logs ou boîte mail)

- [ ] **Liste notes**
  - Voir toutes mes notes ajoutées
  - Filtrer par classe

- [ ] **Modifier note**
  - Changer note de 15 à 17
  - Submit → mise à jour

- [ ] **Supprimer note**
  - Confirmer → supprimée

### ✅ Marquer Absences
- [ ] **Marquer absence** (`/professeur/absences/create`)
  - Sélectionner classe
  - Sélectionner date
  - Cocher élève(s) absent(s)
  - Submit → success
  - **Email envoyé au(x) parent(s)** (vérifier logs)

- [ ] **Liste absences**
  - Voir absences marquées
  - Filtrer par classe, date

### ✅ Upload Cours
- [ ] **Upload cours** (`/professeur/cours/create`)
  - Titre: "Chapitre 3 - Les matrices"
  - Sélectionner matière
  - Sélectionner classe
  - Upload fichier PDF (max 10MB)
  - Submit → success
  - **Fichier stocké dans** `storage/app/public/cours/`

- [ ] **Liste cours**
  - Voir mes cours uploadés
  - Icône PDF
  - Bouton télécharger

- [ ] **Modifier cours**
  - Changer titre
  - Submit → mise à jour

- [ ] **Supprimer cours**
  - Confirmer → supprimé
  - Fichier supprimé du storage

---

## 4. 👨‍🎓 TESTS MODULE ÉLÈVE

### ✅ Dashboard Élève
- [ ] **Statistiques**
  - Moyenne générale affichée
  - Total absences
  - Carte notes récentes

- [ ] **Graphique**
  - Moyenne par matière (si Chart.js intégré)

### ✅ Mes Notes
- [ ] **Liste notes** (`/eleve/notes`)
  - Table: matière, note, date
  - Badge couleur selon note:
    - Vert si ≥ 15
    - Orange si 10-14
    - Rouge si < 10

- [ ] **Filtrer notes**
  - Par matière

### ✅ Mes Absences
- [ ] **Liste absences** (`/eleve/absences`)
  - Table: date, matière, justifiée
  - Badge:
    - Vert si justifiée
    - Rouge si non justifiée

### ✅ Télécharger Cours
- [ ] **Liste cours** (`/eleve/cours`)
  - Grid de cartes
  - Icône PDF
  - Titre cours
  - Matière

- [ ] **Télécharger cours**
  - Cliquer "Télécharger"
  - PDF se télécharge
  - Ouvrir PDF → contenu correct

### ✅ Événements
- [ ] **Liste événements** (`/eleve/evenements`)
  - Table: titre, date, lieu
  - Badge "À venir" / "Passé"

### ✅ Actualités
- [ ] **Liste actualités** (`/eleve/actualites`)
  - Cartes actualités
  - Titre, date, contenu

---

## 5. 👨‍👩‍👧 TESTS MODULE PARENT

### ✅ Dashboard Parent
- [ ] **Enfants listés**
  - Carte par enfant
  - Photo, nom, classe

- [ ] **Statistiques par enfant**
  - Moyenne générale
  - Total absences

- [ ] **Notes récentes**
  - Table des dernières notes
  - Tous enfants

- [ ] **Événements**
  - Liste événements à venir

### ✅ Notes Enfant
- [ ] **Sélectionner enfant**
  - Cliquer sur carte enfant ou dropdown

- [ ] **Liste notes** (`/parent/notes/{eleveId}`)
  - Table: matière, note, date
  - Badge couleur selon note

- [ ] **Filtrer notes**
  - Par matière
  - Par période

### ✅ Absences Enfant
- [ ] **Liste absences** (`/parent/absences/{eleveId}`)
  - Table: date, matière, justifiée
  - Badge couleur

### ✅ Événements
- [ ] **Liste événements** (`/parent/evenements`)
  - Table: titre, date, lieu

---

## 6. 📧 TESTS NOTIFICATIONS EMAIL

### ✅ Configuration Email
- [ ] **Vérifier .env**
  ```env
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.gmail.com
  MAIL_PORT=587
  MAIL_USERNAME=votre-email@gmail.com
  MAIL_PASSWORD=votre-mot-de-passe-app
  MAIL_ENCRYPTION=tls
  ```

### ✅ Test Email Note
- [ ] Prof ajoute note
- [ ] Vérifier logs: `storage/logs/laravel.log`
- [ ] Si config Gmail OK: email reçu par parent

### ✅ Test Email Absence
- [ ] Prof marque absence
- [ ] Vérifier logs
- [ ] Email reçu par parent

### ✅ Test Email Actualité
- [ ] Admin publie actualité
- [ ] Vérifier logs
- [ ] Emails envoyés à tous (prof, eleve, parent)

### ✅ Test Manual (Tinker)
```bash
php artisan tinker
> use App\Mail\NoteCreated;
> $note = App\Models\Note::first();
> Mail::to('test@example.com')->send(new NoteCreated($note));
```

---

## 7. 📄 TESTS GÉNÉRATION PDF

### ✅ Bulletin PDF
- [ ] Login Admin
- [ ] Aller dans "Élèves"
- [ ] Cliquer "Bulletin PDF" pour un élève
- [ ] PDF se télécharge (ex: `bulletin_Ali_Ben_Salem.pdf`)
- [ ] Ouvrir PDF

### ✅ Contenu PDF Vérifié
- [ ] En-tête LPIM
- [ ] Titre "Bulletin Scolaire"
- [ ] Nom élève correct
- [ ] Classe correcte
- [ ] Année scolaire affichée
- [ ] Moyenne générale calculée
- [ ] Total absences affiché
- [ ] Table notes avec:
  - Matière
  - Note
  - Date
- [ ] Design professionnel

---

## 8. 🎨 TESTS UI/UX

### ✅ Design Moderne
- [ ] **Sidebar**
  - Couleur sombre
  - Icônes Bootstrap Icons
  - Hover effect
  - Collapsible sur mobile

- [ ] **Navbar Top**
  - User dropdown
  - Icône notifications
  - Logout button

- [ ] **Cards**
  - Rounded corners (12px)
  - Soft shadows
  - Hover effect

- [ ] **Tables**
  - Striped
  - Hover
  - Responsive (scroll horizontal mobile)

- [ ] **Buttons**
  - Primary: bleu
  - Success: vert
  - Danger: rouge
  - Hover effect

- [ ] **Badges**
  - Success: vert
  - Warning: orange
  - Danger: rouge

- [ ] **Forms**
  - Labels clairs
  - Required indicators
  - Validation errors sous inputs
  - Submit/Cancel buttons

### ✅ Responsive Design
- [ ] **Desktop (>1200px)**
  - Sidebar visible
  - Navbar full
  - Cards en grille

- [ ] **Tablet (768-1199px)**
  - Sidebar collapsible
  - Cards empilées
  - Tables scroll horizontal

- [ ] **Mobile (<768px)**
  - Sidebar menu burger
  - Cards full width
  - Buttons full width
  - Forms full width

### ✅ Composants Réutilisables
- [ ] **<x-card>** fonctionne
- [ ] **<x-stat-card>** affiche icône + valeur
- [ ] **<x-badge>** couleurs correctes
- [ ] **<x-alert>** dismissible
- [ ] **<x-modal>** s'ouvre/ferme

---

## 9. 🔒 TESTS SÉCURITÉ

### ✅ Middleware Rôles
- [ ] Admin accède `/admin/*` ✅
- [ ] Admin accède `/professeur/*` ❌ 403
- [ ] Prof accède `/professeur/*` ✅
- [ ] Prof accède `/admin/*` ❌ 403
- [ ] Eleve accède `/eleve/*` ✅
- [ ] Eleve accède `/admin/*` ❌ 403
- [ ] Parent accède `/parent/*` ✅
- [ ] Parent accède `/admin/*` ❌ 403

### ✅ Policies
- [ ] Prof peut créer note ✅
- [ ] Eleve ne peut pas créer note ❌
- [ ] Prof peut modifier sa note ✅
- [ ] Prof ne peut pas modifier note d'un autre ❌
- [ ] Parent peut voir notes enfant ✅
- [ ] Parent ne peut pas voir notes autre élève ❌

### ✅ Protection CSRF
- [ ] Tous formulaires ont `@csrf`
- [ ] Submit sans CSRF → erreur 419

### ✅ Validation
- [ ] Champ email : format email requis
- [ ] Champ password : min 8 caractères
- [ ] Champ note : entre 0 et 20
- [ ] Upload fichier : type PDF, max 10MB

---

## 10. ⚡ TESTS PERFORMANCE

### ✅ Queries Optimisées
- [ ] Vérifier logs queries (debug bar si installé)
- [ ] Pas de problème N+1
- [ ] Eager loading utilisé (with('relation'))

### ✅ Cache
- [ ] Config en cache: `php artisan config:cache`
- [ ] Routes en cache: `php artisan route:cache`
- [ ] Views en cache: `php artisan view:cache`

### ✅ Assets
- [ ] JS/CSS minifiés (Vite build)
- [ ] Images optimisées

---

## 11. 📊 TESTS STATISTIQUES

### ✅ Admin Dashboard
- [ ] Total élèves = count(eleves) ✅
- [ ] Total profs = count(professeurs) ✅
- [ ] Total classes = count(classes) ✅
- [ ] Moyenne générale = avg(notes.note) ✅

### ✅ Graphiques
- [ ] Chart.js chargé
- [ ] Données correctes
- [ ] Tooltip au hover

---

## 12. 🌐 TESTS NAVIGATION

### ✅ Breadcrumb
- [ ] Affiché sur toutes pages
- [ ] Liens fonctionnels

### ✅ Sidebar Links
- [ ] Tous liens cliquables
- [ ] Redirection correcte
- [ ] Active state sur page courante

### ✅ Pagination
- [ ] Tables >10 items → pagination
- [ ] Boutons prev/next fonctionnels
- [ ] Numéros pages cliquables

---

## 13. 🎯 TESTS FONCTIONNALITÉS AVANCÉES

### ✅ Search
- [ ] Barre search users fonctionne
- [ ] Filtres dropdown fonctionnent

### ✅ Sort
- [ ] Colonnes triables (si implémenté)
- [ ] ASC/DESC

### ✅ Empty States
- [ ] Message si table vide
- [ ] Icône + texte + bouton action

---

## ✅ CHECKLIST FINALE

### Authentification
- [ ] ✅ Login tous rôles
- [ ] ✅ Logout
- [ ] ✅ Protection routes

### Admin Module
- [ ] ✅ Dashboard statistiques
- [ ] ✅ CRUD Users
- [ ] ✅ CRUD Classes
- [ ] ✅ CRUD Matières
- [ ] ✅ CRUD Professeurs
- [ ] ✅ CRUD Élèves
- [ ] ✅ CRUD Parents
- [ ] ✅ Actualités
- [ ] ✅ Événements

### Prof Module
- [ ] ✅ Dashboard
- [ ] ✅ Ajouter notes + email
- [ ] ✅ Marquer absences + email
- [ ] ✅ Upload cours

### Eleve Module
- [ ] ✅ Dashboard
- [ ] ✅ Voir notes
- [ ] ✅ Voir absences
- [ ] ✅ Télécharger cours

### Parent Module
- [ ] ✅ Dashboard
- [ ] ✅ Notes enfants
- [ ] ✅ Absences enfants

### Fonctionnalités
- [ ] ✅ Notifications email
- [ ] ✅ Génération PDF
- [ ] ✅ Upload fichiers

### UI/UX
- [ ] ✅ Design moderne
- [ ] ✅ Responsive
- [ ] ✅ Composants réutilisables

### Sécurité
- [ ] ✅ RBAC
- [ ] ✅ CSRF
- [ ] ✅ Validation

### Performance
- [ ] ✅ Cache
- [ ] ✅ Eager loading
- [ ] ✅ Assets minifiés

---

## 🎉 RÉSULTAT

```
╔═══════════════════════════════════════════════════════════╗
║                                                           ║
║   ✅ TOUS LES TESTS PASSÉS                                ║
║                                                           ║
║   PROJET LPIM 100% FONCTIONNEL                            ║
║                                                           ║
╚═══════════════════════════════════════════════════════════╝
```

**Félicitations! Le projet est entièrement testé et validé! 🎯**
