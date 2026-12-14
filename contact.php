<?php $titre = 'Contact'; require 'shared/header.php'; ?>
<section class="section">
    <h1>Contactez-nous</h1>
    <p>Delmas, Port-au-Prince · +509 0000-0000 · contact@wachmanman.example<br>Les champs marqués * sont obligatoires.</p>
    <form class="formulaire" action="traitement.php" method="post">
        <label>Nom et prénom * <input type="text" name="nom" required></label>
        <label>E-mail * <input type="email" name="email" required></label>
        <label>Âge <input type="number" name="age" min="10" max="100"></label>
        <label>Téléphone * <input type="tel" name="telephone" required></label>
        <label>Date de naissance <input type="date" name="naissance"></label>
        <label>Département *
            <select name="departement" required>
                <option value="">Choisir</option>
                <?php foreach (['Artibonite','Centre','Grand’Anse','Nippes','Nord','Nord-Est','Nord-Ouest','Ouest','Sud','Sud-Est'] as $d): ?>
                    <option><?= $d ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <fieldset><legend>Sexe</legend>
            <label><input type="radio" name="sexe" value="Homme"> Homme</label>
            <label><input type="radio" name="sexe" value="Femme"> Femme</label>
        </fieldset>
        <fieldset><legend>Centres d'intérêt</legend>
            <?php foreach (['Sneakers','Bottes','Jeans','T-shirts','Téléphones'] as $i): ?>
                <label><input type="checkbox" name="interets[]" value="<?= $i ?>"> <?= $i ?></label>
            <?php endforeach; ?>
        </fieldset>
        <label class="large">Message * <textarea name="message" rows="5" required></textarea></label>
        <button class="btn lime" type="submit">Envoyer le message</button>
    </form>
</section>
<?php require 'shared/footer.php'; ?>
