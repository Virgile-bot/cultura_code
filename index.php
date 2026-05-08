<?php 
require 'config.php'; 
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $niveau = $_POST['niveau'];
    $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

    // Vérification sécurité : l'email existe déjà ?
    $test = $bdd->prepare("SELECT id FROM apprenants WHERE email = ?");
    $test->execute([$email]);

    if ($test->rowCount() > 0) {
        $msg = "<p style='color: #ef4444;'>Cet email est déjà utilisé.</p>";
    } else {
        $sql = "INSERT INTO apprenants (nom_complet, email, pseudo, mot_de_passe, niveau) VALUES (?, ?, ?, ?, ?)";
        $bdd->prepare($sql)->execute([$nom, $email, $pseudo, $mdp, $niveau]);
        $msg = "<p style='color: #10b981;'>Bienvenue dans l'aventure, $pseudo !</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cultura Code | Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Cultura Code</h1>
        <p class="subtitle">Commencez votre voyage dans la programmation</p>
        
        <?php echo $msg; ?>

        <form method="POST">
            <div class="input-group">
                <label>Nom complet</label>
                <input type="text" name="nom" required>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>Pseudo</label>
                <input type="text" name="pseudo" required>
            </div>
            <div class="input-group">
                <label>Votre niveau</label>
                <select name="niveau">
                    <option value="Débutant">Débutant</option>
                    <option value="Intermédiaire">Intermédiaire</option>
                    <option value="Avancé">Avancé</option>
                </select>
            </div>
            <div class="input-group">
                <label>Mot de passe</label>
                <input type="password" name="mdp" required>
            </div>
            <button type="submit">REJOINDRE LA COMMUNAUTÉ</button>
        </form>
    </div>
</body>
</html>