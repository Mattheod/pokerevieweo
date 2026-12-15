<?php

function db(): PDO
{
    // static : une seule connexion, gardée pour toute la page.
    static $pdo = null;

    if ($pdo === null) {
        $c = require __DIR__ . '/config.php';
        $dsn = "mysql:host={$c['hote']};port={$c['port']};dbname={$c['base']};charset=utf8mb4";
        $pdo = new PDO($dsn, $c['utilisateur'], $c['mot_de_passe'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

// Les valeurs partent à part du SQL : une saisie ne peut jamais devenir une commande.
function requete(string $sql, array $valeurs = []): PDOStatement
{
    $requete = db()->prepare($sql);
    $requete->execute($valeurs);
    return $requete;
}
