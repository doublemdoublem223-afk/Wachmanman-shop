<?php
$titre = 'Services';
require 'shared/header.php';

$catalogue = [
    'chaussures' => ['Chaussures', [
        ['air-force-1.jpg', 'Air Force 1', 'Basket blanche, simple et polyvalente.'],
        ['jordan-11.jpg', 'Jordan 11', 'Blanc et rouge verni.'],
        ['jordan-12.jpg', 'Jordan 12', 'Cuir blanc et base rouge.'],
        ['nocta.jpg', 'Nocta Hot Step 2', 'Orange vif avec détails chromés.'],
        ['balenciaga-track.jpg', 'Balenciaga Track LED', 'Noire avec talon lumineux.'],
        ['rick-owens.jpg', 'Rick Owens', 'Noir et blanc, lacets épais.'],
        ['timberland.jpg', 'Timberland', 'Botte couleur blé, robuste.'],
    ]],
    'vetements' => ['Vêtements', [
        ['jean-baggy.jpg', 'Jean baggy à motifs', 'Coupe ample et délavée.'],
        ['jeans-collection.jpg', 'Jeans Crux', 'Plusieurs couleurs disponibles.'],
        ['tshirts.jpg', 'T-shirts sans manches', 'Imprimés devant et dos.'],
        ['equipe-streetwear.jpg', 'Ensembles streetwear', 'T-shirt imprimé et short en jean.'],
        ['1082341722961042640.jpg', 'Ensemble streetwear', 'vini valide drip ou nan wachmanman.'],
        ['1016054365951009278.jpg', 'Nocta Hot Step 2', 'Orange vif avec détails chromés.'],
        ['download (4).jpg', 'Nocta Hot Step 2', 'Orange vif avec détails chromés.'],
    ]],
        'telephones' => ['Téléphones', [
        ['telephone-1.jpg', 'iPhone', 'Différents modèles disponibles.'],
        ['telephone-2.jpg', 'Samsung Galaxy', 'Différents modèles disponibles.'],
        ['telephone-3.jpg', 'google pixel 10 pro', 'Demandez les modèles en stock.'],
    ]],
];

foreach ($catalogue as $id => [$rayon, $produits]): ?>
<section class="section" id="<?= $id ?>">
    <h2><?= $rayon ?></h2>
    <div class="grille">
        <?php foreach ($produits as [$image, $nom, $description]): ?>
        <article class="carte">
            <img src="public/img/<?= $image ?>" alt="<?= $nom ?>" loading="lazy">
            <h3><?= $nom ?></h3>
            <p><?= $description ?></p>
            <a href="contact.php">Demander le prix</a>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endforeach;
require 'shared/footer.php'; ?>
