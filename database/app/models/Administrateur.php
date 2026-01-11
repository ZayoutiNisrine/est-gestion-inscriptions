<?php
/**
 * Modèle pour la gestion des administrateurs
 */
require_once __DIR__ . '/BaseModel.php';

class Administrateur extends BaseModel {
    protected $table = 'administrateurs';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Authentifie un administrateur
     */
    public function authenticate($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['mot_de_passe'])) {
            return $admin;
        }
        
        return false;
    }
    
    /**
     * Vérifie si un administrateur existe par email
     */
    public function existsByEmail($email) {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Récupère les activités récentes d'un administrateur
     */
    public function getActivites($adminId, $limit = 10) {
        $query = "SELECT i.id, i.type, i.statut, i.date_validation,
                         e.nom, e.prenom, e.cne,
                         CASE 
                            WHEN i.statut = 'validee' THEN 'Validé'
                            WHEN i.statut = 'refusee' THEN 'Refusé'
                            ELSE 'En attente'
                         END as action
                  FROM inscriptions i
                  JOIN etudiants e ON i.etudiant_id = e.id
                  WHERE i.admin_validateur_id = :admin_id
                  AND i.date_validation IS NOT NULL
                  ORDER BY i.date_validation DESC
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':admin_id', $adminId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}
?>