<?php
$requete = $pdo->query("
    SELECT
        p.*,
        c.nom AS categorie
    FROM products p
    LEFT JOIN categories c
    ON p.categorie_id = c.id
    ORDER BY p.id DESC
");

$products = $requete->fetchAll(PDO::FETCH_ASSOC);

$catReq = $pdo->query("SELECT DISTINCT c.nom FROM categories c INNER JOIN products p ON p.categorie_id = c.id ORDER BY c.nom");
$categories = $catReq->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Formations en Ligne - Skillbook Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/list.css" rel="stylesheet">
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="list.php">
            <img src="../assets/images/logo.png" alt="Skillbook Academy">
        </a>

        <div class="nav-center">
            <ul class="nav-links">
                <li><a href="list.php" class="active">Formations</a></li>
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

<div class="container">

    <div class="hero-section">
        <h1>Nos Formations en Ligne</h1>
        <p>Développez vos compétences avec nos formations en ligne + livre de formation inclus</p>
        <div class="section-divider mt-4"></div>
    </div>

    <div class="filters">
        <button class="filter-btn active" data-filter="all">Tout</button>
        <?php foreach($categories as $cat){ ?>
            <button class="filter-btn" data-filter="<?= $cat ?>"><?= $cat ?></button>
        <?php } ?>
    </div>

    <div class="row g-4 mb-5">
        <?php foreach($products as $product){ ?>
            <div class="col-md-4 col-sm-6 course-item" data-category="<?= $product['categorie'] ?? '' ?>">
                <a href="details.php?id=<?= $product['id'] ?>" class="course-card-link">
                    <div class="course-card tilt-3d">
                        <div class="course-img-wrapper">
                            <?php if(!empty($product['image'])){ ?>
                                <img src="../assets/images/<?= $product['image'] ?>" alt="<?= $product['nom'] ?>">
                            <?php }else{ ?>
                                <img src="../assets/images/no-image.png" alt="Pas d'image">
                            <?php } ?>
                            <span class="course-badge"><?= $product['categorie'] ?? '' ?></span>
                        </div>
                        <div class="course-body">
                            <h5 class="course-title"><?= $product['nom'] ?></h5>
                            <p class="course-desc"><?= $product['description'] ?></p>
                            <div class="course-footer">
                                <span class="course-price"><?= number_format($product['prix'], 2) ?> DH</span>
                                <?php if($product['stock'] <= 0){ ?>
                                    <span class="stock-badge out">Stock épuisé</span>
                                <?php }else{ ?>
                                    <span class="btn-details">Voir les détails</span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php } ?>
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
                    <li><a href="list.php">Formations</a></li>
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
<script src="../assets/js/list.js"></script>

</body>

</html>
