<?php
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
$userId = $_SESSION['user_id'];

$requete = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$requete->execute([$userId]);
$user = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->prepare("
    SELECT o.*, 
    (SELECT COUNT(*) FROM order_details WHERE order_id = o.id) AS nb_items
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.id DESC
");
$requete->execute([$userId]);
$orders = $requete->fetchAll(PDO::FETCH_ASSOC);

$requete = $pdo->prepare("SELECT IFNULL(SUM(total),0) AS total_depense FROM orders WHERE user_id = ?");
$requete->execute([$userId]);
$totalDepense = $requete->fetch(PDO::FETCH_ASSOC)['total_depense'];

$requete = $pdo->prepare("SELECT COUNT(*) AS nb_commandes FROM orders WHERE user_id = ?");
$requete->execute([$userId]);
$nbCommandes = $requete->fetch(PDO::FETCH_ASSOC)['nb_commandes'];

$success = 'Compte de démonstration. Les commandes affichées sont des simulations.';
$erreur = '';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte - Skillbook Academy</title>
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

<div class="account-layout">

    <?php if(!empty($success)){ ?>
        <div class="msg-success"><i class="fas fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php } ?>
    <?php if(!empty($erreur)){ ?>
        <div class="msg-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($erreur) ?></div>
    <?php } ?>

    <div class="account-header">
        <div class="account-avatar"><?= strtoupper(substr($user['prenom'] ?? $user['nom'], 0, 1)) ?></div>
        <div class="account-info">
            <h2><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></h2>
            <p class="account-email"><?= htmlspecialchars($user['email']) ?></p>
            <p>Membre depuis <?= date('d/m/Y', strtotime($user['date_creation'])) ?></p>
        </div>
    </div>

    <div class="account-stats">
        <div class="account-stat-card">
            <div class="stat-icon purple"><i class="fas fa-shopping-bag"></i></div>
            <div class="account-stat-val"><?= $nbCommandes ?></div>
            <div class="account-stat-label">Commandes</div>
        </div>
        <div class="account-stat-card">
            <div class="stat-icon green"><i class="fas fa-coins"></i></div>
            <div class="account-stat-val"><?= number_format($totalDepense, 0) ?> DH</div>
            <div class="account-stat-label">Total dépensé</div>
        </div>
        <div class="account-stat-card">
            <div class="stat-icon blue"><i class="fas fa-book-open"></i></div>
            <div class="account-stat-val"><?= $nbCommandes > 0 ? $nbCommandes : 0 ?></div>
            <div class="account-stat-label">Formations</div>
        </div>
    </div>

    <div class="account-actions">
        <a href="edit_profile.php" class="account-action-btn primary"><i class="fas fa-pen"></i> Modifier mon profil</a>
        <a href="../produits/list.php" class="account-action-btn outline"><i class="fas fa-plus"></i> Découvrir des formations</a>
    </div>

    <div class="account-section-title"><i class="fas fa-clock-rotate-left"></i> Historique des commandes</div>

    <?php if(empty($orders)){ ?>
        <div class="empty-state">
            <i class="fas fa-bag-shopping"></i>
            <p>Aucune commande pour l'instant.</p>
        </div>
    <?php }else{ ?>
        <?php foreach($orders as $order){
            $statusClass = 'pending';
            if($order['statut'] === 'Confirmée') $statusClass = 'confirmed';
            if($order['statut'] === 'Expédiée') $statusClass = 'shipped';
            if($order['statut'] === 'Livrée') $statusClass = 'delivered';
            if($order['statut'] === 'Annulée') $statusClass = 'cancelled';
        ?>
            <div class="order-card">
                <div class="order-left">
                    <div>
                        <div class="order-num">#<?= $order['id'] ?></div>
                        <div class="order-date"><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></div>
                    </div>
                </div>
                <div class="order-right">
                    <span class="order-status-badge <?= $statusClass ?>"><?= htmlspecialchars($order['statut']) ?></span>
                    <div class="order-total-val"><?= number_format($order['total'], 2) ?> DH</div>
                    <a href="order_details.php?id=<?= $order['id'] ?>" class="order-view-btn"><i class="fas fa-eye"></i> Détails</a>
                </div>
            </div>
        <?php } ?>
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
