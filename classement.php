<?php
session_start();
require 'config.php';

// Optionnel : On récupère le rang de l'utilisateur connecté pour le féliciter
$mon_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classement | Cultura Code</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .leaderboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(15, 23, 42, 0.5);
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #334155;
        }
        th {
            background-color: #1e293b;
            color: #4f46e5;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }
        tr:hover { background: rgba(79, 70, 229, 0.05); }
        .rank-1 { color: #fbbf24; font-weight: bold; } /* Or */
        .rank-2 { color: #94a3b8; font-weight: bold; } /* Argent */
        .rank-3 { color: #d97706; font-weight: bold; } /* Bronze */
        .my-row { background: rgba(79, 70, 229, 0.2) !important; }
    </style>
</head>
<body>
    <div class="card" style="max-width: 700px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>🏆 Leaderboard</h1>
            <a href="dashboard.php" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">Retour au Dashboard</a>
        </div>
        
        <p class="subtitle">Les esprits les plus cultivés de la communauté.</p>

        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Apprenant</th>
                    <th>Niveau</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Requête SQL pour trier par points (DESC = du plus grand au plus petit)
                $query = $bdd->query("SELECT id, pseudo, niveau, points FROM apprenants ORDER BY points DESC LIMIT 10");
                $rank = 1;

                while ($row = $query->fetch()) {
                    $is_me = ($row['id'] == $mon_id) ? "my-row" : "";
                    $rank_class = ($rank <= 3) ? "rank-$rank" : "";
                    
                    echo "<tr class='$is_me'>";
                    echo "<td class='$rank_class'>#" . $rank . "</td>";
                    echo "<td>" . htmlspecialchars($row['pseudo']) . "</td>";
                    echo "<td><span class='badge' style='font-size:0.7rem;'>" . $row['niveau'] . "</span></td>";
                    echo "<td><strong>" . $row['points'] . "</strong> pts</td>";
                    echo "</tr>";
                    $rank++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>