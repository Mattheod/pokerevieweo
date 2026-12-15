<?php
require __DIR__ . '/includes/init.php';

exiger_role(ROLE_CRITIQUE);

$critique = trouver_critique(entier(get('id')));

if ($critique === null) {
    erreur(404, "Cette critique n'existe plus.");
}
if (!peut_gerer($critique)) {
    erreur(403, 'Tu ne peux modifier que tes propres critiques.');
}

$saisie = $critique;
$saisie['types'] = ids_types($critique['id']);
$erreurs = [];

if (est_post()) {
    verifier_csrf();
    $saisie = lire_critique();
    $erreurs = valider_critique($saisie);

    if (!$erreurs) {
        modifier_critique($critique['id'], $saisie);
        flash('succes', 'La critique est à jour.');
        rediriger("critique.php?id={$critique['id']}");
    }
}

afficher('formulaire_critique', [
    'titre' => 'Modifier la critique',
    'bouton' => 'Enregistrer',
    'retour' => "critique.php?id={$critique['id']}",
    'saisie' => $saisie,
    'erreurs' => $erreurs,
    'pokemons' => lister_pokemon(),
    'categories' => lister_categories(),
    'scripts' => ['formulaire'],
]);
