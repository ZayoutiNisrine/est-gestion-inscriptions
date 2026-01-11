<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-tachometer-alt text-primary me-2"></i>
            Tableau de bord administrateur
        </h1>
        <div class="btn-group">
            <a href="/admin/export-csv?type=inscriptions" class="btn btn-outline-success">
                <i class="fas fa-file-csv me-1"></i> Exporter CSV
            </a>
            <a href="/admin/report" class="btn btn-outline-info">
                <i class="fas fa-chart-bar me-1"></i> Rapport
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Total inscriptions</h6>
                            <h2 class="mt-2"><?= $stats['total'] ?? 0 ?></h2>
                            <small class="text-muted">Année 2025/2026</small>
                        </div>
                        <i class="fas fa-file-alt fa-3x text-primary opacity-75"></i>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-primary">Nouvelles: <?= $stats['nouvelles'] ?? 0 ?></span>
                        <span class="badge bg-success ms-1">Réinscriptions: <?= $stats['reinscriptions'] ?? 0 ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">En attente</h6>
                            <h2 class="mt-2"><?= $stats['en_attente'] ?? 0 ?></h2>
                            <small class="text-muted">À traiter</small>
                        </div>
                        <i class="fas fa-clock fa-3x text-warning opacity-75"></i>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: <?= $stats['total'] > 0 ? ($stats['en_attente'] / $stats['total'] * 100) : 0 ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Validées</h6>
                            <h2 class="mt-2"><?= $stats['validees'] ?? 0 ?></h2>
                            <small class="text-muted">Frais: <?= number_format($stats['total_payes'] ?? 0, 2) ?> DH</small>
                        </div>
                        <i class="fas fa-check-circle fa-3x text-success opacity-75"></i>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: <?= $stats['total'] > 0 ? ($stats['validees'] / $stats['total'] * 100) : 0 ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-start border-danger border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Refusées</h6>
                            <h2 class="mt-2"><?= $stats['refusees'] ?? 0 ?></h2>
                            <small class="text-muted">Résolues</small>
                        </div>
                        <i class="fas fa-times-circle fa-3x text-danger opacity-75"></i>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" style="width: <?= $stats['total'] > 0 ? ($stats['refusees'] / $stats['total'] * 100) : 0 ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques et tableaux -->
    <div class="row g-4">
        <!-- Dernières inscriptions -->
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Dernières inscriptions
                    </h5>
                    <a href="/admin/inscriptions" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    <?php if (empty($latestInscriptions)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5>Aucune inscription</h5>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Étudiant</th>
                                        <th>Type</th>
                                        <th>Filière</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($latestInscriptions as $inscription): ?>
                                        <tr>
                                            <td>#<?= $inscription['id'] ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($inscription['nom'] . ' ' . $inscription['prenom']) ?></strong><br>
                                                <small class="text-muted"><?= $inscription['cne'] ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $inscription['type'] === 'inscription' ? 'primary' : 'success' ?>">
                                                    <?= $inscription['type'] === 'inscription' ? 'Nouvelle' : 'Réinscription' ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($inscription['filiere_demandee']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($inscription['date_demande'])) ?></td>
                                            <td>
                                                <?php
                                                    $badgeClass = [
                                                        'en_attente' => 'warning',
                                                        'validee' => 'success',
                                                        'refusee' => 'danger'
                                                    ][$inscription['statut']];
                                                ?>
                                                <span class="badge bg-<?= $badgeClass ?>">
                                                    <?= ucfirst($inscription['statut']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="/admin/validation/<?= $inscription['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Activités récentes -->
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-bell me-2"></i>
                        Mes activités récentes
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($activites)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune activité récente</p>
                        </div>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($activites as $activite): ?>
                                <div class="timeline-item mb-3">
                                    <div class="timeline-marker bg-<?= $activite['statut'] === 'validee' ? 'success' : 'danger' ?>"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1"><?= htmlspecialchars($activite['action']) ?> - #<?= $activite['id'] ?></h6>
                                        <p class="text-muted mb-1">
                                            <?= htmlspecialchars($activite['nom'] . ' ' . $activite['prenom']) ?><br>
                                            <small>CNE: <?= $activite['cne'] ?></small>
                                        </p>
                                        <small class="text-muted">
                                            <?= date('d/m/Y H:i', strtotime($activite['date_validation'])) ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 10px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid white;
    }
    
    .timeline-content {
        padding-left: 10px;
    }
    
    .timeline-item:not(:last-child):before {
        content: '';
        position: absolute;
        left: -25px;
        top: 12px;
        bottom: -10px;
        width: 2px;
        background-color: #e9ecef;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>