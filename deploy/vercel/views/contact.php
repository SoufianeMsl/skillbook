<?php $message = ""; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Skillbook Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/contact.css" rel="stylesheet">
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
                <li><a href="contact.php" class="active">Contact</a></li>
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

    <div class="contact-hero">
        <h1>Contactez-nous</h1>
        <p>Une question, une suggestion ? Notre équipe est là pour vous répondre.</p>
        <div class="section-divider"></div>
    </div>

    <?php if(!empty($message)){ ?>
        <div class="success-msg">
            <i class="fas fa-check-circle"></i> <?= $message ?>
        </div>
    <?php } ?>

    <div class="contact-layout">

        <div class="contact-form-card">
            <h2 class="form-title"><i class="fas fa-paper-plane"></i> Envoyez-nous un message</h2>

            <form onsubmit="event.preventDefault(); showToast('Aperçu uniquement. Aucun message envoyé.', 'info')" autocomplete="off">
                <p>Formulaire de démonstration. Les messages ne sont pas envoyés.</p>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" placeholder="Votre nom" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="votre@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sujet</label>
                    <select required>
                        <option value="">Choisir un sujet</option>
                        <option value="question">Question sur une formation</option>
                        <option value="technique">Problème technique</option>
                        <option value="paiement">Question paiement</option>
                        <option value="partenariat">Partenariat</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea rows="5" placeholder="Décrivez votre message..." required></textarea>
                </div>

                <button type="submit" class="btn-send">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>

        <div class="contact-sidebar">

            <div class="info-card tilt-3d">
                <h3><i class="fas fa-info-circle"></i> Nos coordonnées</h3>
                <div class="info-list">
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="info-content">
                            <div class="info-label">Email</div>
                            <div class="info-value">contact@skillbookacademy.com</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-phone"></i></div>
                        <div class="info-content">
                            <div class="info-label">Téléphone</div>
                            <div class="info-value">+212 6 56 69 82 48</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-content">
                            <div class="info-label">Adresse</div>
                            <div class="info-value">Casablanca, Maroc</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-clock"></i></div>
                        <div class="info-content">
                            <div class="info-label">Horaires</div>
                            <div class="info-value">Lun - Ven, 9h - 18h</div>
                        </div>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="info-card tilt-3d">
                <h3><i class="fas fa-question-circle"></i> Questions fréquentes</h3>
                <div class="faq-item">
                    <h4>Comment recevoir ma formation ?</h4>
                    <p>Après l'achat, vous recevez l'accès en ligne par email et le livre de formation par livraison.</p>
                </div>
                <div class="faq-item">
                    <h4>Proposez-vous un remboursement ?</h4>
                    <p>Oui, vous disposez de 14 jours pour demander un remboursement.</p>
                </div>
                <div class="faq-item">
                    <h4>Les formations sont-elles pratiques ?</h4>
                    <p>Oui, nos formations sont conçues pour être directement applicables et pratiques.</p>
                </div>
            </div>

        </div>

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
