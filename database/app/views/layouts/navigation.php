<?php
/**
 * Barre de navigation principale
 * Séparée du header pour une meilleure modularité
 */
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container-fluid">
        <!-- Logo et nom du site -->
        <a class="navbar-brand d-flex align-items-center" href="/">
            <div class="bg-white rounded-circle p-2 me-2">
                <i class="fas fa-graduation-cap text-primary fs-4"></i>
            </div>
            <div>
                <span class="fw-bold">EST</span>
                <small class="d-block text-white-50" style="font-size: 0.7rem;">Gestion des Inscriptions</small>
            </div>
        </a>
        
        <!-- Bouton menu mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Menu principal -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === ROLE_ADMIN): ?>
                        <!-- Menu Administrateur -->
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage == 'dashboard') ? 'active' : '' ?>" 
                               href="/admin/dashboard">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= (in_array($currentPage, ['etudiants', 'inscriptions'])) ? 'active' : '' ?>" 
                               href="#" id="gestionDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cogs me-1"></i>Gestion
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/admin/etudiants">
                                        <i class="fas fa-users me-2"></i>Étudiants
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/admin/inscriptions">
                                        <i class="fas fa-file-alt me-2"></i>Inscriptions
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="/admin/report">
                                        <i class="fas fa-chart-bar me-2"></i>Rapports
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage == 'validation') ? 'active' : '' ?>" 
                               href="/admin/inscriptions?statut=en_attente">
                                <i class="fas fa-check-circle me-1"></i>Validation
                                <?php
                                // Afficher le nombre de demandes en attente
                                $nbEnAttente = getNbDemandesEnAttente(); // Fonction à implémenter
                                if ($nbEnAttente > 0): ?>
                                    <span class="badge bg-danger rounded-pill ms-1">
                                        <?= $nbEnAttente ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                        
                    <?php else: ?>
                        <!-- Menu Étudiant -->
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage == 'dashboard') ? 'active' : '' ?>" 
                               href="/etudiant/dashboard">
                                <i class="fas fa-home me-1"></i>Tableau de bord
                            </a>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= (in_array($currentPage, ['inscription', 'reinscription'])) ? 'active' : '' ?>" 
                               href="#" id="inscriptionDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-edit me-1"></i>Demandes
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/etudiant/inscription">
                                        <i class="fas fa-plus-circle me-2"></i>Nouvelle inscription
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/etudiant/reinscription">
                                        <i class="fas fa-redo me-2"></i>Réinscription
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="/etudiant/mes-demandes">
                                        <i class="fas fa-history me-2"></i>Mes demandes
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage == 'documents') ? 'active' : '' ?>" 
                               href="/etudiant/documents">
                                <i class="fas fa-folder me-1"></i>Documents
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage == 'paiements') ? 'active' : '' ?>" 
                               href="/etudiant/paiements">
                                <i class="fas fa-credit-card me-1"></i>Paiements
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <!-- Menu utilisateur -->
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Notifications -->
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link position-relative" href="#" id="notificationsDropdown" 
                           role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            <?php
                            $nbNotifications = getNbNotifications(); // Fonction à implémenter
                            if ($nbNotifications > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $nbNotifications ?>
                                    <span class="visually-hidden">notifications non lues</span>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <?php $notifications = getRecentNotifications(5); ?>
                            <?php if (empty($notifications)): ?>
                                <li><a class="dropdown-item text-center text-muted" href="#">Aucune notification</a></li>
                            <?php else: ?>
                                <?php foreach ($notifications as $notif): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= $notif['lien'] ?>">
                                            <div class="d-flex">
                                                <div class="me-2">
                                                    <i class="fas fa-<?= $notif['icon'] ?> text-<?= $notif['type'] ?>"></i>
                                                </div>
                                                <div>
                                                    <small class="d-block"><?= $notif['message'] ?></small>
                                                    <small class="text-muted"><?= $notif['date'] ?></small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center" href="/notifications">Voir toutes</a></li>
                        </ul>
                    </li>
                    
                    <!-- Profil utilisateur -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" 
                           href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <?php if (!empty($_SESSION['user_photo'])): ?>
                                <img src="<?= $_SESSION['user_photo'] ?>" 
                                     alt="Photo profil" 
                                     class="rounded-circle me-2"
                                     style="width: 30px; height: 30px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center"
                                     style="width: 30px; height: 30px;">
                                    <i class="fas fa-user text-primary"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="d-none d-lg-block">
                                <span class="fw-bold"><?= htmlspecialchars($_SESSION['user_nom'] ?? 'Utilisateur') ?></span>
                                <small class="d-block text-white-50" style="font-size: 0.7rem;">
                                    <?= ($_SESSION['role'] === ROLE_ADMIN) ? 'Administrateur' : 'Étudiant' ?>
                                </small>
                            </div>
                        </a>
                        
                        <ul class="dropdown-menu dropdown-menu-end">
                            <!-- Informations utilisateur -->
                            <li>
                                <div class="dropdown-item-text">
                                    <div class="d-flex">
                                        <div class="me-2">
                                            <?php if (!empty($_SESSION['user_photo'])): ?>
                                                <img src="<?= $_SESSION['user_photo'] ?>" 
                                                     alt="Photo profil" 
                                                     class="rounded-circle"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-primary fa-lg"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($_SESSION['user_nom'] ?? 'Utilisateur') ?></strong>
                                            <div class="text-muted"><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></div>
                                            <small class="text-muted">
                                                <?= ($_SESSION['role'] === ROLE_ADMIN) ? 'Administrateur' : 'Étudiant' ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            
                            <!-- Liens du menu profil -->
                            <?php if ($_SESSION['role'] === ROLE_ETUDIANT): ?>
                                <li>
                                    <a class="dropdown-item" href="/etudiant/profil">
                                        <i class="fas fa-user-circle me-2"></i>Mon profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/etudiant/parametres">
                                        <i class="fas fa-cog me-2"></i>Paramètres
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a class="dropdown-item" href="/admin/profil">
                                        <i class="fas fa-user-shield me-2"></i>Profil admin
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/admin/parametres">
                                        <i class="fas fa-sliders-h me-2"></i>Configuration
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <li><hr class="dropdown-divider"></li>
                            
                            <!-- Déconnexion -->
                            <li>
                                <a class="dropdown-item text-danger" href="/logout">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                <?php else: ?>
                    <!-- Menu visiteur non connecté -->
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'login') ? 'active' : '' ?>" 
                           href="/login">
                            <i class="fas fa-sign-in-alt me-1"></i>Connexion
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2 <?= ($currentPage == 'register') ? 'active' : '' ?>" 
                           href="/register">
                            <i class="fas fa-user-plus me-1"></i>S'inscrire
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Breadcrumb (fil d'Ariane) -->
<?php if (isset($_SESSION['user_id']) && $currentPage !== 'dashboard'): ?>
    <nav aria-label="breadcrumb" class="bg-light py-2">
        <div class="container-fluid">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= ($_SESSION['role'] === ROLE_ADMIN) ? '/admin/dashboard' : '/etudiant/dashboard' ?>">
                        <i class="fas fa-home"></i> Accueil
                    </a>
                </li>
                <?php if (isset($breadcrumbs)): ?>
                    <?php foreach ($breadcrumbs as $crumb): ?>
                        <?php if (isset($crumb['active']) && $crumb['active']): ?>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?= htmlspecialchars($crumb['label']) ?>
                            </li>
                        <?php else: ?>
                            <li class="breadcrumb-item">
                                <a href="<?= $crumb['url'] ?>">
                                    <?= htmlspecialchars($crumb['label']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ol>
        </div>
    </nav>
<?php endif; ?>

<style>
    /* Styles spécifiques à la navigation */
    .navbar {
        padding: 0.5rem 1rem;
    }
    
    .navbar-brand {
        padding: 0.5rem 0;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-radius: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        margin: 0.1rem 0.5rem;
        width: auto;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
    }
    
    .dropdown-divider {
        margin: 0.5rem 1rem;
    }
    
    .breadcrumb {
        margin-bottom: 0;
        padding: 0.5rem 0;
    }
    
    .breadcrumb-item a {
        text-decoration: none;
        color: #6c757d;
    }
    
    .breadcrumb-item.active {
        color: #495057;
    }
    
    /* Badge de notification */
    .badge-notification {
        position: absolute;
        top: -5px;
        right: -5px;
        font-size: 0.6rem;
        padding: 0.15rem 0.3rem;
    }
    
    /* Animation pour les notifications */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .nav-link .fa-bell {
        animation: pulse 2s infinite;
    }
</style>

<script>
// Script pour la navigation
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des dropdowns au survol (desktop seulement)
    if (window.innerWidth > 992) {
        const dropdowns = document.querySelectorAll('.navbar .dropdown');
        
        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('mouseenter', function() {
                this.querySelector('.dropdown-toggle').click();
            });
            
            dropdown.addEventListener('mouseleave', function() {
                setTimeout(() => {
                    if (!this.matches(':hover')) {
                        this.querySelector('.dropdown-toggle').click();
                    }
                }, 100);
            });
        });
    }
    
    // Marquer la page active
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
    
    // Fermer les dropdowns en cliquant ailleurs
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            const openDropdowns = document.querySelectorAll('.dropdown.show');
            openDropdowns.forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
    
    // Auto-hide des messages flash après 5 secondes
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>