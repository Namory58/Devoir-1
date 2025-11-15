<?php
define('DB_HOST', '127.0.0.1'); // <-- utiliser TCP/IP
define('DB_NAME', 'db_feedback');
define('DB_USER', 'root');       // mettre ton utilisateur MySQL
define('DB_PASS', '');           // mettre ton mot de passe MySQL

function getPDOConnection()
{
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}
?>