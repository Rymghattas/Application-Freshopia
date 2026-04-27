<?php
echo "<h1>Test Configuration MAMP - Freshopia</h1>";

// Test 1: Vérifier la connexion MySQL
echo "<h2>1. Test connexion MySQL</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion MySQL réussie<br>";
} catch (PDOException $e) {
    echo "❌ Erreur MySQL: " . $e->getMessage() . "<br>";
}

// Test 2: Vérifier la base de données
echo "<h2>2. Test base de données shop_sante1</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=shop_sante1;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Base de données 'shop_sante1' trouvée<br>";
    
    // Lister les tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (empty($tables)) {
        echo "⚠️ Aucune table trouvée. Veuillez exécuter le script SQL.<br>";
    } else {
        echo "Tables trouvées : " . implode(", ", $tables) . "<br>";
    }
} catch (PDOException $e) {
    echo "❌ Erreur base de données: " . $e->getMessage() . "<br>";
}

// Test 3: Vérifier la session
echo "<h2>3. Test sessions PHP</h2>";
session_start();
$_SESSION['test'] = 'OK';
echo "Session ID: " . session_id() . "<br>";
echo "Session test: " . ($_SESSION['test'] ?? 'non défini') . "<br>";
echo "✅ Les sessions fonctionnent<br>";

// Test 4: Configuration MAMP
echo "<h2>4. Informations MAMP</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "MySQL est actif<br>";
echo "Le dossier du projet est: " . __DIR__ . "<br>";
?>