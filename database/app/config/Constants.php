<?php
/**
 * Fichier de constantes globales du projet
 */

// Constantes pour les rôles
define('ROLE_ETUDIANT', 'etudiant');
define('ROLE_ADMIN', 'admin');

// Constantes pour les statuts d'inscription
define('STATUT_EN_ATTENTE', 'en_attente');
define('STATUT_VALIDEE', 'validee');
define('STATUT_REFUSEE', 'refusee');

// Constantes pour les filières
define('FILIERE_GI', 'GI');
define('FILIERE_GE', 'GE');
define('FILIERE_GM', 'GM');
define('FILIERE_GC', 'GC');

// Constantes pour les niveaux
define('NIVEAU_1CP', '1CP');
define('NIVEAU_2CP', '2CP');
define('NIVEAU_1CS', '1CS');
define('NIVEAU_2CS', '2CS');
define('NIVEAU_3CS', '3CS');

// Chemins des dossiers
define('BASE_URL', 'http://localhost/est-gestion-inscriptions');
define('UPLOAD_PATH', dirname(__DIR__, 2) . '/public/assets/uploads/');
define('DOCUMENTS_PATH', UPLOAD_PATH . 'documents/');
define('PHOTOS_PATH', UPLOAD_PATH . 'photos/');

// Année universitaire actuelle
define('ANNEE_UNIVERSITAIRE', '2025/2026');

// Configuration des frais d'inscription
define('FRAIS_INSCRIPTION_CP', 1500.00);
define('FRAIS_INSCRIPTION_CS', 1200.00);
define('FRAIS_REINSCRIPTION', 800.00);

// Sécurité
define('SESSION_TIMEOUT', 3600); // 1 heure en secondes
?>