<h1>Administration</h1>
<?php require __DIR__ . '/partials/onglets_admin.php' ?>

<section>
    <h2><?= count($users) ?> comptes</h2>
    <p>Le rôle décide de ce qu'un compte peut faire. Le changement est immédiat.</p>

    <div class="champ filtre-tableau" hidden>
        <label for="filtre-tableau">Chercher un compte</label>
        <input type="search" id="filtre-tableau" placeholder="Pseudo, email ou rôle">
    </div>

    <table class="tableau" data-filtrable>
        <thead>
            <tr>
                <th scope="col">Pseudo</th>
                <th scope="col">Email</th>
                <th scope="col">Critiques</th>
                <th scope="col">Rôle</th>
                <th scope="col">Compte</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr data-recherche="<?= e("{$user['pseudo']} {$user['email']} " . NOMS_ROLES[$user['role']]) ?>">
                    <th scope="row"><?= e($user['pseudo']) ?></th>
                    <td data-titre="Email"><?= e($user['email']) ?></td>
                    <td data-titre="Critiques"><?= e($user['nb_critiques']) ?></td>
                    <?php if ($user['id'] === $moi['id']): ?>
                        <td data-titre="Rôle"><?= NOMS_ROLES[$user['role']] ?></td>
                        <td data-titre="Compte">C'est toi</td>
                    <?php else: ?>
                        <td data-titre="Rôle">
                            <form class="en-ligne" method="post">
                                <?= champ_csrf() ?>
                                <input type="hidden" name="id_user" value="<?= e($user['id']) ?>">
                                <select name="role" aria-label="Rôle de <?= e($user['pseudo']) ?>">
                                    <?php foreach (NOMS_ROLES as $role => $nom): ?>
                                        <option value="<?= $role ?>"<?= $role === $user['role'] ? ' selected' : '' ?>><?= $nom ?></option>
                                    <?php endforeach ?>
                                </select>
                                <button class="bouton bouton-second" type="submit" name="action" value="role">Changer</button>
                            </form>
                        </td>
                        <td data-titre="Compte">
                            <form method="post" data-confirmer="Supprimer le compte de <?= e($user['pseudo']) ?> ? Ses critiques et ses likes seront effacés avec lui.">
                                <?= champ_csrf() ?>
                                <input type="hidden" name="id_user" value="<?= e($user['id']) ?>">
                                <button class="bouton bouton-danger" type="submit" name="action" value="supprimer">Supprimer</button>
                            </form>
                        </td>
                    <?php endif ?>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>
