<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }

$msg = "";
$user_id = $_SESSION['user_id'];

// 1. Récupérer les infos actuelles
$req = $bdd->prepare("SELECT * FROM apprenants WHERE id = ?");
$req->execute([$user_id]);
$user = $req->fetch();

// 2. Traiter la modification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $email = htmlspecialchars($_POST['email']);

    // Mise à jour de la base de données
    $update = $bdd->prepare("UPDATE apprenants SET nom_complet = ?, pseudo = ?, email = ? WHERE id = ?");
    if($update->execute([$nom, $pseudo, $email, $user_id])) {
        // On met aussi à jour la session pour que le nom change partout sur le site
        $_SESSION['pseudo'] = $pseudo;
        $msg = "<p style='color: #10b981;'>Profil mis à jour avec succès !</p>";
        // Rafraîchir les données locales pour l'affichage
        $user['nom_complet'] = $nom;
        $user['pseudo'] = $pseudo;
        $user['email'] = $email;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil | Cultura Code</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <a href="dashboard.php" style="color: #94a3b8; text-decoration: none;">← Retour</a>
        <h1>Mon Profil</h1>
        <p class="subtitle">Gérez vos informations personnelles</p>

        <?php echo $msg; ?>

        <form method="POST">
            <div class="input-group">
                <label>Nom complet</label>
                <input type="text" name="nom" value="<?php echo $user['nom_complet']; ?>" required>
            </div>
            <div class="input-group">
                <label>Pseudo</label>
                <input type="text" name="pseudo" value="<?php echo $user['pseudo']; ?>" required>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            </div>
            
            <div style="background: rgba(79, 70, 229, 0.1); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <p style="margin: 0; font-size: 0.9rem;">⭐ Rang : <strong><?php echo $user['niveau']; ?></strong></p>
                <p style="margin: 5px 0 0 0; font-size: 0.9rem;">📈 Points accumulés : <strong><?php echo $user['points']; ?></strong></p>
            </div>

            <button type="submit">SAUVEGARDER LES MODIFICATIONS</button>
        </form>

        <hr style="border: 0; border-top: 1px solid #334155; margin: 20px 0;">
        <a href="changer_mdp.php" style="color: #4f46e5; text-decoration: none; font-size: 0.9rem; display: block; text-align: center;">Modifier le mot de passe ?</a>
    </div>
</body>
</html>