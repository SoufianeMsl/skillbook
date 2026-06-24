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

$requete = $pdo->query("SELECT COUNT(*) AS totalUsers FROM users");
$users = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->query("SELECT COUNT(*) AS totalProducts FROM products");
$products = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->query("SELECT COUNT(*) AS totalOrders FROM orders");
$orders = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->query("SELECT IFNULL(SUM(total),0) AS revenue FROM orders");
$revenue = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->query("SELECT IFNULL(SUM(quantite),0) AS totalItems FROM order_details");
$totalItems = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->query("
    SELECT o.*, u.nom
    FROM orders o
    INNER JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
    LIMIT 6
");
$lastOrders = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Skillbook Academy</title>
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
            <a href="dashboard.php" class="sidebar-link active">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="products.php" class="sidebar-link">
                <i class="fas fa-book"></i> Formations
                <span class="badge-count"><?= $products['totalProducts'] ?></span>
            </a>
            <a href="orders.php" class="sidebar-link">
                <i class="fas fa-shopping-bag"></i> Commandes
                <span class="badge-count"><?= $orders['totalOrders'] ?></span>
            </a>
            <a href="users.php" class="sidebar-link">
                <i class="fas fa-users"></i> Utilisateurs
                <span class="badge-count"><?= $users['totalUsers'] ?></span>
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
            <div class="topbar-left">
                <h1>Dashboard</h1>
                <p>Bienvenue, <?= $_SESSION['nom'] ?? 'Admin' ?> 👋</p>
            </div>
            <div class="topbar-actions">
                <div class="topbar-search">
                    <input type="text" placeholder="Rechercher...">
                    <i class="fas fa-search"></i>
                </div>
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
                <a href="#" class="topbar-user">
                    <span class="avatar">A</span>
                    <span><?= $_SESSION['nom'] ?? 'Admin' ?></span>
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card users">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <span class="stat-change up"><i class="fas fa-arrow-up"></i> 12%</span>
                </div>
                <div class="stat-value"><?= $users['totalUsers'] ?></div>
                <div class="stat-label">Utilisateurs inscrits</div>
            </div>

            <div class="stat-card products">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-book"></i></div>
                    <span class="stat-change up"><i class="fas fa-arrow-up"></i> 8%</span>
                </div>
                <div class="stat-value"><?= $products['totalProducts'] ?></div>
                <div class="stat-label">Formations disponibles</div>
            </div>

            <div class="stat-card orders">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                    <span class="stat-change up"><i class="fas fa-arrow-up"></i> 24%</span>
                </div>
                <div class="stat-value"><?= $orders['totalOrders'] ?></div>
                <div class="stat-label">Commandes totales</div>
            </div>

            <div class="stat-card revenue">
                <div class="stat-header">
                    <div class="stat-icon"><i class="fas fa-coins"></i></div>
                    <span class="stat-change up"><i class="fas fa-arrow-up"></i> 18%</span>
                </div>
                <div class="stat-value"><?= number_format($revenue['revenue'], 0) ?> DH</div>
                <div class="stat-label">Chiffre d'affaires</div>
            </div>
        </div>

        <div class="content-grid">

            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fas fa-clock me-2"></i>Dernières commandes</h3>
                    <a href="orders.php">Voir tout <i class="fas fa-arrow-right"></i></a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Commande</th>
                            <th>Client</th>
                            <th>Total</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($lastOrders as $order){ ?>
                            <tr>
                                <td><span class="order-id">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span></td>
                                <td><?= $order['nom'] ?></td>
                                <td><strong><?= number_format($order['total'], 2) ?> DH</strong></td>
                                <td>
                                    <?php
                                    $statusClass = 'pending';
                                    if($order['statut'] === 'Confirmée') $statusClass = 'confirmed';
                                    if($order['statut'] === 'Annulée') $statusClass = 'cancelled';
                                    ?>
                                    <span class="order-status <?= $statusClass ?>"><?= $order['statut'] ?></span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="quick-actions-card">
                <h3><i class="fas fa-bolt me-2"></i>Actions rapides</h3>

                <a href="add_product.php" class="quick-action">
                    <div class="quick-action-icon green"><i class="fas fa-plus"></i></div>
                    <div class="quick-action-text">
                        <h4>Ajouter une formation</h4>
                        <p>Créer une nouvelle formation en ligne</p>
                    </div>
                </a>

                <a href="products.php" class="quick-action">
                    <div class="quick-action-icon blue"><i class="fas fa-book"></i></div>
                    <div class="quick-action-text">
                        <h4>Gérer les formations</h4>
                        <p>Modifier ou supprimer une formation</p>
                    </div>
                </a>

                <a href="orders.php" class="quick-action">
                    <div class="quick-action-icon orange"><i class="fas fa-shopping-bag"></i></div>
                    <div class="quick-action-text">
                        <h4>Gérer les commandes</h4>
                        <p>Suivre et traiter les commandes</p>
                    </div>
                </a>

                <a href="users.php" class="quick-action">
                    <div class="quick-action-icon purple"><i class="fas fa-users"></i></div>
                    <div class="quick-action-text">
                        <h4>Gérer les utilisateurs</h4>
                        <p>Voir les comptes inscrits</p>
                    </div>
                </a>

                <a href="../produits/list.php" class="quick-action" target="_blank">
                    <div class="quick-action-icon red"><i class="fas fa-external-link-alt"></i></div>
                    <div class="quick-action-text">
                        <h4>Voir le site</h4>
                        <p>Prévisualiser la boutique</p>
                    </div>
                </a>
            </div>

        </div>

    </main>

</div>

<script src="../assets/JS/main.js"></script>

</body>
</html>
