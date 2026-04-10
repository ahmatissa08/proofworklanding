<?php
session_start();
$host = 'localhost';
$db   = 'transfert_argent';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Protection des pages
function checkAuth($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../index.php');
        exit();
    }
    if ($role && $_SESSION['role'] !== $role) {
        die("Accès refusé : Autorisation insuffisante.");
    }
}
?>