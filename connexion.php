<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/cookies.php';

$error = '';
$success = '';
$adminEmail = 'admin@gmail.com';
$adminPassword = 'admin123';
$userColumns = [];
$prefillEmail = freshopia_get_last_email_cookie();

function isValidPhone($value) {
    return preg_match('/^\+?[0-9 ]{8,15}$/', $value) === 1;
}

try {
    $colsStmt = $pdo->query("SHOW COLUMNS FROM utilisateurs");
    $userColumns = array_map(static function ($col) {
        return $col['Field'];
    }, $colsStmt->fetchAll());
} catch (Exception $e) {
    $userColumns = [];
}

$hasProfileColumns = in_array('telephone', $userColumns, true)
    && in_array('adresse', $userColumns, true)
    && in_array('ville', $userColumns, true);

// Traitement de l'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        // INSCRIPTION
        if ($_POST['action'] === 'register') {
            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $telephone = trim($_POST['telephone'] ?? '');
            $adresse = trim($_POST['adresse'] ?? '');
            $ville = trim($_POST['ville'] ?? '');
            $emailLower = strtolower($email);
            
            if (empty($nom) || empty($email) || empty($password) || empty($telephone) || empty($adresse) || empty($ville)) {
                $error = "Tous les champs sont requis";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Format d'email invalide";
            } elseif (mb_strlen($nom) < 2) {
                $error = "Le nom doit contenir au moins 2 caractères";
            } elseif ($emailLower === $adminEmail) {
                $error = "Cet email est réservé à l'administration";
            } elseif (strlen($password) < 4) {
                $error = "Le mot de passe doit contenir au moins 4 caractères";
            } elseif (!isValidPhone($telephone)) {
                $error = "Numéro de téléphone invalide";
            } elseif (mb_strlen($adresse) < 5) {
                $error = "L'adresse doit contenir au moins 5 caractères";
            } elseif (mb_strlen($ville) < 2) {
                $error = "La ville doit contenir au moins 2 caractères";
            } else {
                // Vérifier si l'email existe déjà
                $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = "Cet email est déjà utilisé";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    if ($hasProfileColumns) {
                        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, password, telephone, adresse, ville) VALUES (?, ?, ?, ?, ?, ?)");
                        $created = $stmt->execute([$nom, $email, $hashedPassword, $telephone, $adresse, $ville]);
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)");
                        $created = $stmt->execute([$nom, $email, $hashedPassword]);
                    }

                    if ($created) {
                        if ($hasProfileColumns) {
                            $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
                        } else {
                            $success = "Compte créé. Ajoutez les colonnes telephone, adresse, ville dans la table utilisateurs pour enregistrer ces champs.";
                        }
                    } else {
                        $error = "Erreur lors de la création du compte";
                    }
                }
            }
        }
        
        // CONNEXION
        if ($_POST['action'] === 'login') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $emailLower = strtolower($email);
            
            if (empty($email) || empty($password)) {
                $error = "Veuillez remplir tous les champs";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Format d'email invalide";
            } elseif (strlen($password) < 4) {
                $error = "Le mot de passe doit contenir au moins 4 caractères";
            } elseif ($emailLower === $adminEmail && $password === $adminPassword) {
                $_SESSION['is_admin'] = true;
                $_SESSION['user_name'] = 'Admin Freshopia';
                $_SESSION['user_email'] = $adminEmail;
                unset($_SESSION['user_id']);
                unset($_SESSION['panier']);
                freshopia_save_last_email_cookie($email);

                header('Location: admin_dashboard.php');
                exit();
            } else {
                $stmt = $pdo->prepare("SELECT id, nom, email, password FROM utilisateurs WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password'])) {
                    unset($_SESSION['is_admin']);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['nom'];
                    $_SESSION['user_email'] = $user['email'];
                    freshopia_save_last_email_cookie($user['email']);
                    
                    // Initialiser le panier en session s'il n'existe pas
                    if (!isset($_SESSION['panier'])) {
                        $_SESSION['panier'] = freshopia_load_cart_cookie();
                    }
                    
                    header('Location: freshopia.php');
                    exit();
                } else {
                    $error = "Email ou mot de passe incorrect";
                }
            }
        }
    }
}

// Si déjà connecté, rediriger
if (!empty($_SESSION['is_admin'])) {
    header('Location: admin_dashboard.php');
    exit();
}

if (isset($_SESSION['user_id'])) {
    header('Location: freshopia.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freshopia - Connexion & Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #fefaf5, #f4f0e8); min-height: 100vh; }
        :root {
            --beige-mid: #f4e9da;
            --pastel-green: #c8e0c3;
            --soft-green: #9bc48f;
            --deep-green: #558b2f;
            --accent-red: #e07c4c;
            --card-white: #ffffff;
            --shadow-md: 0 20px 35px -12px rgba(0,0,0,0.1);
        }
        .container { max-width: 500px; margin: 0 auto; padding: 40px 20px; }
        .logo-area { text-align: center; margin-bottom: 30px; cursor: pointer; }
        .logo-icon { background: var(--pastel-green); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; }
        .logo-icon i { font-size: 32px; color: var(--deep-green); }
        .logo-text h1 { font-size: 1.8rem; color: var(--deep-green); }
        .tabs { display: flex; gap: 10px; margin-bottom: 30px; }
        .tab-btn { flex: 1; padding: 14px; border: none; background: var(--beige-mid); border-radius: 60px; font-weight: 600; cursor: pointer; font-size: 1rem; transition: 0.2s; }
        .tab-btn.active { background: var(--deep-green); color: white; }
        .form-card { background: var(--card-white); border-radius: 48px; padding: 40px; box-shadow: var(--shadow-md); }
        .input-group { margin-bottom: 20px; position: relative; }
        .input-group i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--soft-green); }
        .input-group input { width: 100%; padding: 16px 20px 16px 50px; border: 1.5px solid #e9e2d8; border-radius: 60px; font-size: 1rem; outline: none; }
        .input-group input:focus { border-color: var(--soft-green); }
        .submit-btn { background: var(--deep-green); color: white; width: 100%; padding: 16px; border: none; border-radius: 60px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.2s; }
        .submit-btn:hover { background: #3f6b23; transform: translateY(-2px); }
        .message { padding: 12px; border-radius: 60px; margin-bottom: 20px; text-align: center; }
        .error { background: #fbe9e4; color: #b16245; }
        .success { background: #d9f0d4; color: #2c5e2a; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: var(--deep-green); text-decoration: none; cursor: pointer; }
        footer { text-align: center; margin-top: 40px; color: #7d8f73; font-size: 0.8rem; }
        .hidden { display: none; }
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
    <div class="logo-area" onclick="window.location.href='freshopia.php'">
        <div class="logo-icon"><i class="fas fa-leaf"></i></div>
        <div class="logo-text"><h1>Freshopia</h1></div>
    </div>
    
    <?php if ($error): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <div class="tabs">
        <button class="tab-btn active" id="loginTabBtn">Se connecter</button>
        <button class="tab-btn" id="registerTabBtn">Créer un compte</button>
    </div>
    <div class="form-card">
        <!-- Formulaire connexion -->
        <div id="loginForm">
            <form method="POST" action="">
                <input type="hidden" name="action" value="login">
                <div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email" maxlength="191" autocomplete="email" value="<?php echo htmlspecialchars($prefillEmail); ?>" required></div>
                <div class="input-group"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Mot de passe" minlength="4" maxlength="72" autocomplete="current-password" required></div>
                <button type="submit" class="submit-btn"><i class="fas fa-sign-in-alt"></i> Se connecter</button>
            </form>
        </div>
        
        <!-- Formulaire inscription -->
        <div id="registerForm" style="display:none;">
            <form method="POST" action="">
                <input type="hidden" name="action" value="register">
                <div class="input-group"><i class="fas fa-user"></i><input type="text" name="nom" placeholder="Nom complet" minlength="2" maxlength="100" autocomplete="name" required></div>
                <div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email" maxlength="191" autocomplete="email" required></div>
                <div class="input-group"><i class="fas fa-phone"></i><input type="tel" name="telephone" placeholder="Numéro de téléphone" pattern="^\+?[0-9 ]{8,15}$" title="Exemple: +216 12345678" autocomplete="tel" required></div>
                <div class="input-group"><i class="fas fa-location-dot"></i><input type="text" name="adresse" placeholder="Adresse" minlength="5" maxlength="255" autocomplete="street-address" required></div>
                <div class="input-group"><i class="fas fa-city"></i><input type="text" name="ville" placeholder="Ville" minlength="2" maxlength="120" pattern="^[A-Za-zÀ-ÿ\-\s']+$" title="Lettres uniquement" autocomplete="address-level2" required></div>
                <div class="input-group"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Mot de passe (min 4 caractères)" minlength="4" maxlength="72" autocomplete="new-password" required></div>
                <button type="submit" class="submit-btn"><i class="fas fa-user-plus"></i> Créer mon compte</button>
            </form>
        </div>
    </div>
    <div class="back-link"><a onclick="window.location.href='freshopia.php'"><i class="fas fa-arrow-left"></i> Retour à la boutique</a></div>
    <footer><p>© 2026 Freshopia</p></footer>
</div>

<div class="cookie-banner" id="cookieBanner">
    <div class="cookie-text">
        Nous utilisons des cookies pour mémoriser votre panier et votre email de connexion.
    </div>
    <div class="cookie-actions">
        <button class="cookie-btn cookie-btn-reject" data-choice="reject">Refuser</button>
        <button class="cookie-btn cookie-btn-accept" data-choice="accept">Accepter</button>
    </div>
</div>

<script>
    // Tab switching
    document.getElementById('loginTabBtn').addEventListener('click', () => {
        document.getElementById('loginTabBtn').classList.add('active');
        document.getElementById('registerTabBtn').classList.remove('active');
        document.getElementById('loginForm').style.display = 'block';
        document.getElementById('registerForm').style.display = 'none';
    });
    document.getElementById('registerTabBtn').addEventListener('click', () => {
        document.getElementById('registerTabBtn').classList.add('active');
        document.getElementById('loginTabBtn').classList.remove('active');
        document.getElementById('loginForm').style.display = 'none';
        document.getElementById('registerForm').style.display = 'block';
    });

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
                        if (choice === 'reject') {
                            const emailInput = document.querySelector('input[name="email"]');
                            if (emailInput) {
                                emailInput.value = '';
                            }
                        }
                    }
                })
                .catch(() => {});
            });
        });
    }
</script>
</body>
</html>