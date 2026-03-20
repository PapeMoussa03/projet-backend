<?php
include "C:\\xampp\htdocs\ProjetBackend\config\\database.php";

$nom = "Dama";
$prenom = "Moussa";
$login = "dams_09";
$role = "editeur";
$motDePasse =password_hash("1234", PASSWORD_DEFAULT);

// password_verify($a,$b) //comparer un mdp hasher 
try{    
    $requeteSQl = $pdo->prepare(
        "INSERT INTO utilisateur(nom,prenom,login,mot_de_passe,role)
        VALUES
        (:nom,:prenom,:login,:motDePasse,:role)"
    );

    $requeteSQl->execute(
        [
            "nom" => $nom, 
            "prenom" => $prenom,
            "login"=>$login,
            "motDePasse" => $motDePasse,
            "role" =>$role
        ]
    );
    
    echo "Utilisateur creer avec succes";

}catch(PDOException $e){
    if ($e->getCode() == 23000 )  echo "Le nom d'utilisateur ** $login **  Existe Déjà !\n Veuillez choisir un autre nom.";
    else{
        echo "Erreur lors de la creation : ". $e->getMessage();
        }

}

//  http://localhost/ProjetBackend/