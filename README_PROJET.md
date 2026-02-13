# LPIM - Plateforme de Gestion Scolaire

**Lycée Privé International de Monastir**

## 📌 Description

Plateforme web complète de gestion scolaire développée avec Laravel 10, Blade, Bootstrap 5 et MySQL.

## 🚀 Stack Technique

- **Backend**: Laravel 10
- **Frontend**: Blade + Bootstrap 5
- **Database**: MySQL 8.0
- **Auth**: Laravel Breeze
- **PDF**: DomPDF
- **Mail**: SMTP

## ✨ Fonctionnalités

### 🔐 Authentification
- Login/Logout sécurisé
- Reset password
- Middleware RBAC (4 rôles: Admin, Professeur, Élève, Parent)

### 👨‍💼 Admin
- ✅ CRUD Utilisateurs
- ✅ CRUD Classes
- ✅ CRUD Matières
- ✅ CRUD Professeurs
- ✅ CRUD Élèves
- ✅ Gestion Actualités
- ✅ Gestion Événements
- ✅ Supervision Cours/Absences
- ✅ Dashboard Statistiques

### 👨‍🏫 Professeur
- ✅ Publication cours (PDF)
- ✅ Gestion notes (CRUD)
- ✅ Marquage absences
- ✅ Consultation résultats élèves
- ✅ Envoi notifications

### 🎓 Élève
- ✅ Consultation notes
- ✅ Consultation absences
- ✅ Téléchargement cours
- ✅ Actualités et événements
- ✅ Génération bulletin PDF

### 👨‍👩‍👧 Parent
- ✅ Suivi notes enfant
- ✅ Suivi absences enfant
- ✅ Actualités et événements
- ✅ Génération bulletin PDF

### 🔔 Système
- ✅ Notifications email automatiques
- ✅ Génération bulletins PDF
- ✅ Upload fichiers sécurisé
- ✅ Pagination
- ✅ Validation formulaires

## 📦 Installation Rapide

### Méthode Automatique (Windows)

```bash
cd C:\xampp\htdocs\LPIM
install.bat
```

### Méthode Manuelle

```bash
# 1. Dépendances
composer install
composer require laravel/breeze "^1.26"
composer require barryvdh/laravel-dompdf "^2.0"

# 2. Configuration
php artisan breeze:install blade
npm install && npm run build

# 3. Base de données
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 4. Migration
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link

# 5. Démarrer
php artisan serve
```

Accéder à: **http://localhost:8000**

## 👥 Comptes de Test

| Rôle | Email | Password | Dashboard |
|------|-------|----------|-----------|
| Admin | admin@lpim.tn | password | /admin/dashboard |
| Professeur | prof1@lpim.tn | password | /professeur/dashboard |
| Élève | eleve1@lpim.tn | password | /eleve/dashboard |
| Parent | parent1@lpim.tn | password | /parent/dashboard |

## 📁 Structure

```
LPIM/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # 10 controllers
│   │   ├── Professeur/      # 4 controllers
│   │   ├── Eleve/           # 6 controllers
│   │   └── ParentSpace/     # 2 controllers
│   ├── Mail/                # 3 mails
│   └── Models/              # 13 models
├── database/
│   ├── migrations/          # 15 migrations
│   └── seeders/             # 4 seeders
├── resources/views/
│   ├── admin/               # 40+ vues
│   ├── professeur/          # 20+ vues
│   ├── eleve/               # 15+ vues
│   ├── parent/              # 10+ vues
│   └── pdf/                 # Templates PDF
└── routes/web.php           # Routes complètes
```

## 📖 Documentation

- **[README_INSTALLATION.md](README_INSTALLATION.md)** - Guide d'installation complet
- **[GUIDE_CREATION.md](GUIDE_CREATION.md)** - Guide de création du projet
- **[GUIDE_FINAL.md](GUIDE_FINAL.md)** - Documentation technique complète
- **[COMMANDES_INSTALLATION.md](COMMANDES_INSTALLATION.md)** - Liste des commandes
- **[database_lpim.sql](database_lpim.sql)** - Script SQL complet

## 🗄️ Base de Données

### Tables Principales

```
roles                   # 4 rôles système
users                   # Utilisateurs
classes                 # Classes (6 par défaut)
matieres                # Matières (10 par défaut)
professeurs             # Professeurs
eleves                  # Élèves
parents                 # Parents
notes                   # Notes
absences                # Absences
cours                   # Cours (fichiers PDF)
actualites              # Actualités
evenements              # Événements
notifications           # Notifications
matiere_professeur      # Pivot
classe_matiere          # Pivot
```

## 🔧 Commandes Utiles

```bash
# Développement
php artisan serve
npm run dev

# Cache
php artisan optimize:clear

# Routes
php artisan route:list

# Migration
php artisan migrate:fresh --seed

# Backup
mysqldump -u root -p lpim > backup.sql
```

## 🌐 Déploiement Production

```bash
# Configuration
APP_ENV=production
APP_DEBUG=false
APP_URL=https://lpim.tn

# Optimisations
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

Voir **[GUIDE_FINAL.md](GUIDE_FINAL.md)** pour le déploiement complet.

## 🐛 Troubleshooting

```bash
# Class not found
composer dump-autoload

# Storage link
php artisan storage:link

# Clear all
php artisan optimize:clear
```

## 📞 Support

- **Email**: support@lpim.tn
- **Documentation**: Voir dossier racine
- **Logs**: storage/logs/laravel.log

## 📄 Licence

Propriétaire - LPIM Monastir © 2024

---

## 🎯 Checklist Installation

- [x] Migrations créées (15 tables)
- [x] Models créés (13 models)
- [x] Seeders créés (roles, classes, matières, users)
- [x] Middleware CheckRole créé
- [x] Routes définies (4 groupes)
- [x] Controllers générés (22 controllers)
- [x] Mails créés (3 notifications)
- [x] Views structures créées
- [x] Documentation complète
- [x] Script installation Windows
- [x] SQL export complet

## 🚀 Démarrage Rapide

```bash
# Installation complète en 5 minutes
cd C:\xampp\htdocs\LPIM
install.bat

# OU manuellement
composer install && npm install && npm run build
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

**Accès: http://localhost:8000**

**Login Admin: admin@lpim.tn / password**

---

**Projet créé avec ❤️ pour LPIM Monastir**
