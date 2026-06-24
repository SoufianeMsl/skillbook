<?php
session_start();
require '../CNX/db.php';

if(isset($_GET['action']) && isset($_GET['id'])){
    $action = $_GET['action'];
    $id = $_GET['id'];
    if($action === 'increase' && isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]++;
    } elseif($action === 'decrease' && isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]--;
        if($_SESSION['cart'][$id] <= 0){
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
$itemCount = 0;

$cartProducts = [];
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
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon Panier - Skillbook Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/cart.css" rel="stylesheet">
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
            <a href="cart.php" class="nav-cart">
                <i class="fas fa-shopping-cart"></i>
                <?php if($itemCount > 0){ ?>
                    <span class="cart-count"><?= $itemCount ?></span>
                <?php } ?>
            </a>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <div class="nav-account">
                    <button class="nav-account-btn">
                        <span class="avatar-icon"><i class="fas fa-user"></i></span>
                        <?= $_SESSION['nom'] ?? 'Mon compte' ?>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </button>
                    <div class="dropdown-menu">
                        <?php if($_SESSION['role'] == 'admin'){ ?>
                            <a href="../admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                            <hr>
                        <?php } ?>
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

    <div class="cart-header">
        <h1><i class="fas fa-shopping-cart me-2"></i>Mon Panier</h1>
        <?php if(!empty($cartProducts)){ ?>
            <p>Voici les formations que vous avez sélectionnées</p>
            <span class="cart-count"><i class="fas fa-book"></i> <?= $itemCount ?> formation(s)</span>
        <?php } ?>
    </div>

    <?php if(empty($cartProducts)){ ?>

        <div class="cart-empty">
            <div class="cart-empty-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Votre panier est vide</h2>
            <p>Explorez nos formations et commencez votre développement</p>
            <a href="../produits/list.php" class="btn-shop">
                <i class="fas fa-graduation-cap"></i> Découvrir les formations
            </a>
        </div>

    <?php }else{ ?>

        <div class="cart-layout">

            <div class="cart-items">
                <?php foreach($cartProducts as $product){ ?>
                    <div class="cart-item tilt-3d">
                        <div class="cart-item-img">
                            <img src="../assets/images/<?= $product['image'] ?>" alt="<?= $product['nom'] ?>">
                        </div>
                        <div class="cart-item-info">
                            <span class="cart-item-category"><?= $product['categorie'] ?? '' ?></span>
                            <h4 class="cart-item-title"><?= $product['nom'] ?></h4>
                            <span class="cart-item-price"><?= number_format($product['prix'], 2) ?> DH</span>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-qty">
                                <a href="?action=decrease&id=<?= $product['id'] ?>"><i class="fas fa-minus"></i></a>
                                <span><?= $product['quantity'] ?></span>
                                <a href="?action=increase&id=<?= $product['id'] ?>"><i class="fas fa-plus"></i></a>
                            </div>
                            <span class="cart-item-subtotal"><?= number_format($product['subtotal'], 2) ?> DH</span>
                            <a href="remove_from_cart.php?id=<?= $product['id'] ?>" class="btn-remove">
                                <i class="fas fa-trash-alt"></i> Supprimer
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="cart-summary">
                <h3 class="summary-title"><i class="fas fa-receipt me-2"></i>Résumé de la commande</h3>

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
                    <div class="summary-row total">
                        <span class="label">Total</span>
                        <span class="value"><?= number_format($total, 2) ?> DH</span>
                    </div>
                </div>

                <div class="promo-input">
                    <input type="text" placeholder="Code promo">
                    <button>Appliquer</button>
                </div>

                <a href="checkout.php" class="btn-checkout">
                    <i class="fas fa-lock"></i> Passer la commande
                </a>

                <a href="../produits/list.php" class="btn-continue">
                    <i class="fas fa-arrow-left"></i> Continuer les achats
                </a>

                <div class="trust-badges">
                    <div class="trust-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Paiement sécurisé SSL</span>
                    </div>
                    <div class="trust-badge">
                        <i class="fas fa-undo"></i>
                        <span>Garantie satisfait ou remboursé 14 jours</span>
                    </div>
                    <div class="trust-badge">
                        <i class="fas fa-infinity"></i>
                        <span>Formations de qualité</span>
                    </div>
                    <div class="trust-badge">
                        <i class="fas fa-certificate"></i>
                        <span>Contenu pratique et structuré</span>
                    </div>
                </div>
            </div>

        </div>

    <?php } ?>

</div>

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
                    <li><a href="../produits/list.php">Accueil</a></li>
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
