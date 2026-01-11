<?php
/**
 * Middleware pour vérifier les droits d'administrateur
 */
class AdminMiddleware {
    
    public function requireAdmin() {
        session_start();
        
        // Vérifier si l'utilisateur est connecté et est admin
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: /login');
            exit();
        }
    }
}
?>