-- Script SQL pour LPIM - Lycée Privé International Monastir
-- Base de données complète

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS lpim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lpim;

-- Table: roles
CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer les rôles
INSERT INTO `roles` (`name`, `slug`, `created_at`, `updated_at`) VALUES
('Administrateur', 'admin', NOW(), NOW()),
('Professeur', 'professeur', NOW(), NOW()),
('Élève', 'eleve', NOW(), NOW()),
('Parent', 'parent', NOW(), NOW());

-- Table: users
CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: classes
CREATE TABLE `classes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `capacity` int NOT NULL DEFAULT '30',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer les classes
INSERT INTO `classes` (`name`, `level`, `capacity`, `created_at`, `updated_at`) VALUES
('1ère Année', 'Secondaire', 30, NOW(), NOW()),
('2ème Année Sciences', 'Secondaire', 30, NOW(), NOW()),
('3ème Année Mathématiques', 'Secondaire', 25, NOW(), NOW()),
('3ème Année Sciences Expérimentales', 'Secondaire', 25, NOW(), NOW()),
('4ème Année Mathématiques', 'Secondaire', 25, NOW(), NOW()),
('4ème Année Sciences Expérimentales', 'Secondaire', 25, NOW(), NOW());

-- Table: matieres
CREATE TABLE `matieres` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `coefficient` int NOT NULL DEFAULT '1',
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matieres_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer les matières
INSERT INTO `matieres` (`name`, `code`, `coefficient`, `description`, `created_at`, `updated_at`) VALUES
('Mathématiques', 'MATH', 4, 'Mathématiques générales', NOW(), NOW()),
('Physique', 'PHYS', 3, 'Physique et chimie', NOW(), NOW()),
('Sciences SVT', 'SVT', 3, 'Sciences de la vie et de la terre', NOW(), NOW()),
('Français', 'FR', 2, 'Langue française', NOW(), NOW()),
('Arabe', 'AR', 2, 'Langue arabe', NOW(), NOW()),
('Anglais', 'EN', 2, 'Langue anglaise', NOW(), NOW()),
('Informatique', 'INFO', 2, 'Informatique et programmation', NOW(), NOW()),
('Histoire-Géographie', 'HG', 2, 'Histoire et géographie', NOW(), NOW()),
('Philosophie', 'PHILO', 2, 'Philosophie', NOW(), NOW()),
('Sport', 'SPORT', 1, 'Éducation physique', NOW(), NOW());

-- Table: professeurs
CREATE TABLE `professeurs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `specialite` varchar(255) NOT NULL,
  `date_embauche` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `professeurs_user_id_foreign` (`user_id`),
  CONSTRAINT `professeurs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: parents
CREATE TABLE `parents` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `profession` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parents_user_id_foreign` (`user_id`),
  CONSTRAINT `parents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: eleves
CREATE TABLE `eleves` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `classe_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `matricule` varchar(255) NOT NULL,
  `date_naissance` date NOT NULL,
  `lieu_naissance` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `eleves_matricule_unique` (`matricule`),
  KEY `eleves_user_id_foreign` (`user_id`),
  KEY `eleves_classe_id_foreign` (`classe_id`),
  KEY `eleves_parent_id_foreign` (`parent_id`),
  CONSTRAINT `eleves_classe_id_foreign` FOREIGN KEY (`classe_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `eleves_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `eleves_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: matiere_professeur
CREATE TABLE `matiere_professeur` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `professeur_id` bigint UNSIGNED NOT NULL,
  `matiere_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `matiere_professeur_professeur_id_foreign` (`professeur_id`),
  KEY `matiere_professeur_matiere_id_foreign` (`matiere_id`),
  CONSTRAINT `matiere_professeur_matiere_id_foreign` FOREIGN KEY (`matiere_id`) REFERENCES `matieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `matiere_professeur_professeur_id_foreign` FOREIGN KEY (`professeur_id`) REFERENCES `professeurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: classe_matiere
CREATE TABLE `classe_matiere` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `classe_id` bigint UNSIGNED NOT NULL,
  `matiere_id` bigint UNSIGNED NOT NULL,
  `professeur_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `classe_matiere_classe_id_foreign` (`classe_id`),
  KEY `classe_matiere_matiere_id_foreign` (`matiere_id`),
  KEY `classe_matiere_professeur_id_foreign` (`professeur_id`),
  CONSTRAINT `classe_matiere_classe_id_foreign` FOREIGN KEY (`classe_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `classe_matiere_matiere_id_foreign` FOREIGN KEY (`matiere_id`) REFERENCES `matieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `classe_matiere_professeur_id_foreign` FOREIGN KEY (`professeur_id`) REFERENCES `professeurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: notes
CREATE TABLE `notes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `eleve_id` bigint UNSIGNED NOT NULL,
  `matiere_id` bigint UNSIGNED NOT NULL,
  `professeur_id` bigint UNSIGNED NOT NULL,
  `note` decimal(5,2) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'devoir',
  `semestre` varchar(255) NOT NULL DEFAULT '1',
  `remarque` text,
  `date_evaluation` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notes_eleve_id_foreign` (`eleve_id`),
  KEY `notes_matiere_id_foreign` (`matiere_id`),
  KEY `notes_professeur_id_foreign` (`professeur_id`),
  CONSTRAINT `notes_eleve_id_foreign` FOREIGN KEY (`eleve_id`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notes_matiere_id_foreign` FOREIGN KEY (`matiere_id`) REFERENCES `matieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notes_professeur_id_foreign` FOREIGN KEY (`professeur_id`) REFERENCES `professeurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: absences
CREATE TABLE `absences` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `eleve_id` bigint UNSIGNED NOT NULL,
  `matiere_id` bigint UNSIGNED NOT NULL,
  `professeur_id` bigint UNSIGNED NOT NULL,
  `date_absence` date NOT NULL,
  `type` enum('justifiee','non_justifiee') NOT NULL DEFAULT 'non_justifiee',
  `motif` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `absences_eleve_id_foreign` (`eleve_id`),
  KEY `absences_matiere_id_foreign` (`matiere_id`),
  KEY `absences_professeur_id_foreign` (`professeur_id`),
  CONSTRAINT `absences_eleve_id_foreign` FOREIGN KEY (`eleve_id`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `absences_matiere_id_foreign` FOREIGN KEY (`matiere_id`) REFERENCES `matieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `absences_professeur_id_foreign` FOREIGN KEY (`professeur_id`) REFERENCES `professeurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: cours
CREATE TABLE `cours` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `professeur_id` bigint UNSIGNED NOT NULL,
  `matiere_id` bigint UNSIGNED NOT NULL,
  `classe_id` bigint UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text,
  `fichier` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cours_professeur_id_foreign` (`professeur_id`),
  KEY `cours_matiere_id_foreign` (`matiere_id`),
  KEY `cours_classe_id_foreign` (`classe_id`),
  CONSTRAINT `cours_classe_id_foreign` FOREIGN KEY (`classe_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cours_matiere_id_foreign` FOREIGN KEY (`matiere_id`) REFERENCES `matieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cours_professeur_id_foreign` FOREIGN KEY (`professeur_id`) REFERENCES `professeurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: actualites
CREATE TABLE `actualites` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `actualites_user_id_foreign` (`user_id`),
  CONSTRAINT `actualites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: evenements
CREATE TABLE `evenements` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `evenements_user_id_foreign` (`user_id`),
  CONSTRAINT `evenements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: notifications
CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de test: Utilisateurs
-- Admin (password: password - hash bcrypt)
INSERT INTO `users` (`name`, `email`, `password`, `role_id`, `phone`, `address`, `created_at`, `updated_at`) VALUES
('Administrateur LPIM', 'admin@lpim.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, '73500000', 'Monastir, Tunisie', NOW(), NOW()),
('Ahmed Ben Ali', 'prof1@lpim.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, '73500001', 'Monastir', NOW(), NOW()),
('Fatma Hadj', 'prof2@lpim.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, '73500002', 'Monastir', NOW(), NOW()),
('Mohamed Trabelsi', 'parent1@lpim.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, '73500003', 'Monastir', NOW(), NOW()),
('Yasmine Trabelsi', 'eleve1@lpim.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, '73500004', 'Monastir', NOW(), NOW());

-- Professeurs
INSERT INTO `professeurs` (`user_id`, `specialite`, `date_embauche`, `created_at`, `updated_at`) VALUES
(2, 'Mathématiques', '2020-09-01', NOW(), NOW()),
(3, 'Physique', '2019-09-01', NOW(), NOW());

-- Parents
INSERT INTO `parents` (`user_id`, `profession`, `created_at`, `updated_at`) VALUES
(4, 'Ingénieur', NOW(), NOW());

-- Élèves
INSERT INTO `eleves` (`user_id`, `classe_id`, `parent_id`, `matricule`, `date_naissance`, `lieu_naissance`, `created_at`, `updated_at`) VALUES
(5, 1, 1, 'LPIM2024001', '2008-05-15', 'Monastir', NOW(), NOW());
