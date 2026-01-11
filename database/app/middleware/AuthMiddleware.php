<?php
/**
 * Middleware pour vérifier l'authentification
 */
class AuthMiddleware {
    
    public function requireAuth($role = null) {
        session_start();
        
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit();
        }
        
        // Vérifier le rôle si spécifié
        if ($role && $_SESSION['role'] !== $role) {
            // Accès refusé
            header('Location: /login');
            exit();
        }
    }
    
    public function isLoggedIn() {
        session_start();
        return isset($_SESSION['user_id']);
    }
    
    public function getCurrentUser() {
        session_start();
        return $_SESSION['user_id'] ?? null;
    }
}
?>