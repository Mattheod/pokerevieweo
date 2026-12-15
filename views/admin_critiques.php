<?php
// Boutons proposés selon le statut actuel : [nouveau statut => texte du bouton].
$actions = [
    STATUT_MASQUEE => [STATUT_PUBLIEE => 'Rétablir'],
    STATUT_PUBLIEE => [STATUT_EPINGLEE => 'Épingler', STATUT_MASQUEE => 'Masquer'],
    STATUT_EPINGLEE => [STATUT_PUBLIEE => 'Désépingler', STATUT_MASQUEE => 'Masquer'],
];
?>
<h1>Administration</h1>
<?php require __DIR__ . '/partials/onglets_admin.php' ?>

<section>
    <h2><?= pluriel(count($critiques), 'critique') ?></h2>
    <p>Masquer retire une critique du site sans la supprimer. Épingler la place à la une, <?= MAX_EPINGLEES ?> au plus.</p>

    <?php if (!$critiques): ?>
        <div class="vide"><p><strong>Aucune critique pour le moment.</strong></p></div>
    <?php else: ?>
        <div class="champ filtre-tableau" hidden>
            <label for="filtre-tableau">Chercher une critique</label>
            <input type="search" id="filtre-tableau" placeholder="Titre, Pokémon, auteur ou statut">
        </div>

        <table class="tableau" data-filtrable>
            <thead>
                <tr>
                    <th scope="col">Critique</th>
                    <th scope="col">Auteur</th>
                    <th scope="col">Note</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Modération</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($critiques as $critique): ?>
                    <tr data-recherche="<?= e("{$critique['titre']} {$critique['pokemon']} {$critique['pseudo']} " . NOMS_STATUTS[$critique['statut']]) ?>">
                        <th scope="row">
                            <a href="critique.php?id=<?= $critique['id'] ?>"><?= e($critique['titre']) ?></a>
                            <span class="tableau-detail"><?= e($critique['pokemon']) ?>, <?= date_fr($critique['date_creation']) ?></span>
                        </th>
                        <td data-titre="Auteur"><?= e($critique['pseudo']) ?></td>
                        <td data-titre="Note"><?= $critique['note'] ?> sur 5</td>
                        <td data-titre="Statut"><span class="statut statut-<?= $critique['statut'] ?>"><?= NOMS_STATUTS[$critique['statut']] ?></span></td>
                        <td class="tableau-actions">
                            <form method="post">
                                <?= champ_csrf() ?>
                                <input type="hidden" name="id_critique" value="<?= $critique['id'] ?>">
                                <?php foreach ($actions[$critique['statut']] as $statut => $nom): ?>
                                    <button class="bouton bouton-second" type="submit" name="statut" value="<?= $statut ?>"><?= $nom ?></button>
                                <?php endforeach ?>
                            </form>
                            <a class="bouton bouton-second" href="modifier.php?id=<?= $critique['id'] ?>">Modifier</a>
                            <?php require __DIR__ . '/partials/bouton_supprimer.php' ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php endif ?>
</section>
