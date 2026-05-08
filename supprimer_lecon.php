<?php
session_start();
require 'config.php';

// PROTECTION : Seul l'admin peut supprimer
$check = $bdd->prepare("SELECT role FROM apprenants WHERE id = ?");
$check->execute([$_SESSION['user_id']]);
$user = $check->fetch();

if (!$user || $user['role'] !== 'admin') {
    die("Action interdite.");
}

// Récupération de l'ID de la leçon
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $del = $bdd->prepare("DELETE FROM lecons WHERE id = ?");
    $del->execute([$id]);
}

header('Location: admin.php?success=deleted');
exit();