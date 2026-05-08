<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }

$id_lecon = $_GET['id'];
$lecon = $bdd->prepare("SELECT * FROM lecons WHERE id = ?");
$lecon->execute([$id_lecon]);
$data = $lecon->fetch();

// Si l'utilisateur clique sur "J'ai fini d'apprendre"
if (isset($_POST['valider'])) {
    $update = $bdd->prepare("UPDATE apprenants SET points = points + ? WHERE id = ?");
    $update->execute([$data['points_bonus'], $_SESSION['user_id']]);
    header('Location: dashboard.php?succes=1');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $data['titre']; ?> | Cultura Code</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="max-width: 600px;">
        <a href="dashboard.php" style="color: #4f46e5; text-decoration: none;">← Retour au Dashboard</a>
        <h1 style="margin-top: 20px;"><?php echo $data['titre']; ?></h1>
        <div style="line-height: 1.8; margin-top: 20px;">
            <?php echo nl2br($data['contenu']); ?>
        </div>
       <?php
// On cherche s'il y a un quiz pour cette leçon
$req_quiz = $bdd->prepare("SELECT * FROM quiz WHERE id_lecon = ? LIMIT 1");
$req_quiz->execute([$id_lecon]);
$quiz = $req_quiz->fetch();

// On n'affiche le bloc de quiz QUE s'il existe une question
if ($quiz) : 
?>

<div style="margin-top: 40px; padding: 20px; background: #0f172a; border-radius: 15px; border: 1px solid #334155;">
    <h3>🧠 Petit Quiz de validation</h3>
    <p><?php echo htmlspecialchars($quiz['question']); ?></p>
    
    <form method="POST">
        <label><input type="radio" name="reponse" value="A" required> <?php echo htmlspecialchars($quiz['option_a']); ?></label><br>
        <label><input type="radio" name="reponse" value="B"> <?php echo htmlspecialchars($quiz['option_b']); ?></label><br>
        <label><input type="radio" name="reponse" value="C"> <?php echo htmlspecialchars($quiz['option_c']); ?></label><br>
        
        <button type="submit" name="valider_quiz" style="margin-top: 20px; background: #10b981;">
            VÉRIFIER MA RÉPONSE
        </button>
    </form>
</div>

<?php 
else : 
    // Si pas de quiz, on affiche le bouton classique pour gagner les points
?>
    <form method="POST">
        <button type="submit" name="valider_simple" style="margin-top: 30px; background: #4f46e5;">
            J'AI LU LA LEÇON (+<?php echo $data['points_bonus']; ?> pts)
        </button>
    </form>
<?php 
endif; 

// Logique de validation
if (isset($_POST['valider_quiz'])) {
    if ($_POST['reponse'] == $quiz['reponse_correcte']) {
        $update = $bdd->prepare("UPDATE apprenants SET points = points + ? WHERE id = ?");
        $update->execute([$data['points_bonus'], $_SESSION['user_id']]);
        echo "<script>alert('Bravo !'); window.location='dashboard.php';</script>";
    } else {
        echo "<p style='color: #ef4444;'>Mauvaise réponse, réessaie !</p>";
    }
}

if (isset($_POST['valider_simple'])) {
    $update = $bdd->prepare("UPDATE apprenants SET points = points + ? WHERE id = ?");
    $update->execute([$data['points_bonus'], $_SESSION['user_id']]);
    header('Location: dashboard.php');
}
?>
    </div>
</body>
</html>