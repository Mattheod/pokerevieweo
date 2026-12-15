<h1><?= e($titre) ?></h1>

<?php if ($erreurs): ?>
    <p class="alerte alerte-erreur" role="alert">Il reste <?= pluriel(count($erreurs), 'champ') ?> à corriger.</p>
<?php endif ?>

<form class="formulaire formulaire-critique" id="formulaire-critique" method="post" novalidate>
    <?= champ_csrf() ?>

    <div class="champ">
        <label for="id_pokemon">Pokémon</label>
        <select id="id_pokemon" name="id_pokemon" required<?= attributs_erreur($erreurs, 'id_pokemon') ?>>
            <option value="">Choisir un Pokémon</option>
            <?php foreach ($pokemons as $pokemon): ?>
                <option value="<?= $pokemon['id'] ?>" data-nom="<?= e($pokemon['nom']) ?>"<?= $saisie['id_pokemon'] === $pokemon['id'] ? ' selected' : '' ?>><?= numero_pokedex($pokemon['id']) ?> <?= e($pokemon['nom']) ?></option>
            <?php endforeach ?>
        </select>
        <?= erreur_champ($erreurs, 'id_pokemon') ?>
    </div>

    <fieldset class="champ filtre-types"<?= attributs_erreur($erreurs, 'types') ?>>
        <legend>Type <span class="aide">un ou deux</span></legend>
        <?php foreach ($categories as $categorie): ?>
            <label class="puce type-<?= slug($categorie['nom']) ?>">
                <input type="checkbox" name="types[]" value="<?= $categorie['id'] ?>" data-type="<?= slug($categorie['nom']) ?>"<?= in_array($categorie['id'], $saisie['types'], true) ? ' checked' : '' ?>>
                <span>
                    <svg aria-hidden="true"><use href="assets/img/types.svg#<?= slug($categorie['nom']) ?>"></use></svg>
                    <?= e($categorie['nom']) ?>
                </span>
            </label>
        <?php endforeach ?>
        <?= erreur_champ($erreurs, 'types') ?>
    </fieldset>

    <fieldset class="champ choix-note"<?= attributs_erreur($erreurs, 'note') ?>>
        <legend>Note</legend>
        <?php for ($n = 1; $n <= 5; $n++): ?>
            <label>
                <input type="radio" name="note" value="<?= $n ?>"<?= $saisie['note'] === $n ? ' checked' : '' ?> required>
                <span class="ball" aria-hidden="true"></span>
                <span class="masque"><?= $n ?> sur 5</span>
            </label>
        <?php endfor ?>
        <?= erreur_champ($erreurs, 'note') ?>
    </fieldset>

    <div class="champ">
        <label for="titre">Titre <span class="aide">5 à 100 caractères</span></label>
        <input type="text" id="titre" name="titre" value="<?= e($saisie['titre']) ?>" minlength="5" maxlength="100" required<?= attributs_erreur($erreurs, 'titre') ?>>
        <?= erreur_champ($erreurs, 'titre') ?>
    </div>

    <div class="champ">
        <label for="contenu">Critique <span class="aide">50 caractères au moins</span></label>
        <textarea id="contenu" name="contenu" rows="10" minlength="50" maxlength="5000" required<?= attributs_erreur($erreurs, 'contenu') ?>><?= e($saisie['contenu']) ?></textarea>
        <?= erreur_champ($erreurs, 'contenu') ?>
    </div>

    <aside class="apercu" id="apercu" data-image="<?= image_pokemon(0) ?>" aria-hidden="true" hidden>
        <h2>Aperçu</h2>
        <div class="carte">
            <div class="carte-tete">
                <p class="carte-nom"></p>
                <p class="carte-numero"></p>
            </div>
            <div class="carte-image">
                <svg class="carte-embleme"><use href="#"></use></svg>
                <ul class="types"></ul>
            </div>
            <p class="note"></p>
            <p class="carte-titre"></p>
            <p class="carte-extrait"></p>
        </div>
    </aside>

    <div class="formulaire-actions">
        <button class="bouton" type="submit"><?= e($bouton) ?></button>
        <a href="<?= e($retour) ?>">Annuler</a>
    </div>
</form>
