<?php
session_start();
require '../CNX/db.php';
$message = "";
if(isset($_POST['inscrire'])){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    if($password != $confirmPassword){
        $message = "Les mots de passe ne correspondent pas";
    }elseif(strlen($password) < 6){
        $message = "Le mot de passe doit contenir au moins 6 caractères";
    }else{
        $requete = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $requete->execute([$email]);
        $user = $requete->fetch(PDO::FETCH_ASSOC);
        if($user){
            $message = "Cet email existe déjà";
        }else{
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $requete = $pdo->prepare("INSERT INTO users(nom,prenom,email,password,role) VALUES(?, ?, ?, ?, 'client')");
            $requete->execute([$nom,$prenom,$email,$passwordHash]);
            header("Location: login.php?success=Compte créé avec succès");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Skillbook Academy</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/auth.css" rel="stylesheet">
</head>

<body>

<div class="auth-theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></div>

<div class="auth-layout">

    <div class="auth-left">
        <div class="auth-brand">
            <img src="../assets/images/logo.png" alt="Skillbook Academy">
            <h2>Rejoignez des milliers d'apprenants</h2>
            <p>Créez votre compte et accédez à notre collection complète de formations en ligne avec livre inclus pour booster votre carrière.</p>
        </div>
        <div class="auth-features">
            <div class="auth-feature">
                <div class="auth-feature-icon blue"><i class="fas fa-bolt"></i></div>
                <span>Accès instantané après inscription</span>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon green"><i class="fas fa-percent"></i></div>
                <span>Réductions exclusives pour les membres</span>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon purple"><i class="fas fa-headset"></i></div>
                <span>Support client dédié 24h/7j</span>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-container wide">

            <div class="auth-form-header">
                <h1>Créer un compte</h1>
                <p>Rejoignez Skillbook Academy dès maintenant. Déjà un compte ? <a href="login.php">Se connecter</a></p>
            </div>

            <?php if(!empty($message)){ ?>
                <div class="auth-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <?= $message ?>
                </div>
            <?php } ?>

            <form method="POST" class="auth-form">

                <div class="auth-form-row">
                    <div class="auth-input-group">
                        <label>Nom</label>
                        <input type="text" name="nom" placeholder="Votre nom" required>
                        <i class="fas fa-user auth-input-icon"></i>
                    </div>

                    <div class="auth-input-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" placeholder="Votre prénom" required>
                        <i class="fas fa-user auth-input-icon"></i>
                    </div>
                </div>

                <div class="auth-input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="votre@email.com" required>
                    <i class="fas fa-envelope auth-input-icon"></i>
                </div>

                <div class="auth-input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" id="password" placeholder="Min. 6 caractères" required minlength="6">
                    <i class="fas fa-eye auth-input-icon" onclick="togglePassword('password')"></i>
                </div>

                <div class="auth-input-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirmez votre mot de passe" required minlength="6">
                    <i class="fas fa-eye auth-input-icon" onclick="togglePassword('confirm_password')"></i>
                </div>

                <div id="password-strength" class="password-strength">
                    <div class="strength-bars">
                        <div id="bar1" class="strength-bar"></div>
                        <div id="bar2" class="strength-bar"></div>
                        <div id="bar3" class="strength-bar"></div>
                        <div id="bar4" class="strength-bar"></div>
                    </div>
                    <span id="strength-text" class="strength-text"></span>
                </div>

                <label class="auth-remember">
                    <input type="checkbox" name="terms" required>
                    <span>J'accepte les <a href="#" class="auth-terms-link">conditions d'utilisation</a></span>
                </label>

                <button type="submit" name="inscrire" class="auth-submit">
                    Créer mon compte
                </button>

            </form>

            <div class="auth-footer">
                <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
            </div>

        </div>
    </div>

</div>

<script src="../assets/JS/auth.js"></script>

</body>
</html>
