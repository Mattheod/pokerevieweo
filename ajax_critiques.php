<?php
require __DIR__ . '/includes/init.php';

$filtres = lire_filtres();
$resultat = rechercher_critiques($filtres);

require __DIR__ . '/views/partials/liste.php';
