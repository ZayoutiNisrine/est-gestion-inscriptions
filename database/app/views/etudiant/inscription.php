<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Nouvelle inscription - Année universitaire 2025/2026
                    </h4>
                </div>
                <div class="card-body">
                    <form action="/etudiant/inscription-submit" method="POST" enctype="multipart/form-data">
                        <!-- Informations étudiant (lecture seule) -->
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
                                <label class="form-label">Filière actuelle</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['filiere']) ?>" readonly>
                            </div>
                        </div>
                        
                        <!-- Choix de la filière et niveau -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-graduation-cap me-2"></i>
                                    Choix de la formation
                                </h5>
                            </div>
                            <div class="col-md-6">
                                <label for="filiere" class="form-label">Filière demandée *</label>
                                <select class="form-select" id="filiere" name="filiere" required>
                                    <option value="">Sélectionner une filière</option>
                                    <option value="GI">Génie Informatique</option>
                                    <option value="GE">Génie Électrique</option>
                                    <option value="GM">Génie Mécanique</option>
                                    <option value="GC">Génie Civil</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="niveau" class="form-label">Niveau demandé *</label>
                                <select class="form-select" id="niveau" name="niveau" required>
                                    <option value="">Sélectionner un niveau</option>
                                    <option value="1CP">1ère année CP</option>
                                    <option value="2CP">2ème année CP</option>
                                    <option value="1CS">1ère année CS</option>
                                    <option value="2CS">2ème année CS</option>
                                    <option value="3CS">3ème année CS</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Documents à fournir -->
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
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6>1. Relevé de notes du baccalauréat *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6>2. Copie certifiée du baccalauréat *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6>3. Copie de la CIN *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6>4. Photo d'identité *</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".jpg,.jpeg,.png" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <div class="card border-secondary">
                                    <div class="card-body">
                                        <h6>5. Autres documents (optionnels)</h6>
                                        <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png">
                                        <input type="file" class="form-control mt-2" name="documents[]" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Frais d'inscription -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    Frais d'inscription
                                </h5>
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Montant à payer: <span id="montantFrais">1500.00</span> DH
                                    </h6>
                                    <p class="mb-0">
                                        Les frais d'inscription sont de <strong>1500 DH</strong> pour les niveaux CP et <strong>1200 DH</strong> pour les niveaux CS.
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
                                                J'accepte les conditions générales d'inscription.
                                            </label>
                                        </div>
                                        
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <a href="/etudiant/dashboard" class="btn btn-secondary me-md-2">
                                                <i class="fas fa-times me-1"></i> Annuler
                                            </a>
                                            <button type="submit" class="btn btn-primary">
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

<script>
    // Calcul des frais en fonction du niveau
    document.getElementById('niveau').addEventListener('change', function() {
        var niveau = this.value;
        var montant = 1500.00; // Par défaut pour CP
        
        if (niveau.includes('CS')) {
            montant = 1200.00;
        }
        
        document.getElementById('montantFrais').textContent = montant.toFixed(2);
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>