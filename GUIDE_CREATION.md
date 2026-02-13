# LPIM - GUIDE COMPLET DE CRÉATION

## ÉTAPES DÉTAILLÉES

### ÉTAPE 1: Installation Laravel et dépendances

```bash
cd C:\xampp\htdocs\LPIM
composer require laravel/breeze "^1.26"
composer require barryvdh/laravel-dompdf "^2.0"
php artisan breeze:install blade
npm install && npm run build
```

### ÉTAPE 2: Créer les dossiers Controllers

```bash
mkdir app\Http\Controllers\Admin
mkdir app\Http\Controllers\Professeur
mkdir app\Http\Controllers\Eleve
mkdir app\Http\Controllers\Parent
```

### ÉTAPE 3: Créer la base de données

Ouvrir phpMyAdmin: `http://localhost/phpmyadmin`

Importer le fichier: `database_lpim.sql`

OU exécuter:

```sql
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Puis:

```bash
php artisan migrate:fresh --seed
```

### ÉTAPE 4: Configuration .env

```env
APP_NAME=LPIM
APP_ENV=local
APP_KEY=base64:bIa5J+aTunSAPZBRmLZmbj8sOZzktOM0tjNPMNRG8CE=
APP_DEBUG=true
APP_URL=http://localhost/LPIM/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lpim
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@lpim.tn"
MAIL_FROM_NAME="${APP_NAME}"
```

### ÉTAPE 5: Créer le lien symbolique storage

```bash
php artisan storage:link
```

### ÉTAPE 6: Générer les controllers Admin

```bash
php artisan make:controller Admin/DashboardController
php artisan make:controller Admin/UserController --resource
php artisan make:controller Admin/ClasseController --resource
php artisan make:controller Admin/MatiereController --resource
php artisan make:controller Admin/ProfesseurController --resource
php artisan make:controller Admin/EleveController --resource
php artisan make:controller Admin/ActualiteController --resource
php artisan make:controller Admin/EvenementController --resource
php artisan make:controller Admin/CoursController
php artisan make:controller Admin/AbsenceController
```

### ÉTAPE 7: Générer les controllers Professeur

```bash
php artisan make:controller Professeur/DashboardController
php artisan make:controller Professeur/CoursController --resource
php artisan make:controller Professeur/NoteController --resource
php artisan make:controller Professeur/AbsenceController --resource
```

### ÉTAPE 8: Générer les controllers Eleve

```bash
php artisan make:controller Eleve/DashboardController
php artisan make:controller Eleve/NoteController
php artisan make:controller Eleve/AbsenceController
php artisan make:controller Eleve/CoursController
php artisan make:controller Eleve/ActualiteController
php artisan make:controller Eleve/EvenementController
```

### ÉTAPE 9: Générer les controllers Parent

```bash
php artisan make:controller ParentSpace/DashboardController
php artisan make:controller ParentSpace/EleveController
```

### ÉTAPE 10: Créer les Mails

```bash
php artisan make:mail NoteCreated --markdown=emails.note-created
php artisan make:mail AbsenceCreated --markdown=emails.absence-created
php artisan make:mail ActualitePublished --markdown=emails.actualite-published
```

### ÉTAPE 11: Créer les vues principales

```bash
mkdir resources\views\admin
mkdir resources\views\professeur
mkdir resources\views\eleve
mkdir resources\views\parent
mkdir resources\views\emails
mkdir resources\views\pdf
```

### ÉTAPE 12: Tester l'installation

```bash
php artisan route:list
php artisan serve
```

Accéder à: `http://localhost:8000`

### ÉTAPE 13: Comptes de test

**Admin:**
- Email: admin@lpim.tn
- Password: password

**Professeur:**
- Email: prof1@lpim.tn
- Password: password

**Élève:**
- Email: eleve1@lpim.tn
- Password: password

**Parent:**
- Email: parent1@lpim.tn
- Password: password

## STRUCTURE COMPLÈTE DES FICHIERS À CRÉER

### Models (déjà créés dans database/migrations)
- ✅ Role.php
- ✅ User.php
- ✅ Classe.php
- ✅ Matiere.php
- ✅ Professeur.php
- ✅ Eleve.php
- ✅ ParentModel.php
- ✅ Note.php
- ✅ Absence.php
- ✅ Cours.php
- ✅ Actualite.php
- ✅ Evenement.php
- ✅ Notification.php

### Migrations (déjà créées)
- ✅ 2024_01_01_000001_create_roles_table.php
- ✅ 2024_01_01_000002_add_role_to_users_table.php
- ✅ 2024_01_01_000003_create_classes_table.php
- ✅ 2024_01_01_000004_create_matieres_table.php
- ✅ 2024_01_01_000005_create_professeurs_table.php
- ✅ 2024_01_01_000006_create_parents_table.php
- ✅ 2024_01_01_000007_create_eleves_table.php
- ✅ 2024_01_01_000008_create_matiere_professeur_table.php
- ✅ 2024_01_01_000009_create_classe_matiere_table.php
- ✅ 2024_01_01_000010_create_notes_table.php
- ✅ 2024_01_01_000011_create_absences_table.php
- ✅ 2024_01_01_000012_create_cours_table.php
- ✅ 2024_01_01_000013_create_actualites_table.php
- ✅ 2024_01_01_000014_create_evenements_table.php
- ✅ 2024_01_01_000015_create_notifications_table.php

### Seeders (déjà créés)
- ✅ RoleSeeder.php
- ✅ ClasseSeeder.php
- ✅ MatiereSeeder.php
- ✅ UserSeeder.php
- ✅ DatabaseSeeder.php

### Middleware (déjà créé)
- ✅ CheckRole.php
- ✅ Kernel.php (modifié)

### Controllers à compléter
Voir étapes 6-9 ci-dessus pour les générer via Artisan

### Views à créer

#### Layouts
- resources/views/layouts/app.blade.php (Breeze)
- resources/views/layouts/admin.blade.php
- resources/views/layouts/professeur.blade.php
- resources/views/layouts/eleve.blade.php
- resources/views/layouts/parent.blade.php

#### Admin views
- dashboard.blade.php
- users/ (index, create, edit)
- classes/ (index, create, edit)
- matieres/ (index, create, edit)
- professeurs/ (index, create, edit)
- eleves/ (index, create, edit)
- actualites/ (index, create, edit)
- evenements/ (index, create, edit)
- cours/ (index)
- absences/ (index)

#### Professeur views
- dashboard.blade.php
- cours/ (index, create, edit)
- notes/ (index, create, edit)
- absences/ (index, create)

#### Eleve views
- dashboard.blade.php
- notes/ (index)
- absences/ (index)
- cours/ (index)
- actualites/ (index)
- evenements/ (index)

#### Parent views
- dashboard.blade.php
- eleves/ (show)

#### Email views
- note-created.blade.php
- absence-created.blade.php
- actualite-published.blade.php

#### PDF views
- bulletin.blade.php

### Routes (routes/web.php)
Créer toutes les routes pour chaque rôle avec middleware

## COMMANDES COMPLÈTES EN SÉQUENCE

```bash
# Installation des packages
composer require laravel/breeze "^1.26"
composer require barryvdh/laravel-dompdf "^2.0"

# Installation Breeze
php artisan breeze:install blade

# NPM
npm install
npm run build

# Base de données
php artisan migrate:fresh --seed

# Storage
php artisan storage:link

# Générer controllers
php artisan make:controller Admin/DashboardController
php artisan make:controller Admin/UserController --resource
php artisan make:controller Admin/ClasseController --resource
php artisan make:controller Admin/MatiereController --resource
php artisan make:controller Admin/ProfesseurController --resource
php artisan make:controller Admin/EleveController --resource
php artisan make:controller Admin/ActualiteController --resource
php artisan make:controller Admin/EvenementController --resource
php artisan make:controller Admin/CoursController
php artisan make:controller Admin/AbsenceController

php artisan make:controller Professeur/DashboardController
php artisan make:controller Professeur/CoursController --resource
php artisan make:controller Professeur/NoteController --resource
php artisan make:controller Professeur/AbsenceController --resource

php artisan make:controller Eleve/DashboardController
php artisan make:controller Eleve/NoteController
php artisan make:controller Eleve/AbsenceController
php artisan make:controller Eleve/CoursController
php artisan make:controller Eleve/ActualiteController
php artisan make:controller Eleve/EvenementController

php artisan make:controller ParentSpace/DashboardController
php artisan make:controller ParentSpace/EleveController

# Générer les Mails
php artisan make:mail NoteCreated --markdown=emails.note-created
php artisan make:mail AbsenceCreated --markdown=emails.absence-created
php artisan make:mail ActualitePublished --markdown=emails.actualite-published

# Lancer le serveur
php artisan serve
```

## VÉRIFICATIONS

```bash
# Vérifier les routes
php artisan route:list

# Vérifier les migrations
php artisan migrate:status

# Vérifier la configuration
php artisan config:cache

# Nettoyer le cache
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
```

## DÉPLOIEMENT XAMPP

1. Placer le projet dans: `C:\xampp\htdocs\LPIM`

2. Démarrer Apache et MySQL depuis XAMPP Control Panel

3. Accéder via:
   - http://localhost/LPIM/public
   - OU configurer un VirtualHost

### Configuration VirtualHost (Optionnel)

Éditer `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName lpim.local
    DocumentRoot "C:/xampp/htdocs/LPIM/public"
    <Directory "C:/xampp/htdocs/LPIM/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Éditer `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1 lpim.local
```

Redémarrer Apache et accéder à: `http://lpim.local`

## TROUBLESHOOTING

### Erreur: Class not found
```bash
composer dump-autoload
```

### Erreur: Storage link
```bash
php artisan storage:link
```

### Erreur: Permission denied (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Erreur: .env not found
```bash
cp .env.example .env
php artisan key:generate
```

### Erreur: Migration
```bash
php artisan migrate:fresh --seed
```

## MAINTENANCE

### Backup base de données
```bash
# Windows
"C:\xampp\mysql\bin\mysqldump" -u root -p lpim > backup_lpim.sql

# Restore
"C:\xampp\mysql\bin\mysql" -u root -p lpim < backup_lpim.sql
```

### Mettre à jour
```bash
git pull
composer install
php artisan migrate
npm install
npm run build
php artisan cache:clear
```

## SÉCURITÉ

1. Changer tous les mots de passe par défaut
2. Configurer SMTP correctement
3. Activer HTTPS en production
4. Mettre APP_DEBUG=false en production
5. Configurer les sauvegardes automatiques

## CONTACT

Pour support technique:
- Email: support@lpim.tn
- Documentation: README_INSTALLATION.md

## VERSION

- Laravel: 10.x
- PHP: 8.1+
- MySQL: 5.7+
- Bootstrap: 5.x
