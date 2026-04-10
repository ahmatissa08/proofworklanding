<?php 
require '../includes/config.php';
require '../includes/functions.php';
checkAuth('admin');

// Récupération des 50 derniers logs avec jointures
$sql = "SELECT l.*, u.name as user_name, c.name as city_name 
        FROM logs l 
        LEFT JOIN users u ON l.user_id = u.id 
        LEFT JOIN cities c ON u.city_id = c.id
        ORDER BY l.created_at DESC 
        LIMIT 50";
$logs = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sécurité & Logs | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7fe; color: #2b3674; }
        .log-container { background: white; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); border: none; overflow: hidden; }
        
        .table thead th { 
            background: #f8f9fa; 
            color: #a3aed0; 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 0.1em; 
            padding: 20px;
            border: none;
        }
        .table tbody td { padding: 18px 20px; border-bottom: 1px solid #f1f4f9; vertical-align: middle; }
        
        .ip-address { font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; color: #718096; background: #edf2f7; padding: 2px 8px; border-radius: 6px; }
        .timestamp { font-size: 0.85rem; color: #4a5568; white-space: nowrap; }
        
        .action-pill { padding: 6px 12px; border-radius: 10px; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }
        .pill-success { background: #e6faf5; color: #05cd99; }
        .pill-primary { background: #f4f7fe; color: #4318ff; }
        .pill-danger { background: #fff5f5; color: #e53e3e; }
        .pill-default { background: #f7fafc; color: #718096; }

        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-initial { width: 32px; height: 32px; background: #4318ff; color: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4 px-2">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="bi bi-shield-check text-primary me-2"></i>Audit Système</h2>
            <p class="text-muted mb-0 small">Surveillance en temps réel des activités agences.</p>
        </div>
        <div>
            <button onclick="window.location.reload()" class="btn btn-white bg-white shadow-sm border rounded-pill px-3 me-2">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
            <a href="index.php" class="btn btn-dark rounded-pill px-4 shadow-sm">Dashboard</a>
        </div>
    </div>

    <div class="card log-container">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Horodatage</th>
                        <th>Utilisateur</th>
                        <th>Localisation</th>
                        <th>Action</th>
                        <th>Source IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <?php 
                        // Définition dynamique du style selon l'action
                        $pillClass = 'pill-default';
                        $icon = 'bi-info-circle';
                        
                        if(strpos($log['action'], 'Paiement') !== false) {
                            $pillClass = 'pill-success'; $icon = 'bi-check-all';
                        } elseif(strpos($log['action'], 'Transfert') !== false) {
                            $pillClass = 'pill-primary'; $icon = 'bi-send';
                        } elseif(strpos($log['action'], 'Désactivation') !== false || strpos($log['action'], 'Erreur') !== false) {
                            $pillClass = 'pill-danger'; $icon = 'bi-exclamation-triangle';
                        }
                    ?>
                    <tr>
                        <td class="timestamp">
                            <i class="bi bi-calendar3 me-1 text-muted"></i> <?= date('d/m/Y', strtotime($log['created_at'])) ?>
                            <div class="fw-bold"><?= date('H:i:s', strtotime($log['created_at'])) ?></div>
                        </td>
                        <td>
                            <div class="user-info">
                                <div class="user-initial"><?= strtoupper(substr($log['user_name'] ?? 'S', 0, 1)) ?></div>
                                <div>
                                    <div class="fw-bold text-dark small"><?= htmlspecialchars($log['user_name'] ?? 'Système') ?></div>
                                    <div class="text-muted" style="font-size: 0.7rem;">ID: #<?= $log['user_id'] ?? 'SYS' ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border-0 px-3 py-2 rounded-pill small">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($log['city_name'] ?? 'Central') ?>
                            </span>
                        </td>
                        <td>
                            <span class="action-pill <?= $pillClass ?>">
                                <i class="bi <?= $icon ?>"></i>
                                <?= htmlspecialchars($log['action']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="ip-address"><?= $log['ip_address'] ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if(empty($logs)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-archive fs-1 text-muted d-block mb-3"></i>
                            <p class="text-muted">Aucune activité détectée sur les serveurs.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3 text-center">
            <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 1px;">
                Fin du journal - 50 dernières entrées
            </small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>