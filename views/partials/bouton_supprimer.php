<form method="post" action="supprimer.php" data-confirmer="Supprimer la critique « <?= e($critique['titre']) ?> » ? On ne pourra pas la récupérer.">
    <?= champ_csrf() ?>
    <input type="hidden" name="id_critique" value="<?= $critique['id'] ?>">
    <?php if ($page === 'admin_critiques.php'): ?>
        <input type="hidden" name="retour" value="admin">
    <?php endif ?>
    <button class="bouton bouton-danger" type="submit">Supprimer</button>
</form>
