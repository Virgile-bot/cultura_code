<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }

$msg = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ancien_mdp = $_POST['ancien_mdp'];
    $nouveau_mdp = $_POST['nouveau_mdp'];
    $confirm_mdp = $_POST['confirm_mdp'];

    // 1. Récupérer le mot de passe actuel (haché) en BDD
    $req = $bdd->prepare("SELECT mot_de_passe FROM apprenants WHERE id = ?");
    $req->execute([$user_id]);
    $user = $req->fetch();

    // 2. Vérifications de sécurité
    if (!password_verify($ancien_mdp, $user['mot_de_passe'])) {
        $msg = "<p style='color: #ef4444;'>L'ancien mot de passe est incorrect.</p>";
    } elseif ($nouveau_mdp !== $confirm_mdp) {
        $msg = "<p style='color: #ef4444;'>Les nouveaux mots de passe ne correspondent pas.</p>";
    } elseif (strlen($nouveau_mdp) < 6) {
        $msg = "<p style='color: #ef4444;'>Le nouveau mot de passe doit faire au moins 6 caractères.</p>";
    } else {
        // 3. Tout est bon : on hache le nouveau et on met à jour
        $nouveau_hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
        $update = $bdd->prepare("UPDATE apprenants SET mot_de_passe = ? WHERE id = ?");
        $update->execute([$nouveau_hash, $user_id]);
        $msg = "<p style='color: #10b981;'>Mot de passe modifié avec succès !</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Changer le mot de passe | Cultura Code</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <a href="profil.php" style="color: #94a3b8; text-decoration: none;">← Retour au profil</a>
        <h1 style="margin-top:15px;">Sécurité</h1>
        <p class="subtitle">Mettez à jour votre mot de passe</p>

        <?php echo $msg; ?>

        <form method="POST">
            <div class="input-group">
                <label>Ancien mot de passe</label>
                <input type="password" name="ancien_mdp" required>
            </div>
            <div class="input-group">
                <label>Nouveau mot de passe</label>
                <input type="password" name="nouveau_mdp" required>
            </div>
            <div class="input-group">
                <label>Confirmer le nouveau mot de passe</label>
                <input type="password" name="confirm_mdp" required>
            </div>
            
            <button type="submit">METTRE À JOUR</button>
        </form>
    </div>
</body>
</html>