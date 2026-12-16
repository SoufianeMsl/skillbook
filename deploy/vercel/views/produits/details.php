<?php
$id = $_GET['id'] ?? 0;
$requete = $pdo->prepare("
    SELECT p.*, c.nom AS categorie
    FROM products p
    LEFT JOIN categories c
    ON p.categorie_id = c.id
    WHERE p.id = ?
");
$requete->execute([$id]);
$product = $requete->fetch(PDO::FETCH_ASSOC);
if(!$product){
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['nom'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/details.css" rel="stylesheet">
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

    <div class="breadcrumb-area">
        <ol>
            <li><a href="list.php">Formations</a></li>
            <li class="sep"><i class="fas fa-chevron-right"></i></li>
            <li class="sep"><i class="fas fa-chevron-right"></i></li>
            <li><a href="list.php"><?= $product['categorie'] ?? '' ?></a></li>
            <li class="sep"><i class="fas fa-chevron-right"></i></li>
            <li class="current"><?= $product['nom'] ?></li>
        </ol>
    </div>

    <div class="detail-main">

        <div class="detail-left">

            <div class="detail-img-card">
                <?php if(!empty($product['image'])){ ?>
                    <div class="detail-img-wrapper">
                        <img src="../assets/images/<?= $product['image'] ?>" alt="<?= $product['nom'] ?>">
                    </div>
                <?php } ?>
            </div>

            <div class="detail-info">
                <h1 class="detail-title"><?= $product['nom'] ?></h1>

                <div class="detail-category">
                    <span>Catégorie :</span>
                    <a href="list.php"><?= $product['categorie'] ?? '' ?></a>
                </div>

                <div class="detail-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="score">4.8</span>
                    <span class="count">(124 avis)</span>
                    <span class="sep">|</span>
                    <span class="students"><i class="fas fa-users"></i> 245 clients</span>
                </div>

                <p class="detail-desc"><?= $product['description'] ?></p>

                <div class="detail-price"><?= number_format($product['prix'], 2) ?> DH</div>

                <div class="detail-stock">
                    <span class="dot"></span>
                    <?php if($product['stock'] <= 0){ ?>
                        <span class="stock-out"><strong>Stock épuisé</strong></span>
                    <?php }else{ ?>
                        <span><strong>En stock :</strong> <?= $product['stock'] ?> disponibles</span>
                    <?php } ?>
                </div>

                <?php if($product['stock'] <= 0){ ?>
                    <button type="button" class="btn-add-cart" disabled style="opacity:0.5;cursor:not-allowed;">
                        <i class="fas fa-ban"></i> Stock épuisé
                    </button>
                <?php }else{ ?>
                <div class="qty-section">
                    <span class="qty-label">Quantité</span>
                    <form action="../cart/add_to_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="qty-selector">
                            <button type="button" onclick="changeQty(-1)"><i class="fas fa-minus"></i></button>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" readonly>
                            <button type="button" onclick="changeQty(1)"><i class="fas fa-plus"></i></button>
                        </div>
                        <button type="submit" class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i> Ajouter au panier
                        </button>
                    </form>
                </div>
                <?php } ?>

                <div class="detail-actions">
                    <a href="list.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="#" class="btn-wishlist">
                        <i class="far fa-heart"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="detail-sidebar">

            <div class="sidebar-card">
                <div class="sidebar-card-title">Détails de la formation</div>
                <div class="stats-list">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-signal"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Niveau</span>
                            <span class="stat-value">Débutant</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Durée</span>
                            <span class="stat-value">8 heures</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Pages</span>
                            <span class="stat-value">45</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-globe"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Langue</span>
                            <span class="stat-value">Français</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-infinity"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Accès</span>
                            <span class="stat-value">À vie</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-certificate"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Contenu</span>
                            <span class="stat-value">Complet</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-headset"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Support</span>
                            <span class="stat-value">24/7</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="guarantee-card">
                <div class="guarantee-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="guarantee-content">
                    <h4>Garantie satisfait ou remboursé</h4>
                    <p>Vous avez 14 jours pour demander un remboursement si vous n'êtes pas satisfait de la formation.</p>
                </div>
            </div>

            <div class="students-card">
                <div class="students-avatars">
                    <div class="avatar">A</div>
                    <div class="avatar">M</div>
                    <div class="avatar">S</div>
                    <div class="avatar-more">+240</div>
                </div>
                <div class="students-text">
                    Rejoignez plus de <strong>240 clients</strong> qui ont déjà acheté cette formation !
                </div>
            </div>

        </div>

    </div>

    <div class="detail-tabs-section">
        <div class="tabs-header">
            <button class="tab-btn active" data-tab="description">
                <i class="fas fa-info-circle"></i> Description
            </button>
            <button class="tab-btn" data-tab="contenu">
                <i class="fas fa-list"></i> Contenu de la formation
            </button>
            <button class="tab-btn" data-tab="avis">
                <i class="fas fa-star"></i> Avis (24)
            </button>
        </div>

        <div class="tab-content active" id="description">
            <h3>Description</h3>
            <p><?= $product['description'] ?></p>
            <p>Cette formation complète vous permettra de maîtriser toutes les compétences nécessaires pour réussir. Vous allez apprendre à travers des projets pratiques et des exercices concrets. Le livre de formation est inclus et sera livré chez vous.</p>
            <h4 class="detail-content-title">Ce que vous trouverez :</h4>
            <ul>
                <li><i class="fas fa-check-circle"></i> Les bases fondamentales</li>
                <li><i class="fas fa-check-circle"></i> Techniques avancées</li>
                <li><i class="fas fa-check-circle"></i> Projets pratiques</li>
                <li><i class="fas fa-check-circle"></i> Outils professionnels</li>
                <li><i class="fas fa-check-circle"></i> Stratégies efficaces</li>
                <li><i class="fas fa-check-circle"></i> Bonnes pratiques</li>
            </ul>
        </div>

        <div class="tab-content" id="contenu">
            <h3>Contenu de la formation</h3>
            <p>Cette formation est structurée en parties progressives pour vous accompagner pas à pas dans votre apprentissage. Le livre de formation est inclus dans votre achat.</p>
            <ul>
                <li><i class="fas fa-check-circle"></i> Partie 1 : Introduction</li>
                <li><i class="fas fa-check-circle"></i> Partie 2 : Les bases</li>
                <li><i class="fas fa-check-circle"></i> Partie 3 : Niveau intermédiaire</li>
                <li><i class="fas fa-check-circle"></i> Partie 4 : Techniques avancées</li>
                <li><i class="fas fa-check-circle"></i> Partie 5 : Projet final</li>
                <li><i class="fas fa-check-circle"></i> Partie 6 : Certification</li>
            </ul>
        </div>

        <div class="tab-content" id="avis">
            <h3>Avis des clients</h3>
            <p>Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
        </div>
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
<script src="../assets/js/details.js"></script>

</body>
</html>
