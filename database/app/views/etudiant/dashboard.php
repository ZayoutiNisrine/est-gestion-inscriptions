<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <!-- En-tête du tableau de bord -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">
                <i class="fas fa-tachometer-alt text-primary me-2"></i>
                Tableau de bord étudiant
            </h1>
            <p class="text-muted">Bienvenue, <?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></p>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-info fs-6 p-2">
                CNE: <?= htmlspecialchars($etudiant['cne']) ?>
            </span>
        </div>
    </div>

    <!-- Cartes d'informations -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Filière</h6>
                            <h4 class="mt-2"><?= htmlspecialchars($etudiant['filiere']) ?></h4>
                        </div>
                        <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Niveau</h6>
                            <h4 class="mt-2"><?= htmlspecialchars($etudiant['niveau']) ?></h4>
                        </div>
                        <i class="fas fa-chart-line fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Inscriptions</h6>
                            <h4 class="mt-2"><?= count($inscriptions) ?></h4>
                        </div>
                        <i class="fas fa-file-alt fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-0">Année</h6>
                            <h4 class="mt-2">2025/2026</h4>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row g-4 mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="/etudiant/inscription" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i><br>
                                Nouvelle inscription
                            </a>
                        </div>
                        <div class="col-md-4">
                            <?php if ($canReinscrire): ?>
                                <a href="/etudiant/reinscription" class="btn btn-success w-100 py-3">
                                    <i class="fas fa-redo fa-2x mb-2"></i><br>
                                    Demande de réinscription
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 py-3" disabled>
                                    <i class="fas fa-redo fa-2x mb-2"></i><br>
                                    Réinscription en cours
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-info w-100 py-3" data-bs-toggle="modal" data-bs-target="#profileModal">
                                <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                                Modifier mon profil
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des inscriptions -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Historique des inscriptions
                    </h5>
                    <span class="badge bg-primary">Année: 2025/2026</span>
                </div>
                <div class="card-body">
                    <?php if (empty($inscriptions)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5>Aucune inscription trouvée</h5>
                            <p class="text-muted">Vous n'avez pas encore effectué d'inscription</p>
                            <a href="/etudiant/inscription" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Commencer une inscription
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>Date demande</th>
                                        <th>Filière</th>
                                        <th>Niveau</th>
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
                                                <span class="badge bg-<?= $inscription['type'] === 'inscription' ? 'primary' : 'success' ?>">
                                                    <?= $inscription['type'] === 'inscription' ? 'Inscription' : 'Réinscription' ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($inscription['date_demande'])) ?></td>
                                            <td><?= htmlspecialchars($inscription['filiere_demandee']) ?></td>
                                            <td><?= htmlspecialchars($inscription['niveau_demande']) ?></td>
                                            <td><?= number_format($inscription['frais_inscription'], 2) ?> DH</td>
                                            <td>
                                                <?php
                                                    $badgeClass = [
                                                        'en_attente' => 'warning',
                                                        'validee' => 'success',
                                                        'refusee' => 'danger'
                                                    ][$inscription['statut']];
                                                    
                                                    $statutText = [
                                                        'en_attente' => 'En attente',
                                                        'validee' => 'Validée',
                                                        'refusee' => 'Refusée'
                                                    ][$inscription['statut']];
                                                ?>
                                                <span class="badge bg-<?= $badgeClass ?>">
                                                    <?= $statutText ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="/etudiant/dossier/<?= $inscription['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> Voir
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
    </div>
</div>

<!-- Modal de modification du profil -->
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit me-2"></i>Modifier mon profil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/etudiant/update-profile" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Informations de base -->
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" name="telephone" value="<?= htmlspecialchars($etudiant['telephone']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Adresse</label>
                            <textarea class="form-control" name="adresse" rows="1" required><?= htmlspecialchars($etudiant['adresse']) ?></textarea>
                        </div>
                        
                        <!-- Photo de profil -->
                        <div class="col-md-12">
                            <label class="form-label">Photo de profil</label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                            <?php if ($etudiant['photo']): ?>
                                <small class="text-muted">Photo actuelle: <?= basename($etudiant['photo']) ?></small>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Changement de mot de passe -->
                        <div class="col-md-12 mt-3">
                            <h6 class="border-bottom pb-2">Changer le mot de passe</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" class="form-control" name="confirm_password">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>