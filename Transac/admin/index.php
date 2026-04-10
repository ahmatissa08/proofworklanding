<?php 
require '../includes/config.php';
require '../includes/functions.php'; // Pour writeLog si besoin
checkAuth('admin');

// Stats rapides avec gestion des valeurs nulles
$total_vol = $pdo->query("SELECT SUM(amount) FROM transactions WHERE status='paid'")->fetchColumn() ?: 0;
$total_pending = $pdo->query("SELECT SUM(amount) FROM transactions WHERE status='pending'")->fetchColumn() ?: 0;
$count_tx = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();

// Dernières transactions avec noms des villes pour plus de clarté
$recent_tx = $pdo->query("
    SELECT t.*, c.name as city_dest 
    FROM transactions t 
    JOIN cities c ON t.dest_city_id = c.id 
    ORDER BY t.created_at DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fe; color: #2b3674; }
        
        /* Sidebar Style */
        .sidebar { width: 280px; height: 100vh; background: #fff; border-right: 1px solid #e0e5f2; position: fixed; padding: 2rem; }
        .main-content { margin-left: 280px; padding: 2rem; width: calc(100% - 280px); }
        
        .nav-link { color: #a3aed0; font-weight: 600; padding: 0.8rem 1rem; border-radius: 12px; transition: 0.3s; margin-bottom: 0.5rem; }
        .nav-link:hover, .nav-link.active { background: #f4f7fe; color: #4318ff; }
        .nav-link i { margin-right: 12px; font-size: 1.2rem; }

        /* Stats Cards */
        .stat-card { background: #fff; border-radius: 20px; padding: 1.5rem; border: none; box-shadow: 0 4px 25px rgba(0,0,0,0.03); }
        .stat-icon { width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 1rem; }
        .icon-blue { background: #f4f7fe; color: #4318ff; }
        .icon-green { background: #e6faf5; color: #05cd99; }
        .icon-orange { background: #fff8ed; color: #ffb547; }

        .table-card { background: #fff; border-radius: 20px; border: none; padding: 1.5rem; box-shadow: 0 4px 25px rgba(0,0,0,0.03); }
        .badge-status { border-radius: 8px; padding: 5px 12px; font-weight: 700; font-size: 0.75rem; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar d-none d-lg-block">
        <div class="mb-5 text-center">
            <h3 class="fw-bold text-primary"><i class="bi bi-cpu-fill"></i> ADMIN</h3>
            <p class="text-muted small">Panel de contrôle</p>
        </div>
        
        <nav class="nav flex-column">
            <a href="index.php" class="nav-link active"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="agents.php" class="nav-link"><i class="bi bi-people-fill"></i> Gérer Agents</a>
            <a href="transactions.php" class="nav-link"><i class="bi bi-cash-stack"></i> Transactions</a>
            <a href="logs.php" class="nav-link"><i class="bi bi-shield-lock-fill"></i> Sécurité</a>
            
            <div style="margin-top: 100px;">
                <hr>
                <a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left"></i> Déconnexion</a>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <header class="mb-4">
            <h2 class="fw-bold">Statistiques Globales</h2>
            <p class="text-muted">Bienvenue sur votre interface de supervision des 23 provinces.</p>
        </header>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon icon-blue"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <p class="text-muted small mb-0 fw-bold">Volume Total Payé</p>
                        <h4 class="fw-bold mb-0"><?= number_format($total_vol, 0, '.', ' ') ?> <small>FCFA</small></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon icon-green"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <p class="text-muted small mb-0 fw-bold">Transferts Totaux</p>
                        <h4 class="fw-bold mb-0"><?= $count_tx ?> Opérations</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center">
                    <div class="stat-icon icon-orange"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <p class="text-muted small mb-0 fw-bold">Volume en Attente</p>
                        <h4 class="fw-bold mb-0 text-warning"><?= number_format($total_pending, 0, '.', ' ') ?> <small>FCFA</small></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Derniers mouvements</h4>
                <a href="transactions.php" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Voir tout</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-muted small text-uppercase">
                        <tr>
                            <th>Code</th>
                            <th>Destination</th>
                            <th>Montant</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_tx as $t): ?>
                        <tr>
                            <td><span class="fw-bold text-primary font-monospace"><?= $t['code'] ?></span></td>
                            <td><i class="bi bi-geo-alt text-danger"></i> <?= $t['city_dest'] ?></td>
                            <td class="fw-bold"><?= number_format($t['amount'], 0, '.', ' ') ?> FCFA</td>
                            <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                            <td>
                                <?php if($t['status'] == 'paid'): ?>
                                    <span class="badge-status bg-success-subtle text-success">PAYÉ</span>
                                <?php else: ?>
                                    <span class="badge-status bg-warning-subtle text-warning">EN ATTENTE</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <footer class="mt-5 text-center text-muted small">
            &copy; 2026 Transfert Pro - Système de Gestion Centralisé
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>