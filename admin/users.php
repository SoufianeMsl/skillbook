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
$keyword = $_GET['keyword'] ?? '';
if(!empty($keyword)){
    $requete = $pdo->prepare("SELECT * FROM users WHERE nom LIKE ? OR email LIKE ?");
    $requete->execute(["%".$keyword."%", "%".$keyword."%"]);
    $users = $requete->fetchAll(PDO::FETCH_ASSOC);
}else{
    $requete = $pdo->query("SELECT * FROM users ORDER BY id DESC");
    $users = $requete->fetchAll(PDO::FETCH_ASSOC);
}

$requete = $pdo->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $requete->fetch(PDO::FETCH_ASSOC)['total'];
$requete = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role = 'admin'");
$admins = $requete->fetch(PDO::FETCH_ASSOC)['total'];
$clients = $totalUsers - $admins;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Utilisateurs - Skillbook Academy</title>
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
            <a href="orders.php" class="sidebar-link">
                <i class="fas fa-shopping-bag"></i> Commandes
            </a>
            <a href="users.php" class="sidebar-link active">
                <i class="fas fa-users"></i> Utilisateurs
                <span class="badge-count"><?= $totalUsers ?></span>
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
            <h1>Utilisateurs</h1>
            <div class="topbar-actions">
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            </div>
        </div>

        <div class="mini-stat-grid">
            <div class="mini-stat-card">
                <div class="mini-stat-icon purple"><i class="fas fa-users"></i></div>
                <div><div class="mini-stat-value"><?= $totalUsers ?></div><div class="mini-stat-label">Total utilisateurs</div></div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-icon red"><i class="fas fa-user-shield"></i></div>
                <div><div class="mini-stat-value"><?= $admins ?></div><div class="mini-stat-label">Administrateurs</div></div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-icon green"><i class="fas fa-user"></i></div>
                <div><div class="mini-stat-value"><?= $clients ?></div><div class="mini-stat-label">Clients</div></div>
            </div>
        </div>

        <div class="search-section">
            <form method="GET" class="search-form">
                <input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Rechercher par nom ou email..." class="search-input">
                <button type="submit" class="btn btn-primary search-btn"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user){ ?>
                        <tr>
                            <td><span class="table-id">#<?= str_pad($user['id'], 3, '0', STR_PAD_LEFT) ?></span></td>
                            <td class="table-name"><?= $user['nom'] ?></td>
                            <td><?= $user['prenom'] ?></td>
                            <td class="table-email"><?= $user['email'] ?></td>
                            <td>
                                <?php if($user['role'] === 'admin'){ ?>
                                    <span class="badge danger">Admin</span>
                                <?php } else { ?>
                                    <span class="badge success">Client</span>
                                <?php } ?>
                            </td>
                            <td class="table-date"><?= date('d/m/Y', strtotime($user['date_creation'])) ?></td>
                            <td>
                                <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn btn-danger action-btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </a>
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
