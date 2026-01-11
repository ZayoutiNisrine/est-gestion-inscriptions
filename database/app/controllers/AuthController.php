<?php
/**
 * Contrôleur pour l'authentification (login/register)
 */
session_start();
require_once __DIR__ . '/../models/Etudiant.php';
require_once __DIR__ . '/../models/Administrateur.php';
require_once __DIR__ . '/../utils/Validator.php';
require_once __DIR__ . '/../utils/Session.php';

class AuthController {
    private $etudiantModel;
    private $adminModel;
    private $validator;
    private $session;
    
    public function __construct() {
        $this->etudiantModel = new Etudiant();
        $this->adminModel = new Administrateur();
        $this->validator = new Validator();
        $this->session = new Session();
    }
    
    /**
     * Affiche le formulaire de connexion
     */
    public function showLogin() {
        // Si déjà connecté, rediriger selon le rôle
        if ($this->session->isLoggedIn()) {
            $role = $this->session->get('role');
            if ($role === ROLE_ADMIN) {
                header('Location: /admin/dashboard');
            } else {
                header('Location: /etudiant/dashboard');
            }
            exit();
        }
        
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Traite la connexion
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /login');
            exit();
        }
        
        // Validation des données
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? ROLE_ETUDIANT;
        
        // Validation
        if (!$this->validator->validateEmail($email)) {
            $this->session->setFlash('error', 'Email invalide');
            header('Location: /login');
            exit();
        }
        
        if (empty($password)) {
            $this->session->setFlash('error', 'Mot de passe requis');
            header('Location: /login');
            exit();
        }
        
        // Authentification selon le rôle
        if ($role === ROLE_ADMIN) {
            $user = $this->adminModel->authenticate($email, $password);
        } else {
            $user = $this->etudiantModel->authenticate($email, $password);
        }
        
        if ($user) {
            // Créer la session
            $this->session->createSession([
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $role,
                'nom' => $role === ROLE_ADMIN ? $user['nom_complet'] : $user['nom'] . ' ' . $user['prenom']
            ]);
            
            // Redirection selon le rôle
            $redirect = $role === ROLE_ADMIN ? '/admin/dashboard' : '/etudiant/dashboard';
            header("Location: {$redirect}");
            exit();
        } else {
            $this->session->setFlash('error', 'Email ou mot de passe incorrect');
            header('Location: /login');
            exit();
        }
    }
    
    /**
     * Affiche le formulaire d'inscription étudiant
     */
    public function showRegister() {
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    /**
     * Traite l'inscription d'un nouvel étudiant
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setFlash('error', 'Méthode non autorisée');
            header('Location: /register');
            exit();
        }
        
        // Récupération et validation des données
        $data = [
            'cne' => $_POST['cne'] ?? '',
            'nom' => $_POST['nom'] ?? '',
            'prenom' => $_POST['prenom'] ?? '',
            'email' => $_POST['email'] ?? '',
            'mot_de_passe' => $_POST['password'] ?? '',
            'date_naissance' => $_POST['date_naissance'] ?? '',
            'lieu_naissance' => $_POST['lieu_naissance'] ?? '',
            'adresse' => $_POST['adresse'] ?? '',
            'telephone' => $_POST['telephone'] ?? '',
            'filiere' => $_POST['filiere'] ?? '',
            'niveau' => $_POST['niveau'] ?? ''
        ];
        
        // Validation des données
        $errors = $this->validator->validateEtudiant($data);
        
        if (!empty($errors)) {
            $this->session->setFlash('errors', $errors);
            $this->session->setFlash('old', $data);
            header('Location: /register');
            exit();
        }
        
        // Vérifier l'unicité du CNE et de l'email
        if ($this->etudiantModel->cneExists($data['cne'])) {
            $this->session->setFlash('error', 'Ce CNE est déjà utilisé');
            header('Location: /register');
            exit();
        }
        
        if ($this->etudiantModel->emailExists($data['email'])) {
            $this->session->setFlash('error', 'Cet email est déjà utilisé');
            header('Location: /register');
            exit();
        }
        
        // Hachage du mot de passe
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        
        // Insertion dans la base de données
        if ($this->etudiantModel->create($data)) {
            $this->session->setFlash('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');
            header('Location: /login');
            exit();
        } else {
            $this->session->setFlash('error', 'Une erreur est survenue lors de la création du compte');
            header('Location: /register');
            exit();
        }
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        $this->session->destroy();
        header('Location: /login');
        exit();
    }
}
?>