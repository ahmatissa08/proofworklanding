<?php 
require '../includes/config.php';
require '../includes/functions.php';
checkAuth('admin');

// Récupération des filtres
$where = "WHERE 1=1";
$params = [];

if (!empty($_GET['status'])) {
    $where .= " AND t.status = ?";
    $params[] = $_GET['status'];
}

if (!empty($_GET['city'])) {
    $where .= " AND (t.origin_city_id = ? OR t.dest_city_id = ?)";
    $params[] = $_GET['city'];
    $params[] = $_GET['city'];
}

// Requête principale optimisée
$sql = "SELECT t.*, 
        c1.name as city_origin, 
        c2.name as city_dest, 
        u.name as agent_name 
        FROM transactions t
        JOIN cities c1 ON t.origin_city_id = c1.id
        JOIN cities c2 ON t.dest_city_id = c2.id
        JOIN users u ON t.created_by = u.id
        $where 
        ORDER BY t.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Calcul du total filtré pour l'affichage dynamique
$filtered_total = array_sum(array_column($transactions, 'amount'));
$cities = $pdo->query("SELECT * FROM cities ORDER BY name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal des Flux | Transfert Pro Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .page-header { background: white; padding: 2rem 0; margin-bottom: 2rem; border-bottom: 1px solid #e0e6ed; }
        .filter-card { border-radius: 15px; border: none; }
        .table-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .table thead th { background: #f8f9fa; color: #4b5563; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; border: none; }
        .font-monospace { font-family: 'JetBrains Mono', 'Fira Code', monospace !important; font-size: 0.9rem; }
        .trajet-box { display: flex; align-items: center; gap: 8px; font-weight: 500; }
        .badge-status { border-radius: 6px; padding: 6px 12px; font-weight: 600; font-size: 0.7rem; }
        .summary-pill { background: #e0e7ff; color: #4338ca; padding: 8px 20px; border-radius: 50px; font-weight: 700; }
    </style>
</head>
<body>

<div class="page-header shadow-sm">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-0 text-dark">Journal des Transactions</h2>
                <p class="text-muted mb-0">Audit complet des mouvements de fonds du réseau.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="summary-pill shadow-sm">
                    <i class="bi bi-calculator me-2"></i> Total Filtré : <?= number_format($filtered_total, 0, '.', ' ') ?> FCFA
                </div>
                <a href="index.php" class="btn btn-dark rounded-pill px-4">
                    <i class="bi bi-grid-fill me-2"></i> Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    <div class="card filter-card shadow-sm mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase text-muted">Zone Géographique</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt"></i></span>
                        <select name="city" class="form-select bg-light border-start-0">
                            <option value="">Toutes les provinces</option>
                            <?php foreach($cities as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (isset($_GET['city']) && $_GET['city'] == $c['id']) ? 'selected' : '' ?>>
                                    <?= $c['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase text-muted">État du transfert</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-funnel"></i></span>
                        <select name="status" class="form-select bg-light border-start-0">
                            <option value="">Tous les statuts</option>
                            <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>En attente</option>
                            <option value="paid" <?= (isset($_GET['status']) && $_GET['status'] == 'paid') ? 'selected' : '' ?>>Payé / Décaissé</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3 shadow-sm">
                        APPLIQUER LES FILTRES
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="transactions.php" class="btn btn-link w-100 text-secondary small fw-bold text-decoration-none">
                        Effacer tout
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="table-container shadow-sm border">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Horodatage</th>
                        <th>Code Unique</th>
                        <th>Parties Prenantes (Env → Réc)</th>
                        <th>Flux (Trajet)</th>
                        <th>Montant Net</th>
                        <th>Agent Responsable</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($transactions) > 0): ?>
                        <?php foreach($transactions as $t): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">
                                    <?= date('d M Y', strtotime($t['created_at'])) ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock"></i> <?= date('H:i', strtotime($t['created_at'])) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-white text-primary border border-primary-subtle font-monospace px-2 py-1">
                                    <?= $t['code'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark"><?= htmlspecialchars($t['sender_name']) ?></div>
                                <i class="bi bi-arrow-down text-muted mx-2" style="font-size: 0.7rem;"></i>
                                <div class="small text-primary fw-bold"><?= htmlspecialchars($t['receiver_name']) ?></div>
                            </td>
                            <td>
                                <div class="trajet-box">
                                    <span class="small bg-light px-2 rounded"><?= $t['city_origin'] ?></span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                    <span class="small bg-primary-subtle text-primary px-2 rounded fw-bold"><?= $t['city_dest'] ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold fs-6"><?= number_format($t['amount'], 0, '.', ' ') ?></span>
                                <small class="text-muted fw-bold">FCFA</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-circle me-2 text-muted"></i>
                                    <span class="small fw-medium text-secondary"><?= $t['agent_name'] ?></span>
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                <?php if($t['status'] == 'paid'): ?>
                                    <span class="badge-status bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-check-circle-fill me-1"></i> PAYÉ
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status bg-warning-subtle text-warning border border-warning-subtle">
                                        <i class="bi bi-hourglass-split me-1"></i> EN ATTENTE
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                                <span class="text-muted fw-medium">Aucun mouvement ne correspond à votre recherche.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>