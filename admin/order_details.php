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

$requete = $pdo->prepare("
    SELECT o.*, u.nom, u.prenom, u.email
    FROM orders o
    INNER JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$requete->execute([$id]);
$order = $requete->fetch(PDO::FETCH_ASSOC);

if(!$order){
    header("Location: orders.php");
    exit();
}

$requete = $pdo->prepare("
    SELECT od.*, p.nom AS produit_nom, p.image
    FROM order_details od
    INNER JOIN products p ON od.product_id = p.id
    WHERE od.order_id = ?
");
$requete->execute([$id]);
$items = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Commande #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?> - Skillbook Academy</title>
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
            <a href="products.php" class="sidebar-link">
                <i class="fas fa-book"></i> Formations
            </a>
            <a href="orders.php" class="sidebar-link active">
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
            <h1>Commande #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></h1>
            <div class="topbar-actions">
                <a href="orders.php" class="btn btn-warning">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <a href="update_order.php?id=<?= $order['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Modifier le statut
                </a>
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            </div>
        </div>

        <div class="detail-grid">
            <div class="form-card">
                <h3 class="detail-title"><i class="fas fa-user detail-icon"></i>Informations client</h3>
                <div class="detail-rows">
                    <div class="detail-row">
                        <span class="detail-label">Nom complet</span>
                        <span class="detail-value"><?= $order['nom'].' '.$order['prenom'] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?= $order['email'] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date de commande</span>
                        <span class="detail-value"><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></span>
                    </div>
                    <div class="detail-row-last">
                        <span class="detail-label">Statut</span>
                        <?php
                        $statusClass = 'warning';
                        if($order['statut'] === 'Confirmée') $statusClass = 'success';
                        if($order['statut'] === 'Annulée') $statusClass = 'danger';
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= $order['statut'] ?></span>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h3 class="detail-title"><i class="fas fa-map-marker-alt detail-icon-green"></i>Adresse de livraison</h3>
                <div class="detail-rows">
                    <?php if(!empty($order['adresse_livraison'])){
                        $addr = json_decode($order['adresse_livraison'], true);
                    ?>
                        <div class="detail-row">
                            <span class="detail-label">Adresse</span>
                            <span class="detail-value detail-value-right"><?= $addr['adresse'] ?? 'N/A' ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Ville</span>
                            <span class="detail-value"><?= $addr['ville'] ?? 'N/A' ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Province</span>
                            <span class="detail-value"><?= $addr['province'] ?? 'N/A' ?></span>
                        </div>
                        <div class="detail-row-last">
                            <span class="detail-label">Code postal</span>
                            <span class="detail-value"><?= $addr['code_postal'] ?? 'N/A' ?></span>
                        </div>
                    <?php } else { ?>
                        <div class="detail-empty">
                            <i class="fas fa-info-circle detail-empty-icon"></i> Pas d'adresse de livraison fournie
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-box-open detail-icon-orange"></i>Articles commandés</h3>
                <span class="detail-total">Total: <?= number_format($order['total'], 2) ?> DH</span>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $item){ ?>
                        <tr>
                            <td class="table-name"><?= $item['produit_nom'] ?></td>
                            <td><?= number_format($item['prix'], 2) ?> DH</td>
                            <td><?= $item['quantite'] ?></td>
                            <td><strong><?= number_format($item['prix'] * $item['quantite'], 2) ?> DH</strong></td>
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
