<?php
session_start(); // Indispensable pour que le serveur se souvienne de l'utilisateur
require 'config.php';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars($_POST['email']);
    $mdp = $_POST['mdp'];

    $sql = "SELECT * FROM apprenants WHERE email = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // CYBER-REFLEXE : password_verify compare le texte clair au hash
    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['pseudo'] = $user['pseudo'];
        $_SESSION['niveau'] = $user['niveau'];
        
        header('Location: dashboard.php'); // Redirection vers l'espace membre
        exit();
    } else {
        $msg = "<p style='color: #ef4444;'>Email ou mot de passe incorrect.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cultura Code | Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Connexion</h1>
        <p class="subtitle">Accédez à votre espace d'apprentissage</p>
        
        <?php echo $msg; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>Mot de passe</label>
                <input type="password" name="mdp" required>
            </div>
            <button type="submit">SE CONNECTER</button>
            <p style="text-align: center; margin-top: 15px; font-size: 0.9rem;">
                Pas encore de compte ? <a href="index.php" style="color: #4f46e5;">S'inscrire</a>
            </p>
        </form>
    </div>
</body>
</html>