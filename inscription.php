<?php
require ("config/database.php");
$message="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$nom=$_POST["nom"]?? "";
$email=$_POST["mail"]??"";
$mot_de_passe=$_POST["password"]??"";



 if(empty($nom) || empty($email)|| empty($mot_de_passe) ){
    $message="veuillez remplir tout les champs";
 }else{
    $message="les champs sont remplis";

     $nom=htmlspecialchars($nom,ENT_QUOTES | ENT_HTML5,"UTF-8");
     $email=htmlspecialchars($email,ENT_QUOTES | ENT_HTML5,"UTF-8");
     

     if(!filter_var($email , FILTER_VALIDATE_EMAIL)){
        $message="email invalide";
     }elseif(strlen($mot_de_passe)<6){
        $message="mot_de_passe trop court";
     }else{
        $message="email validé";

        $verify_email=$pdo->prepare("SELECT * FROM users WHERE email=?");
        $verify_email->execute([$email]);
        $users=$verify_email->fetch();
        if($users){
            $message="emailexiste déja";
        }
        else{
            $mot_de_passe_hash=password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $stmt=$pdo->prepare("INSERT INTO users(nom,email,mot_de_passe)
             VALUES(?,?,?)");
            $stmt->execute([
                 $nom,
                 $email,
                 $mot_de_passe_hash
                 
            ]);
            $message="compte créér avec succès";
        }
     }
    
 } 

 
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulaire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>  <?php echo $message  ?></p>
    <form action="inscription.php" method="POST" class="form">

<fieldset>
    <legend>Formulaire d'inscription</legend>

    <div class="form_1">
        <label for="nom">nom</label>
    <input type="text" name="nom" placeholder="ecrire ton nom" required>
    <label for="mail">email</label>
    <input type="text" name="mail" placeholder="ecire ton mail" required>
    <label for="password">mot_de_passe</label>
    <input type="password" name="password" placeholder="mot de passe" required>

    
    </div>
    <button type="submit" name="inscription"
    class="btn">Sinscrire</button>
</fieldset>


</form>
<a href="connexion.php">connectez-vous</a>
</body>
</html>


