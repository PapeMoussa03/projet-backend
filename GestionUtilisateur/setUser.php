<?php
include "C:\\xampp\htdocs\ProjetBackend\config\\database.php";

$loginDuUserAmodifier = "msa_sid_09";

//nouvelle donner 
$new_nom = "SIDIME";
$new_prenom = "Moussa";
$new_login = "msa_sid_09";
$new_role = "administrateur";
$new_motDePasse =password_hash("040612", PASSWORD_DEFAULT);
//

$requeteSql = $pdo->prepare(
    "UPDATE utilisateur SET nom = :nom,prenom = :prenom,login = :login,role = :role ,mot_de_passe = :mot_de_passe WHERE login = :new_login"
);

try {
    $requeteSql->execute([
        "nom" => $new_nom,
        "prenom" => $new_prenom,
        "login" => $new_login,
        "role" => $new_role,
        "mot_de_passe" => $new_motDePasse,
        "new_login" => $loginDuUserAmodifier,
    ]); 
    if ( $requeteSql->rowCount() > 0 ) 
        echo "Utiisateur **$loginDuUserAmodifier** a ete Modifier avec succes !";
    else    echo "Utiisateur **$loginDuUserAmodifier** n'existe pas !";
} catch (PDOException $e) {
    echo $e->getMessage();
}

//  http://localhost/ProjetBackend/
