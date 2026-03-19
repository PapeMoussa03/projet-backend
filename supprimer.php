<?php
require_once '../../includes/config.php';

if (!est_connecte() || !est_admin()) {
    rediriger('../../connexion.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Empêcher l'admin de se supprimer lui-même
if ($id == $_SESSION['utilisateur_id']) {
    $_SESSION['message_erreur'] = "Vous ne pouvez pas supprimer votre propre compte";
    rediriger('index.php');
}

try {
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['message_succes'] = "Utilisateur supprimé avec succès (ses articles ont aussi été supprimés)";
    } else {
        $_SESSION['message_erreur'] = "Utilisateur non trouvé";
    }
} catch (PDOException $e) {
    $_SESSION['message_erreur'] = "Erreur lors de la suppression";
}

rediriger('index.php');
?>