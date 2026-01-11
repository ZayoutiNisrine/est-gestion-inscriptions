<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-users me-2"></i>
            Gestion des étudiants
        </h1>
        <div>
            <a href="/admin/export-csv?type=etudiants" class="btn btn-outline-success me-2">
                <i class="fas fa-file-csv me-1"></i> Exporter
            </a>
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Recherche</label>
                    <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                           placeholder="CNE, Nom, Prénom, Email...">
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
                    <label class="form-label">Niveau</label>
                    <select class="form-select" name="niveau">
                        <option value="">Tous les niveaux</option>
                        <option value="1CP" <?= ($_GET['niveau'] ?? '') == '1CP' ? 'selected' : '' ?>>1ère année CP</option>
                        <option value="2CP" <?= ($_GET['niveau'] ?? '') == '2CP' ? 'selected' : '' ?>>2ème année CP</option>
                        <option value="1CS" <?= ($_GET['niveau'] ?? '') == '1CS' ? 'selected' : '' ?>>1ère année CS</option>
                        <option value="2CS" <?= ($_GET['niveau'] ?? '') == '2CS' ? 'selected' : '' ?>>2ème année CS</option>
                        <option value="3CS" <?= ($_GET['niveau'] ?? '') == '3CS' ? 'selected' : '' ?>>3ème année CS</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Tableau des étudiants -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($etudiants)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-user-slash fa-4x text-muted mb-3"></i>
                    <h5>Aucun étudiant trouvé</h5>
                    <p class="text-muted">Aucun étudiant ne correspond à vos critères de recherche</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>CNE</th>
                                <th>Nom & Prénom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Filière</th>
                                <th>Niveau</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($etudiants as $etudiant): ?>
                                <tr>
                                    <td>#<?= $etudiant['id'] ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= htmlspecialchars($etudiant['cne']) ?></span>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($etudiant['email']) ?></td>
                                    <td><?= htmlspecialchars($etudiant['telephone']) ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?= htmlspecialchars($etudiant['filiere']) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($etudiant['niveau']) ?></span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($etudiant['date_creation'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" 
                                                    data-bs-target="#modalEtudiant<?= $etudiant['id'] ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="/admin/inscriptions?search=<?= urlencode($etudiant['cne']) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="fas fa-file-alt"></i>
                                            </a>
                                        </div>
                                        
                                        <!-- Modal de visualisation -->
                                        <div class="modal fade" id="modalEtudiant<?= $etudiant['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-user me-2"></i>
                                                            Fiche étudiant
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-4 text-center mb-4">
                                                                <?php if ($etudiant['photo']): ?>
                                                                    <img src="<?= htmlspecialchars($etudiant['photo']) ?>" 
                                                                         class="img-fluid rounded-circle mb-3" 
                                                                         style="width: 150px; height: 150px; object-fit: cover;">
                                                                <?php else: ?>
                                                                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3" 
                                                                         style="width: 150px; height: 150px;">
                                                                        <i class="fas fa-user fa-4x text-white"></i>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <h5><?= htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) ?></h5>
                                                                <p class="text-muted"><?= htmlspecialchars($etudiant['cne']) ?></p>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <table class="table table-bordered">
                                                                    <tr>
                                                                        <th width="40%">Email</th>
                                                                        <td><?= htmlspecialchars($etudiant['email']) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Téléphone</th>
                                                                        <td><?= htmlspecialchars($etudiant['telephone']) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Date de naissance</th>
                                                                        <td><?= date('d/m/Y', strtotime($etudiant['date_naissance'])) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Lieu de naissance</th>
                                                                        <td><?= htmlspecialchars($etudiant['lieu_naissance']) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Adresse</th>
                                                                        <td><?= htmlspecialchars($etudiant['adresse']) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Filière</th>
                                                                        <td><?= htmlspecialchars($etudiant['filiere']) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Niveau</th>
                                                                        <td><?= htmlspecialchars($etudiant['niveau']) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Date d'inscription</th>
                                                                        <td><?= date('d/m/Y à H:i', strtotime($etudiant['date_creation'])) ?></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= $page == 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page - 1 ?>&<?= http_build_query($_GET) ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query($_GET) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?= $page == $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page + 1 ?>&<?= http_build_query($_GET) ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>