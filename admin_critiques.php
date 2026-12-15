<?php
require __DIR__ . '/includes/init.php';

exiger_role(ROLE_ADMIN);

if (est_post()) {
    verifier_csrf();
    $critique = trouver_critique(entier(post('id_critique')));
    $statut = entier(post('statut'));

    if ($critique === null) {
        flash('erreur', "Cette critique n'existe plus.");
    } elseif (!isset(NOMS_STATUTS[$statut])) {
        erreur(400);
    } elseif (changer_statut($critique['id'], $statut)) {
        flash('succes', "« {$critique['titre']} » : " . mb_strtolower(NOMS_STATUTS[$statut]) . '.');
    } else {
        flash('erreur', 'Il y a déjà ' . MAX_EPINGLEES . " critiques à la une. Désépingles-en une avant d'en ajouter.");
    }
    rediriger('admin_critiques.php');
}

afficher('admin_critiques', [
    'titre' => 'Gérer les critiques',
    'critiques' => toutes_les_critiques(),
    'scripts' => ['admin'],
]);
