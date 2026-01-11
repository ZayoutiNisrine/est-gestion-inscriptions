<?php
/**
 * Contrôleur pour la gestion des inscriptions et réinscriptions
 * Séparation des responsabilités entre étudiant et administrateur
 */
session_start();
require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../models/Etudiant.php';
require_once __DIR__ . '/../models/Administrateur.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../utils/Session.php';
require_once __DIR__ . '/../utils/Uploader.php';

class InscriptionController {
    private $inscriptionModel;
    private $etudiantModel;
    private $adminModel;
    private $validator;
    private $session;
    private $uploader;
    
    public function __construct() {
        $this->inscriptionModel = new Inscription();
        $this->etudiantModel = new Etudiant();
        $this->adminModel = new Administrateur();
        $this->validator = new Validator();
        $this->session = new Session();
        $this->uploader = new Uploader();
    }
    
    /**
     * Gère la demande d'inscription (étudiant)
     */
    public function handleInscription($type = 'inscription') {
        // Vérifier si l'utilisateur est connecté en tant qu'étudiant
        if (!$this->session->isLoggedIn() || $this->session->get('role') !== ROLE_ETUDIANT) {
            $this->session->setFlash('error', 'Vous devez être connecté en tant qu\'étudiant');
            header('Location: /login');
            exit();
        }
        
        $etudiantId = $this->session->get('id');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processInscription($etudiantId, $type);
        } else {
            $this->showInscriptionForm($etudiantId, $type);
        }
    }
    
    /**
     * Affiche le formulaire d'inscription/réinscription
     */
    private function showInscriptionForm($etudiantId, $type) {
        // Récupérer les informations de l'étudiant
        $etudiant = $this->etudiantModel->find($etudiantId);
        
        // Vérifier si une demande est déjà en cours
        $demandeEnCours = $this->checkDemandeEnCours($etudiantId, $type);
        
        if ($demandeEnCours) {
            $this->session->setFlash('info', 'Vous avez déjà une demande ' . 
                ($type === 'inscription' ? 'd\'inscription' : 'de réinscription') . ' en cours');
            header('Location: /etudiant/dashboard');
            exit();
        }
        
        // Récupérer les documents requis
        $documentsRequis = $this->getDocumentsRequis($type);
        
        // Titre de la page selon le type
        $titre = $type === 'inscription' ? 'Nouvelle Inscription' : 'Réinscription';
        
        require_once __DIR__ . '/../views/inscription/form.php';
    }
    
    /**
     * Traite la soumission du formulaire
     */
    private function processInscription($etudiantId, $type) {
        // Validation des données
        $errors = $this->validateInscriptionData($_POST, $type);
        
        if (!empty($errors)) {
            $this->session->setFlash('errors', $errors);
            $this->session->setFlash('old', $_POST);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit();
        }
        
        // Récupérer l'étudiant pour les informations par défaut
        $etudiant = $this->etudiantModel->find($etudiantId);
        
        // Préparer les données de l'inscription
        $data = [
            'etudiant_id' => $etudiantId,
            'type' => $type,
            'filiere_demandee' => $_POST['filiere'] ?? $etudiant['filiere'],
            'niveau_demande' => $_POST['niveau'] ?? $etudiant['niveau'],
            'annee_universitaire' => ANNEE_UNIVERSITAIRE
        ];
        
        // Gestion des documents uploadés
        $documentsUploades = [];
        if (!empty($_FILES['documents'])) {
            foreach ($_FILES['documents']['name'] as $key => $name) {
                if (!empty($name)) {
                    $file = [
                        'name' => $name,
                        'type' => $_FILES['documents']['type'][$key],
                        'tmp_name' => $_FILES['documents']['tmp_name'][$key],
                        'error' => $_FILES['documents']['error'][$key],
                        'size' => $_FILES['documents']['size'][$key]
                    ];
                    
                    $documentPath = $this->uploader->uploadDocument($file);
                    if ($documentPath) {
                        $documentsUploades[] = [
                            'nom' => $name,
                            'chemin' => $documentPath,
                            'type' => $_POST['document_types'][$key] ?? 'autre'
                        ];
                    }
                }
            }
        }
        
        if (!empty($documentsUploades)) {
            $data['documents'] = json_encode($documentsUploades);
        }
        
        // Calcul des frais
        $data['frais_inscription'] = $this->calculateFees($type, $data['niveau_demande']);
        
        // Créer la demande
        if ($this->inscriptionModel->create($data)) {
            $message = $type === 'inscription' 
                ? 'Votre demande d\'inscription a été soumise avec succès' 
                : 'Votre demande de réinscription a été soumise avec succès';
            
            $this->session->setFlash('success', $message);
            
            // Envoyer une notification email (à implémenter)
            $this->sendNotificationEmail($etudiant, $type);
            
            header('Location: /etudiant/dashboard');
            exit();
        } else {
            $this->session->setFlash('error', 'Une erreur est survenue lors de la soumission');
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit();
        }
    }
    
    /**
     * Valide les données du formulaire d'inscription
     */
    private function validateInscriptionData($data, $type) {
        $errors = [];
        
        // Validation de la filière
        if (empty($data['filiere']) || !in_array($data['filiere'], ['GI', 'GE', 'GM', 'GC'])) {
            $errors['filiere'] = 'Veuillez sélectionner une filière valide';
        }
        
        // Validation du niveau
        $niveauxValides = ['1CP', '2CP', '1CS', '2CS', '3CS'];
        if (empty($data['niveau']) || !in_array($data['niveau'], $niveauxValides)) {
            $errors['niveau'] = 'Veuillez sélectionner un niveau valide';
        }
        
        // Validation des documents pour l'inscription
        if ($type === 'inscription') {
            $documentsObligatoires = ['cin', 'bac'];
            foreach ($documentsObligatoires as $doc) {
                if (!isset($data['document_' . $doc]) || $data['document_' . $doc] !== 'on') {
                    $errors['documents'] = 'Veuillez confirmer que vous avez les documents obligatoires';
                    break;
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Vérifie si une demande est déjà en cours
     */
    private function checkDemandeEnCours($etudiantId, $type) {
        $query = "SELECT COUNT(*) as count FROM inscriptions 
                  WHERE etudiant_id = :etudiant_id 
                  AND type = :type 
                  AND annee_universitaire = :annee
                  AND statut IN ('en_attente', 'validee')";
        
        $stmt = $this->inscriptionModel->executeQuery($query, [
            ':etudiant_id' => $etudiantId,
            ':type' => $type,
            ':annee' => ANNEE_UNIVERSITAIRE
        ]);
        
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Récupère les documents requis selon le type
     */
    private function getDocumentsRequis($type) {
        $query = "SELECT * FROM documents_requis 
                  WHERE type IN ('les_deux', :type) 
                  ORDER BY obligatoire DESC, nom ASC";
        
        $stmt = $this->inscriptionModel->executeQuery($query, [':type' => $type]);
        return $stmt->fetchAll();
    }
    
    /**
     * Calcule les frais d'inscription
     */
    private function calculateFees($type, $niveau) {
        if ($type === 'reinscription') {
            return FRAIS_REINSCRIPTION;
        }
        
        // Pour les nouvelles inscriptions
        if (strpos($niveau, 'CP') !== false) {
            return FRAIS_INSCRIPTION_CP;
        } else {
            return FRAIS_INSCRIPTION_CS;
        }
    }
    
    /**
     * Envoie une notification email (à implémenter)
     */
    private function sendNotificationEmail($etudiant, $type) {
        // Implémentation de l'envoi d'email
        // Utiliser PHPMailer ou la fonction mail() de PHP
        // Pour l'instant, on log juste l'action
        error_log("Notification email pour " . $etudiant['email'] . " - Type: " . $type);
    }
    
    /**
     * Affiche les détails d'une inscription (pour étudiant et admin)
     */
    public function showDetails($inscriptionId) {
        $inscription = $this->inscriptionModel->find($inscriptionId);
        
        if (!$inscription) {
            $this->session->setFlash('error', 'Inscription non trouvée');
            header('Location: /');
            exit();
        }
        
        // Récupérer l'étudiant associé
        $etudiant = $this->etudiantModel->find($inscription['etudiant_id']);
        
        // Vérifier les permissions
        $role = $this->session->get('role');
        $userId = $this->session->get('id');
        
        if ($role === ROLE_ETUDIANT && $userId != $inscription['etudiant_id']) {
            $this->session->setFlash('error', 'Accès non autorisé');
            header('Location: /etudiant/dashboard');
            exit();
        }
        
        // Récupérer les documents
        $documents = json_decode($inscription['documents'] ?? '[]', true);
        
        // Récupérer l'admin validateur si existant
        $validateur = null;
        if ($inscription['admin_validateur_id']) {
            $validateur = $this->adminModel->find($inscription['admin_validateur_id']);
        }
        
        // Déterminer la vue selon le rôle
        if ($role === ROLE_ADMIN) {
            require_once __DIR__ . '/../views/admin/inscription_details.php';
        } else {
            require_once __DIR__ . '/../views/etudiant/inscription_details.php';
        }
    }
    
    /**
     * Génère un reçu d'inscription (PDF)
     */
    public function generateReceipt($inscriptionId) {
        $inscription = $this->inscriptionModel->find($inscriptionId);
        
        if (!$inscription || $inscription['statut'] !== 'validee') {
            $this->session->setFlash('error', 'Reçu non disponible');
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit();
        }
        
        // Vérifier les permissions
        $role = $this->session->get('role');
        $userId = $this->session->get('id');
        
        if ($role === ROLE_ETUDIANT && $userId != $inscription['etudiant_id']) {
            $this->session->setFlash('error', 'Accès non autorisé');
            header('Location: /etudiant/dashboard');
            exit();
        }
        
        // Générer le PDF (simplifié - en production utiliser TCPDF ou Dompdf)
        $this->generatePDFReceipt($inscription);
    }
    
    /**
     * Génère le contenu PDF du reçu
     */
    private function generatePDFReceipt($inscription) {
        // Récupérer l'étudiant
        $etudiant = $this->etudiantModel->find($inscription['etudiant_id']);
        
        // Entêtes HTTP pour forcer le téléchargement
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="recu_inscription_' . $inscription['id'] . '.pdf"');
        
        // Créer un PDF simple (en production, utiliser une librairie)
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Reçu d\'inscription</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; margin-bottom: 30px; }
                .receipt { border: 2px solid #000; padding: 20px; margin: 20px; }
                .details { margin: 20px 0; }
                .footer { text-align: center; margin-top: 50px; }
                .signature { margin-top: 50px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>ÉCOLE SUPÉRIEURE DE TECHNOLOGIE</h1>
                <h2>Reçu d\'inscription</h2>
            </div>
            
            <div class="receipt">
                <div class="details">
                    <p><strong>Numéro du reçu:</strong> ' . $inscription['id'] . '</p>
                    <p><strong>Date:</strong> ' . date('d/m/Y', strtotime($inscription['date_paiement'])) . '</p>
                    <hr>
                    
                    <h3>Informations de l\'étudiant</h3>
                    <p><strong>Nom complet:</strong> ' . $etudiant['nom'] . ' ' . $etudiant['prenom'] . '</p>
                    <p><strong>CNE:</strong> ' . $etudiant['cne'] . '</p>
                    <p><strong>Filière:</strong> ' . $inscription['filiere_demandee'] . '</p>
                    <p><strong>Niveau:</strong> ' . $inscription['niveau_demande'] . '</p>
                    <hr>
                    
                    <h3>Détails du paiement</h3>
                    <p><strong>Type:</strong> ' . ($inscription['type'] === 'inscription' ? 'Inscription' : 'Réinscription') . '</p>
                    <p><strong>Année universitaire:</strong> ' . $inscription['annee_universitaire'] . '</p>
                    <p><strong>Montant total:</strong> ' . number_format($inscription['frais_inscription'], 2) . ' DH</p>
                    <p><strong>Montant payé:</strong> ' . number_format($inscription['frais_payes'], 2) . ' DH</p>
                    <p><strong>Mode de paiement:</strong> ' . $inscription['mode_paiement'] . '</p>
                    <p><strong>Date de paiement:</strong> ' . date('d/m/Y', strtotime($inscription['date_paiement'])) . '</p>
                </div>
                
                <div class="signature">
                    <p>Signature et cachet de l\'établissement:</p>
                    <br><br><br>
                    <p>_________________________</p>
                </div>
            </div>
            
            <div class="footer">
                <p>Ce document est généré automatiquement, aucune signature manuscrite n\'est requise.</p>
                <p>EST - ' . date('Y') . '</p>
            </div>
        </body>
        </html>';
        
        // En production, convertir le HTML en PDF avec Dompdf ou TCPDF
        echo $html;
        exit();
    }
    
    /**
     * Met à jour le statut d'une inscription (admin seulement)
     */
    public function updateStatus() {
        if (!$this->session->isLoggedIn() || $this->session->get('role') !== ROLE_ADMIN) {
            $this->session->setFlash('error', 'Accès non autorisé');
            header('Location: /login');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /admin/inscriptions');
            exit();
        }
        
        $inscriptionId = $_POST['inscription_id'];
        $action = $_POST['action']; // 'valider' ou 'refuser'
        $adminId = $this->session->get('id');
        
        $inscription = $this->inscriptionModel->find($inscriptionId);
        
        if (!$inscription) {
            $this->session->setFlash('error', 'Inscription non trouvée');
            header('Location: /admin/inscriptions');
            exit();
        }
        
        if ($action === 'valider') {
            $data = [
                'statut' => 'validee',
                'admin_validateur_id' => $adminId,
                'date_validation' => date('Y-m-d H:i:s'),
                'frais_payes' => $inscription['frais_inscription'],
                'mode_paiement' => $_POST['mode_paiement'],
                'date_paiement' => $_POST['date_paiement']
            ];
            
            $message = 'Inscription validée avec succès';
        } else {
            $data = [
                'statut' => 'refusee',
                'admin_validateur_id' => $adminId,
                'date_validation' => date('Y-m-d H:i:s'),
                'motif_refus' => $_POST['motif_refus']
            ];
            
            $message = 'Inscription refusée avec succès';
        }
        
        if ($this->inscriptionModel->update($inscriptionId, $data)) {
            $this->session->setFlash('success', $message);
            
            // Notifier l'étudiant par email
            $this->notifyStudentStatusChange($inscriptionId, $action);
        } else {
            $this->session->setFlash('error', 'Erreur lors de la mise à jour');
        }
        
        header('Location: /admin/inscriptions');
        exit();
    }
    
    /**
     * Notifie l'étudiant du changement de statut
     */
    private function notifyStudentStatusChange($inscriptionId, $action) {
        $inscription = $this->inscriptionModel->find($inscriptionId);
        $etudiant = $this->etudiantModel->find($inscription['etudiant_id']);
        
        // En production, implémenter l'envoi d'email
        error_log("Notification à " . $etudiant['email'] . ": Inscription #" . $inscriptionId . " " . $action);
    }
    
    /**
     * Recherche des inscriptions avec filtres (admin)
     */
    public function searchInscriptions() {
        if (!$this->session->isLoggedIn() || $this->session->get('role') !== ROLE_ADMIN) {
            $this->session->setFlash('error', 'Accès non autorisé');
            header('Location: /login');
            exit();
        }
        
        $filters = [
            'statut' => $_GET['statut'] ?? '',
            'type' => $_GET['type'] ?? '',
            'filiere' => $_GET['filiere'] ?? '',
            'niveau' => $_GET['niveau'] ?? '',
            'annee' => $_GET['annee'] ?? ANNEE_UNIVERSITAIRE,
            'search' => $_GET['search'] ?? ''
        ];
        
        // Construire la requête avec filtres
        $query = "SELECT i.*, e.nom, e.prenom, e.cne, e.email, 
                         e.filiere as filiere_actuelle, e.niveau as niveau_actuel,
                         a.nom_complet as validateur_nom
                  FROM inscriptions i
                  JOIN etudiants e ON i.etudiant_id = e.id
                  LEFT JOIN administrateurs a ON i.admin_validateur_id = a.id
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['statut'])) {
            $query .= " AND i.statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        if (!empty($filters['type'])) {
            $query .= " AND i.type = :type";
            $params[':type'] = $filters['type'];
        }
        
        if (!empty($filters['filiere'])) {
            $query .= " AND i.filiere_demandee = :filiere";
            $params[':filiere'] = $filters['filiere'];
        }
        
        if (!empty($filters['niveau'])) {
            $query .= " AND i.niveau_demande = :niveau";
            $params[':niveau'] = $filters['niveau'];
        }
        
        if (!empty($filters['annee'])) {
            $query .= " AND i.annee_universitaire = :annee";
            $params[':annee'] = $filters['annee'];
        }
        
        if (!empty($filters['search'])) {
            $query .= " AND (e.nom LIKE :search OR e.prenom LIKE :search OR e.cne LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $query .= " ORDER BY i.date_demande DESC";
        
        // Pagination
        $page = $_GET['page'] ?? 1;
        $limit = 15;
        $offset = ($page - 1) * $limit;
        $query .= " LIMIT :limit OFFSET :offset";
        $params[':limit'] = $limit;
        $params[':offset'] = $offset;
        
        $stmt = $this->inscriptionModel->executeQuery($query, $params);
        $inscriptions = $stmt->fetchAll();
        
        // Compter le total
        $countQuery = str_replace("LIMIT :limit OFFSET :offset", "", $query);
        $countQuery = preg_replace('/SELECT .*? FROM/', 'SELECT COUNT(*) as total FROM', $countQuery);
        unset($params[':limit'], $params[':offset']);
        
        $stmt = $this->inscriptionModel->executeQuery($countQuery, $params);
        $total = $stmt->fetch()['total'];
        $totalPages = ceil($total / $limit);
        
        require_once __DIR__ . '/../views/admin/inscriptions_list.php';
    }
}
?>