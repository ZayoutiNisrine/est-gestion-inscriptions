<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-folder-open me-2"></i>
                        Dossier d'inscription #<?= $inscription['id'] ?>
                    </h4>
                    <span class="badge bg-light text-dark fs-6">
                        <?= date('d/m/Y', strtotime($inscription['date_demande'])) ?>
                    </span>
                </div>
                <div class="card-body">
                    <!-- Statut du dossier -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <?php
                                $badgeClass = [
                                    'en_attente' => 'warning',
                                    'validee' => 'success',
                                    'refusee' => 'danger'
                                ][$inscription['statut']];
                                
                                $statutText = [
                                    'en_attente' => 'En attente de validation',
                                    'validee' => 'Inscription validée',
                                    'refusee' => 'Inscription refusée'
                                ][$inscription['statut']];
                            ?>
                            <div class="alert alert-<?= $badgeClass ?>">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="alert-heading mb-1">Statut: <?= $statutText ?></h5>
                                        <?php if ($inscription['date_validation']): ?>
                                            <p class="mb-0">
                                                Traitée le: <?= date('d/m/Y à H:i', strtotime($inscription['date_validation'])) ?>
                                                <?php if ($inscription['validateur_nom']): ?>
                                                    par <?= htmlspecialchars($inscription['validateur_nom']) ?>
                                                <?php endif; ?>
                                            </p>
                                        <?php else: ?>
                                            <p class="mb-0">Votre dossier est en cours de traitement par l'administration.</p>
                                        <?php endif; ?>
                                        
                                        <?php if ($inscription['statut'] === 'refusee' && $inscription['motif_refus']): ?>
                                            <hr>
                                            <p class="mb-0">
                                                <strong>Motif du refus:</strong> <?= htmlspecialchars($inscription['motif_refus']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-<?= $badgeClass ?> fs-6 p-3">
                                            <?= strtoupper($inscription['statut']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Informations de l'inscription -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Détails de la demande
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Type de demande</th>
                                            <td>
                                                <span class="badge bg-<?= $inscription['type'] === 'inscription' ? 'primary' : 'success' ?>">
                                                    <?= $inscription['type'] === 'inscription' ? 'Inscription' : 'Réinscription' ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Année universitaire</th>
                                            <td><?= htmlspecialchars($inscription['annee_universitaire']) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Date de demande</th>
                                            <td><?= date('d/m/Y à H:i', strtotime($inscription['date_demande'])) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Filière demandée</th>
                                            <td><?= htmlspecialchars($inscription['filiere_demandee']) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Niveau demandé</th>
                                            <td><?= htmlspecialchars($inscription['niveau_demande']) ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Informations de paiement -->
                            <?php if ($inscription['statut'] === 'validee'): ?>
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">
                                            <i class="fas fa-money-bill-wave me-2"></i>
                                            Informations de paiement
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="40%">Frais d'inscription</th>
                                                <td class="text-end"><?= number_format($inscription['frais_inscription'], 2) ?> DH</td>
                                            </tr>
                                            <tr>
                                                <th>Montant payé</th>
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
                                            <tr class="table-success">
                                                <th>Statut</th>
                                                <td class="fw-bold">Payé</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Documents -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-file-alt me-2"></i>
                                        Documents fournis
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php
                                        $documents = json_decode($inscription['documents'] ?? '[]', true);
                                        if (empty($documents)):
                                    ?>
                                        <div class="text-center py-4">
                                            <i class="fas fa-file-excel fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Aucun document fourni</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="list-group">
                                            <?php foreach ($documents as $index => $doc): ?>
                                                <a href="<?= htmlspecialchars($doc['path']) ?>" target="_blank" 
                                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                                        Document <?= $index + 1 ?>: <?= htmlspecialchars($doc['name']) ?>
                                                    </div>
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mt-4">
                                        <div class="alert alert-secondary">
                                            <h6 class="alert-heading">
                                                <i class="fas fa-lightbulb me-2"></i>
                                                Information
                                            </h6>
                                            <p class="mb-0">
                                                Vous pouvez visualiser vos documents en cliquant dessus. 
                                                Si vous avez besoin de modifier des documents, veuillez contacter l'administration.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons d'action -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <a href="/etudiant/dashboard" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Retour au tableau de bord
                                </a>
                                
                                <?php if ($inscription['statut'] === 'en_attente'): ?>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-outline-warning" disabled>
                                            <i class="fas fa-clock me-1"></i> En attente de traitement
                                        </button>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($inscription['statut'] === 'validee'): ?>
                                    <button class="btn btn-success" onclick="window.print()">
                                        <i class="fas fa-print me-1"></i> Imprimer cette page
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>