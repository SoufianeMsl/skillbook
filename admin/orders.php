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

$requete = $pdo->query("
    SELECT
        o.*,
        u.nom,
        u.prenom
    FROM orders o
    INNER JOIN users u
    ON o.user_id = u.id
    ORDER BY o.id DESC
");

$orders = $requete->fetchAll(PDO::FETCH_ASSOC);

$requete = $pdo->query("SELECT COUNT(*) AS total FROM orders");
$totalOrders = $requete->fetch(PDO::FETCH_ASSOC)['total'];

$requete = $pdo->query("SELECT IFNULL(SUM(total),0) AS revenue FROM orders");
$revenue = $requete->fetch(PDO::FETCH_ASSOC)['revenue'];

$requete = $pdo->query("SELECT COUNT(*) AS pending FROM orders WHERE statut = 'En attente'");
$pending = $requete->fetch(PDO::FETCH_ASSOC)['pending'];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes - Skillbook Academy</title>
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
                <span class="badge-count"><?= $totalOrders ?></span>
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
            <h1>Commandes</h1>
            <div class="topbar-actions">
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            </div>
        </div>

        <div class="mini-stat-grid">
            <div class="mini-stat-card">
                <div class="mini-stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
                <div><div class="mini-stat-value"><?= $totalOrders ?></div><div class="mini-stat-label">Total commandes</div></div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-icon orange"><i class="fas fa-clock"></i></div>
                <div><div class="mini-stat-value"><?= $pending ?></div><div class="mini-stat-label">En attente</div></div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-icon green"><i class="fas fa-coins"></i></div>
                <div><div class="mini-stat-value"><?= number_format($revenue, 0) ?> DH</div><div class="mini-stat-label">Chiffre d'affaires</div></div>
            </div>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Commande</th>
                        <th>Client</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order){
                        $statusClass = 'warning';
                        if($order['statut'] === 'Confirmée') $statusClass = 'success';
                        if($order['statut'] === 'Annulée') $statusClass = 'danger';
                    ?>
                        <tr>
                            <td><span class="table-id">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span></td>
                            <td class="table-name"><?= $order['nom'].' '.$order['prenom'] ?></td>
                            <td><strong><?= number_format($order['total'], 2) ?> DH</strong></td>
                            <td><span class="badge <?= $statusClass ?>"><?= $order['statut'] ?></span></td>
                            <td class="table-date"><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                            <td>
                                <div class="action-btn-group">
                                    <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-primary action-btn-sm">
                                        <i class="fas fa-eye"></i> Détails
                                    </a>
                                    <a href="update_order.php?id=<?= $order['id'] ?>" class="btn btn-warning action-btn-sm">
                                        <i class="fas fa-edit"></i> Statut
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
