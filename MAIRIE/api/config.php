<?php
// ═══════════════════════════════════════════════════════════
// CONFIGURATION BASE DE DONNÉES — Mairie de N'Djaména
// Modifiez ces paramètres selon votre serveur phpMyAdmin
// ═══════════════════════════════════════════════════════════

define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'mairie_ndjamena');
define('DB_USER',    'root');       // ← Votre utilisateur MySQL
define('DB_PASS',    '');           // ← Votre mot de passe MySQL
define('DB_CHARSET', 'utf8mb4');

// ─── Connexion PDO (singleton) ─────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(503);
            die(json_encode([
                'success' => false,
                'error'   => 'Connexion base de données impossible : ' . $e->getMessage(),
                'hint'    => 'Vérifiez DB_HOST, DB_NAME, DB_USER, DB_PASS dans api/config.php'
            ]));
        }
    }
    return $pdo;
}

// ─── Helpers JSON ──────────────────────────────────────────
function ok($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function err(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}
function body(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

// ─── Générer référence auto ────────────────────────────────
function nextRef(string $prefix, string $table, string $col): string {
    $year = date('Y');
    $stmt = db()->prepare(
        "SELECT MAX(CAST(SUBSTRING_INDEX($col,'-',-1) AS UNSIGNED)) as mx 
         FROM $table WHERE $col LIKE ?"
    );
    $stmt->execute(["$prefix-$year-%"]);
    $max = (int)($stmt->fetchColumn() ?? 0);
    return sprintf('%s-%s-%04d', $prefix, $year, $max + 1);
}

// ─── Log activité ──────────────────────────────────────────
function logAction(string $action, string $entite, $entiteId, string $detail = ''): void {
    try {
        db()->prepare(
            "INSERT INTO activite_log(action,entite,entite_id,detail,cree_le) VALUES(?,?,?,?,NOW())"
        )->execute([$action, $entite, $entiteId, $detail]);
    } catch(Throwable) {}
}