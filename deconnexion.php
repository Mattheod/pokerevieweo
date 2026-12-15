<?php
require __DIR__ . '/includes/init.php';

// Seul le formulaire du menu déconnecte : un simple lien piégé n'a aucun effet.
if (est_post()) {
    verifier_csrf();
    deconnecter();
    flash('info', 'Déconnexion faite. À bientôt.');
}

rediriger('index.php');
