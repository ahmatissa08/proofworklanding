<?php
include 'db.php';

// Stats
$total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='en_attente'")->fetchColumn();

// Liste
$bookings = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin ServiLocal - Gestion</title>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2C5F2D; --accent: #FF6B35; --danger: #e74c3c; --bg: #f4f7f6; }
        body { font-family: 'Karla', sans-serif; background: var(--bg); padding: 40px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #666; }

        .btn { padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; color: white; margin-right: 5px; transition: 0.3s; }
        .btn-check { background: var(--primary); }
        .btn-delete { background: var(--danger); }
        .btn:hover { opacity: 0.8; transform: scale(1.05); }

        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .status-en_attente { background: #ffeaa7; color: #d35400; }
        .status-confirme { background: #55efc4; color: #00b894; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Gestion des Réservations</h1>
        <a href="index.php" style="text-decoration:none; color:var(--primary)">← Voir le site</a>
    </div>

    <div class="stats">
        <div class="card"><h3>Total</h3><p><?php echo $total; ?></p></div>
        <div class="card"><h3>En Attente</h3><p><?php echo $pending; ?></p></div>
        <div class="card"><h3>Aujourd'hui</h3><p><?php echo date('d M'); ?></p></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Client</th>
                <th>Service / Pro</th>
                <th>Date & Heure</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr id="row-<?php echo $b['id']; ?>">
                <td>
                    <strong><?php echo htmlspecialchars($b['client_name']); ?></strong><br>
                    <small><?php echo $b['client_phone']; ?></small>
                </td>
                <td>
                    <?php echo htmlspecialchars($b['provider_name']); ?>
                </td>
                <td>
                    <?php echo $b['booking_date']; ?> à <?php echo $b['booking_time']; ?>
                </td>
                <td>
                    <span class="status-badge status-<?php echo $b['status']; ?>" id="badge-<?php echo $b['id']; ?>">
                        <?php echo $b['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if($b['status'] == 'en_attente'): ?>
                    <button class="btn btn-check" onclick="handleAction(<?php echo $b['id']; ?>, 'confirmer')">✔ Confirmer</button>
                    <?php endif; ?>
                    <button class="btn btn-delete" onclick="handleAction(<?php echo $b['id']; ?>, 'supprimer')">🗑 Supprimer</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
async function handleAction(id, action) {
    if (action === 'supprimer' && !confirm('Supprimer cette réservation ?')) return;

    const formData = new FormData();
    formData.append('id', id);
    formData.append('action', action);

    const response = await fetch('update_booking.php', { method: 'POST', body: formData });
    const result = await response.json();

    if (result.success) {
        if (action === 'confirmer') {
            const badge = document.getElementById('badge-' + id);
            badge.className = 'status-badge status-confirme';
            badge.innerText = 'confirme';
            event.target.remove(); // Supprime le bouton confirmer
        } else {
            document.getElementById('row-' + id).remove();
        }
    } else {
        alert("Erreur: " + result.error);
    }
}
</script>

</body>
</html>