<?php
require __DIR__ . '/includes/init.php';

if (est_post()) {
    verifier_csrf();
    deconnecter();
    flash('info', 'Déconnexion faite. À bientôt.');
}

rediriger('index.php');
