<?php

// Local (XAMPP)
$host = "localhost";
$port = "3307";
$dbname = "ecoomerce_formations";
$username = "root";
$password = "";

// InfinityFree (décommenter et remplacer les valeurs)
/*
$host = "sql123.infinityfree.com";   // Remplacez par votre hôte MySQL
$port = "3306";
$dbname = "if0_XXXXX_ecoomerce";      // Remplacez par votre nom de BDD
$username = "if0_XXXXX";              // Remplacez par votre utilisateur MySQL
$password = "XXXXXXX";                // Remplacez par votre mot de passe MySQL
*/

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

?>
