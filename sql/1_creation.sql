-- PokéRevieweo, script 1 sur 3 : création de la base et des tables.
-- Attention : ce script efface la base pokerevieweo si elle existe déjà.

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS pokerevieweo;
CREATE DATABASE pokerevieweo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pokerevieweo;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,       -- hachage produit par password_hash() en PHP
    role INT NOT NULL DEFAULT 1,          -- 1 utilisateur, 2 critique, 3 administrateur
    CONSTRAINT uq_user_pseudo UNIQUE (pseudo),
    CONSTRAINT uq_user_email UNIQUE (email),
    CONSTRAINT ck_user_role CHECK (role BETWEEN 1 AND 3)
) ENGINE=InnoDB;

CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(30) NOT NULL,
    CONSTRAINT uq_categorie_nom UNIQUE (nom)
) ENGINE=InnoDB;

-- Ajout au schéma du sujet : ce que l'on critique.
CREATE TABLE pokemon (
    id INT PRIMARY KEY,                   -- numéro du Pokédex, donc pas d'AUTO_INCREMENT
    nom VARCHAR(30) NOT NULL,
    CONSTRAINT uq_pokemon_nom UNIQUE (nom)
) ENGINE=InnoDB;

CREATE TABLE critique (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    contenu TEXT NOT NULL,
    note INT NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_pokemon INT NOT NULL,              -- ajout
    statut INT NOT NULL DEFAULT 1,        -- ajout : 0 masquée, 1 publiée, 2 épinglée
    CONSTRAINT ck_critique_note CHECK (note BETWEEN 1 AND 5),
    CONSTRAINT ck_critique_statut CHECK (statut BETWEEN 0 AND 2),
    -- Le compte supprimé emporte ses critiques.
    CONSTRAINT fk_critique_user FOREIGN KEY (id_user)
        REFERENCES user (id) ON DELETE CASCADE,
    -- Un Pokémon qui a des critiques ne peut pas être supprimé (RESTRICT, réglage par défaut).
    CONSTRAINT fk_critique_pokemon FOREIGN KEY (id_pokemon)
        REFERENCES pokemon (id)
) ENGINE=InnoDB;

-- La page d'accueil filtre sur le statut et trie par date.
CREATE INDEX ix_critique_statut_date ON critique (statut, date_creation);

-- Plusieurs critiques par type, plusieurs types par critique : il faut une table entre les deux.
CREATE TABLE critique_categorie (
    id_critique INT NOT NULL,
    id_categorie INT NOT NULL,
    PRIMARY KEY (id_critique, id_categorie),
    CONSTRAINT fk_cc_critique FOREIGN KEY (id_critique)
        REFERENCES critique (id) ON DELETE CASCADE,
    CONSTRAINT fk_cc_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie (id)
) ENGINE=InnoDB;

-- LIKE est un mot réservé du SQL : le nom de la table s'écrit entre accents graves.
-- La clé primaire sur les deux colonnes empêche de liker deux fois la même critique.
CREATE TABLE `like` (
    id_user INT NOT NULL,
    id_critique INT NOT NULL,
    PRIMARY KEY (id_user, id_critique),
    CONSTRAINT fk_like_user FOREIGN KEY (id_user)
        REFERENCES user (id) ON DELETE CASCADE,
    CONSTRAINT fk_like_critique FOREIGN KEY (id_critique)
        REFERENCES critique (id) ON DELETE CASCADE
) ENGINE=InnoDB;
