<?php

$host = "localhost";
$db = "projetbackend";
$mdp = "";
$user = "root";
try{

    $pdo  = new PDO( "mysql:host=$host;dbname=$db",$user,$mdp);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //activer les exept
}catch(Exception $e){
    echo "Erreur : " .$e->getMessage(); 

}

// http://localhost/ProjetBackend/config