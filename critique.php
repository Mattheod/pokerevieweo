<?php
require __DIR__ . '/includes/init.php';

$critique = trouver_critique(entier(get('id')));

if ($critique === null || !peut_voir($critique)) {
    erreur(404, "Cette critique n'existe pas, ou n'est plus en ligne.");
}

afficher('critique', [
    'titre' => $critique['titre'],
    'critique' => $critique,
    'bilan' => moyenne_pokemon($critique['id_pokemon']),
    'autres' => autres_critiques($critique),
    'scripts' => ['likes'],
]);
