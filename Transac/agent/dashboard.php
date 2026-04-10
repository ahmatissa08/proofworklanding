<?php 
require '../includes/config.php';
checkAuth('agent');

// Stats agent du jour
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*), SUM(amount) FROM transactions WHERE created_by = ? AND DATE(created_at) = ?");
$stmt->execute([$_SESSION['user_id'], $today]);
$row = $stmt->fetch();
$count = $row[0] ?? 0;
$total_day = $row[1] ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Agent | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar { background: #ffffff; border-bottom: 1px solid #e0e0e0; }
        .welcome-section { background: #ffffff; border-radius: 15px; padding: 2rem; border: 1px solid #edf2f7; }
        
        .action-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            overflow: hidden;
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .stat-pill {
            background: #f1f5f9;
            border-radius: 50px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            color: #475569;
            display: inline-flex;
            align-items: center;
        }
    </style>
</head>
<body>

<nav class="navbar sticky-top mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold text-primary">
            <i class="bi bi-send-fill me-2"></i>Transfert Pro
        </span>
        <div class="d-flex align-items-center">
            <span class="me-3 small text-muted d-none d-md-inline">
                <i class="bi bi-geo-alt-fill text-danger"></i> Agence : <strong><?= $_SESSION['city_name'] ?></strong>
            </span>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm fw-600">
                <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Déconnexion</span>
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="welcome-section shadow-sm mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold text-dark mb-1">Bonjour, <?= explode(' ', $_SESSION['user_name'])[0] ?> 👋</h2>
                <p class="text-muted mb-0">Voici le résumé de votre activité aujourd'hui (<?= date('d M Y') ?>)</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="stat-pill">
                    <i class="bi bi-calculator me-2"></i> <?= $count ?> Transactions
                </div>
                <div class="stat-pill ms-2">
                    <i class="bi bi-cash-stack me-2"></i> <?= number_format($total_day, 0, '.', ' ') ?> FCFA
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <a href="envoi.php" class="text-decoration-none">
                <div class="card action-card h-100 shadow-sm border-start border-primary border-4">
                    <div class="card-body p-4">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-arrow-up-right-circle-fill"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Effectuer un Envoi</h4>
                        <p class="text-muted small">Enregistrez un nouveau transfert pour un client expéditeur.</p>
                        <span class="btn btn-primary btn-sm rounded-pill px-3">Démarrer l'envoi</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="reception.php" class="text-decoration-none">
                <div class="card action-card h-100 shadow-sm border-start border-success border-4">
                    <div class="card-body p-4">
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="bi bi-arrow-down-left-circle-fill"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Valider un Retrait</h4>
                        <p class="text-muted small">Vérifiez un code de retrait et payez le bénéficiaire.</p>
                        <span class="btn btn-success btn-sm rounded-pill px-3">Vérifier un code</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 mt-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Dernières opérations</h5>
                        <p class="text-muted small mb-0">Consultez vos transactions passées et les reçus.</p>
                    </div>
                    <a href="historique.php" class="btn btn-dark rounded-pill px-4 shadow-sm">
                        <i class="bi bi-list-ul me-2"></i>Voir l'historique
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center mt-5 mb-4 text-muted small">
    Transfert Pro Tchad &bull; Système Sécurisé v2.0
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>