<?php
/**
 * Modèle pour la gestion des étudiants
 */
require_once __DIR__ . '/BaseModel.php';

class Etudiant extends BaseModel {
    protected $table = 'etudiants';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Vérifie si un email existe déjà
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Vérifie si un CNE existe déjà
     */
    public function cneExists($cne) {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE cne = :cne";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':cne', $cne);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Authentifie un étudiant
     */
    public function authenticate($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $etudiant = $stmt->fetch();
        
        if ($etudiant && password_verify($password, $etudiant['mot_de_passe'])) {
            return $etudiant;
        }
        
        return false;
    }
    
    /**
     * Récupère les inscriptions d'un étudiant
     */
    public function getInscriptions($etudiantId) {
        $query = "SELECT i.*, 
                         COUNT(d.id) as documents_count,
                         (SELECT COUNT(*) FROM documents_requis dr 
                          WHERE dr.type IN ('les_deux', i.type)) as total_documents_requis
                  FROM inscriptions i
                  LEFT JOIN documents d ON d.inscription_id = i.id
                  WHERE i.etudiant_id = :etudiant_id
                  GROUP BY i.id
                  ORDER BY i.date_demande DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifie si l'étudiant peut demander une réinscription
     */
    public function canReinscrire($etudiantId, $anneeUniversitaire) {
        $query = "SELECT COUNT(*) as count 
                  FROM inscriptions 
                  WHERE etudiant_id = :etudiant_id 
                  AND annee_universitaire = :annee_universitaire
                  AND type = 'reinscription'
                  AND statut IN ('en_attente', 'validee')";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $stmt->bindParam(':annee_universitaire', $anneeUniversitaire);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }
    
    /**
     * Met à jour la photo de profil
     */
    public function updatePhoto($etudiantId, $photoPath) {
        $query = "UPDATE {$this->table} SET photo = :photo WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':photo', $photoPath);
        $stmt->bindParam(':id', $etudiantId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>