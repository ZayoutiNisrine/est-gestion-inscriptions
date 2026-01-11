<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/admin/dashboard">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="/admin/inscriptions">Inscriptions</a></li>
                    <li class="breadcrumb-item active">Validation #<?= $inscription['id'] ?></li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>
                        Validation de l'inscription #<?= $inscription['id'] ?>
                    </h4>
                    <span class="badge bg-light text-dark fs-6">
                        <?= date('d/m/Y', strtotime($inscription['date_demande'])) ?>
                    </span>
                </div>
                <div class="card-body">
                    <!-- Informations étudiant -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-user me-2"></i>
                                Informations étudiant
                            </h5>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">CNE</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['cne']) ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['nom']) ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['prenom']) ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['email']) ?>" readonly>
                        </div>
                    </div>
                    
                    <!-- Détails de l'inscription -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Détails de l'inscription
                            </h5>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <input type="text" class="form-control" value="<?= $inscription['type'] == 'inscription' ? 'Inscription' : 'Réinscription' ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Filière demandée</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($inscription['filiere_demandee']) ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Niveau demandé</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($inscription['niveau_demande']) ?>" readonly>
                        </div>
                    </div>
                    
                    <!-- Documents -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-file-alt me-2"></i>
                                Documents fournis
                            </h5>
                            <?php if (empty($documents)): ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Aucun document fourni
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($documents as $index => $doc): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6>
                                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                                        Document <?= $index + 1 ?>
                                                    </h6>
                                                    <p class="mb-2">
                                                        <strong>Nom:</strong> <?= htmlspecialchars($doc['name']) ?>
                                                    </p>
                                                    <a href="<?= htmlspecialchars($doc['path']) ?>" target="_blank" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> Visualiser
                                                    </a>
                                                </div>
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
        
        <!-- Panneau de validation -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        Action de validation
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Statut actuel -->
                    <div class="alert alert-<?= $inscription['statut'] == 'en_attente' ? 'warning' : ($inscription['statut'] == 'validee' ? 'success' : 'danger') ?>">
                        <h6 class="alert-heading">
                            Statut actuel: <?= ucfirst($inscription['statut']) ?>
                        </h6>
                        <?php if ($inscription['statut'] != 'en_attente'): ?>
                            <p class="mb-0">
                                Cette inscription a déjà été traitée le 
                                <?= date('d/m/Y à H:i', strtotime($inscription['date_validation'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($inscription['statut'] == 'en_attente'): ?>
                        <!-- Formulaire de validation -->
                        <form action="/admin/valider" method="POST" class="mb-4">
                            <input type="hidden" name="inscription_id" value="<?= $inscription['id'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Mode de paiement *</label>
                                <select class="form-select" name="mode_paiement" required>
                                    <option value="">Sélectionner</option>
                                    <option value="especes">Espèces</option>
                                    <option value="cheque">Chèque</option>
                                    <option value="virement">Virement</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Date de paiement *</label>
                                <input type="date" class="form-control" name="date_paiement" 
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Frais d'inscription</label>
                                <input type="text" class="form-control" 
                                       value="<?= number_format($inscription['frais_inscription'], 2) ?> DH" readonly>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Valider l'inscription
                                </button>
                            </div>
                        </form>
                        
                        <!-- Formulaire de refus -->
                        <form action="/admin/refuser" method="POST">
                            <input type="hidden" name="inscription_id" value="<?= $inscription['id'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Motif du refus *</label>
                                <textarea class="form-control" name="motif_refus" rows="3" 
                                          placeholder="Veuillez indiquer le motif du refus..." required></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fas fa-times-circle me-2"></i>
                                    Refuser l'inscription
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="fas fa-info-circle me-2"></i>
                                Action déjà effectuée
                            </h6>
                            <p class="mb-0">
                                Cette inscription a déjà été traitée. Vous ne pouvez plus la modifier.
                            </p>
                        </div>
                        
                        <?php if ($inscription['statut'] == 'validee'): ?>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Frais payés</th>
                                    <td class="text-end"><?= number_format($inscription['frais_payes'], 2) ?> DH</td>
                                </tr>
                                <tr>
                                    <th>Mode de paiement</th>
                                    <td><?= htmlspecialchars($inscription['mode_paiement']) ?></td>
                                </tr>
                                <tr>
                                    <th>Date de paiement</th>
                                    <td><?= date('d/m/Y', strtotime($inscription['date_paiement'])) ?></td>
                                </tr>
                            </table>
                        <?php elseif ($inscription['statut'] == 'refusee'): ?>
                            <div class="alert alert-danger">
                                <h6 class="alert-heading">Motif du refus</h6>
                                <p class="mb-0"><?= htmlspecialchars($inscription['motif_refus']) ?></p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="/admin/inscriptions" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>