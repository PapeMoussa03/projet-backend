<?php
// require "../ProjetBackend/config/database.php";
require_once "C:\\xampp\htdocs\ProjetBackend\config\\database.php";

$requetSql = $pdo->query("SELECT * FROM utilisateur");
try {
    if ( $requetSql->rowCount() > 0 ) {
        echo "La liste des users \n";
        while($user = $requetSql->fetch()){
            echo $user["id_utilisateur"] ." " .  $user["nom"] ." ". $user["prenom"] ." ". $user["login"]." \n";
        }
    }else{
        echo "Pas d'utilisateurs enregistrés \n";
                
    }
} catch (PDOException $e) {
    echo $e->getMessage();
}


//  http://localhost/ProjetBackend/
