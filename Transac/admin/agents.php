<?php 
require '../includes/config.php';
require '../includes/functions.php';
checkAuth('admin');

// Traitement de l'ajout d'un agent
if(isset($_POST['add_agent'])){
    $hash = password_hash($_POST['pwd'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, city_id) VALUES (?, ?, ?, 'agent', ?)");
    if($stmt->execute([$_POST['name'], $_POST['email'], $hash, $_POST['city']])){
        writeLog($pdo, $_SESSION['user_id'], "Création de l'agent : " . $_POST['name']);
        $success = "L'agent a été ajouté avec succès au réseau.";
    }
}

// Récupération des données
$agents = $pdo->query("SELECT u.*, c.name as city_name FROM users u JOIN cities c ON u.city_id = c.id WHERE role='agent' ORDER BY u.created_at DESC")->fetchAll();
$cities = $pdo->query("SELECT * FROM cities ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Agents | Transfert Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .agent-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .table thead th { background: #f8f9fa; color: #6c757d; font-size: 0.8rem; text-transform: uppercase; border: none; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f1f1; }
        .avatar-circle { width: 40px; height: 40px; background: #0d6efd; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 12px; }
        .city-badge { background: #e9ecef; color: #495057; padding: 4px 12px; border-radius: 50px; font-size: 0.85rem; font-weight: 500; }
        .modal-content { border: none; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Équipe des Agents</h2>
            <p class="text-muted small">Gérez les accès de vos collaborateurs par province.</p>
        </div>
        <div>
            <a href="index.php" class="btn btn-outline-secondary btn-sm me-2 rounded-pill px-3">Retour</a>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-person-plus-fill me-2"></i>Nouvel Agent
            </button>
        </div>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4"><?= $success ?></div>
    <?php endif; ?>

    <div class="card agent-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Collaborateur</th>
                        <th>Identifiants</th>
                        <th>Affectation</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($agents as $a): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle">
                                    <?= strtoupper(substr($a['name'], 0, 1)) ?>
                                </div>
                                <div class="fw-bold"><?= htmlspecialchars($a['name']) ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="small text-dark"><?= htmlspecialchars($a['email']) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">Agent ID: #00<?= $a['id'] ?></div>
                        </td>
                        <td>
                            <span class="city-badge"><i class="bi bi-geo-alt me-1"></i><?= $a['city_name'] ?></span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light text-primary me-1" title="Modifier"><i class="bi bi-pencil-square"></i></button>
                            <button class="btn btn-sm btn-light text-danger" title="Désactiver"><i class="bi bi-person-x-fill"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Ajouter un nouvel agent</h5>
                <button type="button" class="btn-close" data-bs-toggle="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nom Complet</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 bg-light" placeholder="ex: Ahmat Ali" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Adresse Email (Login)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 bg-light" placeholder="agent@agence.td" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Mot de passe temporaire</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                            <input type="password" name="pwd" class="form-control border-start-0 bg-light" placeholder="Minimum 6 caractères" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Agence d'affectation</label>
                        <select name="city" class="form-select bg-light">
                            <?php foreach($cities as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button name="add_agent" class="btn btn-primary w-100 btn-lg shadow rounded-pill">
                        Créer le compte agent
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>