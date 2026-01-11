<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="row justify-content-center mt-4">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>
                        Création de compte étudiant
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="/register-submit" method="POST">
                        <div class="row g-3">
                            <!-- Informations personnelles -->
                            <div class="col-md-6">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-id-card me-2"></i>
                                    Informations personnelles
                                </h5>
                                
                                <div class="mb-3">
                                    <label for="cne" class="form-label">CNE *</label>
                                    <input type="text" class="form-control" id="cne" name="cne" 
                                           value="<?= htmlspecialchars($_SESSION['old']['cne'] ?? '') ?>" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nom" class="form-label">Nom *</label>
                                        <input type="text" class="form-control" id="nom" name="nom" 
                                               value="<?= htmlspecialchars($_SESSION['old']['nom'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="prenom" class="form-label">Prénom *</label>
                                        <input type="text" class="form-control" id="prenom" name="prenom" 
                                               value="<?= htmlspecialchars($_SESSION['old']['prenom'] ?? '') ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="date_naissance" class="form-label">Date de naissance *</label>
                                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" 
                                           value="<?= htmlspecialchars($_SESSION['old']['date_naissance'] ?? '') ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="lieu_naissance" class="form-label">Lieu de naissance *</label>
                                    <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance" 
                                           value="<?= htmlspecialchars($_SESSION['old']['lieu_naissance'] ?? '') ?>" required>
                                </div>
                            </div>
                            
                            <!-- Informations de contact et académiques -->
                            <div class="col-md-6">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-graduation-cap me-2"></i>
                                    Informations académiques
                                </h5>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">Téléphone *</label>
                                    <input type="tel" class="form-control" id="telephone" name="telephone" 
                                           value="<?= htmlspecialchars($_SESSION['old']['telephone'] ?? '') ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="adresse" class="form-label">Adresse *</label>
                                    <textarea class="form-control" id="adresse" name="adresse" rows="2" required><?= htmlspecialchars($_SESSION['old']['adresse'] ?? '') ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="filiere" class="form-label">Filière *</label>
                                        <select class="form-select" id="filiere" name="filiere" required>
                                            <option value="">Sélectionner</option>
                                            <option value="GI" <?= ($_SESSION['old']['filiere'] ?? '') == 'GI' ? 'selected' : '' ?>>Génie Informatique</option>
                                            <option value="GE" <?= ($_SESSION['old']['filiere'] ?? '') == 'GE' ? 'selected' : '' ?>>Génie Électrique</option>
                                            <option value="GM" <?= ($_SESSION['old']['filiere'] ?? '') == 'GM' ? 'selected' : '' ?>>Génie Mécanique</option>
                                            <option value="GC" <?= ($_SESSION['old']['filiere'] ?? '') == 'GC' ? 'selected' : '' ?>>Génie Civil</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="niveau" class="form-label">Niveau *</label>
                                        <select class="form-select" id="niveau" name="niveau" required>
                                            <option value="">Sélectionner</option>
                                            <option value="1CP" <?= ($_SESSION['old']['niveau'] ?? '') == '1CP' ? 'selected' : '' ?>>1ère année CP</option>
                                            <option value="2CP" <?= ($_SESSION['old']['niveau'] ?? '') == '2CP' ? 'selected' : '' ?>>2ème année CP</option>
                                            <option value="1CS" <?= ($_SESSION['old']['niveau'] ?? '') == '1CS' ? 'selected' : '' ?>>1ère année CS</option>
                                            <option value="2CS" <?= ($_SESSION['old']['niveau'] ?? '') == '2CS' ? 'selected' : '' ?>>2ème année CS</option>
                                            <option value="3CS" <?= ($_SESSION['old']['niveau'] ?? '') == '3CS' ? 'selected' : '' ?>>3ème année CS</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">Mot de passe *</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <small class="text-muted">Au moins 6 caractères</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirmer le mot de passe *</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-user-plus me-2"></i>
                                Créer mon compte
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0">
                                Vous avez déjà un compte?
                                <a href="/login" class="text-decoration-none">
                                    Se connecter
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>