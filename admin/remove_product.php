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
    SELECT *
    FROM products
    WHERE id = ?
");

$requete->execute([$id]);

$product = $requete->fetch(PDO::FETCH_ASSOC);

if(!$product){
    header("Location: products.php");
    exit();
}
if(!empty($product['image'])){

    $imagePath = "../assets/images/" . $product['image'];

    if(file_exists($imagePath)){
        unlink($imagePath);
    }
}
$requete = $pdo->prepare("
    DELETE FROM products
    WHERE id = ?
");

$requete->execute([$id]);

header("Location: products.php");
exit();
?>
