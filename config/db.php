<?php
// ============================================
// config/db.php — Connexion PDO
// SuperCar | MultiSys SSII
// ============================================
define('DB_HOST', 'mysql-fanekenasupercar.alwaysdata.net');
define('DB_USER', 'fanekenasupercar');
define('DB_PASS', 'kivamaty');
define('DB_NAME', 'fanekenasupercar_diary');
define('DB_CHARSET', 'utf8mb4');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Connexion BDD échouée: ' . $e->getMessage());
        }
    }
    return $pdo;
}
?>