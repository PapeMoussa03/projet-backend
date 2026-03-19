<?php
require_once '../../includes/config.php';

// Vérification que l'utilisateur est admin
if (!est_connecte() || !est_admin()) {
    $_SESSION['message_erreur'] = "Accès non autorisé.";
    rediriger('../../connexion.php');
    exit;
}

// Récupérer tous les utilisateurs
$requete = $pdo->query("SELECT id, nom, prenom, login, role, date_creation FROM utilisateurs ORDER BY date_creation DESC");
$utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);

$titre_page = "Gestion des utilisateurs";
require_once '../../includes/header.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Gestion des utilisateurs</h1>
        <a href="ajouter.php" style="background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;">+ Ajouter</a>
    </div>

    <?php if (isset($_SESSION['message_succes'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px;">
            <?= htmlspecialchars($_SESSION['message_succes']) ?>
        </div>
        <?php unset($_SESSION['message_succes']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['message_erreur'])): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border-radius: 4px;">
            <?= htmlspecialchars($_SESSION['message_erreur']) ?>
        </div>
        <?php unset($_SESSION['message_erreur']); ?>
    <?php endif; ?>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 10px; text-align: left;">ID</th>
                <th style="padding: 10px; text-align: left;">Nom</th>
                <th style="padding: 10px; text-align: left;">Prénom</th>
                <th style="padding: 10px; text-align: left;">Login</th>
                <th style="padding: 10px; text-align: left;">Rôle</th>
                <th style="padding: 10px; text-align: left;">Date</th>
                <th style="padding: 10px; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $user): ?>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 10px;"><?= $user['id'] ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($user['nom']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($user['prenom']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($user['login']) ?></td>
                <td style="padding: 10px;">
                    <?php if ($user['role'] === 'admin'): ?>
                        <span style="background: #dc3545; color: white; padding: 3px 8px; border-radius: 3px;">Admin</span>
                    <?php else: ?>
                        <span style="background: #28a745; color: white; padding: 3px 8px; border-radius: 3px;">Éditeur</span>
                    <?php endif; ?>
                </td>
                <td style="padding: 10px;"><?= date('d/m/Y', strtotime($user['date_creation'])) ?></td>
                <td style="padding: 10px;">
                    <a href="modifier.php?id=<?= $user['id'] ?>" style="background: #ffc107; color: #000; padding: 5px 10px; text-decoration: none; border-radius: 3px;">Modifier</a>
                    
                    <?php if ($user['id'] != $_SESSION['utilisateur_id']): ?>
                        <a href="supprimer.php?id=<?= $user['id'] ?>" style="background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px;" onclick="return confirm('Supprimer cet utilisateur ? Ses articles seront aussi supprimés.')">Supprimer</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../includes/footer.php'; ?>