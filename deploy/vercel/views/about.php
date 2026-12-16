<?php
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Skillbook Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/about.css" rel="stylesheet">
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="produits/list.php">
            <img src="assets/images/logo.png" alt="Skillbook Academy">
        </a>

        <div class="nav-center">
            <ul class="nav-links">
                <li><a href="produits/list.php">Formations</a></li>
                <li><a href="about.php" class="active">À propos</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="nav-right">
            <div class="nav-search">
                <input type="text" placeholder="Rechercher...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <a href="cart/cart.php" class="nav-cart">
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
                            <a href="admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        <?php }else{ ?>
                            <a href="account/index.php"><i class="fas fa-user-circle"></i> Mon compte</a>
                        <?php } ?>
                        <a href="cart/cart.php"><i class="fas fa-shopping-cart"></i> Panier</a>
                        <hr>
                        <a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
            <?php }else{ ?>
                <a href="auth/login.php" class="nav-login-btn">
                    <i class="fas fa-user"></i> Connexion
                </a>
            <?php } ?>
            <button class="nav-mobile-toggle" onclick="toggleMobileMenu()"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</nav>

<div class="container">

    <div class="about-hero">
        <h1>À Propos de Skillbook Academy</h1>
        <p>Une plateforme dédiée à vous proposer des formations en ligne avec livre de formation inclus dans les domaines les plus demandés du digital.</p>
        <div class="section-divider"></div>
    </div>

    <div class="about-card">
        <h2><i class="fas fa-bullseye"></i> Notre Mission</h2>
        <p>Offrir des formations en ligne accessibles à tous avec un livre de formation inclus, dans les domaines de l'intelligence artificielle, du marketing digital, du design, du freelancing, du trading et de la productivité. Nous croyons que chacun mérite accès à un apprentissage de qualité pour réussir dans le monde digital.</p>
    </div>

    <div class="about-card">
        <h2><i class="fas fa-star"></i> Pourquoi Choisir Skillbook Academy ?</h2>
        <p>Nos formations sont conçues par des experts du terrain, pratiques et directement applicables. Vous recevez un livre de formation physique et un accès en ligne. Vous apprenez à votre rythme, avec un contenu structuré et un support disponible 24/7.</p>
    </div>

    <div class="features-grid">
        <div class="feature-card tilt-3d">
            <div class="feature-icon purple"><i class="fas fa-play-circle"></i></div>
            <h3>Formation + Livre Inclus</h3>
            <p>Accédez à la formation en ligne et recevez le livre de formation chez vous</p>
        </div>
        <div class="feature-card tilt-3d">
            <div class="feature-icon green"><i class="fas fa-infinity"></i></div>
            <h3>Contenu Structuré</h3>
            <p>Un contenu organisé pour progresser à votre rythme</p>
        </div>
        <div class="feature-card tilt-3d">
            <div class="feature-icon orange"><i class="fas fa-certificate"></i></div>
            <h3>Contenu Complet</h3>
            <p>Tout ce dont vous avez besoin : accès en ligne + livre de formation physique</p>
        </div>
        <div class="feature-card tilt-3d">
            <div class="feature-icon pink"><i class="fas fa-headset"></i></div>
            <h3>Support Réactif</h3>
            <p>Notre équipe est disponible pour répondre à vos questions</p>
        </div>
    </div>

    <div class="categories-section">
        <h2>Nos Domaines</h2>
        <div class="categories-grid">
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-robot"></i>
                <span>Intelligence Artificielle</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-laptop-code"></i>
                <span>Freelancing</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-bullhorn"></i>
                <span>Marketing Digital</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-paint-brush"></i>
                <span>Design Graphique</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-film"></i>
                <span>Montage Vidéo</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-camera"></i>
                <span>Photographie</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-chart-line"></i>
                <span>Trading & Crypto</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-brain"></i>
                <span>Mindset & Productivité</span>
            </a>
        </div>
    </div>

    <div class="cta-section">
        <h2>Prêt à Commencer ?</h2>
        <p>Découvrez nos formations en ligne et développez vos compétences dès maintenant.</p>
        <a href="produits/list.php" class="btn-cta">
            <i class="fas fa-graduation-cap"></i> Découvrir nos formations
        </a>
    </div>

</div>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="assets/images/logo.png" alt="Skillbook Academy">
                <p>Des formations en ligne premium avec livre de formation inclus, conçues pour accélérer votre apprentissage et développer vos compétences.</p>
            </div>
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul class="footer-links">
                    <li><a href="produits/list.php">Formations</a></li>
                    <li><a href="about.php">À propos</a></li>
                    <li><a href="contact.php">Contact</a></li>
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

<script src="assets/js/main.js"></script>

</body>
</html>
