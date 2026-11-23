<?php
// Demande à PHP d'afficher les erreurs dans le navigateur.

ini_set('display_errors', '1');

// Demande l'affichage des erreurs survenant au démarrage de PHP.
// Certaines erreurs de démarrage ne peuvent toutefois pas être
// activées depuis un script déjà en cours d'exécution.
ini_set('display_startup_errors', '1');

// Demande à PHP de signaler toutes les catégories d'erreurs,
// y compris les avertissements (warnings) et les notices.
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $titrePage ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <h1><?= $titrePage ?></h1>
        <a href="index.php">Accueil</a>
        <a href="listeCartes.php">Liste</a>
    </nav>
