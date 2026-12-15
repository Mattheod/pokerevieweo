<?php

// INSERT IGNORE n'ajoute rien si le like existe déjà (clé primaire sur les deux colonnes).
// Aucune ligne ajoutée : c'était un deuxième clic, donc on retire le like.
function basculer_like(int $idUser, int $idCritique): bool
{
    $ajout = requete('INSERT IGNORE INTO `like` (id_user, id_critique) VALUES (?, ?)', [$idUser, $idCritique]);
    if ($ajout->rowCount() === 1) {
        return true;
    }
    requete('DELETE FROM `like` WHERE id_user = ? AND id_critique = ?', [$idUser, $idCritique]);
    return false;
}

function compter_likes(int $idCritique): int
{
    return (int) requete('SELECT COUNT(*) FROM `like` WHERE id_critique = ?', [$idCritique])->fetchColumn();
}

// Les likes du compte connecté sont lus une seule fois, pas une fois par carte.
function a_like(int $idCritique): bool
{
    static $ids = null;

    if ($ids === null) {
        $ids = est_connecte()
            ? requete('SELECT id_critique FROM `like` WHERE id_user = ?', [utilisateur()['id']])->fetchAll(PDO::FETCH_COLUMN)
            : [];
    }
    return in_array($idCritique, $ids, true);
}
