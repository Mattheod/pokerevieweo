<section class="etroit">
    <h1>Connexion</h1>

    <?php if ($erreur): ?>
        <p class="alerte alerte-erreur" role="alert"><?= e($erreur) ?></p>
    <?php endif ?>

    <form class="formulaire" method="post">
        <?= champ_csrf() ?>
        <div class="champ">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="bouton" type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</section>
