<?php
require __DIR__ . '/includes/init.php';

exiger_role(ROLE_CRITIQUE);

$saisie = lire_critique();
$erreurs = [];

if (est_post()) {
    verifier_csrf();
    $erreurs = valider_critique($saisie);

    if (!$erreurs) {
        $id = creer_critique($saisie, utilisateur()['id']);
        flash('succes', 'Ta critique est en ligne.');
        rediriger("critique.php?id=$id");
    }
}

afficher('formulaire_critique', [
    'titre' => 'Publier une critique',
    'bouton' => 'Publier la critique',
    'retour' => 'tableau_de_bord.php',
    'saisie' => $saisie,
    'erreurs' => $erreurs,
    'pokemons' => lister_pokemon(),
    'categories' => lister_categories(),
    'scripts' => ['formulaire'],
]);
