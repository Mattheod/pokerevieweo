# Conception de PokéRevieweo

Projet Web BTC 1re année, IPSSI, groupe 6.

## Le besoin

Le sujet demande une plateforme de critiques et de notations, Revieweo, sur un thème choisi par le groupe. Le nôtre est Pokémon : chaque critique porte sur un Pokémon, noté de 1 à 5 Poké Balls.

La question à résoudre : comment laisser une communauté donner son avis sur les Pokémon, tout en gardant la main sur ce qui est publié ?

## Qui peut faire quoi

Les rôles s'emboîtent : un critique a tous les droits d'un utilisateur, un administrateur a tous les droits d'un critique. C'est pour cela que `role` est un nombre (1, 2, 3) : il suffit de vérifier `role >= 2` pour savoir si quelqu'un peut publier.

| Action | Visiteur | Utilisateur | Critique | Administrateur |
|---|:-:|:-:|:-:|:-:|
| Parcourir, filtrer et lire les critiques | oui | oui | oui | oui |
| S'inscrire, se connecter | oui | | | |
| Liker une critique (bonus) | | oui | oui | oui |
| Publier une critique | | | oui | oui |
| Modifier ou supprimer une critique | | | les siennes | toutes |
| Voir son tableau de bord | | | oui | oui |
| Masquer ou rétablir une critique (modération) | | | | oui |
| Épingler une critique à la une (bonus) | | | | oui |
| Changer le rôle d'un compte, le supprimer | | | | oui |

## Règles de gestion

1. Une critique porte sur un seul Pokémon et appartient à un seul auteur.
2. La note est un entier de 1 à 5.
3. Une critique est classée dans un ou deux types (feu, eau, plante...).
4. Un compte ne peut liker une critique qu'une seule fois.
5. Une critique masquée reste visible pour son auteur et pour les administrateurs, avec la mention « Masquée ».
6. Trois critiques au maximum sont épinglées à la une.
7. Supprimer un compte supprime ses critiques et ses likes.
8. Un administrateur ne peut ni changer son propre rôle ni supprimer son propre compte. Il reste donc toujours au moins un administrateur.

## Base de données

![MCD](mcd.png)

![MLD](mld.png)

Le MLD au format texte (clé primaire soulignée dans le schéma, `#` pour une clé étrangère) :

```
user               (id, pseudo, email, password, role)
categorie          (id, nom)
pokemon            (id, nom)
critique           (id, titre, contenu, note, date_creation, statut, #id_user, #id_pokemon)
critique_categorie (#id_critique, #id_categorie)
like               (#id_user, #id_critique)
```

Les cinq tables du sujet sont reprises avec leurs noms et leurs colonnes. Trois ajouts, chacun pour une raison précise :

| Ajout | Pourquoi |
|---|---|
| Table `pokemon` et colonne `critique.id_pokemon` | Le schéma de départ ne dit pas sur quoi porte la critique. Avec une table, le nom n'est écrit qu'une fois, on peut calculer la note moyenne d'un Pokémon, et son numéro de Pokédex donne l'adresse de son image. |
| Colonne `critique.statut` | 0 masquée, 1 publiée, 2 épinglée. Une seule colonne pour la modération et l'épinglage : une critique ne peut pas être masquée et à la une en même temps. |

Pourquoi le type est rattaché à la critique et pas au Pokémon : c'est ce que demande le sujet (`Critique_Categorie`), et cela correspond au jeu, où le type dépend de la forme dont on parle. Grotadmorv est Poison à Kanto, mais Poison et Ténèbres à Alola.

## Pages du site

| Fichier | Rôle |
|---|---|
| `index.php` | Critiques à la une, classement, liste filtrable |
| `critique.php` | Une critique en entier, like, autres avis sur le même Pokémon |
| `inscription.php`, `connexion.php`, `deconnexion.php` | Comptes |
| `tableau_de_bord.php` | Espace du critique : ses chiffres et ses critiques |
| `publier.php`, `modifier.php`, `supprimer.php` | Écriture d'une critique |
| `admin_critiques.php`, `admin_utilisateurs.php` | Administration : modération et comptes |
| `ajax_critiques.php`, `ajax_like.php` | Réponses pour le JavaScript |

## JavaScript

Chaque page charge `commun.js`, plus les fichiers dont elle a besoin. Aucune bibliothèque.

| Fichier | Rôle |
|---|---|
| `commun.js` | Menu du téléphone, messages, confirmation avant une suppression, blocage du double envoi, remplacement des images injoignables |
| `likes.js` | Like en AJAX avec `fetch`, sans recharger la page |
| `filtres.js` | Recherche, filtres, tri et pages sans recharger la page |
| `formulaire.js` | Aperçu de la carte pendant l'écriture, deux types au plus, compteur de caractères |
| `mot_de_passe.js` | Afficher ou masquer le mot de passe, aide à la saisie |
| `admin.js` | Recherche instantanée dans les tableaux d'administration |
| `brillance.js` | Reflet des cartes à la une, qui suit la souris |

Le JavaScript aide à la saisie, mais PHP revérifie tout : un visiteur peut désactiver JavaScript ou envoyer ses propres requêtes.

## Choix techniques

**Organisation du code.** Nous avons comparé trois façons de faire :

| Approche | Pour | Contre |
|---|---|---|
| Pages à la racine, fonctions dans `includes/`, HTML dans `views/` | Déjà pratiquée sur le TP Campus Troc, chaque fichier a un rôle clair | Les fonctions partagent le même espace de noms |
| Classes et repositories (module POO du cours) | Code mieux regroupé si le projet grossit | Plus de notions à maîtriser pour un site de cette taille |
| Framework (Laravel, Symfony) | Beaucoup de choses déjà prêtes | Cache ce que le projet veut nous faire apprendre |

Nous avons retenu la première. Le passage aux classes serait l'étape suivante.

**Filtrage de la liste.** PHP fabrique les cartes, JavaScript va chercher le morceau de page avec `fetch` et le remplace. Il n'y a qu'un seul modèle de carte, écrit en PHP, et les filtres marchent même sans JavaScript (formulaire en GET).

**Pas de Bootstrap.** C'était un bonus. Tout le CSS est écrit à la main, avec Grid, Flexbox et des variables. Les choix visuels sont expliqués dans la [charte graphique](charte-graphique.md).

## Sécurité

| Risque | Réponse |
|---|---|
| Injection SQL | Requêtes préparées PDO partout, jamais de valeur collée dans le SQL |
| XSS | Tout texte affiché passe par `e()` (`htmlspecialchars`) |
| Vol de mots de passe | `password_hash()` et `password_verify()`, aucun mot de passe en clair |
| Script ajouté par un pirate | En-tête `Content-Security-Policy` : le navigateur refuse tout script qui ne vient pas de nos fichiers |
| CSRF | Jeton secret dans chaque formulaire et dans les requêtes de like |
| Accès par l'adresse | Chaque page vérifie le rôle côté serveur, pas seulement dans le menu |
| Fixation de session | `session_regenerate_id()` à la connexion, cookie `HttpOnly` et `SameSite` |
