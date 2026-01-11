<?php
/**
 * Validation des données
 */
class Validator {
    
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    public function validateRequired($fields) {
        $errors = [];
        foreach ($fields as $field => $value) {
            if (empty($value)) {
                $errors[$field] = "Le champ $field est requis.";
            }
        }
        return $errors;
    }
    
    public function validateEtudiant($data) {
        $errors = [];
        
        // Validation des champs requis
        $requiredFields = [
            'cne' => $data['cne'],
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'mot_de_passe' => $data['mot_de_passe'],
            'date_naissance' => $data['date_naissance'],
            'lieu_naissance' => $data['lieu_naissance'],
            'adresse' => $data['adresse'],
            'telephone' => $data['telephone'],
            'filiere' => $data['filiere'],
            'niveau' => $data['niveau']
        ];
        
        $errors = $this->validateRequired($requiredFields);
        
        // Validation de l'email
        if (!empty($data['email']) && !$this->validateEmail($data['email'])) {
            $errors['email'] = "L'email n'est pas valide.";
        }
        
        // Validation du mot de passe (au moins 6 caractères)
        if (!empty($data['mot_de_passe']) && strlen($data['mot_de_passe']) < 6) {
            $errors['mot_de_passe'] = "Le mot de passe doit contenir au moins 6 caractères.";
        }
        
        // Validation du téléphone (simplifiée)
        if (!empty($data['telephone']) && !preg_match('/^[0-9]{10}$/', $data['telephone'])) {
            $errors['telephone'] = "Le numéro de téléphone doit contenir 10 chiffres.";
        }
        
        return $errors;
    }
    
    public function validateInscription($data) {
        $errors = [];
        
        $requiredFields = [
            'filiere_demandee' => $data['filiere_demandee'] ?? '',
            'niveau_demande' => $data['niveau_demande'] ?? ''
        ];
        
        $errors = $this->validateRequired($requiredFields);
        
        return $errors;
    }
}
?>