<?php
$topProducts = $pdo->query("
    SELECT p.*, c.nom AS categorie
    FROM products p
    LEFT JOIN categories c ON p.categorie_id = c.id
    ORDER BY p.id DESC
    LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

$stats = [
    'formations' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'clients' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skillbook Academy - Formations en Ligne + Livre Physique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/home.css" rel="stylesheet">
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
                <li><a href="about.php">À propos</a></li>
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

<section class="hero">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge"><i class="fas fa-rocket"></i> Formations Premium 2026</span>
            <h1>Apprenez. Créez. <span class="gradient-text">Réussissez.</span></h1>
            <p>Des formations en ligne complètes avec livre physique inclus. Développez vos compétences en IA, freelancing, marketing, design et plus encore.</p>
            <div class="hero-actions">
                <a href="produits/list.php" class="btn-primary-lg">
                    <i class="fas fa-graduation-cap"></i> Découvrir nos formations
                </a>
                <a href="about.php" class="btn-outline-lg">
                    <i class="fas fa-play-circle"></i> En savoir plus
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $stats['formations'] ?>+</span>
                    <span class="hero-stat-label">Formations</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $stats['categories'] ?></span>
                    <span class="hero-stat-label">Domaines</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-num">Livres</span>
                    <span class="hero-stat-label">Inclus</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Pourquoi nous choisir</span>
            <h2>Une expérience d'apprentissage <span class="gradient-text">unique</span></h2>
        </div>
        <div class="features-grid">
            <div class="feature-card tilt-3d">
                <div class="feature-icon blue"><i class="fas fa-book-open"></i></div>
                <h3>Livre Physique Inclus</h3>
                <p>Chaque formation inclut un livre de formation physique envoyé chez vous au Maroc</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon purple"><i class="fas fa-robot"></i></div>
                <h3>Intelligence Artificielle</h3>
                <p>Maîtrisez les outils IA et automatisez votre travail pour gagner du temps</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon green"><i class="fas fa-laptop-code"></i></div>
                <h3>Freelancing</h3>
                <p>Apprenez à générer des revenus en ligne en tant que freelancer</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon orange"><i class="fas fa-chart-line"></i></div>
                <h3>Trading & Crypto</h3>
                <p>Découvrez les marchés financiers et investissez en toute confiance</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon pink"><i class="fas fa-paint-brush"></i></div>
                <h3>Design & Créatif</h3>
                <p>Créez des visuels professionnels avec Photoshop, Figma et plus</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon red"><i class="fas fa-headset"></i></div>
                <h3>Support Réactif</h3>
                <p>Notre équipe est disponible pour répondre à toutes vos questions</p>
            </div>
        </div>
    </div>
</section>

<section class="courses">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Nos formations</span>
            <h2>Formations <span class="gradient-text">populaires</span></h2>
            <p>Découvrez nos meilleures formations pour développer vos compétences</p>
        </div>
        <div class="courses-grid">
            <?php foreach($topProducts as $product){ ?>
                <a href="produits/details.php?id=<?= $product['id'] ?>" class="course-card tilt-3d">
                    <div class="course-img">
                        <img src="assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['nom']) ?>">
                        <span class="course-cat"><?= htmlspecialchars($product['categorie'] ?? '') ?></span>
                    </div>
                    <div class="course-body">
                        <h3><?= htmlspecialchars($product['nom']) ?></h3>
                        <div class="course-footer">
                            <span class="course-price"><?= number_format($product['prix'], 2) ?> DH</span>
                            <span class="course-btn"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div>
        <div class="courses-cta">
            <a href="produits/list.php" class="btn-primary-lg">
                <i class="fas fa-th-large"></i> Voir toutes les formations
            </a>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <div class="cta-content">
            <h2>Prêt à transformer votre avenir ?</h2>
            <p>Rejoignez des centaines d'étudiants qui ont déjà changé leur vie grâce à nos formations.</p>
            <a href="produits/list.php" class="btn-white-lg">
                <i class="fas fa-rocket"></i> Commencer maintenant
            </a>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="assets/images/logo.png" alt="Skillbook Academy">
                <p>Des formations en ligne premium avec livre de formation inclus, conçues pour accélérer votre apprentissage.</p>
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
