<p class="nombre"><?= pluriel($resultat['total'], 'critique') ?></p>

<?php if (!$resultat['critiques']): ?>
    <div class="vide">
        <?php if (filtres_actifs($filtres)): ?>
            <p><strong>Aucune critique ne correspond.</strong></p>
            <p>Essaie un autre nom, un autre type ou une note plus basse.</p>
            <p><a class="bouton bouton-second" href="index.php#resultats" data-effacer>Effacer les filtres</a></p>
        <?php else: ?>
            <p><strong>Aucune critique pour le moment.</strong></p>
            <p>Les premières arriveront dès qu'un critique en aura publié.</p>
        <?php endif ?>
    </div>
<?php else: ?>
    <div class="grille">
        <?php foreach ($resultat['critiques'] as $critique): ?>
            <?php require __DIR__ . '/carte.php' ?>
        <?php endforeach ?>
    </div>

    <?php if ($resultat['nb_pages'] > 1): ?>
        <nav class="pagination" aria-label="Pages de résultats">
            <?php if ($resultat['page'] > 1): ?>
                <a class="bouton bouton-second" href="<?= e(url_liste($filtres, $resultat['page'] - 1)) ?>" rel="prev">Page précédente</a>
            <?php endif ?>
            <p>Page <?= $resultat['page'] ?> sur <?= $resultat['nb_pages'] ?></p>
            <?php if ($resultat['page'] < $resultat['nb_pages']): ?>
                <a class="bouton bouton-second" href="<?= e(url_liste($filtres, $resultat['page'] + 1)) ?>" rel="next">Page suivante</a>
            <?php endif ?>
        </nav>
    <?php endif ?>
<?php endif ?>
