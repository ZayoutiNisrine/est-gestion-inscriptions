<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-chart-bar me-2"></i>
            Rapports statistiques
        </h1>
        <div>
            <a href="/admin/dashboard" class="btn btn-outline-primary">
                <i class="fas fa-tachometer-alt me-1"></i> Tableau de bord
            </a>
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Année universitaire</label>
                    <select class="form-select" name="annee" onchange="this.form.submit()">
                        <option value="2025/2026" <?= ($annee ?? '2025/2026') == '2025/2026' ? 'selected' : '' ?>>2025/2026</option>
                        <option value="2024/2025" <?= ($annee ?? '') == '2024/2025' ? 'selected' : '' ?>>2024/2025</option>
                        <option value="2023/2024" <?= ($annee ?? '') == '2023/2024' ? 'selected' : '' ?>>2023/2024</option>
                    </select>
                </div>
                <div class="col-md-9 d-flex align-items-end">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" id="type1" value="inscriptions" 
                               checked onchange="this.form.submit()">
                        <label class="form-check-label" for="type1">Inscriptions</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" id="type2" value="etudiants" 
                               onchange="this.form.submit()">
                        <label class="form-check-label" for="type2">Étudiants</label>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Statistiques générales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-start border-primary border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-0">Total inscriptions</h6>
                    <h2 class="mt-2"><?= $stats['total'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-warning border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-0">En attente</h6>
                    <h2 class="mt-2"><?= $stats['en_attente'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-success border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-0">Validées</h6>
                    <h2 class="mt-2"><?= $stats['validees'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-danger border-4">
                <div class="card-body">
                    <h6 class="text-muted mb-0">Refusées</h6>
                    <h2 class="mt-2"><?= $stats['refusees'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Répartition par filière -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Répartition par filière
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($parFiliere)): ?>
                        <div class="text-center py-5">
                            <p class="text-muted">Aucune donnée disponible</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Filière</th>
                                    <th>Total inscriptions</th>
                                    <th>Validées</th>
                                    <th>Taux de validation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($parFiliere as $filiere): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary"><?= htmlspecialchars($filiere['filiere_demandee']) ?></span>
                                        </td>
                                        <td><?= $filiere['count'] ?></td>
                                        <td><?= $filiere['validees'] ?></td>
                                        <td>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar bg-success" 
                                                     style="width: <?= $filiere['count'] > 0 ? ($filiere['validees'] / $filiere['count'] * 100) : 0 ?>%">
                                                </div>
                                            </div>
                                            <small>
                                                <?= number_format($filiere['count'] > 0 ? ($filiere['validees'] / $filiere['count'] * 100) : 0, 1) ?>%
                                            </small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Graphique circulaire (simulé avec du HTML/CSS) -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Évolution mensuelle
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-5">
                        <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Graphique d'évolution des inscriptions</p>
                        <p>
                            <small class="text-muted">
                                (Dans une version avancée, on pourrait intégrer Chart.js ou une autre bibliothèque)
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tableau détaillé -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>
                        Détail des inscriptions
                    </h5>
                    <a href="/admin/export-csv?type=inscriptions&annee=<?= urlencode($annee ?? '2025/2026') ?>" 
                       class="btn btn-sm btn-outline-success">
                        <i class="fas fa-download me-1"></i> Exporter
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Mois</th>
                                    <th>Nouvelles inscriptions</th>
                                    <th>Réinscriptions</th>
                                    <th>Total</th>
                                    <th>Validées</th>
                                    <th>Refusées</th>
                                    <th>Taux de validation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    // Simulation de données mensuelles
                                    $mois = ['Septembre', 'Octobre', 'Novembre', 'Décembre', 'Janvier', 'Février'];
                                    foreach ($mois as $moisNom):
                                        $nouvelles = rand(5, 20);
                                        $reinscriptions = rand(10, 30);
                                        $total = $nouvelles + $reinscriptions;
                                        $validees = rand(5, $total);
                                        $refusees = rand(0, $total - $validees);
                                ?>
                                    <tr>
                                        <td><?= $moisNom ?> 2025</td>
                                        <td><?= $nouvelles ?></td>
                                        <td><?= $reinscriptions ?></td>
                                        <td><strong><?= $total ?></strong></td>
                                        <td><span class="badge bg-success"><?= $validees ?></span></td>
                                        <td><span class="badge bg-danger"><?= $refusees ?></span></td>
                                        <td>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success" 
                                                     style="width: <?= $total > 0 ? ($validees / $total * 100) : 0 ?>%">
                                                </div>
                                            </div>
                                            <small><?= $total > 0 ? number_format($validees / $total * 100, 1) : 0 ?>%</small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>