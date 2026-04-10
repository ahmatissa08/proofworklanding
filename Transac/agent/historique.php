<?php 
require '../includes/config.php';
checkAuth('agent');

$stmt = $pdo->prepare("
    SELECT t.*, c.name as dest_city 
    FROM transactions t 
    JOIN cities c ON t.dest_city_id = c.id 
    WHERE created_by = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$trans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .card-table { border-radius: 15px; border: none; overflow: hidden; }
        .table thead { background-color: #f1f5f9; }
        .table thead th { 
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 1.25rem 1rem;
            border-bottom: none;
        }
        .table tbody td { padding: 1rem; vertical-align: middle; color: #334155; }
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .bg-pending { background-color: #fef3c7; color: #92400e; }
        .bg-paid { background-color: #dcfce7; color: #166534; }
        .tx-code { font-family: 'Monaco', 'Consolas', monospace; font-weight: 600; color: #0d6efd; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Mon Historique</h3>
            <p class="text-muted small mb-0">Liste complète de vos transferts effectués</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="card card-table shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Code Unique</th>
                        <th>Bénéficiaire</th>
                        <th>Destination</th>
                        <th>Montant</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($trans) > 0): ?>
                        <?php foreach($trans as $t): ?>
                        <tr>
                            <td class="small text-muted">
                                <?= date('d/m/Y', strtotime($t['created_at'])) ?>
                            </td>
                            <td><span class="tx-code"><?= $t['code'] ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($t['receiver_name']) ?></div>
                                <div class="small text-muted" style="font-size: 0.8rem;"><?= $t['receiver_phone'] ?></div>
                            </td>
                            <td>
                                <i class="bi bi-geo-alt-fill text-danger small"></i> <?= $t['dest_city'] ?>
                            </td>
                            <td class="fw-bold">
                                <?= number_format($t['amount'], 0, '.', ' ') ?> <small>FCFA</small>
                            </td>
                            <td class="text-center">
                                <?php if($t['status'] == 'paid'): ?>
                                    <span class="status-badge bg-paid">
                                        <i class="bi bi-check2-circle me-1"></i> Payé
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge bg-pending">
                                        <i class="bi bi-clock-history me-1"></i> En attente
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted small">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Aucun transfert enregistré pour le moment.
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