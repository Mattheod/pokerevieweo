<?php
$slugs = array_map('slug', explode(',', $critique['types']));
$note = $critique['note'];
?>
<div class="lecture">
    <aside class="fiche type-<?= $slugs[0] ?><?= isset($slugs[1]) ? ' second-' . $slugs[1] : '' ?>" aria-label="Le Pokémon">
        <div class="carte-tete">
            <p class="carte-nom"><?= e($critique['pokemon']) ?></p>
            <p class="carte-numero"><?= numero_pokedex($critique['id_pokemon']) ?></p>
        </div>
        <div class="carte-image">
            <svg class="carte-embleme" aria-hidden="true"><use href="assets/img/types.svg#<?= $slugs[0] ?>"></use></svg>
            <img src="<?= image_pokemon($critique['id_pokemon']) ?>" alt="Illustration de <?= e($critique['pokemon']) ?>"
                 width="475" height="475" fetchpriority="high">
            <?php require __DIR__ . '/partials/types.php' ?>
        </div>
        <?php if ($bilan['nb_critiques'] > 1): ?>
            <p class="fiche-bilan"><strong><?= moyenne_fr($bilan['moyenne']) ?> sur 5</strong> en moyenne, <?= $bilan['nb_critiques'] ?> avis</p>
        <?php endif ?>
    </aside>

    <article class="texte">
        <?php if ($critique['statut'] === STATUT_MASQUEE): ?>
            <p class="alerte alerte-info"><strong>Masquée.</strong> Un administrateur a retiré cette critique du site. Seuls son auteur et les administrateurs la voient.</p>
        <?php endif ?>

        <h1><?= e($critique['titre']) ?></h1>
        <div class="texte-infos">
            <?php require __DIR__ . '/partials/note.php' ?>
            <p>par <strong><?= e($critique['pseudo']) ?></strong>, le
                <time datetime="<?= substr($critique['date_creation'], 0, 10) ?>"><?= date_fr($critique['date_creation']) ?></time></p>
        </div>

        <div class="texte-contenu">
            <?php foreach (preg_split('/\n\s*\n/', $critique['contenu']) as $paragraphe): ?>
                <p><?= nl2br(e($paragraphe), false) ?></p>
            <?php endforeach ?>
        </div>

        <div class="texte-actions">
            <?php if ($critique['statut'] !== STATUT_MASQUEE): ?>
                <?php require __DIR__ . '/partials/like.php' ?>
            <?php endif ?>
            <?php if (peut_gerer($critique)): ?>
                <a class="bouton bouton-second" href="modifier.php?id=<?= $critique['id'] ?>">Modifier</a>
                <?php require __DIR__ . '/partials/bouton_supprimer.php' ?>
            <?php endif ?>
        </div>
    </article>
</div>

<?php if ($autres): ?>
    <section class="autres" aria-labelledby="titre-autres">
        <h2 id="titre-autres">Les autres avis sur <?= e($critique['pokemon']) ?></h2>
        <div class="grille">
            <?php foreach ($autres as $critique): ?>
                <?php require __DIR__ . '/partials/carte.php' ?>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>

<p><a href="index.php">Revenir à toutes les critiques</a></p>
