# 🎓 LPIM - Plateforme de Gestion Scolaire

<div align="center">

![LPIM Logo](public/build/assets/img/logo.png)

**Plateforme web complète et professionnelle pour la gestion scolaire**

**Lycée Privé International de Monastir**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)](https://www.mysql.com)

</div>

---

## 📋 Table des Matières

- [Présentation](#-présentation)
- [Stack Technique](#-stack-technique)
- [Installation](#-installation)
- [Comptes de Test](#-comptes-de-test)
- [Modules](#-modules)
- [Fonctionnalités](#-fonctionnalités)
- [Architecture](#-architecture)
- [Documentation](#-documentation)
- [Nettoyage](#-nettoyage)
- [Contact](#-contact)

---

## 🎯 Présentation

LPIM est une **plateforme de gestion scolaire moderne** développée avec Laravel 10 et Bootstrap 5. Elle permet de digitaliser l'ensemble des processus académiques et administratifs d'un établissement scolaire.

### Objectifs du Projet

✅ **Digitalisation complète** des processus manuels  
✅ **Automatisation** des calculs et notifications  
✅ **Centralisation** des données dans une base unique  
✅ **Communication** facilitée entre tous les acteurs  
✅ **Accessibilité** 24/7 via interface web responsive  
✅ **Sécurité** des données scolaires (RBAC, CSRF, Policies)

---

## 🛠 Stack Technique

| Couche | Technologie | Version | Description |
|--------|-------------|---------|-------------|
| **Backend** | Laravel | 10.x | Framework PHP MVC |
| **Frontend** | Blade + Bootstrap | 5.3 | Templates + UI moderne |
| **Database** | MySQL | 8.0+ | Base de données relationnelle |
| **Auth** | Laravel Breeze | - | Système d'authentification |
| **PDF** | DomPDF | 2.0 | Génération bulletins PDF |
| **Charts** | Chart.js | 4.x | Graphiques statistiques |
| **Mail** | Laravel Mail | - | Notifications email SMTP |
| **Icons** | Bootstrap Icons | 1.11 | Icônes vectorielles |
| **Build** | Vite | 5.x | Compilation assets |

---

## 🚀 Installation

### Prérequis

- **PHP** 8.2+
- **Composer** 2.x
- **MySQL** 8.0+
- **Node.js** 18+ avec npm
- **XAMPP/WAMP** (ou serveur Apache/Nginx)

### Installation Automatique (Recommandé)

```bash
# Lancer le script d'installation complet
install.bat
```

Le script exécute automatiquement :
1. Installation dépendances Composer
2. Installation Laravel Breeze
3. Installation dépendances npm
4. Build assets (Vite)
5. Génération controllers
6. Génération Mailables
7. Migrations base de données
8. Seeders (données de test)
9. Lien symbolique storage
10. Nettoyage cache

### Installation Manuelle

```bash
# 1. Cloner le projet
git clone https://github.com/lpim/platform.git
cd platform

# 2. Installer les dépendances
composer install
npm install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Configurer .env (DB_*, MAIL_*)

# 5. Créer la base de données
mysql -u root -p -e "CREATE DATABASE lpim_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Migrations et seeders
php artisan migrate:fresh --seed

# 7. Lien symbolique
php artisan storage:link

# 8. Build assets
npm run build

# 9. Démarrer le serveur
php artisan serve
```

Accéder à : **http://localhost:8000**

---

## 👥 Comptes de Test

| Rôle        | Email              | Mot de passe | Accès |
|-------------|-------------------|--------------|-------|
| **Admin**       | admin@lpim.tn     | password     | Gestion complète du système |
| **Professeur**  | prof1@lpim.tn     | password     | Notes, Absences, Cours |
| **Élève**       | eleve1@lpim.tn    | password     | Consultation personnelle |
| **Parent**      | parent1@lpim.tn   | password     | Suivi de l'enfant |

---

## 📦 Modules

### 🔐 Module Authentification
- Login sécurisé avec validation CSRF
- Logout
- Reset password par email
- Middleware de contrôle d'accès par rôle

### 🛡 Module Admin
**Dashboard avec statistiques globales :**
- Total élèves, professeurs, classes
- Moyenne générale de l'établissement
- Graphiques Chart.js (notes par classe, absences par mois)
- Dernières activités et événements

**CRUD Complets :**
- ✅ Utilisateurs (tous rôles)
- ✅ Classes
- ✅ Matières
- ✅ Professeurs
- ✅ Élèves
- ✅ Parents
- ✅ Notes
- ✅ Absences
- ✅ Cours (upload PDF)
- ✅ Actualités
- ✅ Événements

### 👨‍🏫 Module Professeur
**Dashboard personnalisé :**
- Classes assignées
- Total élèves
- Notes ajoutées ce mois
- Absences marquées ce mois

**Fonctionnalités :**
- ✅ Ajout/modification/suppression de notes
- ✅ Marquage des absences par classe (checkbox multiple)
- ✅ Upload de cours (PDF, drag & drop)
- ✅ Consultation des résultats des élèves
- ✅ Envoi automatique de notifications par email

### 🎓 Module Élève
**Dashboard étudiant :**
- Moyenne générale (toutes matières)
- Nombre d'absences
- Dernières notes ajoutées
- Prochains événements

**Fonctionnalités :**
- ✅ Consultation des notes (badges colorés selon la note)
- ✅ Consultation des absences (justifiées/non justifiées)
- ✅ Téléchargement des cours (PDF)
- ✅ Visualisation des événements et actualités

### 👨‍👩‍👧 Module Parent
**Dashboard parent multi-enfants :**
- Sélection de l'enfant
- Moyenne de l'enfant
- Absences de l'enfant
- Dernières notes
- Événements à venir

**Fonctionnalités :**
- ✅ Consultation des notes de chaque enfant
- ✅ Consultation des absences de chaque enfant
- ✅ Réception automatique de notifications par email
- ✅ Téléchargement des bulletins PDF

---

## ⚡ Fonctionnalités

### 🔔 Notifications Email Automatiques
- **Nouvelle note ajoutée** → Email au parent
- **Absence marquée** → Email au parent
- **Actualité publiée** → Email à tous les utilisateurs
- **Cours publié** → Email aux élèves de la classe

### 📄 Génération de Bulletins PDF
- Logo LPIM en en-tête
- Informations élève (nom, matricule, classe)
- Tableau des notes par matière
- Moyenne générale
- Nombre d'absences
- Téléchargement PDF

### 📊 Graphiques Chart.js
- **Bar Chart** : Moyenne des notes par classe
- **Line Chart** : Évolution des absences par mois
- Responsive et interactifs

### 🎨 Design Moderne SaaS
- Sidebar fixe et collapsible (mobile)
- Top navbar avec dropdown utilisateur
- Cards avec ombres et coins arrondis
- Tables avec hover et pagination
- Modals Bootstrap pour confirmations
- Badges colorés pour statuts
- Composants Blade réutilisables

### 🔒 Sécurité
- **Middleware CheckRole** : Protection des routes par rôle
- **Policies** : Autorisations granulaires (NotePolicy, AbsencePolicy, etc.)
- **CSRF Protection** : Token sur tous les formulaires
- **Form Requests** : Validation stricte des données
- **Password Hashing** : Bcrypt
- **SQL Injection** : Protection par Eloquent ORM
- **XSS Protection** : Blade escape automatique

### 📱 Responsive Design
- Sidebar collapsible sur mobile
- Tables scrollables horizontalement
- Cards stack verticalement
- Boutons full-width sur petits écrans
- Breakpoints Bootstrap optimisés

---

## 🏗 Architecture

### Pattern MVC Laravel

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          (12 controllers)
│   │   ├── Professeur/     (4 controllers)
│   │   ├── Eleve/          (6 controllers)
│   │   └── ParentSpace/    (2 controllers)
│   ├── Middleware/
│   │   └── CheckRole.php
│   ├── Requests/
│   │   ├── StoreUserRequest.php
│   │   ├── StoreNoteRequest.php
│   │   └── ...
│   └── Policies/
│       ├── NotePolicy.php
│       ├── AbsencePolicy.php
│       └── CoursPolicy.php
├── Models/              (13 modèles Eloquent)
│   ├── User.php
│   ├── Role.php
│   ├── Classe.php
│   ├── Matiere.php
│   ├── Professeur.php
│   ├── Eleve.php
│   ├── ParentModel.php
│   ├── Note.php
│   ├── Absence.php
│   ├── Cours.php
│   ├── Actualite.php
│   ├── Evenement.php
│   └── Notification.php
├── Mail/
│   ├── NoteCreated.php
│   ├── AbsenceCreated.php
│   └── ActualitePublished.php
└── Services/
    ├── BulletinService.php
    └── NotificationService.php
```

### Base de Données (15 Tables)

| Table | Description |
|-------|-------------|
| `users` | Utilisateurs (admin, prof, élève, parent) |
| `roles` | Rôles système |
| `classes` | Classes (1ère A, Terminal B, etc.) |
| `matieres` | Matières (Math, Physique, etc.) |
| `professeurs` | Professeurs |
| `parents` | Parents |
| `eleves` | Élèves |
| `notes` | Notes scolaires |
| `absences` | Absences élèves |
| `cours` | Cours (fichiers PDF) |
| `actualites` | Actualités publiées |
| `evenements` | Événements scolaires |
| `notifications` | Notifications système |
| `matiere_professeur` | Pivot matières-professeurs |
| `classe_matiere` | Pivot classes-matières |

**Relations Eloquent :**
- One-to-Many : User → Notes, Classe → Eleves, Parent → Eleves
- Many-to-Many : Professeur ↔ Matiere, Classe ↔ Matiere
- Contraintes d'intégrité référentielle avec `onDelete('cascade')`

---

## 📚 Documentation

### Rapport Technique Complet

Voir **`RAPPORT-LPIM-FINAL.tex`** pour :
- Architecture détaillée
- Schéma de la base de données
- Code source des modèles, controllers, vues
- Guide d'installation étape par étape
- Tests fonctionnels
- Perspectives d'évolution

### Compiler le Rapport PDF

```bash
# Avec pdflatex (TeX Live ou MiKTeX)
pdflatex RAPPORT-LPIM-FINAL.tex
pdflatex RAPPORT-LPIM-FINAL.tex  # 2x pour générer la TOC
```

---

## 🧹 Nettoyage

Pour supprimer les fichiers temporaires et obsolètes :

```bash
cleanup-project.bat
```

**Le script supprime :**
- Anciens rapports LaTeX obsolètes
- Fichiers README temporaires
- Scripts batch inutilisés
- Logs et fichiers temporaires
- Cache Laravel

**Fichiers conservés :**
- ✅ `README.md` (ce fichier)
- ✅ `RAPPORT-LPIM-FINAL.tex` (rapport final)
- ✅ `install.bat` (installation)
- ✅ `cleanup-project.bat` (nettoyage)
- ✅ `database_lpim.sql` (dump SQL)
- ✅ Tous les fichiers source

---

## 📞 Contact

**Lycée Privé International de Monastir (LPIM)**

- 📧 Email: contact@lpim.tn
- 🌐 Site web: www.lpim.tn
- 📍 Adresse: Monastir, Tunisie

---

## 📝 Licence

Ce projet est développé pour le **Lycée Privé International de Monastir**.

Tous droits réservés © 2026 LPIM

---

<div align="center">

**Développé avec ❤️ par l'équipe LPIM**

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

</div>
