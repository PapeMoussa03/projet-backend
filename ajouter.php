<?php
require_once '../../includes/config.php';

if (!est_connecte() || !est_admin()) {
    rediriger('../../connexion.php');
    exit;
}

$erreurs = [];
$nom = $prenom = $login = '';
$role = 'editeur';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $role = $_POST['role'] ?? 'editeur';
    
    // Validations
    if (empty($nom)) $erreurs[] = "Le nom est obligatoire";
    if (empty($prenom)) $erreurs[] = "Le prénom est obligatoire";
    if (empty($login)) $erreurs[] = "Le login est obligatoire";
    if (empty($mot_de_passe)) $erreurs[] = "Le mot de passe est obligatoire";
    if (strlen($mot_de_passe) < 6) $erreurs[] = "Le mot de passe doit faire 6 caractères minimum";
    if ($mot_de_passe !== $confirmation) $erreurs[] = "Les mots de passe ne correspondent pas";
    
    // Vérifier si login existe déjà
    if (empty($erreurs)) {
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE login = ?");
        $check->execute([$login]);
        if ($check->fetch()) {
            $erreurs[] = "Ce login est déjà utilisé";
        }
    }
    
    // Insertion
    if (empty($erreurs)) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
        
        if ($insert->execute([$nom, $prenom, $login, $hash, $role])) {
            $_SESSION['message_succes'] = "Utilisateur créé avec succès";
            rediriger('index.php');
        } else {
            $erreurs[] = "Erreur lors de la création";
        }
    }
}

$titre_page = "Ajouter un utilisateur";
require_once '../../includes/header.php';
?>

<div class="container" style="max-width: 600px;">
    <h1>Ajouter un utilisateur</h1>
    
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
        
        <div style="margin-bottom: 15px;">
            <label>Mot de passe (min 6 caractères) :</label>
            <input type="password" name="mot_de_passe" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Confirmation :</label>
            <input type="password" name="confirmation" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Rôle :</label>
            <select name="role" style="width: 100%; padding: 8px;">
                <option value="editeur" <?= $role === 'editeur' ? 'selected' : '' ?>>Éditeur</option>
                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>
        </div>
        
        <div>
            <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px;">Créer</button>
            <a href="index.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">Annuler</a>
        </div>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>