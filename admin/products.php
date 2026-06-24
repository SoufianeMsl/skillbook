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
$keyword = $_GET['keyword'] ?? "";
if (!empty($keyword)) {

    $requete = $pdo->prepare("
        SELECT p.*, c.nom AS categorie
        FROM products p
        LEFT JOIN categories c
        ON p.categorie_id = c.id
        WHERE p.nom LIKE ?
    ");

    $requete->execute(["%".$keyword."%"]);

    $products = $requete->fetchAll(PDO::FETCH_ASSOC);

} else {

    $requete = $pdo->query("
        SELECT p.*, c.nom AS categorie
        FROM products p
        LEFT JOIN categories c
        ON p.categorie_id = c.id
        ORDER BY p.id ASC
    ");

    $products = $requete->fetchAll(PDO::FETCH_ASSOC);
}

$requete = $pdo->query("SELECT COUNT(*) AS total FROM products");
$totalProducts = $requete->fetch(PDO::FETCH_ASSOC)['total'];
$requete = $pdo->query("SELECT COUNT(*) AS total FROM categories");
$totalCategories = $requete->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Formations - Skillbook Academy</title>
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
                <span class="badge-count"><?= $totalProducts ?></span>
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
            <h1>Formations en Ligne</h1>
            <div class="topbar-actions">
                <a href="add_product.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter
                </a>
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            </div>
        </div>

        <div class="mini-stat-grid">
            <div class="mini-stat-card">
                <div class="mini-stat-icon purple"><i class="fas fa-book"></i></div>
                <div><div class="mini-stat-value"><?= $totalProducts ?></div><div class="mini-stat-label">Total formations</div></div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-icon green"><i class="fas fa-layer-group"></i></div>
                <div><div class="mini-stat-value"><?= $totalCategories ?></div><div class="mini-stat-label">Catégories</div></div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-icon orange"><i class="fas fa-search"></i></div>
                <form method="GET" class="search-form-inline">
                    <input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Rechercher une formation..." class="search-input-full">
                </form>
            </div>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $product){ ?>
                        <tr>
                            <td><span class="table-id">#<?= str_pad($product['id'], 3, '0', STR_PAD_LEFT) ?></span></td>
                            <td class="table-name"><?= $product['nom'] ?></td>
                            <td><span class="badge info"><?= $product['categorie'] ?></span></td>
                            <td><strong><?= number_format($product['prix'], 2) ?> DH</strong></td>
                            <td>
                                <?php if($product['stock'] > 5){ ?>
                                    <span class="badge success"><?= $product['stock'] ?> en stock</span>
                                <?php } elseif($product['stock'] > 0){ ?>
                                    <span class="badge warning"><?= $product['stock'] ?> en stock</span>
                                <?php } else { ?>
                                    <span class="badge danger">Rupture</span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="action-btn-group">
                                    <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning action-btn-sm">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="remove_product.php?id=<?= $product['id'] ?>" class="btn btn-danger action-btn-sm" onclick="return confirm('Supprimer cette formation ?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </main>

</div>

<script src="../assets/JS/main.js"></script>

</body>
</html>
