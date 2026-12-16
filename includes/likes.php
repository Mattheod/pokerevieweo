<?php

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
