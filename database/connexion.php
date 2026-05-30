<?php 
try{
    $pdo = new PDO("mysql:host=localhost;dbname=facturationdb;port=3306");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $ex)
{
    die('Echec de connexion : '.$ex->getMessage());
}

?>