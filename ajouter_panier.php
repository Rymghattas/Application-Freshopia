<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/cookies.php';

header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $nom = $_POST['nom'] ?? '';
    $prix = $_POST['prix'] ?? null;
    
    if (!$product_id || !$nom || !$prix) {
        echo json_encode(['success' => false, 'message' => 'Données manquantes']);
        exit();
    }
    
    // Initialiser le panier si nécessaire
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    
    // Ajouter ou mettre à jour le produit dans le panier
    if (isset($_SESSION['panier'][$product_id])) {
        $_SESSION['panier'][$product_id]['quantite']++;
    } else {
        $_SESSION['panier'][$product_id] = [
            'id' => $product_id,
            'nom' => $nom,
            'prix' => $prix,
            'quantite' => 1
        ];
    }

    freshopia_save_cart_cookie($_SESSION['panier']);
    
    // Calculer le nombre total d'articles
    $cartCount = 0;
    foreach ($_SESSION['panier'] as $item) {
        $cartCount += $item['quantite'];
    }
    
    echo json_encode(['success' => true, 'cart_count' => $cartCount]);
}
?>