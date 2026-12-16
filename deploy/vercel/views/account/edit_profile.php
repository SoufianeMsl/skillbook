<?php
$user = $pdo->query('SELECT * FROM users WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
$erreur = '';
$success = 'Profil fictif en lecture seule.';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil - Skillbook Academy</title>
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
                <input disabled type="text" placeholder="Rechercher...">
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

<div class="edit-layout">

    <a href="index.php" class="edit-back"><i class="fas fa-arrow-left"></i> Retour à mon compte</a>

    <?php if(!empty($erreur)){ ?>
        <div class="msg-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($erreur) ?></div>
    <?php } ?>

    <div class="edit-card">
        <h3><i class="fas fa-user-pen"></i> Informations personnelles</h3>
        <form onsubmit="return false">
            <div class="edit-row">
                <div class="edit-field">
                    <label>Nom</label>
                    <input disabled type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                </div>
                <div class="edit-field">
                    <label>Prénom</label>
                    <input disabled type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                </div>
            </div>
            <div class="edit-field">
                <label>Email</label>
                <input disabled type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <button disabled type="submit" name="modifier" class="edit-submit"><i class="fas fa-check"></i> Enregistrer</button>
            <a href="index.php" class="edit-cancel">Annuler</a>
        </form>
    </div>

    <div class="edit-card">
        <h3><i class="fas fa-lock"></i> Changer le mot de passe</h3>
        <form onsubmit="return false">
            <div class="edit-field password-toggle">
                <label>Mot de passe actuel</label>
                <input disabled type="password" name="ancien_mdp" id="oldPwd" required>
                <i class="fas fa-eye toggle-eye" onclick="togglePwd('oldPwd')"></i>
            </div>
            <div class="edit-row">
                <div class="edit-field password-toggle">
                    <label>Nouveau mot de passe</label>
                    <input disabled type="password" name="nouveau_mdp" id="newPwd" required minlength="6">
                    <i class="fas fa-eye toggle-eye" onclick="togglePwd('newPwd')"></i>
                </div>
                <div class="edit-field password-toggle">
                    <label>Confirmer</label>
                    <input disabled type="password" name="confirmer_mdp" id="confirmPwd" required minlength="6">
                    <i class="fas fa-eye toggle-eye" onclick="togglePwd('confirmPwd')"></i>
                </div>
            </div>
            <button disabled type="submit" name="changer_mdp" class="edit-submit"><i class="fas fa-key"></i> Modifier le mot de passe</button>
        </form>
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
<script src="../assets/js/account.js"></script>
</body>
</html>
