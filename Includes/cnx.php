<?php

$host = 'localhost';             
$base = 'bdd_unreal_groupe1';    
$user = 'user_unreal_g1';         
$mdp  = '1234';                  

try {
    
    $cnx = new PDO("mysql:host=$host;dbname=$base;charset=utf8mb4", $user, $mdp);

    
    $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
   
    die('Erreur de connexion à la base de données.');
}