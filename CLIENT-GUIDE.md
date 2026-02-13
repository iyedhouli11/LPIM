# 🎓 LPIM - Lycée Privé International de Monastir
## Plateforme de Gestion Scolaire

---

## 📋 POUR LE CLIENT

### Documents à Consulter

1. **CAHIER-DES-CHARGES-LPIM.pdf**
   - Document principal pour comprendre le projet
   - Toutes les fonctionnalités détaillées
   - Architecture et design
   - Planning et livrables

2. **Guide d'Installation**
   - Voir section ci-dessous
   - Installation en 1 clic avec `install.bat`

3. **Comptes de Test**
   - Voir section ci-dessous
   - 4 comptes pré-créés pour tester

---

## ⚡ Installation Rapide

### Prérequis
- XAMPP installé (Apache + MySQL + PHP 8.1+)
- Composer installé
- Node.js installé

### Installation en 1 Clic
```bash
Double-cliquer sur: install.bat
```

Attendez 2-3 minutes, l'installation se fait automatiquement.

### Démarrage
```bash
php artisan serve
```

Puis ouvrir dans le navigateur:
```
http://localhost:8000
```

---

## 👥 Comptes de Démonstration

### Administrateur
- **Email**: admin@lpim.tn
- **Mot de passe**: password
- **Accès**: Gestion complète de la plateforme

### Professeur
- **Email**: prof1@lpim.tn
- **Mot de passe**: password
- **Accès**: Ajout notes, absences, cours

### Élève
- **Email**: eleve1@lpim.tn
- **Mot de passe**: password
- **Accès**: Consultation notes, absences, cours

### Parent
- **Email**: parent1@lpim.tn
- **Mot de passe**: password
- **Accès**: Suivi de l'enfant

---

## 🎯 Fonctionnalités Principales

### ✅ Espace Administrateur
- Gestion des utilisateurs (professeurs, élèves, parents)
- Gestion des classes et matières
- Statistiques et tableaux de bord
- Publication d'actualités et événements
- Contrôle total de la plateforme

### ✅ Espace Professeur
- Saisie des notes des élèves
- Marquage des absences
- Publication de cours (fichiers PDF)
- Consultation des résultats de ses classes
- Notifications automatiques aux parents

### ✅ Espace Élève
- Consultation de ses notes
- Consultation de ses absences
- Téléchargement des cours
- Consultation des événements
- Consultation des actualités

### ✅ Espace Parent
- Suivi des notes de l'enfant
- Suivi des absences de l'enfant
- Réception de notifications par email
- Téléchargement du bulletin scolaire PDF
- Consultation des événements

---

## 📧 Notifications Automatiques

Le système envoie automatiquement des emails aux parents pour:
- ✅ Nouvelle note ajoutée
- ✅ Absence marquée
- ✅ Actualité publiée

### Configuration Email
Modifier le fichier `.env`:
```
MAIL_HOST=votre-serveur-smtp
MAIL_USERNAME=votre-email
MAIL_PASSWORD=votre-mot-de-passe
```

---

## 📄 Bulletins PDF

Les bulletins scolaires peuvent être générés en PDF:
- Logo LPIM
- Informations élève
- Notes par matière
- Moyennes
- Absences
- Téléchargement direct

---

## 📱 Interface Moderne

### Design Professionnel
- Interface moderne type SaaS
- Responsive (fonctionne sur ordinateur, tablette, mobile)
- Navigation intuitive
- Tableaux de bord clairs
- Graphiques interactifs

### Navigation
- Sidebar fixe avec menu principal
- Top navbar avec profil utilisateur
- Fil d'ariane (breadcrumb)
- Boutons d'action rapides

---

## 🔐 Sécurité

- ✅ Connexion sécurisée
- ✅ Contrôle d'accès par rôle
- ✅ Protection des données
- ✅ Mots de passe cryptés
- ✅ Upload de fichiers sécurisé
- ✅ Protection contre les attaques

---

## 🎨 Modules Détaillés

### 1. Gestion des Utilisateurs
- Création de comptes (admin, prof, élève, parent)
- Modification des informations
- Désactivation de comptes
- Recherche et filtrage

### 2. Gestion des Classes
- Création de classes
- Attribution des matières
- Liste des élèves par classe
- Statistiques par classe

### 3. Gestion des Matières
- Ajout de matières
- Coefficient de chaque matière
- Attribution aux professeurs
- Attribution aux classes

### 4. Gestion des Notes
- Saisie par le professeur
- Types d'évaluation (devoir, examen, contrôle)
- Calcul automatique des moyennes
- Notification automatique au parent

### 5. Gestion des Absences
- Marquage par le professeur
- Justification possible
- Compteur d'absences
- Notification automatique au parent

### 6. Gestion des Cours
- Upload de fichiers PDF
- Organisation par matière et classe
- Téléchargement par les élèves
- Modification/suppression

### 7. Actualités
- Publication par l'administration
- Image d'illustration
- Visibilité ciblée
- Notification par email

### 8. Événements
- Création d'événements
- Date de début et fin
- Type d'événement (sportif, culturel, etc.)
- Calendrier des événements

---

## 📊 Statistiques et Rapports

### Dashboard Administrateur
- Nombre total d'élèves
- Nombre de professeurs
- Nombre de classes
- Moyenne générale de l'établissement
- Graphique: Moyenne par classe
- Graphique: Absences par mois

### Dashboard Professeur
- Nombre de classes assignées
- Nombre d'élèves
- Notes ajoutées ce mois
- Absences marquées ce mois

### Dashboard Élève
- Moyenne générale
- Nombre d'absences
- Dernières notes
- Prochains événements

### Dashboard Parent
- Moyenne de l'enfant
- Nombre d'absences de l'enfant
- Dernières notes de l'enfant
- Prochains événements

---

## 🖥️ Compatibilité

### Navigateurs Supportés
- ✅ Google Chrome (recommandé)
- ✅ Mozilla Firefox
- ✅ Microsoft Edge
- ✅ Safari

### Appareils
- ✅ Ordinateurs (Windows, macOS, Linux)
- ✅ Tablettes (iPad, Android)
- ✅ Smartphones (iOS, Android)

---

## 📞 Support et Assistance

### En cas de problème

1. **Consulter la documentation**
   - README.md (technique)
   - CAHIER-DES-CHARGES-LPIM.pdf (fonctionnel)

2. **Vérifier les prérequis**
   - PHP 8.1+
   - MySQL 8.0
   - Composer
   - Node.js

3. **Réinstaller**
   ```bash
   cleanup-project.bat
   install.bat
   ```

### Contact Support
- **Email**: support@lpim.tn
- **Documentation**: Voir fichiers livrés

---

## 🎓 Formation Utilisateurs

### Formation Administrateurs (Recommandée)
Durée: 4 heures
- Prise en main interface admin
- Gestion des utilisateurs
- Gestion classes/matières
- Publication actualités/événements
- Génération rapports

### Formation Professeurs (Recommandée)
Durée: 2 heures
- Connexion et navigation
- Saisie des notes
- Marquage absences
- Publication de cours

---

## ✨ Points Forts de la Plateforme

1. **Interface Moderne**: Design SaaS professionnel
2. **Facile à Utiliser**: Navigation intuitive
3. **Notifications Automatiques**: Gain de temps
4. **Bulletins PDF**: Génération automatique
5. **Responsive**: Fonctionne partout
6. **Sécurisé**: Protection des données
7. **Complet**: Tous les besoins couverts
8. **Performant**: Rapide et fluide

---

## 📦 Fichiers Livrés

```
LPIM/
├── CAHIER-DES-CHARGES-LPIM.tex    # Cahier des charges LaTeX
├── CAHIER-DES-CHARGES-LPIM.pdf    # Cahier des charges PDF (à compiler)
├── database_lpim.sql              # Base de données SQL
├── README.md                       # Documentation technique
├── DOCUMENTATION-COMPLETE.md       # Documentation complète
├── CLIENT-GUIDE.md                # CE FICHIER - Guide client
├── install.bat                    # Installation automatique
├── app/                           # Code source Laravel
├── resources/                     # Vues Blade
├── database/                      # Migrations et seeders
└── public/                        # Fichiers publics
```

---

## 🚀 Prêt à l'Emploi

La plateforme LPIM est maintenant **100% fonctionnelle** et **prête à être utilisée**.

Tous les modules sont implémentés, testés et documentés.

**Bonne utilisation !** 🎉

---

**Version**: 1.0.0  
**Date**: Février 2026  
**Développé pour**: LPIM - Lycée Privé International de Monastir

