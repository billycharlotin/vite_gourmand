<?php   session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>page de profil</title>
</head>
<body>
    <header>
        <h1>Bienvenue  sur Vite_Gourmand</h1>
        <nav>
            <a href="index.php">accueil</a>
            <a href="menus.php">menus</a>
            <?php if(isset($_SESSION['users_id'])){ ?>
            <a href="admin/bashboard.php">bashboard</a>
            <a href="deconnexion.php">deconnexion</a>
             
            <?php
            }else{
                ?>
                <a href="connexion.php">connexion</a>
                <a href="inscription.php">inscription</a>
                <?php

            }
            ?>
        </nav>
    </header>

 