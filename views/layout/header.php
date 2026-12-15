<?php
$page = basename($_SERVER['SCRIPT_NAME']);
$actuel = fn (string ...$pages): string => in_array($page, $pages, true) ? ' aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | PokéRevieweo</title>
    <meta name="description" content="Critiques et notes des 151 Pokémon de Kanto, écrites par la communauté.">
    <?php if ($moi): ?>
        <meta name="csrf-token" content="<?= jeton_csrf() ?>">
    <?php endif ?>
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/types.css">
    <script src="assets/js/commun.js" type="module"></script>
    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="assets/js/<?= e($script) ?>.js" type="module"></script>
    <?php endforeach ?>
</head>
<body>
<a class="evitement" href="#principal">Aller au contenu</a>

<header class="entete">
    <div class="entete-contenu">
        <a class="logo" href="index.php">PokéRevieweo</a>

        <button class="bouton-menu" type="button" aria-expanded="false" aria-controls="menu">Menu</button>

        <nav class="menu" id="menu" aria-label="Menu principal">
            <ul class="menu-liens">
                <li><a href="index.php"<?= $actuel('index.php', 'critique.php') ?>>Critiques</a></li>
                <?php if (a_le_role(ROLE_CRITIQUE)): ?>
                    <li><a href="publier.php"<?= $actuel('publier.php') ?>>Publier</a></li>
                    <li><a href="tableau_de_bord.php"<?= $actuel('tableau_de_bord.php', 'modifier.php') ?>>Tableau de bord</a></li>
                <?php endif ?>
                <?php if (a_le_role(ROLE_ADMIN)): ?>
                    <li><a href="admin_critiques.php"<?= $actuel('admin_critiques.php', 'admin_utilisateurs.php') ?>>Administration</a></li>
                <?php endif ?>
            </ul>

            <div class="menu-compte">
                <?php if ($moi): ?>
                    <p><?= e($moi['pseudo']) ?> <span class="menu-role"><?= NOMS_ROLES[$moi['role']] ?></span></p>
                    <form method="post" action="deconnexion.php">
                        <?= champ_csrf() ?>
                        <button class="bouton-clair" type="submit">Se déconnecter</button>
                    </form>
                <?php else: ?>
                    <a href="connexion.php"<?= $actuel('connexion.php') ?>>Connexion</a>
                    <a class="bouton-clair" href="inscription.php"<?= $actuel('inscription.php') ?>>Créer un compte</a>
                <?php endif ?>
            </div>
        </nav>
    </div>
</header>

<main class="page" id="principal">
    <?php foreach ($flashs as $flash): ?>
        <p class="alerte alerte-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
    <?php endforeach ?>
