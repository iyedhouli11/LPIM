# LPIM - COMMANDES COMPLÈTES D'INSTALLATION

## Installation complète étape par étape

### ÉTAPE 1: Vérifier les prérequis
```bash
php -v        # Doit afficher PHP 8.1 ou supérieur
composer -V   # Doit afficher Composer 2.x
node -v       # Doit afficher Node 16.x ou supérieur
npm -v        # Doit afficher NPM 8.x ou supérieur
mysql --version  # Doit afficher MySQL 5.7+ ou MariaDB 10.3+
```

### ÉTAPE 2: Se placer dans le dossier projet
```bash
cd C:\xampp\htdocs\LPIM
```

### ÉTAPE 3: Installer les dépendances Composer
```bash
composer install
composer require laravel/breeze "^1.26"
composer require barryvdh/laravel-dompdf "^2.0"
```

### ÉTAPE 4: Installer Laravel Breeze
```bash
php artisan breeze:install blade
```
Choisir: **Blade** quand demandé

### ÉTAPE 5: Installer NPM et builder
```bash
npm install
npm run build
```

### ÉTAPE 6: Configurer .env
```bash
# Si .env n'existe pas
copy .env.example .env

# Générer la clé application
php artisan key:generate
```

Éditer `.env` pour configurer la base de données:
```
DB_DATABASE=lpim
DB_USERNAME=root
DB_PASSWORD=
```

### ÉTAPE 7: Créer la base de données
Ouvrir phpMyAdmin: http://localhost/phpmyadmin

Exécuter:
```sql
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

OU via ligne de commande:
```bash
mysql -u root -p -e "CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### ÉTAPE 8: Exécuter les migrations
```bash
php artisan migrate:fresh --seed
```

Cette commande va:
- Créer toutes les tables (roles, users, classes, matieres, etc.)
- Insérer les données de test (admin, professeurs, élèves, parent)

### ÉTAPE 9: Créer le lien symbolique storage
```bash
php artisan storage:link
```

### ÉTAPE 10: Créer les dossiers controllers
```bash
# Windows
mkdir app\Http\Controllers\Admin
mkdir app\Http\Controllers\Professeur
mkdir app\Http\Controllers\Eleve
mkdir app\Http\Controllers\ParentSpace

# Linux/Mac
mkdir -p app/Http/Controllers/Admin
mkdir -p app/Http/Controllers/Professeur
mkdir -p app/Http/Controllers/Eleve
mkdir -p app/Http/Controllers/ParentSpace
```

### ÉTAPE 11: Générer tous les controllers Admin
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

### ÉTAPE 12: Générer les controllers Professeur
```bash
php artisan make:controller Professeur/DashboardController
php artisan make:controller Professeur/CoursController --resource
php artisan make:controller Professeur/NoteController --resource
php artisan make:controller Professeur/AbsenceController --resource
```

### ÉTAPE 13: Générer les controllers Élève
```bash
php artisan make:controller Eleve/DashboardController
php artisan make:controller Eleve/NoteController
php artisan make:controller Eleve/AbsenceController
php artisan make:controller Eleve/CoursController
php artisan make:controller Eleve/ActualiteController
php artisan make:controller Eleve/EvenementController
```

### ÉTAPE 14: Générer les controllers Parent
```bash
php artisan make:controller ParentSpace/DashboardController
php artisan make:controller ParentSpace/EleveController
```

### ÉTAPE 15: Générer les classes Mail
```bash
php artisan make:mail NoteCreated --markdown=emails.note-created
php artisan make:mail AbsenceCreated --markdown=emails.absence-created
php artisan make:mail ActualitePublished --markdown=emails.actualite-published
```

### ÉTAPE 16: Créer les dossiers views
```bash
# Windows
mkdir resources\views\layouts
mkdir resources\views\admin
mkdir resources\views\admin\users
mkdir resources\views\admin\classes
mkdir resources\views\admin\matieres
mkdir resources\views\admin\professeurs
mkdir resources\views\admin\eleves
mkdir resources\views\admin\actualites
mkdir resources\views\admin\evenements
mkdir resources\views\admin\cours
mkdir resources\views\admin\absences
mkdir resources\views\professeur
mkdir resources\views\professeur\cours
mkdir resources\views\professeur\notes
mkdir resources\views\professeur\absences
mkdir resources\views\eleve
mkdir resources\views\eleve\notes
mkdir resources\views\eleve\absences
mkdir resources\views\eleve\cours
mkdir resources\views\eleve\actualites
mkdir resources\views\eleve\evenements
mkdir resources\views\parent
mkdir resources\views\parent\eleves
mkdir resources\views\emails
mkdir resources\views\pdf

# Linux/Mac
mkdir -p resources/views/layouts
mkdir -p resources/views/admin/{users,classes,matieres,professeurs,eleves,actualites,evenements,cours,absences}
mkdir -p resources/views/professeur/{cours,notes,absences}
mkdir -p resources/views/eleve/{notes,absences,cours,actualites,evenements}
mkdir -p resources/views/parent/eleves
mkdir -p resources/views/emails
mkdir -p resources/views/pdf
```

### ÉTAPE 17: Nettoyer les caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### ÉTAPE 18: Vérifier l'installation
```bash
# Lister toutes les routes
php artisan route:list

# Vérifier les migrations
php artisan migrate:status

# Vérifier autoload
composer dump-autoload
```

### ÉTAPE 19: Démarrer le serveur de développement
```bash
php artisan serve
```

Accéder à: **http://localhost:8000**

---

## COMMANDES RAPIDES

### Installation complète en une seule fois (copier-coller)

```bash
cd C:\xampp\htdocs\LPIM && ^
composer install && ^
composer require laravel/breeze "^1.26" && ^
composer require barryvdh/laravel-dompdf "^2.0" && ^
php artisan breeze:install blade && ^
npm install && ^
npm run build && ^
php artisan key:generate && ^
php artisan migrate:fresh --seed && ^
php artisan storage:link && ^
php artisan make:controller Admin/DashboardController && ^
php artisan make:controller Admin/UserController --resource && ^
php artisan make:controller Admin/ClasseController --resource && ^
php artisan make:controller Admin/MatiereController --resource && ^
php artisan make:controller Admin/ProfesseurController --resource && ^
php artisan make:controller Admin/EleveController --resource && ^
php artisan make:controller Admin/ActualiteController --resource && ^
php artisan make:controller Admin/EvenementController --resource && ^
php artisan make:controller Admin/CoursController && ^
php artisan make:controller Admin/AbsenceController && ^
php artisan make:controller Professeur/DashboardController && ^
php artisan make:controller Professeur/CoursController --resource && ^
php artisan make:controller Professeur/NoteController --resource && ^
php artisan make:controller Professeur/AbsenceController --resource && ^
php artisan make:controller Eleve/DashboardController && ^
php artisan make:controller Eleve/NoteController && ^
php artisan make:controller Eleve/AbsenceController && ^
php artisan make:controller Eleve/CoursController && ^
php artisan make:controller Eleve/ActualiteController && ^
php artisan make:controller Eleve/EvenementController && ^
php artisan make:controller ParentSpace/DashboardController && ^
php artisan make:controller ParentSpace/EleveController && ^
php artisan make:mail NoteCreated --markdown=emails.note-created && ^
php artisan make:mail AbsenceCreated --markdown=emails.absence-created && ^
php artisan make:mail ActualitePublished --markdown=emails.actualite-published && ^
php artisan config:clear && ^
php artisan serve
```

---

## COMPTES DE TEST

Après installation, vous pouvez vous connecter avec:

### Admin
```
URL: http://localhost:8000/admin/dashboard
Email: admin@lpim.tn
Password: password
```

### Professeur
```
URL: http://localhost:8000/professeur/dashboard
Email: prof1@lpim.tn
Password: password

Email: prof2@lpim.tn
Password: password
```

### Élève
```
URL: http://localhost:8000/eleve/dashboard
Email: eleve1@lpim.tn
Password: password
```

### Parent
```
URL: http://localhost:8000/parent/dashboard
Email: parent1@lpim.tn
Password: password
```

---

## VÉRIFICATION POST-INSTALLATION

### 1. Vérifier que toutes les tables existent
```bash
mysql -u root -p lpim -e "SHOW TABLES;"
```

Doit afficher:
```
+-------------------------+
| Tables_in_lpim          |
+-------------------------+
| absences                |
| actualites              |
| classe_matiere          |
| classes                 |
| cours                   |
| eleves                  |
| evenements              |
| failed_jobs             |
| matiere_professeur      |
| matieres                |
| migrations              |
| notes                   |
| notifications           |
| parents                 |
| password_reset_tokens   |
| personal_access_tokens  |
| professeurs             |
| roles                   |
| users                   |
+-------------------------+
```

### 2. Vérifier les utilisateurs créés
```bash
mysql -u root -p lpim -e "SELECT id, name, email FROM users;"
```

Doit afficher au minimum 5 utilisateurs:
- admin@lpim.tn
- prof1@lpim.tn
- prof2@lpim.tn
- parent1@lpim.tn
- eleve1@lpim.tn

### 3. Vérifier les routes
```bash
php artisan route:list | findstr "admin"
php artisan route:list | findstr "professeur"
php artisan route:list | findstr "eleve"
php artisan route:list | findstr "parent"
```

### 4. Vérifier les fichiers créés
```bash
dir app\Http\Controllers\Admin
dir app\Http\Controllers\Professeur
dir app\Http\Controllers\Eleve
dir app\Http\Controllers\ParentSpace
dir app\Mail
```

---

## DÉPANNAGE

### Si erreur "Class not found"
```bash
composer dump-autoload
php artisan clear-compiled
```

### Si erreur "Storage link already exists"
```bash
# Windows
rmdir public\storage
php artisan storage:link

# Linux/Mac
rm public/storage
php artisan storage:link
```

### Si erreur "Base64 decode error"
```bash
php artisan key:generate
```

### Si erreur "Database does not exist"
```bash
mysql -u root -p -e "CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate:fresh --seed
```

### Si erreur NPM
```bash
del package-lock.json
rmdir /s /q node_modules
npm cache clean --force
npm install
npm run build
```

### Si erreur Composer memory
```bash
php -d memory_limit=-1 C:\path\to\composer.phar install
```

---

## MAINTENANCE

### Nettoyer tous les caches
```bash
php artisan optimize:clear
```

OU

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
```

### Recréer complètement la base
```bash
php artisan migrate:fresh --seed
```

### Sauvegarder la base
```bash
# Windows
"C:\xampp\mysql\bin\mysqldump" -u root -p lpim > backup_lpim_%date:~-4,4%%date:~-7,2%%date:~-10,2%.sql

# Linux/Mac
mysqldump -u root -p lpim > backup_lpim_$(date +%Y%m%d).sql
```

### Restaurer la base
```bash
# Windows
"C:\xampp\mysql\bin\mysql" -u root -p lpim < backup_lpim.sql

# Linux/Mac
mysql -u root -p lpim < backup_lpim.sql
```

---

## OPTIMISATION PRODUCTION

Avant de déployer en production:

```bash
# Optimiser Composer
composer install --optimize-autoloader --no-dev

# Cacher les configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets production
npm run build

# Configurer .env
# APP_ENV=production
# APP_DEBUG=false
```

---

## SCRIPT BASH COMPLET (Linux/Mac)

```bash
#!/bin/bash

echo "=== Installation LPIM ==="

# Se placer dans le dossier
cd /path/to/LPIM

# Installer dépendances
composer install
composer require laravel/breeze "^1.26"
composer require barryvdh/laravel-dompdf "^2.0"

# Breeze
php artisan breeze:install blade

# NPM
npm install && npm run build

# Configuration
cp .env.example .env
php artisan key:generate

# Database
echo "Création de la base de données..."
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Migrations
php artisan migrate:fresh --seed

# Storage
php artisan storage:link

# Controllers
mkdir -p app/Http/Controllers/{Admin,Professeur,Eleve,ParentSpace}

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

# Mails
php artisan make:mail NoteCreated --markdown=emails.note-created
php artisan make:mail AbsenceCreated --markdown=emails.absence-created
php artisan make:mail ActualitePublished --markdown=emails.actualite-published

# Views folders
mkdir -p resources/views/{layouts,admin,professeur,eleve,parent,emails,pdf}
mkdir -p resources/views/admin/{users,classes,matieres,professeurs,eleves,actualites,evenements,cours,absences}
mkdir -p resources/views/professeur/{cours,notes,absences}
mkdir -p resources/views/eleve/{notes,absences,cours,actualites,evenements}
mkdir -p resources/views/parent/eleves

# Clear caches
php artisan optimize:clear

echo "=== Installation terminée! ==="
echo ""
echo "Comptes de test:"
echo "Admin: admin@lpim.tn / password"
echo "Prof: prof1@lpim.tn / password"
echo "Élève: eleve1@lpim.tn / password"
echo "Parent: parent1@lpim.tn / password"
echo ""
echo "Démarrer le serveur: php artisan serve"
```

Rendre exécutable:
```bash
chmod +x install.sh
./install.sh
```

---

**Installation terminée!**

Pour démarrer le serveur:
```bash
php artisan serve
```

Puis accéder à: **http://localhost:8000**
