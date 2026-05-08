<?php
session_start();
require 'config.php';

// PROTECTION CYBER : Vérification du rôle
$check = $bdd->prepare("SELECT role FROM apprenants WHERE id = ?");
$check->execute([$_SESSION['user_id']]);
$user = $check->fetch();

if (!$user || $user['role'] !== 'admin') {
    die("Accès refusé. Vous n'avez pas les droits d'administrateur.");
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = htmlspecialchars($_POST['titre']);
    $categorie = htmlspecialchars($_POST['categorie']);
    $contenu = htmlspecialchars($_POST['contenu']);
    $points = intval($_POST['points']);

    $ins = $bdd->prepare("INSERT INTO lecons (titre, contenu, categorie, points_bonus) VALUES (?, ?, ?, ?)");
    $ins->execute([$titre, $contenu, $categorie, $points]);
    $msg = "<p style='color: #10b981;'>Leçon ajoutée avec succès !</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin | Cultura Code</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="max-width: 600px;">
        <a href="dashboard.php" style="color: #94a3b8; text-decoration: none;">← Retour Dashboard</a>
        <h1>🛠️ Ajouter une Leçon</h1>
        <?php echo $msg; ?>

        <form method="POST">
            <div class="input-group">
                <label>Titre de la leçon</label>
                <input type="text" name="titre" required>
            </div>
            <div class="input-group">
                <label>Catégorie (ex: PHP, Cyber, HTML)</label>
                <input type="text" name="categorie" required>
            </div>
            <div class="input-group">
                <label>Points attribués</label>
                <input type="number" name="points" value="10" required>
            </div>
            <div class="input-group">
                <label>Contenu de la leçon</label>
                <textarea name="contenu" rows="8" style="width: 100%; background: #0f172a; border: 1px solid #334155; border-radius: 12px; color: white; padding: 10px;"></textarea>
            </div>
            <button type="submit">PUBLIER LA LEÇON</button>
        </form>
<hr style="margin: 40px 0; border: 0; border-top: 1px solid #334155;">

<h3>📚 Gérer les leçons existantes</h3>
<table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9rem;">
    <thead>
        <tr style="text-align: left; color: #94a3b8;">
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $lecons = $bdd->query("SELECT * FROM lecons ORDER BY id DESC")->fetchAll();
        foreach ($lecons as $l) {
            echo "<tr style='border-bottom: 1px solid #334155;'>";
            echo "<td style='padding: 10px 0;'>" . htmlspecialchars($l['titre']) . "</td>";
            echo "<td><span class='badge'>" . htmlspecialchars($l['categorie']) . "</span></td>";
            // Lien de suppression avec une confirmation JavaScript pour éviter les erreurs
            echo "<td>
                    <a href='supprimer_lecon.php?id=" . $l['id'] . "' 
                       onclick='return confirm(\"Supprimer cette leçon définitivement ?\")' 
                       style='color: #ef4444; text-decoration: none;'>Supprimer</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
<hr style="margin: 40px 0; border-top: 2px dashed #334155;">
<h2>📝 Créer une question de Quiz</h2>

<form method="POST">
    <input type="hidden" name="type_action" value="quiz">
    <div class="input-group">
        <label>Leçon concernée</label>
        <select name="id_lecon">
            <?php
            $liste = $bdd->query("SELECT id, titre FROM lecons")->fetchAll();
            foreach($liste as $item) echo "<option value='".$item['id']."'>".$item['titre']."</option>";
            ?>
        </select>
    </div>
    <div class="input-group">
        <label>Question</label>
        <input type="text" name="question" required>
    </div>
    <div class="input-group">
        <label>Option A</label>
        <input type="text" name="opt_a" required>
    </div>
    <div class="input-group">
        <label>Option B</label>
        <input type="text" name="opt_b" required>
    </div>
    <div class="input-group">
        <label>Option C</label>
        <input type="text" name="opt_c" required>
    </div>
    <div class="input-group">
        <label>Bonne réponse</label>
        <select name="correcte">
            <option value="A">Option A</option>
            <option value="B">Option B</option>
            <option value="C">Option C</option>
        </select>
    </div>
    <button type="submit" style="background: #8b5cf6;">AJOUTER AU QUIZ</button>
</form>

<?php
// Logique PHP pour traiter l'ajout du quiz
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['type_action']) && $_POST['type_action'] == 'quiz') {
    $ins_quiz = $bdd->prepare("INSERT INTO quiz (id_lecon, question, option_a, option_b, option_c, reponse_correcte) VALUES (?, ?, ?, ?, ?, ?)");
    $ins_quiz->execute([$_POST['id_lecon'], $_POST['question'], $_POST['opt_a'], $_POST['opt_b'], $_POST['opt_c'], $_POST['correcte']]);
    echo "<p style='color: #10b981;'>Question ajoutée !</p>";
}
?>
    </div>
</body>
</html>