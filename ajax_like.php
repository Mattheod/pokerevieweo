<?php
// Appelée par likes.js : ajoute ou retire un like, répond en JSON.
require __DIR__ . '/includes/init.php';

if (!est_post()) {
    repondre_json(405, ['erreur' => 'Cette adresse attend une requête POST.']);
}
if (!est_connecte()) {
    repondre_json(401, ['erreur' => 'Ta session est terminée. Reconnecte-toi pour liker.']);
}
if (!csrf_valide()) {
    repondre_json(403, ['erreur' => 'Recharge la page, puis réessaie.']);
}

$critique = trouver_critique(entier(post('id_critique')));

if ($critique === null || $critique['statut'] === STATUT_MASQUEE) {
    repondre_json(404, ['erreur' => "Cette critique n'est plus en ligne."]);
}

$like = basculer_like(utilisateur()['id'], $critique['id']);

repondre_json(200, ['like' => $like, 'nb' => compter_likes($critique['id'])]);
