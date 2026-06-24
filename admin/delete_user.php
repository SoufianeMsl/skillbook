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

$requete = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$requete->execute([$id]);
$user = $requete->fetch(PDO::FETCH_ASSOC);

if(!$user){
    header("Location: users.php");
    exit();
}

if($user['id'] == $_SESSION['user_id']){
    header("Location: users.php");
    exit();
}

$requete = $pdo->prepare("DELETE FROM users WHERE id = ?");
$requete->execute([$id]);

header("Location: users.php");
exit();
