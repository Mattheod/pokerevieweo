# PokéRevieweo

Un site de critiques et de notes sur les 151 Pokémon de Kanto. Chaque critique porte sur un Pokémon, noté de une à cinq Poké Balls.

Projet Web BTC 1re année, IPSSI, groupe 6.

![La page d'accueil](docs/captures/accueil.png)

## Installation avec WampServer

1. Ouvrir un terminal dans `C:\wamp64\www` et récupérer le projet :

   ```
   git clone https://github.com/Mattheod/pokerevieweo.git
   ```

2. Démarrer WampServer et ouvrir phpMyAdmin (`http://localhost/phpmyadmin`). Se connecter avec l'utilisateur `root`, sans mot de passe, sur le serveur MySQL.
3. Dans l'onglet **Importer**, envoyer `sql/1_creation.sql`, puis `sql/2_donnees.sql`. Le premier script crée la base, le second la remplit.
4. Ouvrir `http://localhost/pokerevieweo/`.

Pour repartir de zéro, il suffit de relancer les deux scripts.

Il faut PHP 8.0 ou plus récent, et MySQL ou MariaDB. Les images des Pokémon viennent d'Internet : sans connexion, chaque carte affiche l'emblème de son type à la place.

### Si MySQL a un mot de passe ou un autre port

Créer `includes/config.local.php` avec les valeurs qui changent. Git ignore ce fichier, chacun garde le sien.

```php
<?php
return [
    'port' => 3307,
    'mot_de_passe' => 'secret',
];
```

## Comptes de test

Le mot de passe est le même pour tous : `Pikachu2026!`

| Rôle | Email | Ce qu'on peut essayer |
|---|---|---|
| Administrateur | `chen@kanto.test` | Masquer une critique, l'épingler, changer un rôle |
| Critique | `pierre@kanto.test` | Publier, modifier, supprimer, voir son tableau de bord |
| Utilisateur | `sacha@kanto.test` | Liker une critique |

Il y a quinze comptes en tout. Les autres sont dans la page Administration.

## Ce que fait le site

**Sans compte.** Lire les critiques, les chercher par Pokémon, titre ou auteur, les filtrer par type et par note, les trier.

**Utilisateur.** Liker une critique, sans que la page se recharge.

**Critique.** Publier avec un aperçu en direct, modifier et supprimer ses critiques, suivre ses chiffres dans un tableau de bord.

**Administrateur.** Masquer ou rétablir une critique, en épingler trois à la une, modifier ou supprimer n'importe quelle critique, changer le rôle d'un compte ou le supprimer.

Les deux bonus réalisés sont les likes et les critiques épinglées. Nous n'avons pas pris le bonus Bootstrap : tout le CSS est écrit à la main.

![L'aperçu se met à jour pendant l'écriture](docs/captures/publier.png)

![La modération des critiques](docs/captures/administration.png)

![Le site sur téléphone](docs/captures/telephone.png)

## Qui a fait quoi

| Membre | Partie | Fichiers principaux |
|---|---|---|
| Jalil Ben Ahmed | HTML et CSS | `views/`, `assets/css/`, `assets/img/` |
| Mattheo Debarre | JavaScript | `assets/js/` |
| Martin Mankissa | PHP : comptes, rôles et sécurité | `includes/auth.php`, `includes/utilisateurs.php`, `connexion.php`, `inscription.php`, `admin_utilisateurs.php` |
| Simon Robinault | PHP : critiques et likes | `includes/critiques.php`, `includes/likes.php`, `publier.php`, `modifier.php`, `admin_critiques.php`, `ajax_*.php` |
| Mohamed Seye | Base de données | `sql/`, `docs/mcd.svg`, `docs/mld.svg` |

## Organisation des fichiers

```
pokerevieweo/
  *.php        une page du site par fichier
  includes/    les fonctions PHP : base de données, comptes, critiques, likes
  views/       le HTML des pages, sans requête SQL
  assets/      CSS, JavaScript et icônes
  sql/         création de la base, données de départ, requêtes expliquées
  docs/        conception, charte graphique, captures, présentation
```

Une page lit la demande, appelle des fonctions de `includes/`, puis affiche une vue. Par exemple, `publier.php` vérifie le rôle, contrôle la saisie avec `valider_critique()`, enregistre avec `creer_critique()` et redirige vers la critique.

## Pour aller plus loin

- [Conception](docs/conception.md) : droits de chaque rôle, règles de gestion, MCD et MLD, choix techniques, sécurité
- [Charte graphique](docs/charte-graphique.md) : couleurs, polices et raison de chaque choix
- [Présentation](docs/presentation/soutenance.pptx) : les diapos de la soutenance, avec une [copie en PDF](docs/presentation/soutenance.pdf)
- [Requêtes expliquées](sql/3_requetes.sql) : les requêtes importantes du site, à lancer une par une

## Crédits

Site scolaire non officiel. Pokémon et les noms des Pokémon sont des marques de Nintendo, Creatures Inc. et GAME FREAK. Les illustrations sont chargées depuis [PokéAPI](https://pokeapi.co). Les critiques de départ sont des textes de démonstration, écrits au nom de personnages du jeu.
