<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/cookies.php';

header('Content-Type: application/json');

// Debug - voir ce qui se passe
error_log("=== valider_commande.php exécuté ===");
error_log("Session user_id: " . ($_SESSION['user_id'] ?? 'non défini'));

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit();
}

if (empty($_SESSION['panier'])) {
    echo json_encode(['success' => false, 'message' => 'Panier vide']);
    exit();
}

// Calculer le total
$subtotal = 0;
foreach ($_SESSION['panier'] as $item) {
    $subtotal += $item['prix'] * $item['quantite'];
}
$frais_livraison = 7.00;
$total_final = $subtotal + $frais_livraison;

try {
    $pdo->beginTransaction();
    
    // Vérifier que la table commandes existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'commandes'");
    if ($stmt->rowCount() == 0) {
        throw new Exception("La table 'commandes' n'existe pas. Veuillez exécuter le script SQL d'installation.");
    }
    
    // Créer la commande
    $stmt = $pdo->prepare("INSERT INTO commandes (utilisateur_id, total, frais_livraison) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $total_final, $frais_livraison]);
    $commande_id = $pdo->lastInsertId();
    
    // Ajouter les détails de la commande
    $stmt = $pdo->prepare("INSERT INTO commande_details (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['panier'] as $item) {
        $stmt->execute([$commande_id, $item['id'], $item['quantite'], $item['prix']]);
    }
    
    $pdo->commit();
    
    // Vider le panier
    $_SESSION['panier'] = [];
    freshopia_clear_cart_cookie();
    
    echo json_encode(['success' => true, 'message' => 'Commande validée avec succès ! Merci pour votre achat.']);
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Erreur validation commande: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>