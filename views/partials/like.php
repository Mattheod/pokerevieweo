<?php if (est_connecte()): ?>
    <button class="like" type="button" data-like="<?= $critique['id'] ?>"
            aria-pressed="<?= a_like($critique['id']) ? 'true' : 'false' ?>">
        <svg aria-hidden="true"><use href="assets/img/types.svg#coeur"></use></svg>
        <span class="masque">Liker « <?= e($critique['titre']) ?> », likes :</span>
        <span data-nb-likes><?= $critique['nb_likes'] ?></span>
    </button>
<?php else: ?>
    <a class="like" href="connexion.php?critique=<?= $critique['id'] ?>">
        <svg aria-hidden="true"><use href="assets/img/types.svg#coeur"></use></svg>
        <span class="masque">Se connecter pour liker « <?= e($critique['titre']) ?> », likes :</span>
        <span data-nb-likes><?= $critique['nb_likes'] ?></span>
    </a>
<?php endif ?>
