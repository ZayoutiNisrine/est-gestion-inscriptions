<?php
/**
 * Modèle pour la gestion des inscriptions
 */
require_once __DIR__ . '/BaseModel.php';

class Inscription extends BaseModel {
    protected $table = 'inscriptions';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Crée une nouvelle demande d'inscription
     */
    public function createDemande($data) {
        // Calcul des frais selon le type et le niveau
        $frais = $this->calculerFrais($data['type'], $data['niveau_demande']);
        $data['frais_inscription'] = $frais;
        $data['annee_universitaire'] = ANNEE_UNIVERSITAIRE;
        
        return $this->create($data);
    }
    
    /**
     * Calcule les frais d'inscription
     */
    private function calculerFrais($type, $niveau) {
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
     * Récupère les inscriptions avec filtres pour l'admin
     */
    public function getInscriptionsWithFilters($filters = []) {
        $query = "SELECT i.*, e.nom, e.prenom, e.email, e.cne, e.filiere, e.niveau,
                         a.nom_complet as validateur_nom
                  FROM inscriptions i
                  JOIN etudiants e ON i.etudiant_id = e.id
                  LEFT JOIN administrateurs a ON i.admin_validateur_id = a.id
                  WHERE 1=1";
        
        $params = [];
        
        // Filtres dynamiques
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
        
        if (!empty($filters['annee'])) {
            $query .= " AND i.annee_universitaire = :annee";
            $params[':annee'] = $filters['annee'];
        }
        
        $query .= " ORDER BY i.date_demande DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Valide une inscription
     */
    public function validerInscription($inscriptionId, $adminId, $modePaiement, $datePaiement) {
        $query = "UPDATE {$this->table} 
                  SET statut = 'validee',
                      admin_validateur_id = :admin_id,
                      date_validation = NOW(),
                      frais_payes = frais_inscription,
                      mode_paiement = :mode_paiement,
                      date_paiement = :date_paiement
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':admin_id', $adminId, PDO::PARAM_INT);
        $stmt->bindParam(':mode_paiement', $modePaiement);
        $stmt->bindParam(':date_paiement', $datePaiement);
        $stmt->bindParam(':id', $inscriptionId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Refuse une inscription
     */
    public function refuserInscription($inscriptionId, $adminId, $motifRefus) {
        $query = "UPDATE {$this->table} 
                  SET statut = 'refusee',
                      admin_validateur_id = :admin_id,
                      date_validation = NOW(),
                      motif_refus = :motif_refus
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':admin_id', $adminId, PDO::PARAM_INT);
        $stmt->bindParam(':motif_refus', $motifRefus);
        $stmt->bindParam(':id', $inscriptionId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Statistiques pour le dashboard admin
     */
    public function getStats($anneeUniversitaire = null) {
        if (!$anneeUniversitaire) {
            $anneeUniversitaire = ANNEE_UNIVERSITAIRE;
        }
        
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN statut = 'validee' THEN 1 ELSE 0 END) as validees,
                    SUM(CASE WHEN statut = 'refusee' THEN 1 ELSE 0 END) as refusees,
                    SUM(CASE WHEN type = 'inscription' THEN 1 ELSE 0 END) as nouvelles,
                    SUM(CASE WHEN type = 'reinscription' THEN 1 ELSE 0 END) as reinscriptions,
                    SUM(frais_inscription) as total_frais,
                    SUM(frais_payes) as total_payes
                  FROM {$this->table}
                  WHERE annee_universitaire = :annee";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':annee', $anneeUniversitaire);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}
?>