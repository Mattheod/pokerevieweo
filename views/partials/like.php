<?php if (est_connecte()): ?>
    <button class="like" type="button" data-like="<?= $critique['id'] ?>"
            aria-pressed="<?= a_like($critique['id']) ? 'true' : 'false' ?>"
            aria-label="Liker « <?= e($critique['titre']) ?> »">
        <svg aria-hidden="true"><use href="assets/img/types.svg#coeur"></use></svg>
        <span data-nb-likes><?= $critique['nb_likes'] ?></span>
    </button>
<?php else: ?>
    <a class="like" href="connexion.php?critique=<?= $critique['id'] ?>"
       aria-label="<?= pluriel($critique['nb_likes'], 'like') ?>. Se connecter pour liker">
        <svg aria-hidden="true"><use href="assets/img/types.svg#coeur"></use></svg>
        <span data-nb-likes><?= $critique['nb_likes'] ?></span>
    </a>
<?php endif ?>
