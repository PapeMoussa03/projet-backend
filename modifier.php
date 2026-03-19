<?php
require_once '../../includes/config.php';

if (!est_connecte() || !est_admin()) {
    rediriger('../../connexion.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Récupérer les infos de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['message_erreur'] = "Utilisateur non trouvé";
    rediriger('index.php');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $role = $_POST['role'] ?? 'editeur';
    
    // Validations
    if (empty($nom)) $erreurs[] = "Le nom est obligatoire";
    if (empty($prenom)) $erreurs[] = "Le prénom est obligatoire";
    if (empty($login)) $erreurs[] = "Le login est obligatoire";
    
    // Vérifier si login existe déjà (sauf pour l'utilisateur actuel)
    $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ? AND id != ?");
    $check->execute([$login, $id]);
    if ($check->fetch()) {
        $erreurs[] = "Ce login est déjà utilisé";
    }
    
    // Si nouveau mot de passe fourni
    if (!empty($nouveau_mdp)) {
        if (strlen($nouveau_mdp) < 6) {
            $erreurs[] = "Le mot de passe doit faire 6 caractères minimum";
        }
        if ($nouveau_mdp !== $confirmation) {
            $erreurs[] = "Les mots de passe ne correspondent pas";
        }
    }
    
    // Mise à jour
    if (empty($erreurs)) {
        if (!empty($nouveau_mdp)) {
            $hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE utilisateurs SET nom=?, prenom=?, login=?, mot_de_passe=?, role=? WHERE id=?");
            $update->execute([$nom, $prenom, $login, $hash, $role, $id]);
        } else {
            $update = $pdo->prepare("UPDATE utilisateurs SET nom=?, prenom=?, login=?, role=? WHERE id=?");
            $update->execute([$nom, $prenom, $login, $role, $id]);
        }
        
        $_SESSION['message_succes'] = "Utilisateur modifié avec succès";
        rediriger('index.php');
    }
} else {
    // Pré-remplir le formulaire
    $nom = $user['nom'];
    $prenom = $user['prenom'];
    $login = $user['login'];
    $role = $user['role'];
}

$titre_page = "Modifier un utilisateur";
require_once '../../includes/header.php';
?>

<div class="container" style="max-width: 600px;">
    <h1>Modifier l'utilisateur</h1>
    
    <?php if (!empty($erreurs)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px;">
            <?php foreach ($erreurs as $erreur): ?>
                <div><?= htmlspecialchars($erreur) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" style="margin-top: 20px;">
        <div style="margin-bottom: 15px;">
            <label>Nom :</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Prénom :</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Login :</label>
            <input type="text" name="login" value="<?= htmlspecialchars($login) ?>" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px; background: #f8f9fa; padding: 15px; border-radius: 4px;">
            <h3>Changer le mot de passe (laisser vide pour conserver)</h3>
            
            <div style="margin-bottom: 15px;">
                <label>Nouveau mot de passe :</label>
                <input type="password" name="nouveau_mdp" style="width: 100%; padding: 8px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Confirmation :</label>
                <input type="password" name="confirmation" style="width: 100%; padding: 8px;">
            </div>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Rôle :</label>
            <select name="role" style="width: 100%; padding: 8px;">
                <option value="editeur" <?= $role === 'editeur' ? 'selected' : '' ?>>Éditeur</option>
                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>
        </div>
        
        <div>
            <button type="submit" style="background: #ffc107; color: #000; padding: 10px 20px; border: none; border-radius: 4px;">Modifier</button>
            <a href="index.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">Annuler</a>
        </div>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>