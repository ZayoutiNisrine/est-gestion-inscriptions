<?php
/**
 * Contrôleur pour l'espace administrateur
 */
session_start();
require_once __DIR__ . '/../models/Administrateur.php';
require_once __DIR__ . '/../models/Etudiant.php';
require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../utils/Session.php';

class AdminController {
    private $adminModel;
    private $etudiantModel;
    private $inscriptionModel;
    private $auth;
    private $session;
    
    public function __construct() {
        $this->adminModel = new Administrateur();
        $this->etudiantModel = new Etudiant();
        $this->inscriptionModel = new Inscription();
        $this->auth = new AdminMiddleware();
        $this->session = new Session();
        
        // Vérifier l'authentification et les droits admin
        $this->auth->requireAdmin();
    }
    
    /**
     * Tableau de bord administrateur
     */
    public function dashboard() {
        // Statistiques générales
        $stats = $this->inscriptionModel->getStats();
        
        // Dernières inscriptions
        $latestInscriptions = $this->inscriptionModel->getInscriptionsWithFilters([
            'annee' => ANNEE_UNIVERSITAIRE
        ]);
        $latestInscriptions = array_slice($latestInscriptions, 0, 10);
        
        // Activités récentes de l'admin
        $adminId = $this->session->get('id');
        $activites = $this->adminModel->getActivites($adminId, 5);
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    /**
     * Liste des étudiants
     */
    public function listEtudiants() {
        $page = $_GET['page'] ?? 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        // Recherche et filtres
        $search = $_GET['search'] ?? '';
        $filiere = $_GET['filiere'] ?? '';
        $niveau = $_GET['niveau'] ?? '';
        
        // Construire la requête avec filtres
        $query = "SELECT * FROM etudiants WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $query .= " AND (nom LIKE :search OR prenom LIKE :search OR cne LIKE :search OR email LIKE :search)";
            $params[':search'] = "%{$search}%";
        }
        
        if (!empty($filiere)) {
            $query .= " AND filiere = :filiere";
            $params[':filiere'] = $filiere;
        }
        
        if (!empty($niveau)) {
            $query .= " AND niveau = :niveau";
            $params[':niveau'] = $niveau;
        }
        
        $query .= " ORDER BY date_creation DESC LIMIT :limit OFFSET :offset";
        $params[':limit'] = $limit;
        $params[':offset'] = $offset;
        
        // Exécuter la requête
        $stmt = $this->inscriptionModel->executeQuery($query, $params);
        $etudiants = $stmt->fetchAll();
        
        // Compter le total pour la pagination
        $countQuery = str_replace("LIMIT :limit OFFSET :offset", "", $query);
        $countQuery = preg_replace('/SELECT \*/', 'SELECT COUNT(*) as total', $countQuery);
        unset($params[':limit'], $params[':offset']);
        
        $stmt = $this->inscriptionModel->executeQuery($countQuery, $params);
        $total = $stmt->fetch()['total'];
        $totalPages = ceil($total / $limit);
        
        require_once __DIR__ . '/../views/admin/etudiants.php';
    }
    
    /**
     * Liste des inscriptions avec filtres
     */
    public function listInscriptions() {
        $filters = [
            'statut' => $_GET['statut'] ?? '',
            'type' => $_GET['type'] ?? '',
            'filiere' => $_GET['filiere'] ?? '',
            'annee' => $_GET['annee'] ?? ANNEE_UNIVERSITAIRE
        ];
        
        $inscriptions = $this->inscriptionModel->getInscriptionsWithFilters($filters);
        
        require_once __DIR__ . '/../views/admin/inscriptions.php';
    }
    
    /**
     * Affiche les détails d'une inscription pour validation
     */
    public function showValidation($inscriptionId) {
        $inscription = $this->inscriptionModel->find($inscriptionId);
        
        if (!$inscription) {
            $this->session->setFlash('error', 'Inscription non trouvée');
            header('Location: /admin/inscriptions');
            exit();
        }
        
        // Récupérer les informations de l'étudiant
        $etudiant = $this->etudiantModel->find($inscription['etudiant_id']);
        
        // Récupérer les documents
        $documents = json_decode($inscription['documents'] ?? '[]', true);
        
        require_once __DIR__ . '/../views/admin/validation.php';
    }
    
    /**
     * Valide une inscription
     */
    public function validerInscription() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /admin/inscriptions');
            exit();
        }
        
        $inscriptionId = $_POST['inscription_id'];
        $modePaiement = $_POST['mode_paiement'];
        $datePaiement = $_POST['date_paiement'];
        $adminId = $this->session->get('id');
        
        if ($this->inscriptionModel->validerInscription($inscriptionId, $adminId, $modePaiement, $datePaiement)) {
            $this->session->setFlash('success', 'Inscription validée avec succès');
        } else {
            $this->session->setFlash('error', 'Erreur lors de la validation');
        }
        
        header('Location: /admin/inscriptions');
        exit();
    }
    
    /**
     * Refuse une inscription
     */
    public function refuserInscription() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /admin/inscriptions');
            exit();
        }
        
        $inscriptionId = $_POST['inscription_id'];
        $motifRefus = $_POST['motif_refus'];
        $adminId = $this->session->get('id');
        
        if ($this->inscriptionModel->refuserInscription($inscriptionId, $adminId, $motifRefus)) {
            $this->session->setFlash('success', 'Inscription refusée avec succès');
        } else {
            $this->session->setFlash('error', 'Erreur lors du refus');
        }
        
        header('Location: /admin/inscriptions');
        exit();
    }
    
    /**
     * Exporte les données en CSV
     */
    public function exportCSV() {
        $type = $_GET['type'] ?? 'inscriptions';
        $filename = $type . '_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        if ($type === 'inscriptions') {
            // En-têtes
            fputcsv($output, [
                'ID', 'Étudiant', 'CNE', 'Email', 'Type', 'Filière', 'Niveau', 
                'Statut', 'Frais', 'Payé', 'Date Demande', 'Date Validation'
            ]);
            
            // Données
            $inscriptions = $this->inscriptionModel->getInscriptionsWithFilters();
            foreach ($inscriptions as $row) {
                fputcsv($output, [
                    $row['id'],
                    $row['nom'] . ' ' . $row['prenom'],
                    $row['cne'],
                    $row['email'],
                    $row['type'],
                    $row['filiere_demandee'],
                    $row['niveau_demande'],
                    $row['statut'],
                    $row['frais_inscription'],
                    $row['frais_payes'],
                    $row['date_demande'],
                    $row['date_validation']
                ]);
            }
        } else if ($type === 'etudiants') {
            // En-têtes pour étudiants
            fputcsv($output, [
                'ID', 'CNE', 'Nom', 'Prénom', 'Email', 'Téléphone', 
                'Filière', 'Niveau', 'Date Création'
            ]);
            
            // Données étudiants
            $etudiants = $this->etudiantModel->getAll();
            foreach ($etudiants as $row) {
                fputcsv($output, [
                    $row['id'],
                    $row['cne'],
                    $row['nom'],
                    $row['prenom'],
                    $row['email'],
                    $row['telephone'],
                    $row['filiere'],
                    $row['niveau'],
                    $row['date_creation']
                ]);
            }
        }
        
        fclose($output);
        exit();
    }
    
    /**
     * Génère un rapport statistique
     */
    public function generateReport() {
        $annee = $_GET['annee'] ?? ANNEE_UNIVERSITAIRE;
        $stats = $this->inscriptionModel->getStats($annee);
        
        // Récupérer les détails par filière
        $query = "SELECT filiere_demandee, COUNT(*) as count,
                         SUM(CASE WHEN statut = 'validee' THEN 1 ELSE 0 END) as validees
                  FROM inscriptions 
                  WHERE annee_universitaire = :annee
                  GROUP BY filiere_demandee";
        
        $stmt = $this->inscriptionModel->executeQuery($query, [':annee' => $annee]);
        $parFiliere = $stmt->fetchAll();
        
        require_once __DIR__ . '/../views/admin/report.php';
    }
}
?>