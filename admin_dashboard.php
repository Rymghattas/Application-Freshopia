<?php
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['is_admin'])) {
    header('Location: connexion.php');
    exit();
}

$message = '';
$error = '';
$allowedCategories = ['proteines', 'vegan', 'sans sucre', 'bio', 'vitamines', 'sans gluten', 'complements'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'delete_user') {
            $userId = (int) ($_POST['user_id'] ?? 0);
            if ($userId <= 0) {
                throw new Exception('Compte utilisateur invalide.');
            }

            $stmt = $pdo->prepare('DELETE FROM utilisateurs WHERE id = ?');
            $stmt->execute([$userId]);
            $message = 'Compte supprimé avec succès.';
        }

        if ($action === 'add_product' || $action === 'update_product') {
            $productId = (int) ($_POST['product_id'] ?? 0);
            $nom = trim($_POST['nom'] ?? '');
            $categorie = trim($_POST['categorie'] ?? '');
            $prix = (float) ($_POST['prix'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);
            $bestseller = isset($_POST['bestseller']) ? 1 : 0;
            $icone = trim($_POST['icone'] ?? 'fa-box');
            $imageUrl = trim($_POST['image_url'] ?? 'default-product.jpg');
            $description = trim($_POST['description'] ?? '');
            $description = $description === '' ? null : $description;

            if ($nom === '') {
                throw new Exception('Le nom du produit est requis.');
            }
            if (!in_array($categorie, $allowedCategories, true)) {
                throw new Exception('Catégorie invalide.');
            }
            if ($prix <= 0) {
                throw new Exception('Le prix doit être supérieur à 0.');
            }
            if ($stock < 0) {
                throw new Exception('Le stock ne peut pas être négatif.');
            }

            if ($action === 'add_product') {
                $stmt = $pdo->prepare('INSERT INTO produits (nom, categorie, prix, bestseller, icone, image_url, description, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$nom, $categorie, $prix, $bestseller, $icone, $imageUrl, $description, $stock]);
                $message = 'Produit ajouté avec succès.';
            } else {
                if ($productId <= 0) {
                    throw new Exception('Produit invalide.');
                }

                $stmt = $pdo->prepare('UPDATE produits SET nom = ?, categorie = ?, prix = ?, bestseller = ?, icone = ?, image_url = ?, description = ?, stock = ? WHERE id = ?');
                $stmt->execute([$nom, $categorie, $prix, $bestseller, $icone, $imageUrl, $description, $stock, $productId]);
                $message = 'Produit mis à jour avec succès.';
            }
        }

        if ($action === 'delete_product') {
            $productId = (int) ($_POST['product_id'] ?? 0);
            if ($productId <= 0) {
                throw new Exception('Produit invalide.');
            }

            $stmt = $pdo->prepare('DELETE FROM produits WHERE id = ?');
            $stmt->execute([$productId]);
            $message = 'Produit supprimé avec succès.';
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$users = $pdo->query('SELECT id, nom, email, created_at FROM utilisateurs ORDER BY id DESC')->fetchAll();
$products = $pdo->query('SELECT id, nom, categorie, prix, bestseller, icone, image_url, description, stock FROM produits ORDER BY id DESC')->fetchAll();

$userCount = count($users);
$productCount = count($products);
$bestsellerCount = 0;
foreach ($products as $product) {
    if ((int) $product['bestseller'] === 1) {
        $bestsellerCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freshopia - Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f5ef; color: #2d3e2b; }
        :root {
            --beige-mid: #f4e9da;
            --pastel-green: #c8e0c3;
            --soft-green: #9bc48f;
            --deep-green: #558b2f;
            --accent-red: #e07c4c;
            --card-white: #ffffff;
            --shadow-sm: 0 8px 20px rgba(0,0,0,0.05);
        }
        .container { max-width: 1360px; margin: 0 auto; padding: 24px; }
        .header {
            background: var(--card-white);
            border-radius: 24px;
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .title { display: flex; align-items: center; gap: 12px; }
        .title i { color: var(--deep-green); font-size: 1.5rem; }
        .title h1 { font-size: 1.4rem; color: var(--deep-green); }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn {
            border: none;
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary { background: var(--deep-green); color: white; }
        .btn-light { background: var(--beige-mid); color: #2d3e2b; }
        .btn-danger { background: #f7d9cf; color: #8a3f26; }

        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 20px; }
        .stat-card {
            background: var(--card-white);
            border-radius: 18px;
            padding: 16px;
            box-shadow: var(--shadow-sm);
        }
        .stat-card h3 { font-size: 0.95rem; color: #5c7354; margin-bottom: 8px; }
        .stat-card p { font-size: 1.6rem; font-weight: 700; color: var(--deep-green); }

        .message, .error {
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-weight: 500;
        }
        .message { background: #e4f4df; color: #2d6c2c; }
        .error { background: #fde9e3; color: #a44b2f; }

        .grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
        .card {
            background: var(--card-white);
            border-radius: 22px;
            padding: 18px;
            box-shadow: var(--shadow-sm);
        }
        .card h2 {
            color: var(--deep-green);
            font-size: 1.2rem;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 920px; }
        th, td { padding: 10px 8px; text-align: left; border-bottom: 1px solid #f0e6d8; }
        th { color: #4f6648; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.02em; }
        td input[type="text"],
        td input[type="number"],
        td textarea,
        select,
        .add-form input,
        .add-form textarea {
            width: 100%;
            border: 1px solid #dfead8;
            border-radius: 10px;
            padding: 7px 8px;
            font-family: inherit;
            font-size: 0.85rem;
        }
        td textarea, .add-form textarea { min-height: 48px; resize: vertical; }

        .inline-actions { display: flex; gap: 8px; align-items: center; }
        .tiny-btn {
            border: none;
            border-radius: 10px;
            padding: 7px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            font-weight: 600;
            white-space: nowrap;
        }
        .save { background: #d7ebd2; color: #2f6a2e; }
        .delete { background: #f9ddd3; color: #923f29; }

        .add-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }
        .add-form .full { grid-column: 1 / -1; }
        .check-wrap { display: flex; align-items: center; gap: 8px; padding-top: 8px; }
        .muted { color: #687e61; font-size: 0.85rem; }

        @media (max-width: 720px) {
            .container { padding: 14px; }
            .header { padding: 14px; }
            .title h1 { font-size: 1.1rem; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="title">
            <i class="fas fa-gauge-high"></i>
            <h1>Dashboard Admin Freshopia</h1>
        </div>
        <div class="actions">
            <a class="btn btn-light" href="freshopia.php"><i class="fas fa-store"></i> Voir la boutique</a>
            <a class="btn btn-primary" href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card"><h3>Comptes utilisateurs</h3><p><?php echo $userCount; ?></p></div>
        <div class="stat-card"><h3>Produits</h3><p><?php echo $productCount; ?></p></div>
        <div class="stat-card"><h3>Best Sellers</h3><p><?php echo $bestsellerCount; ?></p></div>
    </div>

    <div class="grid">
        <section class="card">
            <h2><i class="fas fa-users"></i> Gestion des comptes</h2>
            <p class="muted">Vous pouvez supprimer un compte utilisateur.</p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Créé le</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo (int) $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['nom']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Supprimer ce compte ?');">
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?php echo (int) $user['id']; ?>">
                                    <button type="submit" class="tiny-btn delete">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$users): ?>
                        <tr><td colspan="5">Aucun compte trouvé.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2><i class="fas fa-box-open"></i> Gestion des produits</h2>
            <p class="muted">Ajoutez, modifiez ou supprimez les produits.</p>

            <form method="POST" class="add-form">
                <input type="hidden" name="action" value="add_product">
                <input type="text" name="nom" placeholder="Nom produit" required>
                <select name="categorie" required>
                    <?php foreach ($allowedCategories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="prix" step="0.01" min="0.01" placeholder="Prix" required>
                <input type="number" name="stock" min="0" value="100" placeholder="Stock" required>
                <input type="text" name="icone" value="fa-box" placeholder="Icône Font Awesome">
                <input type="text" name="image_url" value="default-product.jpg" placeholder="Nom image (dossier images)">
                <textarea class="full" name="description" placeholder="Description"></textarea>
                <label class="check-wrap"><input type="checkbox" name="bestseller"> Best Seller</label>
                <div class="full"><button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter le produit</button></div>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Best</th>
                            <th>Icône</th>
                            <th>Image</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <form method="POST">
                                <input type="hidden" name="action" value="update_product">
                                <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                <td><?php echo (int) $product['id']; ?></td>
                                <td><input type="text" name="nom" value="<?php echo htmlspecialchars($product['nom']); ?>" required></td>
                                <td>
                                    <select name="categorie" required>
                                        <?php foreach ($allowedCategories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $product['categorie'] === $cat ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input type="number" name="prix" step="0.01" min="0.01" value="<?php echo htmlspecialchars((string) $product['prix']); ?>" required></td>
                                <td><input type="number" name="stock" min="0" value="<?php echo (int) $product['stock']; ?>" required></td>
                                <td><input type="checkbox" name="bestseller" <?php echo ((int) $product['bestseller'] === 1) ? 'checked' : ''; ?>></td>
                                <td><input type="text" name="icone" value="<?php echo htmlspecialchars($product['icone'] ?? 'fa-box'); ?>"></td>
                                <td><input type="text" name="image_url" value="<?php echo htmlspecialchars($product['image_url'] ?? 'default-product.jpg'); ?>"></td>
                                <td><textarea name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea></td>
                                <td>
                                    <div class="inline-actions">
                                        <button type="submit" class="tiny-btn save">Enregistrer</button>
                            </form>
                            <form method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                <button type="submit" class="tiny-btn delete">Supprimer</button>
                            </form>
                                    </div>
                                </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$products): ?>
                        <tr><td colspan="10">Aucun produit trouvé.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
</body>
</html>
