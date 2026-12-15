<?php
require __DIR__ . '/includes/init.php';

$filtres = lire_filtres();

afficher('accueil', [
    'titre' => 'Critiques de Pokémon',
    'epinglees' => critiques_epinglees(),
    'classement' => classement_pokemon(),
    'categories' => lister_categories(),
    'filtres' => $filtres,
    'resultat' => rechercher_critiques($filtres),
    'scripts' => ['likes', 'filtres', 'brillance'],
]);
