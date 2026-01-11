<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-redo me-2"></i>
                        Demande de réinscription - Année universitaire 2025/2026
                    </h4>
                </div>
                <div class="card-body">
                    <form action="/etudiant/reinscription-submit" method="POST" enctype="multipart/form-data">
                        <!-- Informations étudiant -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2">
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
                                <label class="form-label">Niveau actuel</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['niveau']) ?>" readonly>
                            </div>
                        </div>
                        
                        <!-- Choix du niveau suivant -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Passage au niveau supérieur
                                </h5>
                                <p class="text-muted">
                                    Vous allez être réinscrit dans la même filière. Sélectionnez le niveau pour l'année 2025/2026.
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label for="niveau" class="form-label">Niveau pour 2025/2026 *</label>
                                <?php
                                    // Déterminer le niveau suivant en fonction du niveau actuel
                                    $niveauActuel = $etudiant['niveau'];
                                    $niveaux = ['1CP' => '2CP', '2CP' => '1CS', '1CS' => '2CS', '2CS' => '3CS'];
                                    $niveauSuivant = $niveaux[$niveauActuel] ?? '';
                                ?>
                                <select class="form-select" id="niveau" name="niveau" required>
                                    <option value="">Sélectionner un niveau</option>
                                    <?php if ($niveauSuivant): ?>
                                        <option value="<?= $niveauSuivant ?>" selected>
                                            <?= $niveauSuivant ?> (Niveau suivant)
                                        </option>
                                    <?php endif; ?>
                                    <!-- Autres options au cas où -->
                                    <option value="1CP">1ère année CP</option>
                                    <option value="2CP">2ème année CP</option>
                                    <option value="1CS">1ère année CS</option>
                                    <option value="2CS">2ème année CS</option>
                                    <option value="3CS">3ème année CS</option>
                                </select>
                                <input type="hidden" name="filiere" value="<?= $etudiant['filiere'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Filière</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['filiere']) ?>" readonly>
                            </div>
                        </div>
                        
                        <!-- Documents pour réinscription -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-file-upload me-2"></i>
                                    Documents à fournir
                                </h5>
                                <p class="text-muted">
                                    Veuillez télécharger les documents suivants (format PDF ou image, max 5MB par fichier):
                                </p>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h6>1. Relevé de notes de l'année précédente *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h6>2. Copie de la CIN *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h6>3. Attestation de scolarité *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-secondary">
                                    <div class="card-body">
                                        <h6>4. Autres documents (optionnels)</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Frais de réinscription -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    Frais de réinscription
                                </h5>
                                <div class="alert alert-success">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Montant à payer: <span id="montantFrais">800.00</span> DH
                                    </h6>
                                    <p class="mb-0">
                                        Les frais de réinscription sont fixés à <strong>800 DH</strong>.
                                        Ce montant devra être payé après validation de votre dossier.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Validation -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card border-dark">
                                    <div class="card-body">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="declaration" required>
                                            <label class="form-check-label" for="declaration">
                                                Je déclare sur l'honneur que les informations fournies sont exactes et complètes.
                                                Je confirme ma demande de réinscription pour l'année universitaire 2025/2026.
                                            </label>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <a href="/etudiant/dashboard" class="btn btn-secondary me-md-2">
                                                <i class="fas fa-times me-1"></i> Annuler
                                            </a>
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-paper-plane me-1"></i> Soumettre ma demande
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>