<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/cookies.php';

// Vérifier si l'utilisateur est connecté
$isAdmin = !empty($_SESSION['is_admin']);
$isLoggedIn = isset($_SESSION['user_id']) || $isAdmin;
$canShop = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

// Initialiser le panier en session
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = freshopia_load_cart_cookie();
}

freshopia_save_cart_cookie($_SESSION['panier']);

// Récupérer les produits depuis la base
$stmt = $pdo->query("SELECT * FROM produits ORDER BY id");
$produits = $stmt->fetchAll();

// Compter le nombre d'articles dans le panier
$cartCount = 0;
foreach ($_SESSION['panier'] as $item) {
    $cartCount += $item['quantite'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Freshopia - Fitness & Diet Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #fefaf5; color: #2d3e2b; line-height: 1.5; }
        :root {
            --beige-light: #fef8ed;
            --beige-mid: #f4e9da;
            --pastel-green: #c8e0c3;
            --soft-green: #9bc48f;
            --deep-green: #558b2f;
            --accent-red: #e07c4c;
            --card-white: #ffffff;
            --shadow-sm: 0 8px 20px rgba(0,0,0,0.03), 0 2px 6px rgba(0,0,0,0.05);
            --shadow-md: 0 12px 28px rgba(0,0,0,0.08);
        }
        .container { max-width: 1440px; margin: 0 auto; padding: 0 32px; }
        .top-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; padding: 20px 0; border-bottom: 1px solid var(--beige-mid); gap: 20px; }
        .logo-area { display: flex; align-items: center; gap: 12px; cursor: pointer; }
        .logo-icon { background: var(--pastel-green); width: 48px; height: 48px; border-radius: 60% 40% 50% 50%; display: flex; align-items: center; justify-content: center; }
        .logo-icon i { font-size: 28px; color: var(--deep-green); }
        .logo-text h1 { font-size: 1.8rem; font-weight: 700; color: var(--deep-green); }
        .logo-text p { font-size: 0.7rem; font-weight: 500; color: #7d9e6e; }
        .search-bar { flex: 1; max-width: 380px; position: relative; }
        .search-bar input { width: 100%; padding: 12px 20px; border-radius: 60px; border: 1px solid var(--beige-mid); background: white; font-size: 0.9rem; outline: none; }
        .search-bar input:focus { border-color: var(--soft-green); box-shadow: 0 0 0 3px rgba(156,196,143,0.2); }
        .search-bar i { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: #aabf9e; }
        .header-actions { display: flex; align-items: center; gap: 16px; }
        .btn-icon { background: transparent; border: none; font-size: 1rem; font-weight: 500; display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 8px 16px; border-radius: 40px; transition: 0.2s; color: #2d3e2b; font-family: 'Inter', sans-serif; }
        .btn-icon:hover { background-color: var(--pastel-green); }
        .btn-primary { background: var(--deep-green); color: white; }
        .btn-primary:hover { background: #3f6b23; }
        .cart-badge { position: relative; }
        .badge-count { position: absolute; top: -6px; right: -8px; background: var(--accent-red); color: white; font-size: 0.7rem; font-weight: bold; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .user-info { display: flex; align-items: center; gap: 8px; background: var(--pastel-green); padding: 6px 16px; border-radius: 40px; }
        .user-info span { font-weight: 500; font-size: 0.9rem; }
        .logout-btn { background: transparent; border: none; color: var(--deep-green); cursor: pointer; font-size: 0.8rem; margin-left: 8px; }
        .hero {
            background-image: url('images/WhatsApp Image 2026-04-20 at 8.30.07 PM.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 36px;
            margin: 32px 0 40px;
            padding: 56px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(33, 49, 30, 0.62), rgba(81, 112, 63, 0.44));
        }
        .hero h2,
        .hero p {
            position: relative;
            z-index: 1;
        }
        .hero h2 {
            font-size: 2.8rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
            text-shadow: 0 3px 18px rgba(0, 0, 0, 0.35);
        }
        .hero p {
            font-size: 1.2rem;
            color: #f3ffec;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
        }
        .main-content { display: flex; gap: 40px; margin: 40px 0 60px; }
        .filters-sidebar { width: 280px; flex-shrink: 0; background: white; padding: 24px 20px; border-radius: 28px; box-shadow: var(--shadow-sm); align-self: start; position: sticky; top: 20px; }
        .filter-section { margin-bottom: 32px; }
        .filter-section h4 { font-weight: 600; margin-bottom: 16px; border-left: 4px solid var(--soft-green); padding-left: 12px; }
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 12px; display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.95rem; }
        .category-list li i { width: 22px; color: var(--soft-green); }
        .category-list li.active { font-weight: 700; color: var(--deep-green); }
        .price-range input { width: 100%; margin: 10px 0; }
        .price-values { display: flex; justify-content: space-between; font-size: 0.85rem; }
        .sort-buttons { display: flex; gap: 12px; margin-top: 10px; flex-wrap: wrap; }
        .sort-btn { background: var(--beige-light); border: none; padding: 8px 14px; border-radius: 40px; font-size: 0.8rem; cursor: pointer; }
        .sort-btn.active { background: var(--soft-green); color: white; }
        .products-section { flex: 1; }
        .bestseller-header { display: flex; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; }
        .bestseller-header h3 { font-size: 1.8rem; font-weight: 600; color: var(--deep-green); }
        .bestseller-badge { background: rgba(224,124,76,0.12); padding: 6px 16px; border-radius: 100px; font-weight: 600; color: var(--accent-red); }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 28px; }
        .product-card { background: var(--card-white); border-radius: 28px; overflow: hidden; transition: 0.25s; box-shadow: var(--shadow-sm); position: relative; }
        .product-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); }
        .badge-bestseller { position: absolute; top: 16px; left: 16px; background: var(--accent-red); color: white; font-size: 0.7rem; font-weight: bold; padding: 4px 12px; border-radius: 30px; z-index: 2; }
        .product-img { 
            background: #f1f7ee; 
            height: 220px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
            position: relative;
        }
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .product-card:hover .product-img img {
            transform: scale(1.05);
        }
        .product-img .no-image {
            font-size: 3.5rem;
            color: var(--soft-green);
            text-align: center;
        }
        .product-info { padding: 20px 16px; }
        .product-title { font-weight: 700; font-size: 1.1rem; margin-bottom: 6px; }
        .product-cat { font-size: 0.7rem; color: #8dab7c; margin-bottom: 12px; }
        .price-row { display: flex; justify-content: space-between; align-items: center; margin-top: 14px; }
        .current-price { font-weight: 800; font-size: 1.3rem; color: var(--deep-green); }
        .add-to-cart { background: var(--pastel-green); border: none; padding: 8px 14px; border-radius: 40px; font-weight: 600; font-size: 0.8rem; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: 0.2s; }
        .add-to-cart:hover { background: var(--soft-green); color: white; }
        .info-row { display: flex; flex-wrap: wrap; justify-content: space-between; background: white; border-radius: 32px; padding: 32px 28px; margin: 48px 0 40px; gap: 24px; }
        .why-choose { flex: 2; }
        .features { display: flex; flex-wrap: wrap; gap: 24px; margin-top: 16px; }
        .feature-item { display: flex; align-items: center; gap: 12px; }
        .feature-item i { font-size: 1.8rem; color: var(--soft-green); }
        .help-support { flex: 1; text-align: right; border-left: 2px solid var(--beige-mid); padding-left: 28px; }
        footer { text-align: center; padding: 32px 0; border-top: 1px solid var(--beige-mid); font-size: 0.8rem; }
        @media (max-width: 950px) { .main-content { flex-direction: column; } .filters-sidebar { width: 100%; position: static; } .container { padding: 0 20px; } }
        @media (max-width: 700px) {
            .hero { padding: 42px 20px; }
            .hero h2 { font-size: 2rem; }
            .hero p { font-size: 1rem; }
        }
        button { background: none; border: none; cursor: pointer; }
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
            <div class="logo-text"><h1>Freshopia</h1><p>WHERE HEALTH MEETS ENERGY</p></div>
        </div>
        <div class="search-bar">
            <input type="text" placeholder="Rechercher..." id="searchInput">
            <i class="fas fa-search"></i>
        </div>
        <div class="header-actions">
            <?php if ($isLoggedIn): ?>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($userName); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
                <?php if ($isAdmin): ?>
                    <button class="btn-icon btn-primary" onclick="window.location.href='admin_dashboard.php'"><i class="fas fa-gauge-high"></i> Dashboard Admin</button>
                <?php else: ?>
                    <div class="cart-badge">
                        <button class="btn-icon" onclick="window.location.href='panier.php'"><i class="fas fa-shopping-basket"></i> Panier</button>
                        <span class="badge-count"><?php echo $cartCount; ?></span>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <button class="btn-icon" onclick="window.location.href='connexion.php'"><i class="far fa-user-circle"></i> Se connecter</button>
                <button class="btn-icon btn-primary" onclick="window.location.href='connexion.php'"><i class="fas fa-user-plus"></i> Créer un compte</button>
                <div class="cart-badge">
                    <button class="btn-icon" onclick="window.location.href='panier.php'"><i class="fas fa-shopping-basket"></i> Panier</button>
                    <span class="badge-count">0</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="hero">
        <h2>Bienvenue chez Freshopia</h2>
        <p>Fuel your healthy lifestyle — Des produits sains pour une vie active</p>
    </div>

    <div class="main-content">
        <aside class="filters-sidebar">
            <div class="filter-section">
                <h4><i class="fas fa-tags"></i> Catégories</h4>
                <ul class="category-list" id="categoryFilter">
                    <li data-cat="all" class="active"><i class="fas fa-border-all"></i> Tous</li>
                    <li data-cat="proteines"><i class="fas fa-dumbbell"></i> Protéines</li>
                    <li data-cat="vegan"><i class="fas fa-leaf"></i> Vegan</li>
                    <li data-cat="sans sucre"><i class="fas fa-droplet"></i> Sans Sucre</li>
                    <li data-cat="bio"><i class="fas fa-leaf"></i> Bio</li>
                    <li data-cat="vitamines"><i class="fas fa-tablets"></i> Vitamines</li>
                    <li data-cat="sans gluten"><i class="fas fa-droplet"></i> Sans Gluten</li>
                    
                </ul>
            </div>
            <div class="filter-section">
                <h4><i class="fas fa-money-bill-wave"></i> Prix max</h4>
                <div class="price-range">
                    <input type="range" id="priceSlider" min="0" max="80" step="1" value="80">
                    <div class="price-values"><span>0 dt</span><span id="maxPriceValue">80 dt+</span></div>
                </div>
                <div class="sort-buttons" id="sortButtons">
                    <button class="sort-btn active" data-sort="default">Par défaut</button>
                    <button class="sort-btn" data-sort="asc">Prix ↑</button>
                    <button class="sort-btn" data-sort="desc">Prix ↓</button>
                </div>
            </div>
            <div class="filter-section"><h4>✅ Qualité premium</h4><p>100% sélectionnés • Livraison rapide</p></div>
        </aside>

        <div class="products-section">
            <div class="bestseller-header"><h3><i class="fas fa-leaf"></i> Nos produits</h3><div class="bestseller-badge"><i class="fas fa-fire"></i> Best Sellers</div></div>
            <div class="products-grid" id="productsGrid"></div>
        </div>
    </div>

    <div class="info-row">
        <div class="why-choose"><h4>🏆 Pourquoi Freshopia ?</h4><div class="features"><div class="feature-item"><i class="fas fa-check-circle"></i> Produits sélectionnés</div><div class="feature-item"><i class="fas fa-medal"></i> Qualité premium</div><div class="feature-item"><i class="fas fa-truck-fast"></i> Livraison rapide</div><div class="feature-item"><i class="fas fa-heartbeat"></i> Objectifs fitness</div></div></div>
        <div class="help-support"><i class="fas fa-headset"></i><h5>Besoin d'aide ?</h5><p>support@freshopia.com</p></div>
    </div>
    <footer><p>© 2026 Freshopia – Manger sain, vivre actif.</p></footer>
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
    // Données produits depuis PHP
    const productsData = <?php echo json_encode($produits); ?>;
    
    // Mapping catégories pour l'affichage
   // NOUVEAU CODE
   function getCatLabel(cat) {
    const map = { 
        proteines:"💪 Protéines", 
        vegan:"🌿 Vegan", 
        "sans sucre":"🚫 Sans Sucre",
        bio:"🍃 Bio", 
        vitamines:"💊 Vitamines", 
        "sans gluten":"🚫 Sans Gluten", 
    };
    return map[cat] || cat;
}
    
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if(m==='&') return '&amp;';
            if(m==='<') return '&lt;';
            if(m==='>') return '&gt;';
            return m;
        });
    }
    
    // Filtres
    let currentCategory = "all";
    let currentMaxPrice = 80;
    let currentSort = "default";
    let searchTerm = "";
    
    function filterAndSort() {
        let filtered = productsData.filter(p => {
            const matchCat = currentCategory === "all" || p.categorie === currentCategory;
            const matchPrice = parseFloat(p.prix) <= currentMaxPrice;
            const matchSearch = p.nom.toLowerCase().includes(searchTerm.toLowerCase());
            return matchCat && matchPrice && matchSearch;
        });
        if (currentSort === "asc") filtered.sort((a,b) => parseFloat(a.prix) - parseFloat(b.prix));
        else if (currentSort === "desc") filtered.sort((a,b) => parseFloat(b.prix) - parseFloat(a.prix));
        else filtered.sort((a,b) => (b.bestseller ? 1 : 0) - (a.bestseller ? 1 : 0));
        renderProducts(filtered);
    }
    
    function renderProducts(products) {
        const grid = document.getElementById('productsGrid');
        if (!products.length) {
            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:50px;">Aucun produit</div>';
            return;
        }
        grid.innerHTML = products.map(p => {
            // Gestion de l'image
            let imageHtml = '';
            if (p.image_url && p.image_url !== 'default-product.jpg') {
                imageHtml = `<img src="images/${p.image_url}" alt="${escapeHtml(p.nom)}">`;
            } else {
                imageHtml = `<div class="no-image"><i class="fas ${p.icone || 'fa-box'}"></i></div>`;
            }
            
            return `
            <div class="product-card">
                ${p.bestseller ? '<div class="badge-bestseller">🔥 BESTSELLER</div>' : ''}
                <div class="product-img">
                    ${imageHtml}
                </div>
                <div class="product-info">
                    <div class="product-title">${escapeHtml(p.nom)}</div>
                    <div class="product-cat">${getCatLabel(p.categorie)}</div>
                    <div class="price-row">
                        <span class="current-price">${parseFloat(p.prix).toFixed(2)} DT</span>
                        <button class="add-to-cart" onclick="addToCart(${p.id}, '${escapeHtml(p.nom)}', ${p.prix})">
                            <i class="fas fa-cart-plus"></i> Ajouter
                        </button>
                    </div>
                </div>
            </div>
        `}).join('');
    }
    
    function addToCart(productId, productName, price) {
        <?php if (!$canShop): ?>
            alert("🔐 Veuillez vous connecter pour ajouter au panier !");
            window.location.href = 'connexion.php';
            return;
        <?php endif; ?>
        
        fetch('ajouter_panier.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId + '&nom=' + encodeURIComponent(productName) + '&prix=' + price
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(productName + ' ajouté à votre panier !');
                const badge = document.querySelector('.badge-count');
                if (badge) badge.textContent = data.cart_count;
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de l\'ajout au panier');
        });
    }
    
    // Événements filtres
    document.querySelectorAll('#categoryFilter li').forEach(li => {
        li.addEventListener('click', () => {
            document.querySelectorAll('#categoryFilter li').forEach(l => l.classList.remove('active'));
            li.classList.add('active');
            currentCategory = li.dataset.cat;
            filterAndSort();
        });
    });
    document.getElementById('priceSlider').addEventListener('input', (e) => {
        currentMaxPrice = parseInt(e.target.value);
        document.getElementById('maxPriceValue').innerText = currentMaxPrice === 80 ? "80 DT+" : currentMaxPrice + " DT";
        filterAndSort();
    });
    document.querySelectorAll('.sort-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentSort = btn.dataset.sort;
            filterAndSort();
        });
    });
    document.getElementById('searchInput').addEventListener('input', (e) => { searchTerm = e.target.value; filterAndSort(); });
    
    filterAndSort();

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