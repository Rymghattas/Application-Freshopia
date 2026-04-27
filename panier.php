<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/cookies.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

// Initialiser le panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = freshopia_load_cart_cookie();
}

freshopia_save_cart_cookie($_SESSION['panier']);

$panier = $_SESSION['panier'];
$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}
$frais_livraison = 7.00;
$total_final = $total + $frais_livraison;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freshopia - Mon Panier</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #fefaf5; color: #2d3e2b; }
        :root {
            --beige-mid: #f4e9da;
            --pastel-green: #c8e0c3;
            --soft-green: #9bc48f;
            --deep-green: #558b2f;
            --accent-red: #e07c4c;
            --card-white: #ffffff;
            --shadow-sm: 0 8px 20px rgba(0,0,0,0.03);
            --shadow-md: 0 12px 28px rgba(0,0,0,0.08);
        }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 28px; }
        .top-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid var(--beige-mid); flex-wrap: wrap; gap: 20px; }
        .logo-area { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .logo-icon { background: var(--pastel-green); width: 48px; height: 48px; border-radius: 60% 40% 50% 50%; display: flex; align-items: center; justify-content: center; }
        .logo-icon i { font-size: 28px; color: var(--deep-green); }
        .logo-text h1 { font-size: 1.8rem; color: var(--deep-green); }
        .back-shop { background: transparent; border: 1px solid var(--soft-green); padding: 10px 22px; border-radius: 40px; cursor: pointer; }
        .cart-main { display: flex; gap: 40px; margin: 48px 0 60px; flex-wrap: wrap; }
        .cart-items-section { flex: 2; min-width: 280px; }
        .cart-summary { flex: 1.2; min-width: 280px; }
        .cart-header { display: flex; justify-content: space-between; margin-bottom: 24px; }
        .cart-header h2 { font-size: 1.8rem; color: var(--deep-green); }
        .cart-card { background: white; border-radius: 28px; box-shadow: var(--shadow-sm); margin-bottom: 20px; padding: 20px; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; justify-content: space-between; }
        .product-info-cart { display: flex; align-items: center; gap: 20px; flex: 2; }
        .cart-product-icon { background: #f1f7ee; width: 60px; height: 60px; border-radius: 24px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: var(--soft-green); }
        .cart-product-details h4 { font-weight: 700; margin-bottom: 6px; }
        .price-tag { font-weight: 700; min-width: 80px; }
        .quantity-control { display: flex; align-items: center; gap: 12px; background: var(--beige-mid); padding: 6px 14px; border-radius: 60px; }
        .quantity-control button { background: transparent; border: none; font-size: 1.2rem; font-weight: bold; cursor: pointer; width: 28px; border-radius: 50%; }
        .item-total { font-weight: 800; font-size: 1.2rem; min-width: 90px; text-align: right; }
        .remove-item { background: transparent; border: none; font-size: 1.3rem; cursor: pointer; color: #c98f74; padding: 8px; }
        .summary-card { background: white; border-radius: 28px; padding: 28px 24px; box-shadow: var(--shadow-md); position: sticky; top: 20px; }
        .summary-card h3 { font-size: 1.5rem; margin-bottom: 24px; border-left: 5px solid var(--soft-green); padding-left: 16px; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 16px; }
        .summary-row.total { font-size: 1.4rem; font-weight: 800; border-top: 2px dashed var(--beige-mid); padding-top: 18px; margin-top: 12px; color: var(--deep-green); }
        .validate-btn { background: var(--deep-green); color: white; width: 100%; padding: 16px; border: none; border-radius: 60px; font-weight: 700; font-size: 1.1rem; margin-top: 28px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 12px; }
        .validate-btn:hover { background: #3f6b23; }
        .empty-cart { background: white; border-radius: 32px; padding: 60px 30px; text-align: center; }
        .empty-cart i { font-size: 5rem; color: var(--pastel-green); margin-bottom: 20px; }
        .btn-shop { background: var(--soft-green); padding: 12px 32px; border-radius: 40px; display: inline-block; color: white; font-weight: 600; cursor: pointer; border: none; }
        footer { text-align: center; padding: 32px 0; border-top: 1px solid var(--beige-mid); }
        @media (max-width: 800px) { .cart-card { flex-direction: column; } }
        .cookie-banner {
            position: fixed;
            left: 20px;
            right: 20px;
            bottom: 20px;
            background: #ffffff;
            border: 1px solid #e6ddcf;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
            padding: 16px;
            z-index: 9999;
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .cookie-text { font-size: 0.92rem; color: #31402b; }
        .cookie-actions { display: flex; gap: 10px; }
        .cookie-btn {
            border: none;
            border-radius: 40px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 600;
        }
        .cookie-btn-accept { background: var(--deep-green); color: #fff; }
        .cookie-btn-reject { background: var(--beige-mid); color: #3f4d33; }
        @media (max-width: 600px) {
            .cookie-banner { left: 12px; right: 12px; bottom: 12px; }
            .cookie-actions { width: 100%; }
            .cookie-btn { flex: 1; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-header">
        <div class="logo-area" onclick="window.location.href='freshopia.php'">
            <div class="logo-icon"><i class="fas fa-leaf"></i></div>
            <div class="logo-text"><h1>Freshopia</h1></div>
        </div>
        <button class="back-shop" onclick="window.location.href='freshopia.php'"><i class="fas fa-arrow-left"></i> Continuer mes achats</button>
    </div>
    
    <?php if (empty($panier)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-basket"></i>
            <h3>Votre panier est vide</h3>
            <button class="btn-shop" onclick="window.location.href='freshopia.php'">🛍️ Découvrir nos produits</button>
        </div>
    <?php else: ?>
        <div class="cart-main">
            <div class="cart-items-section">
                <div class="cart-header">
                    <h2><i class="fas fa-basket-shopping"></i> Votre panier</h2>
                </div>
                <?php foreach ($panier as $item): ?>
                    <div class="cart-card" id="cart-item-<?php echo $item['id']; ?>">
                        <div class="product-info-cart">
                            <div class="cart-product-icon"><i class="fas fa-box"></i></div>
                            <div class="cart-product-details">
                                <h4><?php echo htmlspecialchars($item['nom']); ?></h4>
                                <p><?php echo number_format($item['prix'], 2); ?> DT/unité</p>
                            </div>
                        </div>
                        <div class="quantity-control">
                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">−</button>
                            <span id="qty-<?php echo $item['id']; ?>"><?php echo $item['quantite']; ?></span>
                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                        </div>
                        <div class="item-total" id="total-<?php echo $item['id']; ?>">
                            <?php echo number_format($item['prix'] * $item['quantite'], 2); ?> DT
                        </div>
                        <button class="remove-item" onclick="removeItem(<?php echo $item['id']; ?>)"><i class="fas fa-trash-alt"></i></button>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="cart-summary">
                <div class="summary-card" id="summary-card">
                    <h3>Résumé</h3>
                    <div class="summary-row"><span>Sous-total</span><span id="subtotal"><?php echo number_format($total, 2); ?> DT</span></div>
                    <div class="summary-row"><span>Livraison</span><span id="livraison"><?php echo number_format($frais_livraison, 2); ?> DT</span></div>
                    <div class="summary-row total"><span>TOTAL</span><span id="total-final"><?php echo number_format($total_final, 2); ?> DT</span></div>
                    <button class="validate-btn" onclick="validerCommande()"><i class="fas fa-check-circle"></i> Valider la commande</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <footer><p>© 2026 Freshopia – Paiement sécurisé</p></footer>
</div>

<div class="cookie-banner" id="cookieBanner">
    <div class="cookie-text">
        Nous utilisons des cookies pour mémoriser votre panier et améliorer votre expérience.
    </div>
    <div class="cookie-actions">
        <button class="cookie-btn cookie-btn-reject" data-choice="reject">Refuser</button>
        <button class="cookie-btn cookie-btn-accept" data-choice="accept">Accepter</button>
    </div>
</div>

<script>
    function updateQuantity(productId, delta) {
        fetch('modifier_panier.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId + '&delta=' + delta
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.removed) {
                    // Supprimer l'élément du DOM
                    const itemElement = document.getElementById('cart-item-' + productId);
                    if (itemElement) itemElement.remove();
                } else {
                    // Mettre à jour la quantité et le total
                    document.getElementById('qty-' + productId).textContent = data.new_quantity;
                    document.getElementById('total-' + productId).textContent = data.item_total.toFixed(2) + ' DT';
                }
                // Mettre à jour les totaux
                document.getElementById('subtotal').textContent = data.subtotal.toFixed(2) + ' DT';
                document.getElementById('livraison').innerHTML = data.livraison.toFixed(2) + ' DT';
                document.getElementById('total-final').textContent = data.total_final.toFixed(2) + ' DT';
                
                // Si le panier est vide, recharger la page
                if (data.cart_empty) {
                    location.reload();
                }
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la modification');
        });
    }
    
    function removeItem(productId) {
        updateQuantity(productId, -999); // Supprimer l'article
    }
    
    function validerCommande() {
        if (confirm('Confirmez-vous votre commande ?')) {
            fetch('valider_commande.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = 'freshopia.php';
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de la validation');
            });
        }
    }

    const cookieBanner = document.getElementById('cookieBanner');
    if (cookieBanner) {
        cookieBanner.querySelectorAll('button[data-choice]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const choice = btn.getAttribute('data-choice');
                fetch('cookie_consent.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'choice=' + encodeURIComponent(choice)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        cookieBanner.remove();
                    }
                })
                .catch(() => {});
            });
        });
    }
</script>
</body>
</html>