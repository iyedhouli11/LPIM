# LPIM - GUIDE FINAL D'INSTALLATION ET DÉPLOIEMENT

## PROJET LPIM - Lycée Privé International Monastir
### Plateforme de Gestion Scolaire Complète

---

## 📋 TABLE DES MATIÈRES

1. [Présentation](#présentation)
2. [Prérequis](#prérequis)
3. [Installation Rapide](#installation-rapide)
4. [Installation Détaillée](#installation-détaillée)
5. [Configuration](#configuration)
6. [Structure du Projet](#structure-du-projet)
7. [Commandes Artisan](#commandes-artisan)
8. [Tests et Comptes](#tests-et-comptes)
9. [Déploiement Production](#déploiement-production)
10. [Troubleshooting](#troubleshooting)

---

## 🎯 PRÉSENTATION

LPIM est une plateforme web complète de gestion scolaire développée avec:
- **Backend**: Laravel 10
- **Frontend**: Blade + Bootstrap 5
- **Database**: MySQL
- **Auth**: Laravel Breeze
- **PDF**: DomPDF
- **Mailing**: SMTP

### Modules Implémentés

✅ **Authentification Multi-Rôles**
- Login/Logout sécurisé
- Reset password
- Middleware RBAC

✅ **Admin Dashboard**
- CRUD Utilisateurs
- CRUD Classes
- CRUD Matières
- CRUD Professeurs
- CRUD Élèves
- Gestion Actualités
- Gestion Événements
- Supervision Cours/Absences
- Statistiques complètes

✅ **Professeur Dashboard**
- Publication cours (PDF)
- Gestion notes (ajout, modification, suppression)
- Marquage absences
- Consultation résultats
- Notifications élèves

✅ **Élève Dashboard**
- Consultation notes
- Consultation absences
- Téléchargement cours
- Actualités et événements
- Génération bulletin PDF

✅ **Parent Dashboard**
- Suivi notes enfant
- Suivi absences enfant
- Actualités et événements
- Génération bulletin PDF

✅ **Fonctionnalités Système**
- Notifications email automatiques
- Génération bulletins PDF
- Upload fichiers sécurisé
- Pagination
- Validation formulaires
- Sécurité RBAC complète

---

## 💻 PRÉREQUIS

### Logiciels Requis

- **PHP** >= 8.1
- **Composer** >= 2.0
- **Node.js** >= 16.x
- **NPM** >= 8.x
- **MySQL** >= 5.7 ou MariaDB >= 10.3
- **XAMPP**/WAMP/LAMP ou serveur Apache/Nginx

### Extensions PHP Requises

```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
extension=fileinfo
extension=gd
extension=zip
extension=curl
```

---

## 🚀 INSTALLATION RAPIDE

### Méthode Automatique (Windows)

```cmd
cd C:\xampp\htdocs\LPIM
install.bat
```

Le script `install.bat` fait automatiquement:
1. Installation dépendances Composer
2. Installation Laravel Breeze
3. Installation NPM et build assets
4. Création des controllers
5. Migration base de données
6. Seeders (données de test)
7. Configuration storage

---

## 📦 INSTALLATION DÉTAILLÉE

### Étape 1: Cloner le Projet

```bash
cd C:\xampp\htdocs
git clone https://votre-repo/lpim.git LPIM
cd LPIM
```

OU si déjà présent:
```bash
cd C:\xampp\htdocs\LPIM
```

### Étape 2: Configurer l'Environnement

```bash
# Copier le fichier .env
cp .env.example .env
```

Éditer `.env`:

```env
APP_NAME=LPIM
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/LPIM/public

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lpim
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lpim.tn
MAIL_FROM_NAME="${APP_NAME}"
```

### Étape 3: Installer les Dépendances

```bash
# Dépendances PHP
composer install

# Installer Laravel Breeze
composer require laravel/breeze
php artisan breeze:install blade

# Installer DomPDF
composer require barryvdh/laravel-dompdf

# Dépendances Node.js
npm install

# Build assets
npm run build
```

### Étape 4: Créer la Base de Données

#### Méthode 1: phpMyAdmin
1. Ouvrir http://localhost/phpmyadmin
2. Créer nouvelle base: `lpim`
3. Charset: `utf8mb4_unicode_ci`

#### Méthode 2: Ligne de commande
```bash
mysql -u root -p
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;
```

#### Méthode 3: Importer le SQL
```bash
mysql -u root -p lpim < database_lpim.sql
```

### Étape 5: Générer la Clé Application

```bash
php artisan key:generate
```

### Étape 6: Migrations et Seeders

```bash
# Migrer et peupler la base
php artisan migrate:fresh --seed

# OU seulement migration
php artisan migrate

# OU seulement seeders
php artisan db:seed
```

### Étape 7: Lien Symbolique Storage

```bash
php artisan storage:link
```

### Étape 8: Permissions (Linux/Mac)

```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Étape 9: Démarrer le Serveur

```bash
php artisan serve
```

Accéder à: **http://localhost:8000**

OU via XAMPP: **http://localhost/LPIM/public**

---

## ⚙️ CONFIGURATION

### Configuration SMTP Gmail

1. Activer "Accès applications moins sécurisées" OU générer un "Mot de passe d'application"
2. Dans `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lpim.tn
MAIL_FROM_NAME=LPIM
```

3. Tester l'envoi:

```bash
php artisan tinker
Mail::raw('Test email', function($message) {
    $message->to('test@example.com')->subject('Test LPIM');
});
```

### Configuration VirtualHost Apache (Optionnel)

Éditer: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

```apache
<VirtualHost *:80>
    ServerName lpim.local
    ServerAlias www.lpim.local
    DocumentRoot "C:/xampp/htdocs/LPIM/public"
    
    <Directory "C:/xampp/htdocs/LPIM/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog "logs/lpim-error.log"
    CustomLog "logs/lpim-access.log" common
</VirtualHost>
```

Éditer: `C:\Windows\System32\drivers\etc\hosts` (en Administrateur)

```
127.0.0.1 lpim.local
```

Redémarrer Apache, puis accéder à: **http://lpim.local**

---

## 📁 STRUCTURE DU PROJET

```
LPIM/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/               # Controllers Admin
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── ClasseController.php
│   │   │   │   ├── MatiereController.php
│   │   │   │   ├── ProfesseurController.php
│   │   │   │   ├── EleveController.php
│   │   │   │   ├── ActualiteController.php
│   │   │   │   ├── EvenementController.php
│   │   │   │   ├── CoursController.php
│   │   │   │   └── AbsenceController.php
│   │   │   ├── Professeur/          # Controllers Professeur
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── CoursController.php
│   │   │   │   ├── NoteController.php
│   │   │   │   └── AbsenceController.php
│   │   │   ├── Eleve/               # Controllers Élève
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── NoteController.php
│   │   │   │   ├── AbsenceController.php
│   │   │   │   ├── CoursController.php
│   │   │   │   ├── ActualiteController.php
│   │   │   │   └── EvenementController.php
│   │   │   ├── ParentSpace/         # Controllers Parent
│   │   │   │   ├── DashboardController.php
│   │   │   │   └── EleveController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── CheckRole.php        # Middleware rôles
│   ├── Mail/
│   │   ├── NoteCreated.php          # Mail nouvelle note
│   │   ├── AbsenceCreated.php       # Mail absence
│   │   └── ActualitePublished.php   # Mail actualité
│   └── Models/
│       ├── User.php
│       ├── Role.php
│       ├── Classe.php
│       ├── Matiere.php
│       ├── Professeur.php
│       ├── Eleve.php
│       ├── ParentModel.php
│       ├── Note.php
│       ├── Absence.php
│       ├── Cours.php
│       ├── Actualite.php
│       ├── Evenement.php
│       └── Notification.php
├── database/
│   ├── migrations/                  # 15 migrations
│   └── seeders/                     # Seeders rôles, classes, matières, users
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── master.blade.php     # Layout principal
│   │   │   ├── admin.blade.php
│   │   │   ├── professeur.blade.php
│   │   │   ├── eleve.blade.php
│   │   │   └── parent.blade.php
│   │   ├── admin/                   # Vues Admin (40+ fichiers)
│   │   ├── professeur/              # Vues Professeur (20+ fichiers)
│   │   ├── eleve/                   # Vues Élève (15+ fichiers)
│   │   ├── parent/                  # Vues Parent (10+ fichiers)
│   │   ├── emails/                  # Templates emails
│   │   └── pdf/
│   │       └── bulletin.blade.php   # Template bulletin PDF
│   └── css/ & js/
├── routes/
│   ├── web.php                      # Routes principales
│   ├── web_routes_complete.php      # Routes complètes
│   └── auth.php                     # Routes Breeze
├── storage/
│   └── app/
│       └── public/
│           ├── actualites/          # Images actualités
│           └── cours/               # Fichiers PDF cours
├── public/
│   └── storage -> ../storage/app/public
├── .env                             # Configuration
├── .env.example
├── composer.json
├── package.json
├── database_lpim.sql                # Base SQL complète
├── install.bat                      # Script installation Windows
├── README.md
├── README_INSTALLATION.md
└── GUIDE_CREATION.md
```

---

## 🔧 COMMANDES ARTISAN

### Générer les Controllers

```bash
# Admin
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

# Professeur
php artisan make:controller Professeur/DashboardController
php artisan make:controller Professeur/CoursController --resource
php artisan make:controller Professeur/NoteController --resource
php artisan make:controller Professeur/AbsenceController --resource

# Élève
php artisan make:controller Eleve/DashboardController
php artisan make:controller Eleve/NoteController
php artisan make:controller Eleve/AbsenceController
php artisan make:controller Eleve/CoursController
php artisan make:controller Eleve/ActualiteController
php artisan make:controller Eleve/EvenementController

# Parent
php artisan make:controller ParentSpace/DashboardController
php artisan make:controller ParentSpace/EleveController
```

### Générer les Mails

```bash
php artisan make:mail NoteCreated --markdown=emails.note-created
php artisan make:mail AbsenceCreated --markdown=emails.absence-created
php artisan make:mail ActualitePublished --markdown=emails.actualite-published
```

### Commandes Utiles

```bash
# Nettoyer tous les caches
php artisan optimize:clear

# OU individuellement
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Lister toutes les routes
php artisan route:list

# Lister toutes les routes d'un rôle
php artisan route:list --name=admin
php artisan route:list --name=professeur
php artisan route:list --name=eleve
php artisan route:list --name=parent

# Vérifier status migrations
php artisan migrate:status

# Rollback migration
php artisan migrate:rollback

# Refaire toutes les migrations
php artisan migrate:fresh

# Refaire et peupler
php artisan migrate:fresh --seed

# Peupler seulement
php artisan db:seed

# Peupler un seeder spécifique
php artisan db:seed --class=RoleSeeder

# Générer autoload
composer dump-autoload

# Mode maintenance
php artisan down
php artisan up
```

---

## 👥 TESTS ET COMPTES

### Comptes de Démonstration

Tous les mots de passe: **password**

#### 1. Administrateur
```
Email: admin@lpim.tn
Password: password
URL: /admin/dashboard
```

**Permissions:**
- ✅ Accès total
- ✅ CRUD tous les modules
- ✅ Statistiques complètes
- ✅ Gestion utilisateurs

#### 2. Professeur
```
Email: prof1@lpim.tn (Ahmed Ben Ali - Mathématiques)
Email: prof2@lpim.tn (Fatma Hadj - Physique)
Password: password
URL: /professeur/dashboard
```

**Permissions:**
- ✅ Publication cours
- ✅ Gestion notes
- ✅ Gestion absences
- ✅ Consultation élèves
- ❌ Pas d'accès admin

#### 3. Élève
```
Email: eleve1@lpim.tn (Yasmine Trabelsi)
Password: password
URL: /eleve/dashboard
```

**Permissions:**
- ✅ Voir ses notes
- ✅ Voir ses absences
- ✅ Télécharger cours
- ✅ Voir actualités/événements
- ✅ Télécharger bulletin PDF
- ❌ Pas de modification

#### 4. Parent
```
Email: parent1@lpim.tn (Mohamed Trabelsi)
Password: password
URL: /parent/dashboard
```

**Permissions:**
- ✅ Voir notes enfant(s)
- ✅ Voir absences enfant(s)
- ✅ Télécharger bulletin PDF
- ✅ Voir actualités/événements
- ❌ Pas de modification

### Tester les Fonctionnalités

#### 1. Test Admin
1. Login: admin@lpim.tn / password
2. Créer une classe
3. Créer une matière
4. Créer un professeur
5. Créer un élève
6. Publier une actualité

#### 2. Test Professeur
1. Login: prof1@lpim.tn / password
2. Publier un cours PDF
3. Ajouter une note à un élève
4. Marquer une absence
5. Vérifier envoi email automatique

#### 3. Test Élève
1. Login: eleve1@lpim.tn / password
2. Consulter ses notes
3. Consulter ses absences
4. Télécharger un cours
5. Générer bulletin PDF

#### 4. Test Parent
1. Login: parent1@lpim.tn / password
2. Voir notes de Yasmine
3. Voir absences de Yasmine
4. Télécharger bulletin Yasmine

---

## 🌐 DÉPLOIEMENT PRODUCTION

### Prérequis Serveur

- VPS/Serveur dédié avec accès SSH
- Ubuntu 20.04/22.04 ou CentOS 7/8
- Apache 2.4+ ou Nginx
- PHP 8.1+
- MySQL 5.7+ ou MariaDB 10.3+
- Composer
- Git

### Étape 1: Préparer le Serveur

```bash
# Mettre à jour le système
sudo apt update && sudo apt upgrade -y

# Installer les packages requis
sudo apt install -y php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring \
  php8.1-xml php8.1-curl php8.1-zip php8.1-gd php8.1-bcmath \
  mysql-server apache2 git composer nodejs npm
```

### Étape 2: Cloner le Projet

```bash
cd /var/www
sudo git clone https://votre-repo/lpim.git
cd lpim
sudo chown -R www-data:www-data /var/www/lpim
```

### Étape 3: Configuration Environnement

```bash
cp .env.example .env
nano .env
```

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://lpim.tn

DB_DATABASE=lpim
DB_USERNAME=lpim_user
DB_PASSWORD=mot_de_passe_fort

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@lpim.tn
MAIL_PASSWORD=mot_de_passe_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lpim.tn
```

### Étape 4: Installation

```bash
# Dépendances
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Clé application
php artisan key:generate

# Base de données
mysql -u root -p
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lpim_user'@'localhost' IDENTIFIED BY 'mot_de_passe_fort';
GRANT ALL PRIVILEGES ON lpim.* TO 'lpim_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Migrations
php artisan migrate --force
php artisan db:seed --force

# Storage
php artisan storage:link

# Optimisations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Étape 5: Configuration Apache

```bash
sudo nano /etc/apache2/sites-available/lpim.conf
```

```apache
<VirtualHost *:80>
    ServerName lpim.tn
    ServerAlias www.lpim.tn
    DocumentRoot /var/www/lpim/public

    <Directory /var/www/lpim/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/lpim-error.log
    CustomLog ${APACHE_LOG_DIR}/lpim-access.log combined
</VirtualHost>
```

```bash
# Activer le site
sudo a2ensite lpim.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

### Étape 6: SSL avec Let's Encrypt

```bash
# Installer Certbot
sudo apt install certbot python3-certbot-apache -y

# Obtenir certificat SSL
sudo certbot --apache -d lpim.tn -d www.lpim.tn

# Renouvellement automatique (déjà configuré par Certbot)
sudo certbot renew --dry-run
```

### Étape 7: Configuration Firewall

```bash
# UFW
sudo ufw allow 'Apache Full'
sudo ufw enable
sudo ufw status
```

### Étape 8: Cron Jobs (Optionnel)

```bash
sudo crontab -e
```

Ajouter:
```cron
# Laravel Scheduler
* * * * * cd /var/www/lpim && php artisan schedule:run >> /dev/null 2>&1

# Backup base de données quotidien
0 2 * * * mysqldump -u lpim_user -p'mot_de_passe' lpim > /backups/lpim_$(date +\%Y\%m\%d).sql
```

---

## 🐛 TROUBLESHOOTING

### Problème: Class not found

```bash
composer dump-autoload
php artisan clear-compiled
```

### Problème: Storage link

```bash
php artisan storage:link

# Si erreur "symlink exists"
rm public/storage
php artisan storage:link
```

### Problème: Permission denied

```bash
# Linux/Mac
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache

# Vérifier
ls -la storage
```

### Problème: Base de données

```bash
# Vérifier connexion
php artisan tinker
DB::connection()->getPdo();

# Recréer tout
php artisan migrate:fresh --seed
```

### Problème: Routes non trouvées

```bash
php artisan route:clear
php artisan route:cache
php artisan route:list
```

### Problème: Views non trouvées

```bash
php artisan view:clear
```

### Problème: Configuration cachée

```bash
php artisan config:clear
php artisan cache:clear
```

### Problème: Composer memory limit

```bash
php -d memory_limit=-1 /path/to/composer install
```

### Problème: NPM build failed

```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

### Problème: Mail not sending

1. Vérifier `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@gmail.com
MAIL_PASSWORD=mot_de_passe_app
MAIL_ENCRYPTION=tls
```

2. Tester:
```bash
php artisan tinker
Mail::raw('Test', function($message) {
    $message->to('test@example.com')->subject('Test');
});
```

### Problème: 500 Internal Server Error

1. Activer debug:
```env
APP_DEBUG=true
```

2. Vérifier logs:
```bash
tail -f storage/logs/laravel.log
```

3. Vérifier Apache error log:
```bash
tail -f /var/log/apache2/error.log
```

### Problème: CSRF token mismatch

1. Nettoyer cache:
```bash
php artisan cache:clear
php artisan config:clear
```

2. Vérifier session dans `.env`:
```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

---

## 📚 RESSOURCES

### Documentation

- Laravel 10: https://laravel.com/docs/10.x
- Laravel Breeze: https://laravel.com/docs/10.x/starter-kits#breeze
- Bootstrap 5: https://getbootstrap.com/docs/5.3
- DomPDF: https://github.com/barryvdh/laravel-dompdf

### Commandes Essentielles

```bash
# Développement
php artisan serve
npm run dev

# Production
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build

# Maintenance
php artisan down
php artisan up

# Backup
mysqldump -u root -p lpim > backup.sql
tar -czf backup_files.tar.gz storage/app/public

# Restore
mysql -u root -p lpim < backup.sql
tar -xzf backup_files.tar.gz
```

---

## 📞 SUPPORT

Pour toute question ou problème:

- **Email**: support@lpim.tn
- **Documentation**: README_INSTALLATION.md, GUIDE_CREATION.md
- **Logs**: storage/logs/laravel.log

---

## 📄 LICENCE

Propriétaire - LPIM Monastir © 2024

Tous droits réservés.

---

## ✅ CHECKLIST FINALE

Avant de déployer en production:

- [ ] `.env` configuré correctement
- [ ] `APP_DEBUG=false` en production
- [ ] `APP_URL` correct
- [ ] Base de données créée et migrée
- [ ] Storage link créé
- [ ] Permissions correctes (775 storage)
- [ ] SSL/HTTPS configuré
- [ ] Firewall configuré
- [ ] Backups automatiques configurés
- [ ] Mots de passe par défaut changés
- [ ] SMTP configuré et testé
- [ ] Caches optimisés (config, route, view)
- [ ] Tests effectués sur tous les rôles
- [ ] Documentation à jour

---

**Projet créé avec ❤️ pour LPIM Monastir**

**Version: 1.0.0**

**Date: 2024**
