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
    SELECT o.*, u.nom, u.prenom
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

if(isset($_POST['statut'])){
    $statut = $_POST['statut'];
    $requete = $pdo->prepare("UPDATE orders SET statut = ? WHERE id = ?");
    $requete->execute([$statut, $id]);
    header("Location: update_order.php?id=".$id);
    exit();
}

$statut = $order['statut'];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Statut - Skillbook Academy</title>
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
            <h1>Modifier le statut</h1>
            <div class="topbar-actions">
                <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-warning">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            </div>
        </div>

        <div class="form-card form-card-narrow">
            <div class="order-header">
                <div class="order-id-row">
                    <span class="order-id">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span>
                    <span class="order-name"><?= $order['nom'].' '.$order['prenom'] ?></span>
                </div>
                <span class="order-total">Total: <strong><?= number_format($order['total'], 2) ?> DH</strong></span>
            </div>

            <!-- Workflow Steps -->
            <div class="workflow-steps">
                <div class="workflow-step">
                    <div class="workflow-dot <?= ($statut === 'En attente') ? 'pending' : 'done' ?>">
                        1
                    </div>
                    <span class="workflow-label">Validation</span>
                </div>
                <div class="workflow-line <?= ($statut !== 'En attente' && $statut !== 'Annulée') ? 'active' : '' ?>"></div>
                <div class="workflow-step">
                    <div class="workflow-dot <?= ($statut === 'Expédiée' || $statut === 'Livrée') ? 'done' : 'inactive' ?>">
                        2
                    </div>
                    <span class="<?= ($statut === 'Expédiée' || $statut === 'Livrée') ? 'workflow-label' : 'workflow-label-muted' ?>">Livraison</span>
                </div>
            </div>

            <?php if($statut === 'Annulée' || $statut === 'Livrée'){ ?>
                <!-- Terminal state -->
                <div class="terminal-state">
                    <?php if($statut === 'Annulée'){ ?>
                        <div class="terminal-icon terminal-icon-cancel">
                            <i class="fas fa-times-circle cancel"></i>
                        </div>
                        <p class="terminal-title">Commande annulée</p>
                        <p class="terminal-desc">Cette commande ne peut plus être modifiée.</p>
                    <?php }else{ ?>
                        <div class="terminal-icon terminal-icon-success">
                            <i class="fas fa-check-circle success"></i>
                        </div>
                        <p class="terminal-title">Commande livrée</p>
                        <p class="terminal-desc">Cette commande est terminée.</p>
                    <?php } ?>
                </div>

            <?php }elseif($statut === 'En attente'){ ?>
                <!-- Step 1: Confirm or Cancel -->
                <form method="POST" id="statusForm">
                    <p class="workflow-step-label">Étape 1 : Confirmer ou annuler la commande</p>
                    <div class="workflow-btn-grid">
                        <button type="submit" name="statut" value="Confirmée" class="workflow-btn workflow-btn-confirm">
                            <div class="workflow-btn-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div class="workflow-btn-title">Confirmer</div>
                                <div class="workflow-btn-desc">Valider la commande</div>
                            </div>
                        </button>
                        <button type="submit" name="statut" value="Annulée" class="workflow-btn workflow-btn-cancel">
                            <div class="workflow-btn-icon">
                                <i class="fas fa-times"></i>
                            </div>
                            <div>
                                <div class="workflow-btn-title">Annuler</div>
                                <div class="workflow-btn-desc">Refuser la commande</div>
                            </div>
                        </button>
                    </div>
                </form>

            <?php }else{ ?>
                <!-- Step 2: Ship or Deliver -->
                <form method="POST" id="statusForm">
                    <p class="workflow-step-label">Étape 2 : Choisir le mode de livraison</p>
                    <div class="workflow-btn-grid">
                        <button type="submit" name="statut" value="Expédiée" class="workflow-btn workflow-btn-ship">
                            <div class="workflow-btn-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div>
                                <div class="workflow-btn-title">Expédier</div>
                                <div class="workflow-btn-desc">Marquer comme expédiée</div>
                            </div>
                        </button>
                        <button type="submit" name="statut" value="Livrée" class="workflow-btn workflow-btn-deliver">
                            <div class="workflow-btn-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <div>
                                <div class="workflow-btn-title">Livrée</div>
                                <div class="workflow-btn-desc">Marquer comme livrée</div>
                            </div>
                        </button>
                    </div>
                </form>
            <?php } ?>

        </div>

    </main>

</div>

<script src="../assets/JS/main.js"></script>

</body>
</html>
