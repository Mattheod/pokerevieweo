<?php
$config = [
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
