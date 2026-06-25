<?php

$host = "sql205.infinityfree.com";
$dbname = "if0_42267986_XXX";
$username = "if0_42267986";
$password = "uMEGUTpiPpiy8";

try {

    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());

}

?>
