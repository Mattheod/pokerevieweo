<?php
require __DIR__ . '/includes/init.php';

if (est_connecte()) {
    rediriger('index.php');
}

$pseudo = post('pseudo');
$email = post('email');
$erreurs = [];

if (est_post()) {
    verifier_csrf();
    $password = post_brut('password');
    $erreurs = valider_inscription($pseudo, $email, $password, post_brut('confirmation'));

    if (!$erreurs) {
        $retour = page_retour();
        connecter(creer_user($pseudo, $email, $password));
        flash('succes', "Bienvenue, $pseudo. Tu peux maintenant liker les critiques.");
        rediriger($retour);
    }
}

afficher('inscription', [
    'titre' => 'Créer un compte',
    'pseudo' => $pseudo,
    'email' => $email,
    'erreurs' => $erreurs,
    'scripts' => ['mot_de_passe'],
]);
