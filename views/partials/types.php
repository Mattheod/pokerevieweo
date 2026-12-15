<ul class="types">
    <?php foreach (explode(',', $critique['types']) as $type): ?>
        <li class="type type-<?= slug($type) ?>">
            <svg aria-hidden="true"><use href="assets/img/types.svg#<?= slug($type) ?>"></use></svg>
            <?= e($type) ?>
        </li>
    <?php endforeach ?>
</ul>
