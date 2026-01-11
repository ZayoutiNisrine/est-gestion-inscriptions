-- --------------------------------------------------------
-- Base de données : `gestion_inscriptions_est`
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `gestion_inscriptions_est`
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `gestion_inscriptions_est`;

-- --------------------------------------------------------
-- Table `etudiants`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `etudiants` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `cne` VARCHAR(20) UNIQUE NOT NULL,
  `nom` VARCHAR(50) NOT NULL,
  `prenom` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `mot_de_passe` VARCHAR(255) NOT NULL,
  `date_naissance` DATE NOT NULL,
  `lieu_naissance` VARCHAR(100) NOT NULL,
  `adresse` TEXT NOT NULL,
  `telephone` VARCHAR(15) NOT NULL,
  `filiere` ENUM('GI', 'GE', 'GM', 'GC') NOT NULL,
  `niveau` ENUM('1CP', '2CP', '1CS', '2CS', '3CS') NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `date_modification` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table `administrateurs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `administrateurs` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nom_complet` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `mot_de_passe` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'admin') DEFAULT 'admin',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table `inscriptions`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inscriptions` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `etudiant_id` INT NOT NULL,
  `annee_universitaire` VARCHAR(9) NOT NULL, -- Ex: 2025/2026
  `type` ENUM('inscription', 'reinscription') NOT NULL,
  `date_demande` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `statut` ENUM('en_attente', 'validee', 'refusee') DEFAULT 'en_attente',
  `filiere_demandee` ENUM('GI', 'GE', 'GM', 'GC') NOT NULL,
  `niveau_demande` ENUM('1CP', '2CP', '1CS', '2CS', '3CS') NOT NULL,
  `frais_inscription` DECIMAL(10,2) DEFAULT 0.00,
  `frais_payes` DECIMAL(10,2) DEFAULT 0.00,
  `date_paiement` DATE DEFAULT NULL,
  `mode_paiement` ENUM('especes', 'cheque', 'virement') DEFAULT NULL,
  `documents` TEXT DEFAULT NULL, -- JSON des documents uploadés
  `admin_validateur_id` INT DEFAULT NULL,
  `date_validation` DATETIME DEFAULT NULL,
  `motif_refus` TEXT DEFAULT NULL,
  
  FOREIGN KEY (`etudiant_id`) REFERENCES `etudiants`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`admin_validateur_id`) REFERENCES `administrateurs`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table `documents_requis`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `documents_requis` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `obligatoire` BOOLEAN DEFAULT TRUE,
  `type` ENUM('inscription', 'reinscription', 'les_deux') DEFAULT 'les_deux'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Insertion des données initiales
-- --------------------------------------------------------
INSERT INTO `administrateurs` (`nom_complet`, `email`, `mot_de_passe`, `role`) 
VALUES 
('Administrateur Principal', 'admin@est.ma', '$2y$10$YourHashedPasswordHere', 'super_admin');

INSERT INTO `documents_requis` (`nom`, `description`, `obligatoire`, `type`) VALUES
('Relevé de notes', 'Relevé de notes de l\'année précédente', 1, 'reinscription'),
('Attestation de réussite', 'Attestation de réussite au diplôme précédent', 1, 'inscription'),
('Copie CIN', 'Copie de la carte d\'identité nationale', 1, 'les_deux'),
('Photo d\'identité', 'Photo d\'identité récente', 1, 'les_deux'),
('Certificat de scolarité', 'Certificat de scolarité de l\'année précédente', 0, 'reinscription');

-- Création des index pour optimiser les performances
CREATE INDEX idx_etudiant_email ON `etudiants`(`email`);
CREATE INDEX idx_inscription_statut ON `inscriptions`(`statut`);
CREATE INDEX idx_inscription_annee ON `inscriptions`(`annee_universitaire`);