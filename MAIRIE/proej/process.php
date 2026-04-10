<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO bookings (client_name, client_email, booking_date, provider_name) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['date'], $_POST['provider']]);
    echo json_encode(["status" => "success"]);
}
?>