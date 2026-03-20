<?php
// $nom = "Dama";
// $prenom = "Moussa";
// $role = "editeur";
// $motDePasse =password_hash("1234", PASSWORD_DEFAULT);

//apres gerer le fait que le user (admin , s'authentifie avant de supprimer, modifier, creer un autre user)

require_once "C:\\xampp\htdocs\ProjetBackend\config\\database.php";

$login = "dams";
$requeteSql = $pdo->prepare("DELETE FROM utilisateur WHERE login = :login ");

try {
    $requeteSql->execute(["login" => $login]);
    if ( $requeteSql->rowCount() > 0 /*verifier si un user a ete supprimer rowCount() recup le nbre de ligne affecter */) {
        
        echo "Utilisateur **$login** a ete supprimer avec succes ! ";
        }else{
        echo "Utilisateur **$login** N'existe pas ! ";

    }


} catch ( PDOException $e) {

    echo $e->getMessage();

}


//  http://localhost/ProjetBackend/cc
