<section class="etroit">
    <h1>Créer un compte</h1>
    <p>Un compte permet de liker les critiques. Pour en publier, demande le rôle de critique à un administrateur.</p>

    <form class="formulaire" id="formulaire-inscription" method="post" novalidate>
        <?= champ_csrf() ?>
        <div class="champ">
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" autocomplete="username"
                   minlength="3" maxlength="20" required<?= attributs_erreur($erreurs, 'pseudo') ?>>
            <?= erreur_champ($erreurs, 'pseudo') ?>
        </div>
        <div class="champ">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email"
                   maxlength="150" required<?= attributs_erreur($erreurs, 'email') ?>>
            <?= erreur_champ($erreurs, 'email') ?>
        </div>
        <div class="champ">
            <label for="password">Mot de passe <span class="aide">8 caractères au moins</span></label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                   minlength="8" maxlength="72" required<?= attributs_erreur($erreurs, 'password') ?>>
            <?= erreur_champ($erreurs, 'password') ?>
        </div>
        <div class="champ">
            <label for="confirmation">Confirme le mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" autocomplete="new-password"
                   maxlength="72" required<?= attributs_erreur($erreurs, 'confirmation') ?>>
            <?= erreur_champ($erreurs, 'confirmation') ?>
        </div>
        <button class="bouton" type="submit">Créer mon compte</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</section>
