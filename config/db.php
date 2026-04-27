<?php
// Afficher les erreurs pour déboguer
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

$host     = 'localhost';
$dbname   = 'shop_sante1';
$user     = 'root';
$password = 'root';  // XAMPP default MySQL root password is usually empty

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );
} catch (PDOException $e) {
    die("<h1>❌ ERREUR CONNEXION BASE DE DONNÉES</h1>" . 
        "<p>Message: " . htmlspecialchars($e->getMessage()) . "</p>" .
        "<p>Vérifiez:</p>" .
        "<ul>
            <li>Host: $host</li>
            <li>DB: $dbname</li>
            <li>User: $user</li>
            <li>Password: " . (empty($password) ? "VIDE" : "****") . "</li>
        </ul>");
}

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
?>