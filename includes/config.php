<?php
// Réglages par défaut de WampServer. Pour un poste différent, créer config.local.php
// à côté de ce fichier : il renvoie seulement les valeurs à changer.

$config = [
    // Pas « localhost » : Windows l'essaie d'abord en IPv6, et chaque page attend
    // 2 secondes quand MySQL n'écoute qu'en IPv4.
    'hote' => '127.0.0.1',
    'port' => 3306,
    'base' => 'pokerevieweo',
    'utilisateur' => 'root',
    'mot_de_passe' => '',
];

if (file_exists(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}

return $config;
