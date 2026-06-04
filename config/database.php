<?php
$dsn= ("mysql:host=localhost;port=3307;dbname=vite_gourmand");
$username="root";
$password="1996";

$option=[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
] ;

try{
    $pdo=new PDO($dsn,$username,$password,$option);
    

}catch(PDOException  $e){
    echo "Erreur" .$e->getMessage(); 
}





?>