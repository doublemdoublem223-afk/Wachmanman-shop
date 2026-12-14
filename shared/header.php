<?php
$page = basename($_SERVER['PHP_SELF']);
$menu = ['index.php' => 'Accueil', 'about.php' => 'À propos', 'services.php' => 'Services', 'contact.php' => 'Contact'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titre) ? $titre . ' | ' : '' ?>Wachmanman Shop</title>
    <link rel="icon" href="public/img/logo.svg">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="index.php"><img src="public/img/logo.svg" alt="Logo">Wachmanman Shop</a>
    <button class="burger" type="button" aria-expanded="false">Menu</button>
    <nav class="menu">
        <?php foreach ($menu as $fichier => $nom): ?>
            <a href="<?= $fichier ?>" class="<?= $page === $fichier ? 'actif' : '' ?>"><?= $nom ?></a>
        <?php endforeach; ?>
    </nav>
    <a class="btn lime" href="contact.php">Commander</a>
</header>
<main>
