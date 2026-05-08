1<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) { header('Location: connexion.php'); exit(); }

// 1. On récupère les infos fraîches (dont le niveau)
$req = $bdd->prepare("SELECT points, niveau FROM apprenants WHERE id = ?");
$req->execute([$_SESSION['user_id']]);
$user_info = $req->fetch();
$mon_niveau = $user_info['niveau'];

// ... (tes requêtes SQL existantes)

// --- AJOUTE CES LIGNES ICI ---
$seuil_suivant = 100; // Le nombre de points pour monter de niveau
$points_actuels = $user_info['points'];

// Calcul du pourcentage pour la barre (on s'assure de ne pas dépasser 100%)
$pourcentage = ($points_actuels / $seuil_suivant) * 100;
if ($pourcentage > 100) { $pourcentage = 100; }
// -----------------------------


// 2. On récupère les leçons RECOMMANDÉES (qui matchent le niveau)
$recommandations = $bdd->prepare("SELECT * FROM lecons WHERE categorie = ? LIMIT 3");
$recommandations->execute([$mon_niveau]);
$cours_recommandes = $recommandations->fetchAll();


// On récupère le mot-clé s'il existe
$recherche = isset($_GET['recherche']) ? $_GET['recherche'] : '';

if (!empty($recherche)) {
    // Le symbole % permet de chercher "n'importe quoi avant" et "n'importe quoi après"
    $query = $bdd->prepare("SELECT * FROM lecons WHERE titre LIKE ? OR categorie LIKE ? ORDER BY id DESC");
    $query->execute(["%$recherche%", "%$recherche%"]);
    $tous_les_cours = $query->fetchAll();
    $titre_catalogue = "Résultats pour : " . htmlspecialchars($recherche);
} else {
    // Si pas de recherche, on affiche tout normalement
    $tous_les_cours = $bdd->query("SELECT * FROM lecons ORDER BY id DESC")->fetchAll();
    $titre_catalogue = "🌐 Catalogue complet";
}
// On récupère les 5 derniers membres inscrits
$membres = $bdd->query("SELECT pseudo, niveau, points FROM apprenants ORDER BY id DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Cultura Code</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container { max-width: 800px; width: 100%; margin: 20px; }
        .welcome-box { background: var(--card); padding: 2rem; border-radius: 1.5rem; margin-bottom: 2rem; }
        .course-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
        .course-card { background: #1e293b; padding: 1.5rem; border-radius: 1rem; border-left: 5px solid #4f46e5; }
        .badge { background: #4f46e5; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; }
        .logout { color: #ef4444; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
   <div class="dashboard-content">
    <div class="search-bar" style="margin-bottom: 30px;">
    <form method="GET" action="dashboard.php" style="display: flex; gap: 10px;">
        <input type="text" name="recherche" placeholder="Rechercher une leçon (ex: PHP, Cyber...)" 
               value="<?php echo isset($_GET['recherche']) ? htmlspecialchars($_GET['recherche']) : ''; ?>"
               style="flex: 1; padding: 12px; border-radius: 12px; background: #1e293b; border: 1px solid #334155; color: white;">
        
        <button type="submit" style="width: auto; padding: 0 20px; background: #4f46e5;">🔍</button>
        
        <?php if(isset($_GET['recherche'])): ?>
            <a href="dashboard.php" style="padding: 12px; color: #94a3b8; text-decoration: none;">Réinitialiser</a>
        <?php endif; ?>
    </form>
</div>
    
    <h2 style="color: #fbbf24;">🎯 Recommandé pour votre niveau (<?php echo $mon_niveau; ?>)</h2>
    <div class="course-grid" style="margin-bottom: 50px;">
        <?php if(empty($cours_recommandes)): ?>
            <p style="color: #94a3b8;">Aucune leçon spécifique pour votre niveau pour le moment. Explorez le catalogue !</p>
        <?php else: ?>
            <?php foreach ($cours_recommandes as $lecon) : ?>
                <div class="course-card" style="border: 2px solid #fbbf24;">
                    <span class="badge" style="background: #fbbf24; color: #000;">POUR VOUS</span>
                    <h4><?php echo htmlspecialchars($lecon['titre']); ?></h4>
                    <p><?php echo substr(htmlspecialchars($lecon['contenu']), 0, 60); ?>...</p>
                    <a href="lecture.php?id=<?php echo $lecon['id']; ?>"><button>Commencer</button></a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="community-section" style="background: rgba(30, 41, 59, 0.5); padding: 20px; border-radius: 15px; border: 1px solid #334155; margin-bottom: 30px;">
    <h3 style="margin-top: 0; color: #4f46e5;">👥 Communauté Cultura Code</h3>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <?php foreach ($membres as $membre) : ?>
            <div class="user-badge" style="background: #0f172a; padding: 10px 15px; border-radius: 12px; border: 1px solid #1e293b; text-align: center; min-width: 120px;">
                <div style="font-weight: bold; color: #f8fafc;"><?php echo htmlspecialchars($membre['pseudo']); ?></div>
                <div style="font-size: 0.7rem; color: #94a3b8; text-transform: uppercase;"><?php echo $membre['niveau']; ?></div>
                <div style="font-size: 0.8rem; color: #10b981; margin-top: 5px;"><?php echo $membre['points']; ?> pts</div>
            </div>
        <?php endforeach; ?>
    </div>
    <p style="margin-top: 15px; font-size: 0.9rem;">
        <a href="classement.php" style="color: #fbbf24; text-decoration: none;">Voir tous les membres →</a>
    </p>
</div>

    <hr style="border: 0; border-top: 1px solid #334155; margin: 40px 0;">

    <h2>🌐 Catalogue complet</h2>
    <div class="course-grid">
        <?php foreach ($tous_les_cours as $lecon) : ?>
            <div class="course-card">
                <span class="badge"><?php echo htmlspecialchars($lecon['categorie']); ?></span>
                <h4><?php echo htmlspecialchars($lecon['titre']); ?></h4>
                <a href="lecture.php?id=<?php echo $lecon['id']; ?>"><button style="background: #334155;">Lire la leçon</button></a>
            </div>
        <?php endforeach; ?>
    </div>

</div>
            <div class="course-card">
                <h4>Sécurité SQL</h4>
                <p style="font-size: 0.8rem; color: #94a3b8;">Comment protéger vos bases de données.</p>
                <button style="padding: 0.5rem; margin-top: 10px;">Commencer</button>
                 <a href="classement.php" style="text-decoration: none;">
            <button style="background: #fbbf24; color: #000; margin-bottom: 20px;">
                VOIR LE CLASSEMENT GÉNÉRAL 🏆
            </button>

        </div>
        <div style="width: 100%; background: #334155; border-radius: 10px; height: 10px; margin-top: 10px;">
    <div style="width: <?php echo $pourcentage; ?>%; background: #10b981; height: 100%; border-radius: 10px; transition: 0.5s;"></div>
</div>
<p style="font-size: 0.8rem; color: #94a3b8;"><?php echo $user_info['points']; ?> / <?php echo $seuil_suivant; ?> points avant le rang suivant</p>
<a href="profil.php" style="color: #4f46e5; text-decoration: none; font-weight: bold;">Modifier mon profil ⚙️</a>
    </div>
</body>
</html>