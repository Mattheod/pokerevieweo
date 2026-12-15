<?php

const PAR_PAGE = 12;
const MAX_EPINGLEES = 3;

const STATUT_MASQUEE = 0;
const STATUT_PUBLIEE = 1;
const STATUT_EPINGLEE = 2;

const NOMS_STATUTS = [
    STATUT_MASQUEE => 'Masquée',
    STATUT_PUBLIEE => 'Publiée',
    STATUT_EPINGLEE => 'Épinglée',
];

// ORDER BY n'accepte pas de « ? » : le visiteur choisit dans cette liste, il n'écrit jamais de SQL.
const TRIS = [
    'recentes' => ['nom' => 'Plus récentes', 'sql' => 'c.date_creation DESC'],
    'note' => ['nom' => 'Mieux notées', 'sql' => 'c.note DESC, c.date_creation DESC'],
    'likes' => ['nom' => 'Plus likées', 'sql' => 'nb_likes DESC, c.date_creation DESC'],
];

// Début commun à toutes les lectures. « types » arrive sous la forme « Feu,Vol ».
const SELECT_CRITIQUE = '
    SELECT c.*, u.pseudo, p.nom AS pokemon,
           (SELECT GROUP_CONCAT(t.nom ORDER BY t.id)
              FROM critique_categorie cc
              JOIN categorie t ON t.id = cc.id_categorie
             WHERE cc.id_critique = c.id) AS types,
           (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = c.id) AS nb_likes
      FROM critique c
      JOIN user u ON u.id = c.id_user
      JOIN pokemon p ON p.id = c.id_pokemon ';

function lister_categories(): array
{
    return requete('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}

function lister_pokemon(): array
{
    return requete('SELECT id, nom FROM pokemon ORDER BY id')->fetchAll();
}

// Tout ce qui vient de l'adresse est ramené à une valeur permise.
function lire_filtres(): array
{
    return [
        'q' => mb_substr(get('q'), 0, 50),
        'type' => max(0, entier(get('type'))),
        'note' => max(0, min(5, entier(get('note')))),
        'tri' => isset(TRIS[get('tri')]) ? get('tri') : 'recentes',
        'page' => max(1, entier(get('page'))),
    ];
}

function rechercher_critiques(array $filtres): array
{
    $conditions = ['c.statut >= ' . STATUT_PUBLIEE];
    $valeurs = [];

    if ($filtres['q'] !== '') {
        // % et _ ont un sens spécial dans LIKE : on les protège pour les chercher tels quels.
        $motif = '%' . addcslashes($filtres['q'], '%_\\') . '%';
        $conditions[] = '(p.nom LIKE ? OR c.titre LIKE ? OR u.pseudo LIKE ?)';
        array_push($valeurs, $motif, $motif, $motif);
    }
    if ($filtres['type'] > 0) {
        $conditions[] = 'EXISTS (SELECT 1 FROM critique_categorie f WHERE f.id_critique = c.id AND f.id_categorie = ?)';
        $valeurs[] = $filtres['type'];
    }
    if ($filtres['note'] > 0) {
        $conditions[] = 'c.note >= ?';
        $valeurs[] = $filtres['note'];
    }
    $where = 'WHERE ' . implode(' AND ', $conditions);

    $total = (int) requete(
        "SELECT COUNT(*) FROM critique c
           JOIN user u ON u.id = c.id_user
           JOIN pokemon p ON p.id = c.id_pokemon $where",
        $valeurs
    )->fetchColumn();

    $nbPages = max(1, (int) ceil($total / PAR_PAGE));
    $page = min($filtres['page'], $nbPages);
    $debut = ($page - 1) * PAR_PAGE;

    $critiques = requete(
        SELECT_CRITIQUE . $where . ' ORDER BY ' . TRIS[$filtres['tri']]['sql'] . ', c.id DESC LIMIT ? OFFSET ?',
        [...$valeurs, PAR_PAGE, $debut]
    )->fetchAll();

    return ['critiques' => $critiques, 'total' => $total, 'page' => $page, 'nb_pages' => $nbPages];
}

function filtres_actifs(array $filtres): bool
{
    return $filtres['q'] !== '' || $filtres['type'] > 0 || $filtres['note'] > 0;
}

// Adresse d'une page de la liste, filtres compris : index.php?type=2&page=3
function url_liste(array $filtres, int $page): string
{
    $parametres = array_filter([
        'q' => $filtres['q'],
        'type' => $filtres['type'],
        'note' => $filtres['note'],
        'tri' => $filtres['tri'] === 'recentes' ? '' : $filtres['tri'],
        'page' => $page > 1 ? $page : 0,
    ]);
    return 'index.php?' . http_build_query($parametres) . '#resultats';
}

function critiques_epinglees(): array
{
    return requete(
        SELECT_CRITIQUE . 'WHERE c.statut = ? ORDER BY c.date_creation DESC',
        [STATUT_EPINGLEE]
    )->fetchAll();
}

function trouver_critique(int $id): ?array
{
    return requete(SELECT_CRITIQUE . 'WHERE c.id = ?', [$id])->fetch() ?: null;
}

// Une critique masquée reste visible pour son auteur et pour les administrateurs.
function peut_voir(array $critique): bool
{
    return $critique['statut'] !== STATUT_MASQUEE
        || a_le_role(ROLE_ADMIN)
        || (est_connecte() && $critique['id_user'] === utilisateur()['id']);
}

function autres_critiques(array $critique): array
{
    return requete(
        SELECT_CRITIQUE . 'WHERE c.id_pokemon = ? AND c.id <> ? AND c.statut >= ?
                           ORDER BY c.date_creation DESC LIMIT 4',
        [$critique['id_pokemon'], $critique['id'], STATUT_PUBLIEE]
    )->fetchAll();
}

function critiques_de(int $idUser): array
{
    return requete(SELECT_CRITIQUE . 'WHERE c.id_user = ? ORDER BY c.date_creation DESC', [$idUser])->fetchAll();
}

function toutes_les_critiques(): array
{
    return requete(SELECT_CRITIQUE . 'ORDER BY c.date_creation DESC')->fetchAll();
}

function statistiques_auteur(int $idUser): array
{
    return requete(
        'SELECT COUNT(*) AS nb_critiques, AVG(c.note) AS moyenne,
                (SELECT COUNT(*) FROM `like` l JOIN critique x ON x.id = l.id_critique
                  WHERE x.id_user = ?) AS nb_likes
           FROM critique c
          WHERE c.id_user = ?',
        [$idUser, $idUser]
    )->fetch();
}

// Un seul avis ne fait pas un classement : il en faut deux au moins.
function classement_pokemon(): array
{
    return requete(
        'SELECT p.id, p.nom, AVG(c.note) AS moyenne, COUNT(*) AS nb_critiques
           FROM critique c
           JOIN pokemon p ON p.id = c.id_pokemon
          WHERE c.statut >= ?
          GROUP BY p.id, p.nom
         HAVING COUNT(*) >= 2
          ORDER BY moyenne DESC, nb_critiques DESC, p.nom
          LIMIT 5',
        [STATUT_PUBLIEE]
    )->fetchAll();
}

function moyenne_pokemon(int $idPokemon): array
{
    return requete(
        'SELECT AVG(note) AS moyenne, COUNT(*) AS nb_critiques
           FROM critique WHERE id_pokemon = ? AND statut >= ?',
        [$idPokemon, STATUT_PUBLIEE]
    )->fetch();
}

// Ce que le formulaire a envoyé. L'auteur et le statut n'en font pas partie.
function lire_critique(): array
{
    $types = $_POST['types'] ?? [];

    return [
        'id_pokemon' => entier(post('id_pokemon')),
        'titre' => post('titre'),
        'contenu' => post('contenu'),
        'note' => entier(post('note')),
        'types' => is_array($types) ? array_unique(array_map('entier', $types)) : [],
    ];
}

function valider_critique(array $c): array
{
    $erreurs = [];

    if (!requete('SELECT 1 FROM pokemon WHERE id = ?', [$c['id_pokemon']])->fetch()) {
        $erreurs['id_pokemon'] = 'Choisis un Pokémon dans la liste.';
    }

    $typesConnus = array_column(lister_categories(), 'id');
    if (count($c['types']) < 1 || count($c['types']) > 2 || array_diff($c['types'], $typesConnus)) {
        $erreurs['types'] = 'Choisis un ou deux types.';
    }

    if ($c['note'] < 1 || $c['note'] > 5) {
        $erreurs['note'] = 'Donne une note de 1 à 5 Poké Balls.';
    }

    if (mb_strlen($c['titre']) < 5 || mb_strlen($c['titre']) > 100) {
        $erreurs['titre'] = 'Le titre doit faire entre 5 et 100 caractères.';
    }

    if (mb_strlen($c['contenu']) < 50) {
        $erreurs['contenu'] = 'Développe ton avis : il faut au moins 50 caractères.';
    } elseif (mb_strlen($c['contenu']) > 5000) {
        $erreurs['contenu'] = 'Ta critique ne peut pas dépasser 5000 caractères.';
    }

    return $erreurs;
}

// Transaction : la critique et ses types sont enregistrés ensemble, ou pas du tout.
// Si une requête échoue, la page s'arrête avant commit() et MySQL annule le reste.
function creer_critique(array $c, int $idUser): int
{
    db()->beginTransaction();
    requete(
        'INSERT INTO critique (titre, contenu, note, id_user, id_pokemon) VALUES (?, ?, ?, ?, ?)',
        [$c['titre'], $c['contenu'], $c['note'], $idUser, $c['id_pokemon']]
    );
    $id = (int) db()->lastInsertId();
    enregistrer_types($id, $c['types']);
    db()->commit();

    return $id;
}

function modifier_critique(int $id, array $c): void
{
    db()->beginTransaction();
    requete(
        'UPDATE critique SET titre = ?, contenu = ?, note = ?, id_pokemon = ? WHERE id = ?',
        [$c['titre'], $c['contenu'], $c['note'], $c['id_pokemon'], $id]
    );
    requete('DELETE FROM critique_categorie WHERE id_critique = ?', [$id]);
    enregistrer_types($id, $c['types']);
    db()->commit();
}

function enregistrer_types(int $idCritique, array $types): void
{
    foreach ($types as $type) {
        requete('INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)', [$idCritique, $type]);
    }
}

function ids_types(int $idCritique): array
{
    return requete('SELECT id_categorie FROM critique_categorie WHERE id_critique = ?', [$idCritique])
        ->fetchAll(PDO::FETCH_COLUMN);
}

// Ses types et ses likes partent avec elle (ON DELETE CASCADE dans la base).
function supprimer_critique(int $id): void
{
    requete('DELETE FROM critique WHERE id = ?', [$id]);
}

// Renvoie false quand les trois places à la une sont déjà prises.
function changer_statut(int $id, int $statut): bool
{
    if ($statut === STATUT_EPINGLEE) {
        $dejaEpinglees = requete(
            'SELECT COUNT(*) FROM critique WHERE statut = ? AND id <> ?',
            [STATUT_EPINGLEE, $id]
        )->fetchColumn();

        if ($dejaEpinglees >= MAX_EPINGLEES) {
            return false;
        }
    }
    requete('UPDATE critique SET statut = ? WHERE id = ?', [$statut, $id]);
    return true;
}
