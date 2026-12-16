<?php
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
$userId = $_SESSION['user_id'];
$id = $_GET['id'] ?? 0;

$requete = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$requete->execute([$id, $userId]);
$order = $requete->fetch(PDO::FETCH_ASSOC);

if(!$order){
    header("Location: index.php");
    exit();
}

$requete = $pdo->prepare("
    SELECT od.*, p.nom AS produit_nom, p.image
    FROM order_details od
    INNER JOIN products p ON od.product_id = p.id
    WHERE od.order_id = ?
");
$requete->execute([$id]);
$items = $requete->fetchAll(PDO::FETCH_ASSOC);

$statusClass = 'pending';
if($order['statut'] === 'Confirmée') $statusClass = 'confirmed';
if($order['statut'] === 'Expédiée') $statusClass = 'shipped';
if($order['statut'] === 'Livrée') $statusClass = 'delivered';
if($order['statut'] === 'Annulée') $statusClass = 'cancelled';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #<?= $order['id'] ?> - Skillbook Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/base.css" rel="stylesheet">
    <link href="../assets/css/account.css" rel="stylesheet">
</head>
<body>

<div class="loading-screen"><div class="loading-logo"></div></div>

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
                <a href="../cart/cart.php" class="nav-cart">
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
                        <a href="../cart/cart.php"><i class="fas fa-shopping-cart"></i> Panier</a>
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

<div class="order-detail-layout">

    <a href="index.php" class="order-detail-back"><i class="fas fa-arrow-left"></i> Retour à mon compte</a>

    <div class="order-detail-header">
        <h1>Commande <span>#<?= $order['id'] ?></span></h1>
        <span class="order-detail-status <?= $statusClass ?>"><?= htmlspecialchars($order['statut']) ?></span>
    </div>

    <div class="order-detail-grid">
        <div class="order-detail-card">
            <h3><i class="fas fa-calendar"></i> Détails</h3>
            <div class="order-detail-row">
                <span class="order-detail-label">Date</span>
                <span class="order-detail-val"><?= date('d/m/Y à H:i', strtotime($order['date_commande'])) ?></span>
            </div>
            <div class="order-detail-row">
                <span class="order-detail-label">Statut</span>
                <span class="order-detail-val"><?= htmlspecialchars($order['statut']) ?></span>
            </div>
            <div class="order-detail-row">
                <span class="order-detail-label">Articles</span>
                <span class="order-detail-val"><?= count($items) ?> formation(s)</span>
            </div>
        </div>
        <div class="order-detail-card">
            <h3><i class="fas fa-map-marker-alt"></i> Livraison</h3>
            <?php if(!empty($order['adresse_livraison'])){
                $addr = json_decode($order['adresse_livraison'], true);
            ?>
                <div class="order-detail-row">
                    <span class="order-detail-label">Adresse</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['adresse'] ?? 'N/A') ?></span>
                </div>
                <div class="order-detail-row">
                    <span class="order-detail-label">Ville</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['ville'] ?? 'N/A') ?></span>
                </div>
                <div class="order-detail-row">
                    <span class="order-detail-label">Province</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['province'] ?? 'N/A') ?></span>
                </div>
                <div class="order-detail-row">
                    <span class="order-detail-label">Code postal</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['code_postal'] ?? 'N/A') ?></span>
                </div>
            <?php }else{ ?>
                <div class="order-detail-row">
                    <span class="order-detail-label">Adresse</span>
                    <span class="order-detail-val">Non renseignée</span>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="order-items-card">
        <h3><i class="fas fa-box-open"></i> Formations commandées</h3>
        <?php foreach($items as $item){ ?>
            <div class="order-item">
                <img src="../assets/images/<?= !empty($item['image']) ? htmlspecialchars($item['image']) : 'no-image.png' ?>" alt="" class="order-item-img">
                <div class="order-item-name"><?= htmlspecialchars($item['produit_nom']) ?></div>
                <div class="order-item-qty">x<?= $item['quantite'] ?></div>
                <div class="order-item-price"><?= number_format($item['prix'] * $item['quantite'], 2) ?> DH</div>
            </div>
        <?php } ?>
    </div>

    <div class="order-total-bar">
        <span class="total-label">Total simulé</span>
        <span class="total-val"><?= number_format($order['total'], 2) ?> DH</span>
    </div>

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
