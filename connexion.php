<?php
require __DIR__ . '/includes/init.php';

if (est_connecte()) {
    rediriger('index.php');
}

// Lien « Se connecter pour liker » : après la connexion, retour sur cette critique.
if (get('critique') !== '') {
    $_SESSION['retour'] = 'critique.php?id=' . entier(get('critique'));
}

$email = '';
$erreur = null;

if (est_post()) {
    verifier_csrf();
    $email = post('email');
    $user = trouver_user_par_email($email);

    if ($user && password_verify(post_brut('password'), $user['password'])) {
        $retour = page_retour();
        connecter($user['id']);
        flash('succes', "Content de te revoir, {$user['pseudo']}.");
        rediriger($retour);
    }
    // On ne dit pas lequel des deux est faux : cela révélerait qui a un compte.
    $erreur = 'Email ou mot de passe incorrect.';
}

afficher('connexion', [
    'titre' => 'Connexion',
    'scripts' => ['mot_de_passe'],
    'email' => $email,
    'erreur' => $erreur,
]);
