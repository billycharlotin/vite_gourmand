<?php
session_start();

require "config/database.php";

if(!isset($_SESSION["users_id"])){
    header("Location:connexion.php");
}

$id=$_SESSION["users_id"];

$sql=$pdo->prepare("SELECT * FROM users WHERE id=?");
$sql->execute([$id]);
$users=$sql->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Bienvenue <?= "".$_SESSION["nom"] ?></h1>
    <p>Vous etez connecter</p>
    <h2>Mes informations</h2>
    <p>Ton adresse email est: <?= $users["nom"] ?></p>
    <p>Ton adresse email est: <?= $users["email"] ?></p>
    <p>Ton adresse email est: <?= $users["role"] ?></p>
    
    <a href="deconnexion.php">deconnexion</a>
    
    
</body>
</html>