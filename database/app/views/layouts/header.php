<?php
/**
 * app/views/layouts/header.php - Version mise à jour
 */

// Initialiser les variables pour la navigation
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF'], '.php');

// Générer les breadcrumbs
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/../../utils/NavigationHelper.php';
    $breadcrumbs = NavigationHelper::generateBreadcrumbs($currentPage);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Inscriptions - EST</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/public/assets/css/style.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            padding-top: 0;
        }
    </style>
</head>
<body>
    <!-- Inclusion de la navigation -->
    <?php require_once __DIR__ . '/navigation.php'; ?>
    
    <!-- Messages flash -->
    <div class="container-fluid mt-3">
        <?php if (isset($_SESSION['flash_messages'])): ?>
            <?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show">
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <?php unset($_SESSION['flash_messages']); ?>
        <?php endif; ?>
    </div>
    
    <!-- Contenu principal -->
    <main class="py-3">