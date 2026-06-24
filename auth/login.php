<?php
session_start();
require '../CNX/db.php';
$erreur = $_GET['erreur'] ?? '';
$success = $_GET['success'] ?? '';
if(isset($_POST['connexion'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $requete = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $requete->execute([$email]);
    $user = $requete->fetch(PDO::FETCH_ASSOC);
    if($user){
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];
            if($user['role'] == 'admin'){
                header("Location: ../admin/dashboard.php");
            }else{
                header("Location: ../produits/list.php");
            }
            exit();
        }else{
            header("Location: login.php?erreur=Mot de passe incorrect");
            exit();
        }
    }else{
        header("Location: login.php?erreur=Email introuvable");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Skillbook Academy</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/auth.css" rel="stylesheet">
</head>

<body>

<div class="auth-theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></div>

<div class="auth-layout">

    <div class="auth-left">
        <div class="auth-brand">
            <img src="../assets/images/logo.png" alt="Skillbook Academy">
            <h2>Transformez vos idées en expertise</h2>
            <p>Des formations en ligne premium avec livre de formation inclus pour booster votre carrière.</p>
        </div>
        <div class="auth-features">
            <div class="auth-feature">
                <div class="auth-feature-icon blue"><i class="fas fa-book-open"></i></div>
                <span>21+ formations en ligne disponibles</span>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon green"><i class="fas fa-truck-fast"></i></div>
                <span>Livraison du livre rapide partout au Maroc</span>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon purple"><i class="fas fa-shield-halved"></i></div>
                <span>Paiement sécurisé 100% garanti</span>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-container">

            <div class="auth-form-header">
                <h1>Bon retour !</h1>
                <p>Connectez-vous pour accéder à votre compte. Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
            </div>

            <?php if(!empty($success)){ ?>
                <div class="auth-success">
                    <i class="fas fa-circle-check"></i>
                    <?= $success ?>
                </div>
            <?php } ?>

            <?php if(!empty($erreur)){ ?>
                <div class="auth-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <?= $erreur ?>
                </div>
            <?php } ?>

            <form method="POST" class="auth-form">

                <div class="auth-input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="votre@email.com" required>
                    <i class="fas fa-envelope auth-input-icon"></i>
                </div>

                <div class="auth-input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
                    <i class="fas fa-eye auth-input-icon" onclick="togglePassword()"></i>
                </div>

                <div class="auth-options">
                    <label class="auth-remember">
                        <input type="checkbox">
                        <span>Se souvenir de moi</span>
                    </label>
                    <a href="#" class="auth-forgot">Mot de passe oublié ?</a>
                </div>

                <button type="submit" name="connexion" class="auth-submit">
                    Se connecter
                </button>

            </form>

            <div class="auth-footer">
                <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
            </div>

        </div>
    </div>

</div>

<script src="../assets/JS/auth.js"></script>

</body>
</html>
