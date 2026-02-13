# LPIM - Lycée Privé International Monastir
## Plateforme de Gestion Scolaire Complète

![Laravel](https://img.shields.io/badge/Laravel-10.x-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)
![License](https://img.shields.io/badge/License-MIT-green)

---

## 📋 Table des Matières

- [Présentation](#présentation)
- [Fonctionnalités](#fonctionnalités)
- [Stack Technique](#stack-technique)
- [Installation](#installation)
- [Configuration](#configuration)
- [Utilisation](#utilisation)
- [Modules](#modules)
- [API](#api)
- [Déploiement](#déploiement)
- [Tests](#tests)
- [Contribution](#contribution)

---

## 🎯 Présentation

**LPIM** est une plateforme web complète et moderne de gestion scolaire développée pour le Lycée Privé International de Monastir. Elle offre une solution professionnelle pour gérer :

- ✅ Utilisateurs (Admin, Professeurs, Élèves, Parents)
- ✅ Classes et matières
- ✅ Notes et absences
- ✅ Cours (upload PDF)
- ✅ Actualités et événements
- ✅ Notifications automatiques par email
- ✅ Génération de bulletins PDF
- ✅ Tableaux de bord statistiques
- ✅ Contrôle d'accès basé sur les rôles (RBAC)

---

## ⚡ Fonctionnalités

### 🔐 Authentification
- Login/Logout sécurisé
- Reset password
- Middleware par rôle
- Protection CSRF

### 👨‍💼 Module Admin
- CRUD complet : Utilisateurs, Classes, Matières, Professeurs, Élèves, Parents
- Gestion des notes et absences
- Publication d'actualités et événements
- Dashboard avec statistiques :
  - Total élèves/professeurs/classes
  - Moyenne générale
  - Charts (Chart.js)
  - Activités récentes

### 👨‍🏫 Module Professeur
- Publier des cours (PDF)
- Ajouter/Modifier/Supprimer des notes
- Marquer les absences par classe
- Consulter les résultats des élèves
- Envoyer des notifications

### 👨‍🎓 Module Élève
- Consulter ses notes par matière
- Voir ses absences (justifiées/non justifiées)
- Télécharger les cours
- Voir les événements et actualités
- Tableau de bord avec moyenne générale

### 👨‍👩‍👧 Module Parent
- Consulter les notes de son enfant
- Voir les absences de son enfant
- Recevoir des notifications par email
- Accéder aux événements et actualités

### 📧 Notifications Email Automatiques
- Nouvelle note ajoutée → Parent
- Absence enregistrée → Parent
- Actualité publiée → Tous les rôles

### 📄 Génération PDF
- Bulletins scolaires avec :
  - Informations élève
  - Notes par matière
  - Moyenne générale
  - Nombre d'absences

---

## 🛠 Stack Technique

| Technologie | Version | Usage |
|------------|---------|-------|
| **Laravel** | 10.x | Framework Backend |
| **PHP** | 8.2+ | Langage serveur |
| **MySQL** | 8.0+ | Base de données |
| **Blade** | - | Template Engine |
| **Bootstrap** | 5.3 | Framework CSS |
| **Chart.js** | 4.x | Graphiques |
| **Laravel Breeze** | - | Authentification |
| **DomPDF** | - | Génération PDF |
| **Vite** | 5.x | Build tool |

---

## 📥 Installation

### Prérequis

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0
- XAMPP/WAMP ou serveur web

### Installation Automatique

```bash
# 1. Cloner le repository
git clone https://github.com/votre-repo/lpim.git
cd lpim

# 2. Lancer le script d'installation automatique
install.bat

# Ou manuellement :
```

### Installation Manuelle

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Installer les dépendances Node.js
npm install

# 3. Copier .env
copy .env.example .env

# 4. Générer la clé d'application
php artisan key:generate

# 5. Configurer .env (voir section Configuration)

# 6. Créer la base de données
mysql -u root -p
CREATE DATABASE lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# 7. Exécuter les migrations et seeders
php artisan migrate:fresh --seed

# 8. Créer le lien symbolique storage
php artisan storage:link

# 9. Build assets
npm run build

# 10. Lancer le serveur
php artisan serve
```

---

## ⚙️ Configuration

### 1. Configuration .env

```env
APP_NAME="LPIM Monastir"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lpim
DB_USERNAME=root
DB_PASSWORD=

# Email (Configuration SMTP Gmail)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@lpim.tn
MAIL_FROM_NAME="LPIM Monastir"
```

### 2. Configuration Email Gmail

1. Activer l'authentification à deux facteurs
2. Générer un mot de passe d'application : https://myaccount.google.com/apppasswords
3. Utiliser ce mot de passe dans `MAIL_PASSWORD`

### 3. Permissions (Linux/Mac)

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 🚀 Utilisation

### Démarrage

```bash
php artisan serve
```

Accéder à : http://localhost:8000

### Comptes de Démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Admin** | admin@lpim.tn | password |
| **Professeur** | prof1@lpim.tn | password |
| **Élève** | eleve1@lpim.tn | password |
| **Parent** | parent1@lpim.tn | password |

### Commandes Utiles

```bash
# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Générer un bulletin PDF
php artisan tinker
> $eleve = App\Models\Eleve::first();
> app(App\Services\PdfService::class)->generateBulletin($eleve);

# Envoyer une notification de test
> app(App\Services\NotificationService::class)->sendNoteNotification(App\Models\Note::first());
```

---

## 📚 Modules

### Module Admin (`/admin/*`)

**Dashboard** : `/admin/dashboard`
- Statistiques globales
- Graphiques (notes/absences)
- Activités récentes

**CRUD** :
- Users : `/admin/users`
- Classes : `/admin/classes`
- Matières : `/admin/matieres`
- Professeurs : `/admin/professeurs`
- Élèves : `/admin/eleves`
- Parents : `/admin/parents`
- Notes : `/admin/notes`
- Absences : `/admin/absences`
- Cours : `/admin/cours`
- Actualités : `/admin/actualites`
- Événements : `/admin/evenements`

### Module Professeur (`/professeur/*`)

- Dashboard : `/professeur/dashboard`
- Mes Classes : `/professeur/classes`
- Notes : `/professeur/notes`
- Absences : `/professeur/absences`
- Cours : `/professeur/cours`

### Module Élève (`/eleve/*`)

- Dashboard : `/eleve/dashboard`
- Mes Notes : `/eleve/notes`
- Mes Absences : `/eleve/absences`
- Cours : `/eleve/cours`
- Événements : `/eleve/evenements`

### Module Parent (`/parent/*`)

- Dashboard : `/parent/dashboard`
- Notes Enfant : `/parent/notes/{eleveId}`
- Absences Enfant : `/parent/absences/{eleveId}`
- Événements : `/parent/evenements`

---

## 🔌 API (Optionnel)

Si vous souhaitez exposer une API REST :

```bash
# Installer Sanctum
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

# Ajouter les routes API dans routes/api.php
```

---

## 🌐 Déploiement

### Déploiement sur VPS (Ubuntu)

```bash
# 1. Cloner le projet
git clone https://github.com/votre-repo/lpim.git /var/www/lpim
cd /var/www/lpim

# 2. Installer dépendances
composer install --optimize-autoloader --no-dev
npm install && npm run build

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 755 storage bootstrap/cache

# 5. Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Configuration Nginx
sudo nano /etc/nginx/sites-available/lpim
```

**Configuration Nginx** :

```nginx
server {
    listen 80;
    server_name lpim.tn www.lpim.tn;
    root /var/www/lpim/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Activer le site
sudo ln -s /etc/nginx/sites-available/lpim /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### SSL avec Let's Encrypt

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d lpim.tn -d www.lpim.tn
```

---

## 🧪 Tests

```bash
# Lancer les tests
php artisan test

# Tests spécifiques
php artisan test --filter=AdminTest
php artisan test --filter=ProfesseurTest

# Coverage
php artisan test --coverage
```

Créer un test :

```bash
php artisan make:test Admin/UserControllerTest
```

---

## 📦 Structure du Projet

```
lpim/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Professeur/
│   │   │   ├── Eleve/
│   │   │   └── ParentSpace/
│   │   ├── Middleware/
│   │   │   └── CheckRole.php
│   │   └── Requests/
│   │       ├── Admin/
│   │       └── Professeur/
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
│   │   └── Evenement.php
│   ├── Policies/
│   │   ├── NotePolicy.php
│   │   ├── AbsencePolicy.php
│   │   └── CoursPolicy.php
│   ├── Services/
│   │   ├── NotificationService.php
│   │   ├── PdfService.php
│   │   └── StatisticsService.php
│   └── Mail/
│       ├── NoteCreated.php
│       ├── AbsenceCreated.php
│       └── ActualitePublished.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── admin/
│       ├── professeur/
│       ├── eleve/
│       ├── parent/
│       ├── components/
│       ├── emails/
│       └── pdf/
├── routes/
│   └── web.php
├── public/
├── storage/
│   └── app/
│       └── public/
│           ├── cours/
│           └── bulletins/
└── tests/
```

---

## 🤝 Contribution

Les contributions sont les bienvenues!

1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

---

## 📝 Licence

Ce projet est sous licence **MIT**. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

## 👥 Auteurs

- **Équipe LPIM** - Développement initial

---

## 📞 Contact

- **Email**: contact@lpim.tn
- **Website**: https://lpim.tn
- **GitHub**: https://github.com/votre-repo/lpim

---

## 🎓 Fonctionnalités Avancées (Roadmap)

- [ ] Chat en temps réel (Laravel Echo + Pusher)
- [ ] Paiement des frais scolaires (Stripe/PayPal)
- [ ] Application mobile (Flutter)
- [ ] Reconnaissance faciale (pour pointage)
- [ ] Système de badges/récompenses
- [ ] Forum étudiant
- [ ] Emploi du temps interactif
- [ ] API REST complète
- [ ] Multi-langue (i18n)
- [ ] Dark mode

---

## 📸 Screenshots

### Login
![Login](docs/screenshots/login.png)

### Admin Dashboard
![Admin Dashboard](docs/screenshots/admin-dashboard.png)

### Notes Management
![Notes](docs/screenshots/notes.png)

### Bulletin PDF
![Bulletin](docs/screenshots/bulletin.png)

---

## 🔧 Dépannage

### Erreur 419 (CSRF Token)

```bash
php artisan cache:clear
php artisan config:clear
```

Vérifier que `@csrf` est présent dans tous les formulaires.

### Erreur 500

Activer le mode debug :

```env
APP_DEBUG=true
```

Vérifier les logs :

```bash
tail -f storage/logs/laravel.log
```

### Emails non envoyés

1. Vérifier configuration SMTP dans `.env`
2. Tester avec Mailtrap.io (développement)
3. Vérifier les logs : `storage/logs/laravel.log`

### Permission denied

```bash
chmod -R 755 storage bootstrap/cache
php artisan storage:link
```

---

## 📚 Documentation Supplémentaire

- [Laravel Documentation](https://laravel.com/docs/10.x)
- [Bootstrap Documentation](https://getbootstrap.com/docs/5.3)
- [Chart.js Documentation](https://www.chartjs.org/docs/latest/)
- [DomPDF Documentation](https://github.com/barryvdh/laravel-dompdf)

---

## ⭐ Remerciements

Merci à tous les contributeurs et à la communauté Laravel!

---

**Made with ❤️ for LPIM Monastir**
