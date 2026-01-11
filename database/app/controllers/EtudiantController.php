<?php
/**
 * Contrôleur pour l'espace étudiant
 */
session_start();
require_once __DIR__ . '/../models/Etudiant.php';
require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../utils/Uploader.php';

class EtudiantController {
    private $etudiantModel;
    private $inscriptionModel;
    private $auth;
    private $session;
    private $uploader;
    
    public function __construct() {
        $this->etudiantModel = new Etudiant();
        $this->inscriptionModel = new Inscription();
        $this->auth = new AuthMiddleware();
        $this->session = new Session();
        $this->uploader = new Uploader();
        
        // Vérifier l'authentification
        $this->auth->requireAuth(ROLE_ETUDIANT);
    }
    
    /**
     * Tableau de bord étudiant
     */
    public function dashboard() {
        $etudiantId = $this->session->get('id');
        
        // Récupérer les informations de l'étudiant
        $etudiant = $this->etudiantModel->find($etudiantId);
        
        // Récupérer les inscriptions de l'étudiant
        $inscriptions = $this->etudiantModel->getInscriptions($etudiantId);
        
        // Vérifier si l'étudiant peut demander une réinscription
        $canReinscrire = $this->etudiantModel->canReinscrire($etudiantId, ANNEE_UNIVERSITAIRE);
        
        require_once __DIR__ . '/../views/etudiant/dashboard.php';
    }
    
    /**
     * Affiche le formulaire d'inscription
     */
    public function showInscription() {
        // Vérifier si l'étudiant a déjà une inscription en cours
        $etudiantId = $this->session->get('id');
        $inscriptions = $this->etudiantModel->getInscriptions($etudiantId);
        
        foreach ($inscriptions as $inscription) {
            if ($inscription['type'] === 'inscription' && 
                $inscription['annee_universitaire'] === ANNEE_UNIVERSITAIRE &&
                $inscription['statut'] === 'en_attente') {
                $this->session->setFlash('info', 'Vous avez déjà une demande d\'inscription en attente');
                header('Location: /etudiant/dashboard');
                exit();
            }
        }
        
        require_once __DIR__ . '/../views/etudiant/inscription.php';
    }
    
    /**
     * Traite la demande d'inscription
     */
    public function submitInscription() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /etudiant/inscription');
            exit();
        }
        
        $etudiantId = $this->session->get('id');
        
        // Récupérer les informations de l'étudiant
        $etudiant = $this->etudiantModel->find($etudiantId);
        
        // Préparer les données de l'inscription
        $data = [
            'etudiant_id' => $etudiantId,
            'type' => 'inscription',
            'filiere_demandee' => $_POST['filiere'] ?? $etudiant['filiere'],
            'niveau_demande' => $_POST['niveau'] ?? $etudiant['niveau']
        ];
        
        // Gérer l'upload des documents
        $documents = $this->uploader->uploadDocuments($_FILES['documents'] ?? []);
        
        if ($documents) {
            $data['documents'] = json_encode($documents);
        }
        
        // Créer la demande d'inscription
        if ($this->inscriptionModel->createDemande($data)) {
            $this->session->setFlash('success', 'Votre demande d\'inscription a été soumise avec succès');
            header('Location: /etudiant/dashboard');
            exit();
        } else {
            $this->session->setFlash('error', 'Une erreur est survenue lors de la soumission');
            header('Location: /etudiant/inscription');
            exit();
        }
    }
    
    /**
     * Affiche le formulaire de réinscription
     */
    public function showReinscription() {
        $etudiantId = $this->session->get('id');
        
        // Vérifier si l'étudiant peut demander une réinscription
        if (!$this->etudiantModel->canReinscrire($etudiantId, ANNEE_UNIVERSITAIRE)) {
            $this->session->setFlash('error', 'Vous avez déjà une demande de réinscription en cours');
            header('Location: /etudiant/dashboard');
            exit();
        }
        
        // Récupérer les informations de l'étudiant
        $etudiant = $this->etudiantModel->find($etudiantId);
        
        require_once __DIR__ . '/../views/etudiant/reinscription.php';
    }
    
    /**
     * Traite la demande de réinscription
     */
    public function submitReinscription() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /etudiant/reinscription');
            exit();
        }
        
        $etudiantId = $this->session->get('id');
        
        // Préparer les données
        $data = [
            'etudiant_id' => $etudiantId,
            'type' => 'reinscription',
            'filiere_demandee' => $_POST['filiere'] ?? '',
            'niveau_demande' => $_POST['niveau'] ?? ''
        ];
        
        // Gérer l'upload des documents
        $documents = $this->uploader->uploadDocuments($_FILES['documents'] ?? []);
        
        if ($documents) {
            $data['documents'] = json_encode($documents);
        }
        
        // Créer la demande de réinscription
        if ($this->inscriptionModel->createDemande($data)) {
            $this->session->setFlash('success', 'Votre demande de réinscription a été soumise avec succès');
            header('Location: /etudiant/dashboard');
            exit();
        } else {
            $this->session->setFlash('error', 'Une erreur est survenue lors de la soumission');
            header('Location: /etudiant/reinscription');
            exit();
        }
    }
    
    /**
     * Affiche les détails du dossier
     */
    public function showDossier($inscriptionId) {
        $etudiantId = $this->session->get('id');
        
        // Récupérer l'inscription
        $inscription = $this->inscriptionModel->find($inscriptionId);
        
        // Vérifier que l'inscription appartient à l'étudiant
        if (!$inscription || $inscription['etudiant_id'] != $etudiantId) {
            $this->session->setFlash('error', 'Accès non autorisé');
            header('Location: /etudiant/dashboard');
            exit();
        }
        
        require_once __DIR__ . '/../views/etudiant/dossier.php';
    }
    
    /**
     * Met à jour le profil étudiant
     */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /etudiant/dashboard');
            exit();
        }
        
        $etudiantId = $this->session->get('id');
        $data = [];
        
        // Mise à jour des champs de base
        $fields = ['telephone', 'adresse'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $data[$field] = $_POST[$field];
            }
        }
        
        // Gestion de la photo de profil
        if (!empty($_FILES['photo']['name'])) {
            $photoPath = $this->uploader->uploadPhoto($_FILES['photo']);
            if ($photoPath) {
                $data['photo'] = $photoPath;
                $this->etudiantModel->updatePhoto($etudiantId, $photoPath);
            }
        }
        
        // Mise à jour du mot de passe si fourni
        if (!empty($_POST['new_password'])) {
            if ($_POST['new_password'] === $_POST['confirm_password']) {
                $data['mot_de_passe'] = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            } else {
                $this->session->setFlash('error', 'Les mots de passe ne correspondent pas');
                header('Location: /etudiant/dashboard');
                exit();
            }
        }
        
        // Mise à jour dans la base de données
        if (!empty($data)) {
            if ($this->etudiantModel->update($etudiantId, $data)) {
                $this->session->setFlash('success', 'Profil mis à jour avec succès');
            } else {
                $this->session->setFlash('error', 'Erreur lors de la mise à jour');
            }
        }
        
        header('Location: /etudiant/dashboard');
        exit();
    }
}
?>