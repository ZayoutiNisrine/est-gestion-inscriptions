<?php
/**
 * Point d'entrée principal - Routeur simple
 */

session_start();

// Configuration de base
define('APP_ROOT', dirname(__DIR__));
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/est-gestion-inscriptions/public');

// Autoloader simple
spl_autoload_register(function ($className) {
    $classFile = APP_ROOT . '/app/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
    }
});

// Routes
$request = $_SERVER['REQUEST_URI'];
$basePath = '/est-gestion-inscriptions/public';
$request = str_replace($basePath, '', $request);

// Nettoyer l'URL
$request = trim($request, '/');
$parts = explode('/', $request);
$controllerName = $parts[0] ?? 'auth';
$actionName = $parts[1] ?? 'showLogin';
$param = $parts[2] ?? null;

// Mapping des routes
$routes = [
    '' => ['AuthController', 'showLogin'],
    'login' => ['AuthController', 'showLogin'],
    'login-submit' => ['AuthController', 'login'],
    'register' => ['AuthController', 'showRegister'],
    'register-submit' => ['AuthController', 'register'],
    'logout' => ['AuthController', 'logout'],
    
    'etudiant/dashboard' => ['EtudiantController', 'dashboard'],
    'etudiant/inscription' => ['EtudiantController', 'showInscription'],
    'etudiant/inscription-submit' => ['EtudiantController', 'submitInscription'],
    'etudiant/reinscription' => ['EtudiantController', 'showReinscription'],
    'etudiant/reinscription-submit' => ['EtudiantController', 'submitReinscription'],
    'etudiant/dossier' => ['EtudiantController', 'showDossier'],
    'etudiant/update-profile' => ['EtudiantController', 'updateProfile'],
    
    'admin/dashboard' => ['AdminController', 'dashboard'],
    'admin/etudiants' => ['AdminController', 'listEtudiants'],
    'admin/inscriptions' => ['AdminController', 'listInscriptions'],
    'admin/validation' => ['AdminController', 'showValidation'],
    'admin/valider' => ['AdminController', 'validerInscription'],
    'admin/refuser' => ['AdminController', 'refuserInscription'],
    'admin/export-csv' => ['AdminController', 'exportCSV'],
    'admin/report' => ['AdminController', 'generateReport']
];

// Trouver la route correspondante
$routeFound = false;
foreach ($routes as $route => $handler) {
    if ($request === $route) {
        $controllerName = $handler[0];
        $actionName = $handler[1];
        $routeFound = true;
        break;
    }
}

// Route spéciale pour dossier avec paramètre
if (preg_match('#^etudiant/dossier/(\d+)$#', $request, $matches)) {
    $controllerName = 'EtudiantController';
    $actionName = 'showDossier';
    $param = $matches[1];
    $routeFound = true;
}

if (preg_match('#^admin/validation/(\d+)$#', $request, $matches)) {
    $controllerName = 'AdminController';
    $actionName = 'showValidation';
    $param = $matches[1];
    $routeFound = true;
}

if (!$routeFound) {
    http_response_code(404);
    echo "Page non trouvée";
    exit();
}

// Instancier le contrôleur et appeler l'action
try {
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        if (method_exists($controller, $actionName)) {
            if ($param) {
                $controller->$actionName($param);
            } else {
                $controller->$actionName();
            }
        } else {
            throw new Exception("Méthode $actionName non trouvée dans $controllerName");
        }
    } else {
        throw new Exception("Contrôleur $controllerName non trouvé");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "Erreur: " . $e->getMessage();
    error_log($e->getMessage());
}
?>