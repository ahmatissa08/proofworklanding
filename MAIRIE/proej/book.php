<?php
include 'db.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (provider_name, client_name, client_phone, client_email, booking_date, booking_time, details) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_POST['provider_name'],
            $_POST['name'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['date'],
            $_POST['time'],
            $_POST['details']
        ]);

        echo json_encode(['success' => true, 'message' => 'Réservation enregistrée !']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>