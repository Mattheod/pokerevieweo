<?php
// Réglages par défaut de WampServer. Pour un poste différent, créer config.local.php
// à côté de ce fichier : il renvoie seulement les valeurs à changer.

$config = [
    'hote' => 'localhost',
    'port' => 3306,
    'base' => 'pokerevieweo',
    'utilisateur' => 'root',
    'mot_de_passe' => '',
];

if (file_exists(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}

return $config;
