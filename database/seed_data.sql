-- Données initiales pour la base de données

USE gestion_inscriptions_est;

-- Administrateur par défaut (mot de passe: admin123)
INSERT INTO administrateurs (nom_complet, email, mot_de_passe, role) 
VALUES 
('Administrateur Principal', 'admin@est.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Documents requis
INSERT INTO documents_requis (nom, description, obligatoire, type) VALUES
('Relevé de notes du baccalauréat', 'Relevé de notes original du baccalauréat', 1, 'inscription'),
('Copie certifiée du baccalauréat', 'Copie certifiée conforme du diplôme du baccalauréat', 1, 'inscription'),
('Relevé de notes de l\'année précédente', 'Relevé de notes de l\'année universitaire précédente', 1, 'reinscription'),
('Copie de la CIN', 'Copie de la carte d\'identité nationale', 1, 'les_deux'),
('Photo d\'identité', 'Photo d\'identité récente (format passeport)', 1, 'les_deux'),
('Attestation de scolarité', 'Attestation de scolarité de l\'année précédente', 1, 'reinscription'),
('Certificat médical', 'Certificat médical de moins de 3 mois', 0, 'les_deux');

-- Étudiants de test (mot de passe: etudiant123)
INSERT INTO etudiants (cne, nom, prenom, email, mot_de_passe, date_naissance, lieu_naissance, adresse, telephone, filiere, niveau) VALUES
('P123456789', 'ALAMI', 'Mohamed', 'mohamed.alami@est.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2000-05-15', 'Casablanca', '123 Rue Mohamed V, Casablanca', '0612345678', 'GI', '2CS'),
('P987654321', 'BERADA', 'Fatima', 'fatima.berrada@est.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2001-08-22', 'Rabat', '45 Avenue Hassan II, Rabat', '0623456789', 'GE', '1CS'),
('P456789123', 'CHOUIKH', 'Ahmed', 'ahmed.chouikh@est.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2002-03-10', 'Marrakech', '78 Rue Ibn Khaldoun, Marrakech', '0634567890', 'GM', '3CS'),
('P321654987', 'DAOUDI', 'Samira', 'samira.daoudi@est.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2000-11-30', 'Fès', '90 Boulevard Mohammed V, Fès', '0645678901', 'GC', '2CP');

-- Inscriptions de test
INSERT INTO inscriptions (etudiant_id, annee_universitaire, type, date_demande, statut, filiere_demandee, niveau_demande, frais_inscription, frais_payes, date_paiement, mode_paiement, admin_validateur_id, date_validation) VALUES
(1, '2025/2026', 'reinscription', '2025-09-01 10:30:00', 'validee', 'GI', '3CS', 800.00, 800.00, '2025-09-02', 'especes', 1, '2025-09-02 14:20:00'),
(2, '2025/2026', 'reinscription', '2025-09-02 11:45:00', 'en_attente', 'GE', '2CS', 800.00, 0.00, NULL, NULL, NULL, NULL),
(3, '2025/2026', 'reinscription', '2025-09-03 09:15:00', 'refusee', 'GM', '3CS', 800.00, 0.00, NULL, NULL, 1, '2025-09-03 16:45:00'),
(4, '2025/2026', 'inscription', '2025-09-04 14:20:00', 'validee', 'GC', '1CP', 1500.00, 1500.00, '2025-09-05', 'cheque', 1, '2025-09-05 10:30:00');

-- Mettre à jour le motif de refus pour l'inscription refusée
UPDATE inscriptions SET motif_refus = 'Dossier incomplet: Relevé de notes manquant' WHERE id = 3;