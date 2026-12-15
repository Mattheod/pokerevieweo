<?php
require __DIR__ . '/includes/init.php';

exiger_role(ROLE_CRITIQUE);

// Une suppression passe toujours par un formulaire, jamais par un simple lien.
if (!est_post()) {
    erreur(404);
}
verifier_csrf();

$critique = trouver_critique(entier(post('id_critique')));

if ($critique === null) {
    erreur(404, 'Cette critique a déjà été supprimée.');
}
if (!peut_gerer($critique)) {
    erreur(403, 'Tu ne peux supprimer que tes propres critiques.');
}

supprimer_critique($critique['id']);
flash('succes', "La critique « {$critique['titre']} » est supprimée.");
rediriger(post('retour') === 'admin' ? 'admin_critiques.php' : 'tableau_de_bord.php');
