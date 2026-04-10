<?php
// Générer un code unique de 8 caractères
function writeLog($pdo, $user_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $pdo->prepare("INSERT INTO logs (user_id, action, ip_address) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $action, $ip]);
}
function generateTXCode($pdo) {
    do {
        $code = "TX-" . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare("SELECT id FROM transactions WHERE code = ?");
        $stmt->execute([$code]);
    } while ($stmt->fetch());
    return $code;
}

// Calcul des frais (exemple : 2%)
function calculateFees($amount) {
    return $amount * 0.02;
}

// Formater les montants en FCFA
function formatMoney($amount) {
    return number_format($amount, 0, ',', ' ') . " FCFA";
}

?>