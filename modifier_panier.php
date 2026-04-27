<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/cookies.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $delta = intval($_POST['delta'] ?? 0);
    
    if (!$product_id || !isset($_SESSION['panier'][$product_id])) {
        echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
        exit();
    }
    
    // Supprimer si delta est très négatif ou si la quantité devient 0
    if ($delta <= -999 || $_SESSION['panier'][$product_id]['quantite'] + $delta <= 0) {
        unset($_SESSION['panier'][$product_id]);
        $removed = true;
    } else {
        $_SESSION['panier'][$product_id]['quantite'] += $delta;
        $removed = false;
    }

    if (empty($_SESSION['panier'])) {
        freshopia_clear_cart_cookie();
    } else {
        freshopia_save_cart_cookie($_SESSION['panier']);
    }
    
    // Recalculer les totaux
    $subtotal = 0;
    foreach ($_SESSION['panier'] as $item) {
        $subtotal += $item['prix'] * $item['quantite'];
    }
    $livraison = 7.00;
    $total_final = $subtotal + $livraison;
    
    $response = [
        'success' => true,
        'removed' => $removed,
        'subtotal' => $subtotal,
        'livraison' => $livraison,
        'total_final' => $total_final,
        'cart_empty' => empty($_SESSION['panier'])
    ];
    
    if (!$removed) {
        $response['new_quantity'] = $_SESSION['panier'][$product_id]['quantite'];
        $response['item_total'] = $_SESSION['panier'][$product_id]['prix'] * $_SESSION['panier'][$product_id]['quantite'];
    }
    
    echo json_encode($response);
}
?>