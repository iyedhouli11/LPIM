# LPIM - Lycée Privé International de Monastir

![LPIM Logo](public/build/assets/img/logo.png)

Plateforme de gestion scolaire professionnelle développée avec Laravel 10.

---

## 📋 Description

**LPIM** est une plateforme web complète de gestion scolaire conçue pour le Lycée Privé International de Monastir. Elle permet la gestion des élèves, professeurs, notes, absences, cours et événements avec un système de rôles multi-utilisateurs.

---

## ✨ Fonctionnalités

### 🔐 Authentification
- Connexion / Déconnexion
- Réinitialisation mot de passe
- Gestion de session sécurisée
- Middleware par rôle

### 👥 Rôles utilisateurs

#### **Admin**
- CRUD complet : utilisateurs, classes, matières, professeurs, élèves, parents
- Publication d'actualités et événements
- Gestion des notes et absences
- Dashboard avec statistiques avancées
- Export PDF des bulletins

#### **Professeur**
- Publication de cours (PDF)
- Ajout/modification des notes
- Marquage des absences par classe
- Consultation des résultats élèves
- Envoi de notifications aux parents

#### **Élève**
- Consultation des notes
- Consultation des absences
- Téléchargement des cours
- Vue des événements et actualités

#### **Parent**
- Consultation notes enfant
- Consultation absences enfant
- Vue des événements
- Réception notifications automatiques

---

## 🛠️ Technologies utilisées

### Backend
- **Laravel 10** - Framework PHP
- **MySQL** - Base de données
- **Laravel Breeze** - Authentification
- **DomPDF** - Génération PDF

### Frontend
- **Blade** - Template engine
- **Bootstrap 5** - Framework CSS
- **Bootstrap Icons** - Icônes
- **Chart.js** - Graphiques
- **JavaScript** - Interactions

---

## 📦 Installation

### Prérequis
- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone https://github.com/votre-repo/lpim.git
cd lpim
```

2. **Installation automatique**
```bash
install.bat
```

Ou manuel :

```bash
# Installer dépendances PHP
composer install

# Installer dépendances JavaScript
npm install

# Copier fichier .env
copy .env.example .env

# Générer clé application
php artisan key:generate

# Créer base de données MySQL
# Nom : database_lpim

# Configurer .env
DB_DATABASE=database_lpim
DB_USERNAME=root
DB_PASSWORD=

# Migrer et peupler la base
php artisan migrate --seed

# Créer lien storage
php artisan storage:link

# Compiler assets
npm run build
```

3. **Démarrer le serveur**
```bash
php artisan serve
```

Accéder à : http://localhost:8000

---

## 👤 Comptes de test

| Rôle       | Email              | Mot de passe |
|------------|-------------------|--------------|
| Admin      | admin@lpim.tn     | password     |
| Professeur | prof1@lpim.tn     | password     |
| Élève      | eleve1@lpim.tn    | password     |
| Parent     | parent1@lpim.tn   | password     |

---

## 🎨 Design & Interface

### Branding
- **Logo** : Intégré sur toutes les pages (login, sidebar, PDF)
- **Couleurs** : Bleu (#667eea), Violet (#764ba2)
- **Style** : SaaS moderne, cards arrondies, ombres douces

### Layouts
- **Admin** : Sidebar gris foncé
- **Professeur** : Sidebar vert
- **Élève** : Sidebar bleu
- **Parent** : Sidebar gris

### Composants réutilisables
- `<x-card>` - Cartes conteneurs
- `<x-stat-card>` - Cartes statistiques
- `<x-table>` - Tables responsive
- `<x-badge>` - Badges colorés
- `<x-modal>` - Modales
- `<x-alert>` - Alertes

---

## 📂 Structure du projet

```
LPIM/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Professeur/
│   │   │   ├── Eleve/
│   │   │   └── ParentSpace/
│   │   └── Middleware/
│   │       └── CheckRole.php
│   ├── Models/
│   └── Mail/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── professeur/
│   │   ├── eleve/
│   │   ├── parent/
│   │   ├── auth/
│   │   ├── layouts/
│   │   └── pdf/
│   └── css/
├── routes/
│   └── web.php
├── public/
│   └── build/
│       └── assets/
│           └── img/
│               └── logo.png
└── storage/
    └── app/
        └── public/
            └── cours/
```

---

## 📧 Notifications Email

Configuration SMTP dans `.env` :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lpim.tn
MAIL_FROM_NAME="LPIM"
```

### Notifications automatiques
- ✉️ Nouvelle note ajoutée → Parent
- ✉️ Absence marquée → Parent
- ✉️ Nouvelle actualité → Tous

---

## 📄 Génération PDF

Les bulletins PDF incluent :
- Informations élève
- Notes par matière
- Moyenne générale
- Absences
- Logo LPIM

**Route** : `admin.eleves.bulletin` ou `professeur.eleves.bulletin`

---

## 🔒 Sécurité

- ✅ CSRF Protection
- ✅ Middleware rôle-based
- ✅ Validation formulaires
- ✅ Hash mots de passe
- ✅ Protection XSS
- ✅ SQL Injection protection

---

## 🚀 Déploiement

### Production

1. **Optimiser configuration**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. **Compiler assets production**
```bash
npm run build
```

3. **Configurer .env**
```env
APP_ENV=production
APP_DEBUG=false
```

4. **Permissions**
```bash
chmod -R 775 storage bootstrap/cache
```

---

## 📝 Routes principales

### Admin
- `/admin/dashboard` - Dashboard
- `/admin/users` - Gestion utilisateurs
- `/admin/classes` - Gestion classes
- `/admin/matieres` - Gestion matières
- `/admin/professeurs` - Gestion professeurs
- `/admin/eleves` - Gestion élèves

### Professeur
- `/professeur/dashboard` - Dashboard
- `/professeur/notes` - Gestion notes
- `/professeur/absences` - Gestion absences
- `/professeur/cours` - Upload cours

### Élève
- `/eleve/dashboard` - Dashboard
- `/eleve/notes` - Mes notes
- `/eleve/absences` - Mes absences
- `/eleve/cours` - Télécharger cours

### Parent
- `/parent/dashboard` - Dashboard
- `/parent/notes` - Notes enfant
- `/parent/absences` - Absences enfant

---

## 🧪 Tests

```bash
# Tests unitaires
php artisan test

# Tests fonctionnels
php artisan test --filter=FeatureTest
```

---

## 📞 Support

Pour toute question ou problème :

- **Email** : support@lpim.tn
- **Site** : https://lpim.tn

---

## 📜 Licence

Ce projet est sous licence MIT.

---

## 👨‍💻 Développement

**Développé par** : Équipe LPIM  
**Version** : 1.0.0  
**Date** : 2026

---

## 🌟 Captures d'écran

### Login
![Login Page](docs/screenshots/login.png)

### Dashboard Admin
![Admin Dashboard](docs/screenshots/admin-dashboard.png)

### Dashboard Professeur
![Professeur Dashboard](docs/screenshots/prof-dashboard.png)

### Dashboard Élève
![Eleve Dashboard](docs/screenshots/eleve-dashboard.png)

---

**Made with ❤️ for LPIM - Monastir**
