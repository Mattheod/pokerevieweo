<?php
$slugs = array_map('slug', explode(',', $critique['types']));
$note = $critique['note'];
?>
<article class="carte type-<?= $slugs[0] ?><?= isset($slugs[1]) ? ' second-' . $slugs[1] : '' ?>">
    <div class="carte-tete">
        <p class="carte-nom"><?= e($critique['pokemon']) ?></p>
        <p class="carte-numero"><?= numero_pokedex($critique['id_pokemon']) ?></p>
    </div>

    <div class="carte-image">
        <svg class="carte-embleme" aria-hidden="true"><use href="assets/img/types.svg#<?= $slugs[0] ?>"></use></svg>
        <img src="<?= image_pokemon($critique['id_pokemon']) ?>" alt="" width="475" height="475"
             <?= $critique['statut'] === STATUT_EPINGLEE ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
        <?php require __DIR__ . '/types.php' ?>
    </div>

    <?php require __DIR__ . '/note.php' ?>

    <h3 class="carte-titre"><a href="critique.php?id=<?= $critique['id'] ?>"><?= e($critique['titre']) ?></a></h3>
    <p class="carte-extrait"><?= e(extrait($critique['contenu'], 120)) ?></p>

    <div class="carte-pied">
        <p>par <strong><?= e($critique['pseudo']) ?></strong><br>
            <time datetime="<?= substr($critique['date_creation'], 0, 10) ?>"><?= date_fr($critique['date_creation']) ?></time></p>
        <?php require __DIR__ . '/like.php' ?>
    </div>
</article>
