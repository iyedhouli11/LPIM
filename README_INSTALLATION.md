# LPIM - Plateforme de Gestion Scolaire

## Description
Plateforme web complète de gestion scolaire pour le Lycée Privé International de Monastir (LPIM).

## Stack Technique
- **Backend**: Laravel 10
- **Frontend**: Blade + Bootstrap 5
- **Database**: MySQL
- **Auth**: Laravel Breeze
- **PDF**: DomPDF
- **Mail**: SMTP

## Prérequis
- PHP >= 8.1
- Composer
- MySQL
- XAMPP/WAMP/LAMP

## Installation

### 1. Cloner et configurer le projet

```bash
cd C:\xampp\htdocs\LPIM
```

### 2. Installer les dépendances

```bash
composer install
npm install
```

### 3. Configuration de l'environnement

Copier `.env.example` vers `.env` et configurer:

```env
APP_NAME=LPIM
APP_URL=http://localhost/LPIM/public

DB_DATABASE=lpim
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lpim.tn
MAIL_FROM_NAME=LPIM
```

### 4. Créer la base de données

```sql
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Exécuter les migrations et seeders

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
```

### 6. Compiler les assets

```bash
npm run build
```

### 7. Lancer le serveur

```bash
php artisan serve
```

Accéder à: `http://localhost:8000` ou `http://localhost/LPIM/public`

## Comptes de démonstration

### Administrateur
- Email: `admin@lpim.tn`
- Password: `password`

### Professeur
- Email: `prof1@lpim.tn`
- Password: `password`

### Élève
- Email: `eleve1@lpim.tn`
- Password: `password`

### Parent
- Email: `parent1@lpim.tn`
- Password: `password`

## Structure du Projet

```
LPIM/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Professeur/
│   │   │   ├── Eleve/
│   │   │   └── Parent/
│   │   └── Middleware/
│   │       └── CheckRole.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Classe.php
│   │   ├── Matiere.php
│   │   ├── Professeur.php
│   │   ├── Eleve.php
│   │   ├── ParentModel.php
│   │   ├── Note.php
│   │   ├── Absence.php
│   │   ├── Cours.php
│   │   ├── Actualite.php
│   │   ├── Evenement.php
│   │   └── Notification.php
│   └── Mail/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── admin/
│   │   ├── professeur/
│   │   ├── eleve/
│   │   └── parent/
│   └── js/
└── routes/
    └── web.php
```

## Modules

### Authentification
- Login/Logout
- Reset Password
- Middleware par rôle (Admin, Professeur, Élève, Parent)

### Admin
- CRUD Utilisateurs
- CRUD Classes
- CRUD Matières
- CRUD Professeurs
- CRUD Élèves
- Gestion Actualités
- Gestion Événements
- Supervision Cours/Absences
- Dashboard Statistiques

### Professeur
- Publication de cours (PDF)
- Gestion des notes
- Marquage d'absences
- Consultation résultats élèves
- Envoi de notifications

### Élève
- Consultation des notes
- Consultation des absences
- Téléchargement des cours
- Vue des événements et actualités

### Parent
- Consultation des notes de l'enfant
- Consultation des absences de l'enfant
- Vue des événements et actualités

## Fonctionnalités Système

### Notifications Email
- Nouvelle note ajoutée
- Absence enregistrée
- Nouvelle actualité publiée

### Génération PDF
- Bulletins de notes par trimestre/semestre

### Sécurité
- RBAC (Role-Based Access Control)
- CSRF Protection
- Password Hashing
- Validation des données

## Base de Données

### Tables Principales
- `users` - Utilisateurs
- `roles` - Rôles système
- `classes` - Classes
- `matieres` - Matières
- `professeurs` - Professeurs
- `eleves` - Élèves
- `parents` - Parents
- `notes` - Notes
- `absences` - Absences
- `cours` - Cours (fichiers PDF)
- `actualites` - Actualités
- `evenements` - Événements
- `notifications` - Notifications

## Commandes Artisan Utiles

```bash
# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Recréer la base de données
php artisan migrate:fresh --seed

# Créer un nouveau controller
php artisan make:controller NomController

# Créer un nouveau model
php artisan make:model NomModel -m

# Créer un seeder
php artisan make:seeder NomSeeder
```

## Déploiement en Production

### 1. Configuration Serveur
- Apache/Nginx
- PHP >= 8.1
- MySQL >= 5.7
- Composer

### 2. Variables d'environnement

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
```

### 3. Optimisations

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

### 4. Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Configuration Apache

```apache
<VirtualHost *:80>
    ServerName lpim.tn
    DocumentRoot /var/www/lpim/public

    <Directory /var/www/lpim/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Maintenance

### Sauvegardes
```bash
# Base de données
mysqldump -u root -p lpim > backup_lpim_$(date +%Y%m%d).sql

# Fichiers
tar -czf backup_lpim_files_$(date +%Y%m%d).tar.gz storage/app/public
```

### Mise à jour
```bash
git pull origin main
composer install
php artisan migrate
php artisan cache:clear
npm run build
```

## Support

Pour toute question ou problème:
- Email: support@lpim.tn
- Documentation Laravel: https://laravel.com/docs/10.x

## Licence

Propriétaire - LPIM Monastir © 2024
