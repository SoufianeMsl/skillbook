<?php
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header("Location: cart.php");
    exit();
}

$total = 0;
$itemCount = 0;
$cartProducts = [];

if(!empty($cart)){
    foreach($cart as $id => $quantity){
        $requete = $pdo->prepare("SELECT p.*, c.nom AS categorie FROM products p LEFT JOIN categories c ON p.categorie_id = c.id WHERE p.id = ?");
        $requete->execute([$id]);
        $product = $requete->fetch(PDO::FETCH_ASSOC);
        if($product){
            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['prix'] * $quantity;
            $total += $product['subtotal'];
            $itemCount += $quantity;
            $cartProducts[] = $product;
        }
    }
}

$success = false;
$order_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = rememberOrder($cart);
    $success = true;
    putCart([]);
}

$user = null;
if(isset($_SESSION['user_id'])){
    $u = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $u->execute([$_SESSION['user_id']]);
    $user = $u->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Skillbook Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/checkout.css" rel="stylesheet">
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="../produits/list.php">
            <img src="../assets/images/logo.png" alt="Skillbook Academy">
        </a>

        <div class="nav-center">
            <ul class="nav-links">
                <li><a href="../produits/list.php">Formations</a></li>
                <li><a href="../about.php">À propos</a></li>
                <li><a href="../contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="nav-right">
            <div class="nav-search">
                <input type="text" placeholder="Rechercher...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <a href="cart.php" class="nav-cart">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <div class="nav-account">
                    <button class="nav-account-btn">
                        <span class="avatar-icon"><i class="fas fa-user"></i></span>
                        <?= $_SESSION['nom'] ?? 'Mon compte' ?>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </button>
                    <div class="dropdown-menu">
                        <?php if($_SESSION['role'] == 'admin'){ ?>
                            <a href="../admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        <?php }else{ ?>
                            <a href="../account/index.php"><i class="fas fa-user-circle"></i> Mon compte</a>
                        <?php } ?>
                        <a href="cart.php"><i class="fas fa-shopping-cart"></i> Panier</a>
                        <hr>
                        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
            <?php }else{ ?>
                <a href="../auth/login.php" class="nav-login-btn">
                    <i class="fas fa-user"></i> Connexion
                </a>
            <?php } ?>
            <button class="nav-mobile-toggle" onclick="toggleMobileMenu()"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</nav>

<div class="container">

<?php if($success){ ?>

    <div class="success-page">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h1>Commande simulée !</h1>
        <p>Aucun paiement, envoi de livre ou e-mail. Cette simulation est visible dans votre compte de démonstration.</p>
        <div class="success-order-id">
            <i class="fas fa-receipt"></i> Commande #<?= $order_id ?>
        </div>
        <div class="success-actions">
            <a href="../produits/list.php" class="btn-success-shop">
                <i class="fas fa-graduation-cap"></i> Découvrir d'autres formations
            </a>
            <a href="/" class="btn-success-home">
                <i class="fas fa-home"></i> Retour à l'accueil
            </a>
        </div>
    </div>

<?php }else{ ?>

    <?php if(!empty($erreur)){ ?>
        <div class="msg-error"><i class="fas fa-circle-exclamation"></i> <?= $erreur ?></div>
    <?php } ?>

    <div class="checkout-steps">
        <div class="step done">
            <span class="step-number"><i class="fas fa-check"></i></span>
            <span class="step-label">Panier</span>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <span class="step-number">2</span>
            <span class="step-label">Informations</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <span class="step-number">3</span>
            <span class="step-label">Paiement</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <span class="step-number">4</span>
            <span class="step-label">Confirmation</span>
        </div>
    </div>

    <form method="POST" autocomplete="off">
        <div class="alert alert-info" role="note">Démonstration avec des données fictives. Aucun paiement ni envoi de livre.</div>

    <div class="checkout-layout">

        <div class="checkout-form-card">

            <h2 class="form-title"><i class="fas fa-user-circle"></i> Informations personnelles</h2>

            <div class="form-row">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input disabled type="text" value="<?= ($user['nom'] ?? '') ?>" placeholder="Votre nom" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input disabled type="email" value="<?= ($user['email'] ?? '') ?>" placeholder="votre@email.com" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Téléphone</label>
                    <input disabled type="tel" placeholder="+212 6XX XXX XXX">
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input disabled type="text" placeholder="Casablanca">
                </div>
            </div>

            <div class="form-section-label"><i class="fas fa-truck me-2"></i>Adresse de livraison</div>

            <div class="form-group">
                <label>Adresse complète</label>
                <input disabled type="text" name="adresse" placeholder="Numéro et nom de rue" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Ville</label>
                    <input disabled type="text" name="ville" placeholder="Casablanca" required>
                </div>
                <div class="form-group">
                    <label>Province / Région</label>
                    <input disabled type="text" name="province" placeholder="Casablanca-Settat">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Code postal</label>
                    <input disabled type="text" name="code_postal" placeholder="20000">
                </div>
                <div class="form-group">
                    <label>Pays</label>
                    <input disabled type="text" name="pays" value="Maroc" required>
                </div>
            </div>

            <div class="form-section-label"><i class="fas fa-credit-card me-2"></i>Mode de paiement</div>

            <div class="payment-methods">
                <div class="payment-method active">
                    <i class="fas fa-credit-card"></i>
                    <span>Carte bancaire</span>
                </div>
            </div>

            <div id="card-form">
                <div class="form-group">
                    <label>Numéro de carte</label>
                    <div class="card-input-group">
                        <span class="card-icon"><i class="fas fa-credit-card"></i></span>
                        <input disabled type="text" placeholder="1234 5678 9012 3456" maxlength="19" id="cardNumber">
                        <input disabled type="text" placeholder="MM/AA" maxlength="5" class="card-expiry">
                        <input disabled type="text" placeholder="CVC" maxlength="4" class="card-cvc">
                    </div>
                </div>
                <div class="form-group">
                    <label>Nom sur la carte</label>
                    <input disabled type="text" placeholder="JEAN DUPONT">
                </div>
            </div>

        </div>

        <div class="checkout-summary">
            <h3 class="summary-title"><i class="fas fa-receipt me-2"></i>Votre commande</h3>

            <div class="summary-items">
                <?php foreach($cartProducts as $product){ ?>
                    <div class="summary-item">
                        <div class="summary-item-img">
                            <img src="../assets/images/<?= $product['image'] ?>" alt="<?= $product['nom'] ?>">
                        </div>
                        <div class="summary-item-info">
                            <div class="summary-item-name"><?= $product['nom'] ?></div>
                            <div class="summary-item-qty">Qté: <?= $product['quantity'] ?></div>
                        </div>
                        <div class="summary-item-price"><?= number_format($product['subtotal'], 2) ?> DH</div>
                    </div>
                <?php } ?>
            </div>

            <div class="summary-rows">
                <div class="summary-row">
                    <span class="label">Sous-total</span>
                    <span class="value"><?= number_format($total, 2) ?> DH</span>
                </div>
                <div class="summary-row discount">
                    <span class="label">Remise</span>
                    <span class="value">-0.00 DH</span>
                </div>
                <div class="summary-row">
                    <span class="label">Frais de service</span>
                    <span class="value">Gratuit</span>
                </div>
            </div>

            <div class="summary-total">
                <span class="label">Total à payer</span>
                <span class="value"><?= number_format($total, 2) ?> DH</span>
            </div>

            <button type="submit" name="valider" class="btn-pay">
                <i class="fas fa-lock"></i> Simuler le paiement de <?= number_format($total, 2) ?> DH
            </button>

            <a href="cart.php" class="btn-back-cart">
                <i class="fas fa-arrow-left"></i> Retour au panier
            </a>

            <div class="summary-trust">
                <span><i class="fas fa-shield-alt"></i> Paiement 100% sécurisé SSL</span>
                <span><i class="fas fa-undo"></i> Garantie remboursement 14 jours</span>
                <span><i class="fas fa-infinity"></i> Accès illimité à vie</span>
                <span><i class="fas fa-headset"></i> Support client 24/7</span>
            </div>
        </div>

    </div>
    </form>

<?php } ?>

</div>

<script src="../assets/js/checkout.js"></script>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="../assets/images/logo.png" alt="Skillbook Academy">
                <p>Des formations en ligne premium avec livre de formation inclus, conçues pour accélérer votre apprentissage et développer vos compétences.</p>
            </div>
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul class="footer-links">
                    <li><a href="../produits/list.php">Formations</a></li>
                    <li><a href="../about.php">À propos</a></li>
                    <li><a href="../contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <div class="footer-contact">
                    <span><i class="fas fa-envelope"></i> contact@skillbookacademy.com</span>
                    <span><i class="fas fa-phone"></i> +212 6 00 00 00 00</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; 2026 SkillBook Academy. Tous droits réservés.</span>
        </div>
    </div>
</footer>

<script src="../assets/js/main.js"></script>

</body>
</html>
