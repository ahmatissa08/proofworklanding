<?php
include 'db.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $action = $_POST['action'];

    try {
        if ($action === 'confirmer') {
            $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirme' WHERE id = ?");
            $stmt->execute([$id]);
        } elseif ($action === 'supprimer') {
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->execute([$id]);
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>