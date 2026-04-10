<?php
require 'includes/config.php';
require 'includes/functions.php';

if (isset($_POST['login'])) {
    $stmt = $pdo->prepare("
        SELECT u.*, c.name as city_name 
        FROM users u 
        JOIN cities c ON u.city_id = c.id 
        WHERE email = ?
    ");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['city_id'] = $user['city_id'];
        $_SESSION['city_name'] = $user['city_name'];

        writeLog($pdo, $_SESSION['user_id'], "Connexion réussie");

        header($user['role'] == 'admin' ? 'Location: admin/index.php' : 'Location: agent/dashboard.php');
        exit;
    } else {
        $error = "Identifiants invalides. Veuillez réessayer.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Transfert Pro Tchad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #0039a6 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
        }
        .brand-logo {
            width: 70px;
            height: 70px;
            background: #e7f0ff;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
            border-color: #0d6efd;
        }
        .btn-login {
            border-radius: 8px;
            padding: 0.75rem;
            font-weight: 600;
            background: #0d6efd;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }
        .input-group-text {
            background: transparent;
            border-right: none;
            color: #adb5bd;
        }
        .form-control {
            border-left: none;
        }
        .input-group:focus-within .input-group-text {
            color: #0d6efd;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center">
        <div class="brand-logo">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h3 class="fw-bold text-dark mb-1">Transfert Pro</h3>
        <p class="text-muted mb-4 small">Gestion Multi-Agences Tchad</p>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger d-flex align-items-center p-2 mb-4 shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 small"></i>
            <div class="small"><?= $error ?></div>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Adresse Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="nom@agence.td" required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between">
                <label class="form-label">Mot de passe</label>
            </div>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-primary btn-login w-100 mb-3">
            Se connecter <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted mb-0">Besoin d'aide ? Contactez le siège à N'Djamena.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>