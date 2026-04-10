<?php 
require '../includes/config.php';
require '../includes/functions.php';
checkAuth('agent');

if (isset($_POST['send'])) {
    $code = generateTXCode($pdo);
    // On peut imaginer enregistrer les frais aussi dans la BDD si la table est prête
    $fees = calculateFees($_POST['amount']);
    
    $sql = "INSERT INTO transactions (code, sender_name, sender_phone, receiver_name, receiver_phone, amount, origin_city_id, dest_city_id, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $code, $_POST['s_name'], $_POST['s_phone'], $_POST['r_name'], 
        $_POST['r_phone'], $_POST['amount'], $_SESSION['city_id'], $_POST['dest_city'], $_SESSION['user_id']
    ]);
    
    // Log de l'action
    writeLog($pdo, $_SESSION['user_id'], "Envoi de " . $_POST['amount'] . " FCFA - Code: $code");
    
    $success_msg = "Le transfert a été enregistré avec succès.";
    $final_code = $code;
}
$cities = $pdo->query("SELECT * FROM cities")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Transfert | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .card-transfert { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .section-title { font-size: 0.85rem; font-weight: 700; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; display: flex; align-items: center; }
        .section-title i { margin-right: 8px; color: #0d6efd; }
        .form-control, .form-select { border-radius: 10px; padding: 12px 15px; border: 1px solid #e0e0e0; background-color: #fcfcfc; }
        .form-control:focus { background-color: #fff; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1); border-color: #0d6efd; }
        .btn-confirm { border-radius: 12px; padding: 15px; font-weight: 600; letter-spacing: 0.5px; transition: all 0.3s; }
        .btn-confirm:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3); }
        .code-display { background: #fff3cd; border: 2px dashed #ffc107; border-radius: 15px; padding: 20px; text-align: center; margin-bottom: 25px; }
        .code-value { font-size: 2rem; font-weight: 800; color: #856404; font-family: 'Courier New', monospace; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card card-transfert mx-auto" style="max-width: 650px;">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Nouveau Transfert</h3>
                <a href="dashboard.php" class="btn-close" aria-label="Close"></a>
            </div>

            <?php if(isset($success_msg)): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $success_msg ?>
                </div>
                <div class="code-display shadow-sm">
                    <p class="text-muted mb-1 small">Veuillez remettre ce code à l'expéditeur :</p>
                    <div class="code-value"><?= $final_code ?></div>
                    <button class="btn btn-sm btn-outline-warning mt-2" onclick="window.print()">
                        <i class="bi bi-printer"></i> Imprimer le reçu
                    </button>
                </div>
                <div class="text-center">
                    <a href="envoi.php" class="btn btn-primary rounded-pill px-4">Nouveau transfert</a>
                    <a href="dashboard.php" class="btn btn-link text-secondary">Retour au dashboard</a>
                </div>
            <?php else: ?>

                <form method="POST">
                    <div class="section-title"><i class="bi bi-person-up"></i> Expéditeur</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-7">
                            <input type="text" name="s_name" class="form-control" placeholder="Nom complet de l'expéditeur" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="s_phone" class="form-control" placeholder="Téléphone" required>
                        </div>
                    </div>

                    <div class="section-title"><i class="bi bi-person-down"></i> Bénéficiaire</div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <input type="text" name="r_name" class="form-control" placeholder="Nom complet du bénéficiaire" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="r_phone" class="form-control" placeholder="Téléphone" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="small text-muted mb-2 ms-1">Ville de destination (Provinciale)</label>
                        <select name="dest_city" class="form-select">
                            <?php foreach($cities as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="section-title"><i class="bi bi-currency-exchange"></i> Détails financiers</div>
                    <div class="input-group mb-4">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-cash-stack text-success"></i></span>
                        <input type="number" name="amount" class="form-control border-start-0" placeholder="Montant à envoyer (FCFA)" required>
                        <span class="input-group-text bg-light fw-bold">FCFA</span>
                    </div>

                    <button name="send" type="submit" class="btn btn-success btn-confirm w-100 shadow-sm">
                        CONFIRMER ET GÉNÉRER LE CODE <i class="bi bi-shield-check ms-2"></i>
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="dashboard.php" class="text-decoration-none small text-secondary">Annuler l'opération</a>
                    </div>
                </form>

            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>