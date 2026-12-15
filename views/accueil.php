<div class="intro">
    <h1>Que vaut vraiment ton Pokémon préféré ?</h1>
    <p>Des dresseurs et des champions d'arène donnent leur avis, de une à cinq Poké Balls.</p>
</div>

<div class="haut">
    <?php if ($epinglees): ?>
        <section class="une" aria-labelledby="titre-une">
            <h2 id="titre-une">À la une</h2>
            <div class="une-cartes">
                <?php $une = true ?>
                <?php foreach ($epinglees as $critique): ?>
                    <?php require __DIR__ . '/partials/carte.php' ?>
                <?php endforeach ?>
                <?php $une = false ?>
            </div>
        </section>
    <?php endif ?>

    <?php if ($classement): ?>
        <section class="classement" aria-labelledby="titre-classement">
            <h2 id="titre-classement">Les mieux notés</h2>
            <ol>
                <?php foreach ($classement as $pokemon): ?>
                    <li>
                        <a href="index.php?q=<?= e(urlencode($pokemon['nom'])) ?>#resultats">
                            <img src="<?= sprite_pokemon($pokemon['id']) ?>" alt="" width="96" height="96" loading="lazy">
                            <span class="classement-nom"><?= e($pokemon['nom']) ?></span>
                            <span class="classement-note"><?= moyenne_fr($pokemon['moyenne']) ?><span class="masque"> sur 5</span></span>
                            <span class="classement-avis"><?= $pokemon['nb_critiques'] ?> avis</span>
                        </a>
                    </li>
                <?php endforeach ?>
            </ol>
            <p class="aide">Moyenne sur 5, à partir de deux avis.</p>
        </section>
    <?php endif ?>
</div>

<section class="liste" aria-labelledby="titre-liste">
    <h2 id="titre-liste">Toutes les critiques</h2>

    <form class="filtres" id="filtres" method="get" action="index.php#resultats" role="search">
        <div class="champ filtre-recherche">
            <label for="q">Chercher</label>
            <input type="search" id="q" name="q" value="<?= e($filtres['q']) ?>" maxlength="50"
                   placeholder="Pokémon, titre ou auteur">
        </div>
        <div class="champ">
            <label for="note">Note</label>
            <select id="note" name="note">
                <option value="">Toutes</option>
                <?php for ($n = 5; $n >= 2; $n--): ?>
                    <option value="<?= $n ?>"<?= $filtres['note'] === $n ? ' selected' : '' ?>><?= $n === 5 ? '5 sur 5' : "$n et plus" ?></option>
                <?php endfor ?>
            </select>
        </div>
        <div class="champ">
            <label for="tri">Trier par</label>
            <select id="tri" name="tri">
                <?php foreach (TRIS as $cle => $tri): ?>
                    <option value="<?= $cle ?>"<?= $filtres['tri'] === $cle ? ' selected' : '' ?>><?= $tri['nom'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button class="bouton filtres-valider" type="submit">Filtrer</button>

        <fieldset class="filtre-types">
            <legend>Type</legend>
            <label class="puce">
                <input type="radio" name="type" value=""<?= $filtres['type'] === 0 ? ' checked' : '' ?>>
                <span>Tous</span>
            </label>
            <?php foreach ($categories as $categorie): ?>
                <label class="puce type-<?= slug($categorie['nom']) ?>">
                    <input type="radio" name="type" value="<?= $categorie['id'] ?>"<?= $filtres['type'] === $categorie['id'] ? ' checked' : '' ?>>
                    <span>
                        <svg aria-hidden="true"><use href="assets/img/types.svg#<?= slug($categorie['nom']) ?>"></use></svg>
                        <?= e($categorie['nom']) ?>
                    </span>
                </label>
            <?php endforeach ?>
        </fieldset>
    </form>

    <p class="masque" id="annonce" role="status"></p>
    <div id="resultats" tabindex="-1">
        <?php require __DIR__ . '/partials/liste.php' ?>
    </div>
</section>
