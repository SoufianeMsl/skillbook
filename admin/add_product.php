<?php
session_start();
if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: ../auth/login.php");
    exit();
}
require '../CNX/db.php';
$requete = $pdo->query("SELECT * FROM categories");
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);
if(isset($_POST['ajouter'])){
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];
    $categorie_id = $_POST['categorie_id'];
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/images/" . $image
        );
    }
    $requete = $pdo->prepare("
        INSERT INTO products
        (categorie_id, nom, description, prix, stock, image)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $requete->execute([
        $categorie_id,
        $nom,
        $description,
        $prix,
        $stock,
        $image
    ]);
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Formation - Skillbook Academy</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">
            <img src="../assets/images/logo.png" alt="Skillbook Academy">
            <div class="sidebar-brand-text">
                <span class="brand-name">Skillbook</span>
                <span class="brand-role">Admin</span>
            </div>
        </a>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Menu principal</div>
            <a href="dashboard.php" class="sidebar-link">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="products.php" class="sidebar-link active">
                <i class="fas fa-book"></i> Formations
            </a>
            <a href="orders.php" class="sidebar-link">
                <i class="fas fa-shopping-bag"></i> Commandes
            </a>
            <a href="users.php" class="sidebar-link">
                <i class="fas fa-users"></i> Utilisateurs
            </a>
        </div>

        <div class="sidebar-divider"></div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Paramètres</div>
            <a href="../produits/list.php" class="sidebar-link" target="_blank">
                <i class="fas fa-external-link-alt"></i> Voir le site
            </a>
            <a href="../auth/logout.php" class="sidebar-link">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Ajouter une Formation</h1>
            <div class="topbar-actions">
                <a href="products.php" class="btn btn-warning">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            </div>
        </div>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Nom de la formation</label>
                        <input type="text" name="nom" placeholder="Ex: Introduction à Python" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-layer-group"></i> Catégorie</label>
                        <select name="categorie_id" required>
                            <option value="">Choisir une catégorie</option>
                            <?php foreach($categories as $categorie){ ?>
                                <option value="<?= $categorie['id'] ?>"><?= $categorie['nom'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-coins"></i> Prix (DH)</label>
                        <input type="number" step="0.01" name="prix" placeholder="0.00" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-boxes"></i> Stock</label>
                        <input type="number" name="stock" placeholder="0" required>
                    </div>

                    <div class="form-group full">
                        <label><i class="fas fa-align-left"></i> Description</label>
                        <textarea name="description" rows="4" placeholder="Description de la formation en ligne..." required></textarea>
                    </div>

                    <div class="form-group full">
                        <label><i class="fas fa-image"></i> Image</label>
                        <input type="file" name="image" accept="image/*">
                        <div class="image-preview" id="imagePreview">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="ajouter" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter la formation
                    </button>
                    <a href="products.php" class="btn btn-warning">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>

    </main>

</div>

<script src="../assets/JS/main.js"></script>
<script src="../assets/JS/admin_product.js"></script>

</body>
</html>
