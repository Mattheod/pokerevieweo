<div class="titre-ligne">
    <h1>Tableau de bord</h1>
    <a class="bouton" href="publier.php">Publier une critique</a>
</div>

<?php if (!$critiques): ?>
    <div class="vide">
        <p><strong>Tu n'as encore rien publié.</strong></p>
        <p>Choisis un Pokémon que tu connais bien et écris ta première critique.</p>
    </div>
<?php else: ?>
    <dl class="bilan">
        <div>
            <dt><?= $stats['nb_critiques'] > 1 ? 'Critiques écrites' : 'Critique écrite' ?></dt>
            <dd><?= $stats['nb_critiques'] ?></dd>
        </div>
        <div>
            <dt>Note moyenne que tu donnes</dt>
            <dd><?= moyenne_fr($stats['moyenne']) ?> <small>sur 5</small></dd>
        </div>
        <div>
            <dt><?= $stats['nb_likes'] > 1 ? 'Likes reçus' : 'Like reçu' ?></dt>
            <dd><?= $stats['nb_likes'] ?></dd>
        </div>
    </dl>

    <section>
        <h2>Mes critiques</h2>
        <table class="tableau">
            <thead>
                <tr>
                    <th scope="col">Critique</th>
                    <th scope="col">Note</th>
                    <th scope="col">Likes</th>
                    <th scope="col">Date</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($critiques as $critique): ?>
                    <tr>
                        <th scope="row">
                            <a href="critique.php?id=<?= $critique['id'] ?>"><?= e($critique['titre']) ?></a>
                            <span class="tableau-detail"><?= e($critique['pokemon']) ?></span>
                        </th>
                        <td data-titre="Note"><?= $critique['note'] ?> sur 5</td>
                        <td data-titre="Likes"><?= $critique['nb_likes'] ?></td>
                        <td data-titre="Date"><?= date_fr($critique['date_creation']) ?></td>
                        <td data-titre="Statut"><span class="statut statut-<?= $critique['statut'] ?>"><?= NOMS_STATUTS[$critique['statut']] ?></span></td>
                        <td class="tableau-actions">
                            <a class="bouton bouton-second" href="modifier.php?id=<?= $critique['id'] ?>">Modifier</a>
                            <?php require __DIR__ . '/partials/bouton_supprimer.php' ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </section>
<?php endif ?>
