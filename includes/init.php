<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/utilisateurs.php';
require_once __DIR__ . '/critiques.php';
require_once __DIR__ . '/likes.php';

// Le détail de l'erreur va dans le journal, jamais à l'écran.
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    require __DIR__ . '/../views/erreur_serveur.php';
});

// Le navigateur n'exécute que nos fichiers : un script glissé dans une page reste sans effet.
header("Content-Security-Policy: default-src 'self'; img-src 'self' https://raw.githubusercontent.com;"
    . " object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');

// Sans nom propre au projet, la session serait partagée avec les autres sites de localhost.
session_start([
    'name' => 'pokerevieweo',
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
