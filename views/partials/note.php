<p class="note">
    <span class="masque">Note : <?= $note ?> sur 5</span>
    <?php for ($i = 1; $i <= 5; $i++): ?>
        <span class="ball<?= $i <= $note ? '' : ' ball-vide' ?>" aria-hidden="true"></span>
    <?php endfor ?>
</p>
