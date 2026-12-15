<?php
require __DIR__ . '/includes/init.php';

exiger_role(ROLE_ADMIN);

if (est_post()) {
    verifier_csrf();
    $cible = trouver_user(entier(post('id_user')));
    $role = entier(post('role'));

    if ($cible === null) {
        flash('erreur', "Ce compte n'existe plus.");
    } elseif ($cible['id'] === utilisateur()['id']) {
        // Il reste ainsi toujours au moins un administrateur.
        flash('erreur', 'Tu ne peux ni changer ton propre rôle ni supprimer ton compte.');
    } elseif (post('action') === 'supprimer') {
        supprimer_user($cible['id']);
        flash('succes', "Le compte de {$cible['pseudo']} est supprimé.");
    } elseif (post('action') === 'role' && isset(NOMS_ROLES[$role])) {
        changer_role($cible['id'], $role);
        flash('succes', "{$cible['pseudo']} a maintenant le rôle « " . NOMS_ROLES[$role] . ' ».');
    } else {
        erreur(400);
    }
    rediriger('admin_utilisateurs.php');
}

afficher('admin_utilisateurs', [
    'titre' => 'Gérer les comptes',
    'users' => lister_users(),
    'scripts' => ['admin'],
]);
