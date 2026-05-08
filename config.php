

<?php
$host = 'sql205.infinityfree.com'; 
$user = 'if0_41777206';
$pass = 'xXvCeYu2bXAtZkT'; // Ton Hosting Password (celui de FileZilla)
$db   = 'if0_41777206_if0_xxxx_cultura'; // <--- COPIE-COLLE LE DEPUIS TON PANEL SQL

try {
    // On enlève le port pour ce test, InfinityFree préfère souvent sans
    $bdd = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Félicitations ! La connexion est enfin réussie.";
} 
// Dans ton catch
catch (PDOException $e) {
    // On écrit l'erreur dans un fichier log (privé) au lieu de l'afficher
    error_log($e->getMessage()); 
    die("Une erreur technique est survenue. Veuillez réessayer plus tard.");
}
?>