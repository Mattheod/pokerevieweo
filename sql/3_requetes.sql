-- PokéRevieweo, script 3 sur 3 : les requêtes importantes du site, à lancer une par une.
-- Facultatif : ce script ne modifie rien, il sert à comprendre et à montrer.

USE pokerevieweo;

-- 1. Les dernières critiques publiées, avec leur auteur et leur Pokémon.
SELECT c.id, c.titre, c.note, u.pseudo, p.nom AS pokemon, c.date_creation
FROM critique c
JOIN user u ON u.id = c.id_user
JOIN pokemon p ON p.id = c.id_pokemon
WHERE c.statut >= 1
ORDER BY c.date_creation DESC
LIMIT 9;

-- 2. Les types de chaque critique sur une seule ligne : « Feu,Vol ».
SELECT c.id, c.titre, GROUP_CONCAT(cat.nom ORDER BY cat.id SEPARATOR ',') AS types
FROM critique c
JOIN critique_categorie cc ON cc.id_critique = c.id
JOIN categorie cat ON cat.id = cc.id_categorie
GROUP BY c.id, c.titre;

-- 3. Les critiques classées « Vol ».
-- EXISTS garde les deux types de la critique. Un simple WHERE cat.nom = 'Vol' ferait perdre « Feu » à Dracaufeu.
SELECT c.titre,
       (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.id SEPARATOR ',')
        FROM critique_categorie cc
        JOIN categorie cat ON cat.id = cc.id_categorie
        WHERE cc.id_critique = c.id) AS types
FROM critique c
WHERE EXISTS (
    SELECT 1
    FROM critique_categorie cc
    JOIN categorie cat ON cat.id = cc.id_categorie
    WHERE cc.id_critique = c.id AND cat.nom = 'Vol'
);

-- 4. Le nombre de likes par critique. LEFT JOIN garde aussi les critiques qui n'en ont aucun.
SELECT c.titre, COUNT(l.id_user) AS nb_likes
FROM critique c
LEFT JOIN `like` l ON l.id_critique = c.id
GROUP BY c.id, c.titre
ORDER BY nb_likes DESC;

-- 5. Le classement des Pokémon par note moyenne.
-- HAVING filtre après le regroupement : il faut au moins deux avis pour être classé.
SELECT p.nom, ROUND(AVG(c.note), 1) AS moyenne, COUNT(*) AS nb_avis
FROM critique c
JOIN pokemon p ON p.id = c.id_pokemon
WHERE c.statut >= 1
GROUP BY p.id, p.nom
HAVING COUNT(*) >= 2
ORDER BY moyenne DESC, nb_avis DESC, p.nom
LIMIT 5;

-- 6. L'activité de chaque compte, y compris ceux qui n'ont encore rien écrit.
SELECT u.pseudo, u.role, COUNT(c.id) AS nb_critiques, ROUND(AVG(c.note), 1) AS note_moyenne_donnee
FROM user u
LEFT JOIN critique c ON c.id_user = u.id
GROUP BY u.id, u.pseudo, u.role
ORDER BY nb_critiques DESC, u.pseudo;

-- 7. Les Pokémon qui attendent leur première critique.
-- LEFT JOIN garde tous les Pokémon, IS NULL ne retient que ceux qui n'ont trouvé aucune critique.
SELECT p.id, p.nom
FROM pokemon p
LEFT JOIN critique c ON c.id_pokemon = p.id
WHERE c.id IS NULL
ORDER BY p.id
LIMIT 10;

-- 8. Publier une critique touche deux tables : la transaction garantit que tout passe, ou rien.
-- ROLLBACK annule ici l'essai. Le site termine par COMMIT.
START TRANSACTION;
INSERT INTO critique (titre, contenu, note, id_user, id_pokemon)
VALUES ('Essai', 'Une critique de test.', 4, 1, 4);
SET @nouvelle = LAST_INSERT_ID();
INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (@nouvelle, 2);
SELECT c.titre, p.nom FROM critique c JOIN pokemon p ON p.id = c.id_pokemon WHERE c.id = @nouvelle;
ROLLBACK;

-- 9. À essayer à la main : la base refuse ces trois lignes (enlever les deux tirets).
-- INSERT INTO critique (titre, contenu, note, id_user, id_pokemon) VALUES ('Trop', 'Note à 6', 6, 1, 25);
-- INSERT INTO `like` (id_user, id_critique) SELECT id_user, id_critique FROM `like` LIMIT 1;
-- DELETE FROM pokemon WHERE nom = 'Pikachu';
