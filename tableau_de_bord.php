<?php
require __DIR__ . '/includes/init.php';

exiger_role(ROLE_CRITIQUE);

$id = utilisateur()['id'];

afficher('tableau_de_bord', [
    'titre' => 'Tableau de bord',
    'stats' => statistiques_auteur($id),
    'critiques' => critiques_de($id),
]);
