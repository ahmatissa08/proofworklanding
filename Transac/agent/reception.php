<?php 
require '../includes/config.php';
require '../includes/functions.php';
checkAuth('agent');

$tx = null;
if (isset($_POST['verify'])) {
    $stmt = $pdo->prepare("
        SELECT t.*, c.name as origin_city 
        FROM transactions t 
        JOIN cities c ON t.origin_city_id = c.id
        WHERE t.code = ? AND t.dest_city_id = ? AND t.status = 'pending'
    ");
    $stmt->execute([trim($_POST['code']), $_SESSION['city_id']]);
    $tx = $stmt->fetch();
    
    if (!$tx) {
        $error = "Code invalide, déjà payé ou destiné à une autre province.";
    }
}

if (isset($_POST['confirm_payment'])) {
    $stmt = $pdo->prepare("UPDATE transactions SET status = 'paid', paid_at = NOW() WHERE id = ?");
    $stmt->execute([$_POST['tx_id']]);
    
    // Log de sécurité important
    writeLog($pdo, $_SESSION['user_id'], "Paiement effectué pour le code ID: " . $_POST['tx_id']);
    
    $success = "Le paiement a été validé. Vous pouvez remettre les fonds au client.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Retrait de fonds | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .search-box { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .result-card { border: 2px solid #ffc107; border-radius: 15px; background: #fffcf5; overflow: hidden; animation: fadeIn 0.3s ease; }
        .amount-display { font-size: 2.2rem; font-weight: 800; color: #198754; }
        .info-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #6c757d; font-weight: 700; }
        .info-value { font-size: 1.1rem; color: #212529; font-weight: 600; margin-bottom: 15px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="d-flex align-items-center mb-4">
                <a href="dashboard.php" class="btn btn-light rounded-circle me-3 shadow-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">Vérifier un retrait</h3>
            </div>

            <div class="search-box mb-4">
                <p class="text-muted small">Saisissez le code fourni par le client bénéficiaire :</p>
                <form method="POST" class="d-flex g-2">
                    <input type="text" name="code" class="form-control form-control-lg me-2 border-primary" 
                           placeholder="Ex: TX-A1B2C3" required 
                           value="<?= isset($_POST['code']) ? htmlspecialchars($_POST['code']) : '' ?>">
                    <button name="verify" class="btn btn-primary px-4 shadow-sm">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center">
                    <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                    <div><?= $error ?></div>
                </div>
            <?php endif; ?>

            <?php if(isset($success)): ?>
                <div class="card border-0 shadow-sm bg-success text-white p-4 text-center mb-4">
                    <i class="bi bi-check-circle-fill fs-1 mb-2"></i>
                    <h4 class="fw-bold"><?= $success ?></h4>
                    <a href="reception.php" class="btn btn-light btn-sm mt-3 rounded-pill px-4">Nouvelle vérification</a>
                </div>
            <?php endif; ?>

            <?php if($tx): ?>
                <div class="result-card shadow-lg mb-4">
                    <div class="bg-warning p-2 text-center text-dark fw-bold small">
                        <i class="bi bi-info-circle-fill me-1"></i> VÉRIFIEZ L'IDENTITÉ DU CLIENT
                    </div>
                    <div class="p-4">
                        <div class="row">
                            <div class="col-6">
                                <div class="info-label">Bénéficiaire</div>
                                <div class="info-value text-uppercase"><?= htmlspecialchars($tx['receiver_name']) ?></div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="info-label">Téléphone</div>
                                <div class="info-value"><?= $tx['receiver_phone'] ?></div>
                            </div>
                        </div>

                        <hr class="my-2 opacity-10">

                        <div class="row">
                            <div class="col-6">
                                <div class="info-label">Origine</div>
                                <div class="info-value"><?= $tx['origin_city'] ?></div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="info-label">Expéditeur</div>
                                <div class="info-value small"><?= htmlspecialchars($tx['sender_name']) ?></div>
                            </div>
                        </div>

                        <div class="text-center my-4">
                            <div class="info-label">Montant à payer</div>
                            <div class="amount-display"><?= number_format($tx['amount'], 0, '.', ' ') ?> <small style="font-size: 1rem;">FCFA</small></div>
                        </div>

                        <form method="POST" onsubmit="return confirm('Confirmez-vous avoir vérifié l\'identité et remis l\'argent ?');">
                            <input type="hidden" name="tx_id" value="<?= $tx['id'] ?>">
                            <button name="confirm_payment" class="btn btn-success btn-lg w-100 fw-bold shadow">
                                <i class="bi bi-cash-coin me-2"></i> VALIDER LE PAIEMENT
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>