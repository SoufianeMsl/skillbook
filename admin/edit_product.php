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
$id = $_GET['id'] ?? 0;
$requete = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$requete->execute([$id]);
$product = $requete->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    header("Location: products.php");
    exit();
}
$requete = $pdo->query("SELECT * FROM categories");
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);
if(isset($_POST['modifier'])){
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];
    $categorie_id = $_POST['categorie_id'];
    $image = $product['image'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/images/" . $image
        );
    }
    $requete = $pdo->prepare("UPDATE products SET categorie_id = ?, nom = ?, description = ?, prix = ?, stock = ?, image = ? WHERE id = ?");
    $requete->execute([$categorie_id, $nom, $description, $prix, $stock, $image, $id]);
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la Formation - Skillbook Academy</title>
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
            <h1>Modifier la Formation</h1>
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
                        <input type="text" name="nom" value="<?= $product['nom'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-layer-group"></i> Catégorie</label>
                        <select name="categorie_id" required>
                            <?php foreach($categories as $categorie){
                                $selected = ($categorie['id'] == $product['categorie_id']) ? 'selected' : '';
                            ?>
                                <option value="<?= $categorie['id'] ?>" <?= $selected ?>><?= $categorie['nom'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-coins"></i> Prix (DH)</label>
                        <input type="number" step="0.01" name="prix" value="<?= $product['prix'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-boxes"></i> Stock</label>
                        <input type="number" name="stock" value="<?= $product['stock'] ?>" required>
                    </div>

                    <div class="form-group full">
                        <label><i class="fas fa-align-left"></i> Description</label>
                        <textarea name="description" rows="4" required><?= $product['description'] ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label><i class="fas fa-image"></i> Image actuelle</label>
                        <?php if(!empty($product['image'])){ ?>
                            <div class="image-preview image-preview-current">
                                <img src="../assets/images/<?= $product['image'] ?>" alt="Image actuelle">
                            </div>
                        <?php } ?>
                        <label><i class="fas fa-upload"></i> Nouvelle image (optionnel)</label>
                        <input type="file" name="image" accept="image/*">
                        <div class="image-preview" id="imagePreview">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="modifier" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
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
