<?php
session_start();
require ("config/database.php");
$message="";

if(isset($_POST["connexion"])){

$email=$_POST["mail"];
$mot_de_passe=$_POST["password"];

$stmt=$pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$users=$stmt->fetch();

if($users){
    if(password_verify($mot_de_passe,$users["mot_de_passe"])){
        $_SESSION["users_id"]=$users["id"];
        $_SESSION["nom"]=$users["nom"];
        header("Location:bashboard.php");
        exit();
    }
    else{
        $message="mot_de_passe incorrect"; 
    }
}
else{
    $message="utilisateur introuvable";
}
}

?>

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>connexion</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
     <P> <?php echo $message  ?> </P>

<form action="" method="POST" class="form">
    <fieldset>
        <legend>connexion</legend>
        <div class="form">
            <label for="mail">email</label>
            <input type="email" name="mail" placeholder="votre email" required>
            <label for="password">mot_de_passe</label>
            <input type="password" name="password" placeholder="entre votre password" required>

        </div>
        <button type="submit" name="connexion" class="btn">connexion</button>
    </fieldset>
</form>
<a href="inscription.php">Retour a la page d'inscription</a>
  </body>

  </html>