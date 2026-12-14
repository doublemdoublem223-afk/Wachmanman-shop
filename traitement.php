<?php
$titre = 'Résultat';
require 'shared/header.php';

// Récupère un champ de $_POST sous forme de texte nettoyé
function champ($nom) {
    return isset($_POST[$nom]) && is_string($_POST[$nom]) ? trim($_POST[$nom]) : '';
}

$libelles = ['nom' => 'Nom et prénom', 'email' => 'E-mail', 'age' => 'Âge', 'telephone' => 'Téléphone',
    'naissance' => 'Date de naissance', 'departement' => 'Département', 'sexe' => 'Sexe', 'message' => 'Message'];
$obligatoires = ['nom', 'email', 'telephone', 'departement', 'message'];
?>
<section class="section">
<?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
    <h1>Aucune donnée reçue</h1>
    <p>Veuillez remplir le formulaire.</p>
<?php else:
    $erreurs = [];
    foreach ($obligatoires as $c) {
        if (champ($c) === '') $erreurs[] = 'Le champ « ' . $libelles[$c] . ' » est obligatoire.';
    }
    if (champ('email') !== '' && !filter_var(champ('email'), FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse e-mail n’est pas valide.';
    }
    if ($erreurs): ?>
        <h1>Informations manquantes ou incorrectes</h1>
        <ul class="erreurs">
            <?php foreach ($erreurs as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    <?php else: ?>
        <h1>Merci, <?= htmlspecialchars(champ('nom')) ?> !</h1>
        <p>Voici les informations saisies :</p>
        <dl class="carte">
            <?php foreach ($libelles as $c => $libelle): ?>
                <dt><?= $libelle ?></dt>
                <dd><?= champ($c) !== '' ? nl2br(htmlspecialchars(champ($c))) : 'Non renseigné' ?></dd>
            <?php endforeach; ?>
            <dt>Centres d'intérêt</dt>
            <dd><?php
                $interets = isset($_POST['interets']) && is_array($_POST['interets']) ? array_filter($_POST['interets'], 'is_string') : [];
                echo $interets ? htmlspecialchars(implode(', ', $interets)) : 'Aucun';
            ?></dd>
        </dl>
    <?php endif;
endif; ?>
    <p><a class="btn contour" href="contact.php">Retour au formulaire</a></p>
</section>
<?php require 'shared/footer.php'; ?>
