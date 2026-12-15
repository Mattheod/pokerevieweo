<?php
// Appelée par filtres.js : renvoie la liste seule, sans l'en-tête ni le pied de page.
require __DIR__ . '/includes/init.php';

$filtres = lire_filtres();
$resultat = rechercher_critiques($filtres);

require __DIR__ . '/views/partials/liste.php';
