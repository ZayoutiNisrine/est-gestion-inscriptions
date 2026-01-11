<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-file-alt me-2"></i>
            Gestion des inscriptions
        </h1>
        <div>
            <a href="/admin/export-csv?type=inscriptions" class="btn btn-outline-success me-2">
                <i class="fas fa-file-csv me-1"></i> Exporter
            </a>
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
                    <label class="form-label">Statut</label>
                    <select class="form-select" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" <?= ($_GET['statut'] ?? '') == 'en_attente' ? 'selected' : '' ?>>En attente</option>
                        <option value="validee" <?= ($_GET['statut'] ?? '') == 'validee' ? 'selected' : '' ?>>Validées</option>
                        <option value="refusee" <?= ($_GET['statut'] ?? '') == 'refusee' ? 'selected' : '' ?>>Refusées</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select class="form-select" name="type">
                        <option value="">Tous les types</option>
                        <option value="inscription" <?= ($_GET['type'] ?? '') == 'inscription' ? 'selected' : '' ?>>Inscription</option>
                        <option value="reinscription" <?= ($_GET['type'] ?? '') == 'reinscription' ? 'selected' : '' ?>>Réinscription</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filière</label>
                    <select class="form-select" name="filiere">
                        <option value="">Toutes les filières</option>
                        <option value="GI" <?= ($_GET['filiere'] ?? '') == 'GI' ? 'selected' : '' ?>>Génie Informatique</option>
                        <option value="GE" <?= ($_GET['filiere'] ?? '') == 'GE' ? 'selected' : '' ?>>Génie Électrique</option>
                        <option value="GM" <?= ($_GET['filiere'] ?? '') == 'GM' ? 'selected' : '' ?>>Génie Mécanique</option>
                        <option value="GC" <?= ($_GET['filiere'] ?? '') == 'GC' ? 'selected' : '' ?>>Génie Civil</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Année universitaire</label>
                    <select class="form-select" name="annee">
                        <option value="2025/2026" <?= ($_GET['annee'] ?? '2025/2026') == '2025/2026' ? 'selected' : '' ?>>2025/2026</option>
                        <option value="2024/2025" <?= ($_GET['annee'] ?? '') == '2024/2025' ? 'selected' : '' ?>>2024/2025</option>
                        <option value="2023/2024" <?= ($_GET['annee'] ?? '') == '2023/2024' ? 'selected' : '' ?>>2023/2024</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i> Appliquer les filtres
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Tableau des inscriptions -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($inscriptions)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5>Aucune inscription trouvée</h5>
                    <p class="text-muted">Aucune inscription ne correspond à vos critères de recherche</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Étudiant</th>
                                <th>Type</th>
                                <th>Filière</th>
                                <th>Niveau</th>
                                <th>Date demande</th>
                                <th>Frais</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inscriptions as $inscription): ?>
                                <tr>
                                    <td>#<?= $inscription['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($inscription['nom'] . ' ' . $inscription['prenom']) ?></strong><br>
                                        <small class="text-muted"><?= $inscription['cne'] ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $inscription['type'] == 'inscription' ? 'primary' : 'success' ?>">
                                            <?= $inscription['type'] == 'inscription' ? 'Inscription' : 'Réinscription' ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($inscription['filiere_demandee']) ?></td>
                                    <td><?= htmlspecialchars($inscription['niveau_demande']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($inscription['date_demande'])) ?></td>
                                    <td><?= number_format($inscription['frais_inscription'], 2) ?> DH</td>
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
                                        <div class="btn-group btn-group-sm">
                                            <a href="/admin/validation/<?= $inscription['id'] ?>" class="btn btn-outline-primary">
                                                <i class="fas fa-edit"></i> Traiter
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Statistiques des filtres -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="alert alert-secondary">
                            <div class="row">
                                <div class="col-md-3">
                                    <small class="text-muted">Total</small>
                                    <h5 class="mb-0"><?= count($inscriptions) ?></h5>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">En attente</small>
                                    <h5 class="mb-0">
                                        <?= count(array_filter($inscriptions, function($i) { return $i['statut'] == 'en_attente'; })) ?>
                                    </h5>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Validées</small>
                                    <h5 class="mb-0">
                                        <?= count(array_filter($inscriptions, function($i) { return $i['statut'] == 'validee'; })) ?>
                                    </h5>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Refusées</small>
                                    <h5 class="mb-0">
                                        <?= count(array_filter($inscriptions, function($i) { return $i['statut'] == 'refusee'; })) ?>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>