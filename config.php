<?php
// Connexion MySQL avec PDO
$host   = 'localhost';
$dbname = 'velora';
$user   = 'root';
$pass   = '';     

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("❌ Connexion échouée : " . $e->getMessage());
}

// Session pour le panier
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
