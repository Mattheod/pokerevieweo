# Charte graphique

## L'idée

Une critique, c'est une **carte à collectionner** : le nom, le numéro de Pokédex, l'image dans son cadre, les types. Et chaque page est une **Poké Ball** : l'en-tête est la moitié rouge avec sa bande noire et son bouton, la page claire est la moitié blanche.

## Couleurs

| Nom dans le CSS | Couleur | Sert à | Contraste |
|---|---|---|---|
| `--encre` | `#1b1c22` | Texte, bande noire, contours | 15,4 sur le fond de page |
| `--papier` | `#f3f4f6` | Fond de page | |
| `--blanc` | `#ffffff` | Cartes, champs, pied de page | |
| `--rouge` | `#c81e32` | En-tête, bouton principal, Poké Balls | 5,6 avec du texte blanc |
| `--gris` | `#565a67` | Texte secondaire | 6,2 sur le fond de page |
| `--bord` | `#7a7e8b` | Contour des champs et des boutons | 3,6 sur le fond de page |

La norme WCAG AA demande 4,5 pour un texte et 3 pour un contour. Le rouge est la seule couleur d'accent : il signale l'action principale de la page.

### Les 18 types

Ces couleurs ne décorent pas, elles informent : un joueur reconnaît Feu ou Eau à leur couleur. Elles sont rangées à part dans `types.css`, et le nom du type est toujours écrit à côté, car une couleur seule ne suffit pas à tout le monde.

| Type | Couleur | Texte | Contraste | Type | Couleur | Texte | Contraste |
|---|---|---|---|---|---|---|---|
| Normal | #9fa19f | noir | 6,5 | Vol | #81b9ef | noir | 8,1 |
| Feu | #dd2a1b | blanc | 4,7 | Psy | #d92c6a | blanc | 4,6 |
| Eau | #1f70d8 | blanc | 4,8 | Insecte | #91a119 | noir | 5,9 |
| Plante | #4aa832 | noir | 5,6 | Roche | #afa981 | noir | 7,1 |
| Électrik | #fac000 | noir | 10,1 | Spectre | #704170 | blanc | 7,8 |
| Glace | #3dcef3 | noir | 9,1 | Dragon | #4f5fe0 | blanc | 5,1 |
| Combat | #f5820d | noir | 6,5 | Ténèbres | #5a4749 | blanc | 8,6 |
| Poison | #8f3fc9 | blanc | 5,6 | Acier | #60a1b8 | noir | 5,8 |
| Sol | #8f5122 | blanc | 6,2 | Fée | #ef70ef | noir | 6,6 |

Le texte posé dessus est blanc ou noir selon ce qui passe la barre des 4,5.

## Polices

- **Titres : Gill Sans**, la police des cartes Pokémon. Si elle manque, Trebuchet MS la remplace.
- **Chiffres des titres : Trebuchet MS.** Dans Gill Sans, le 1 est une simple barre et « 17 likes » se lisait « I7 likes ». La règle `@font-face` avec `unicode-range` ne change que les chiffres.
- **Texte : la police du système** (Segoe UI sous Windows). Elle est lisible et ne demande aucun téléchargement.

## Pourquoi ces choix

| Choix | Raison |
|---|---|
| Cartes avec un cadre coloré | Le type se voit avant d'avoir lu un mot. Deux types, deux couleurs. |
| Emblème du type derrière l'image | Il donne le thème de la carte, et il reste affiché si l'image ne charge pas. |
| Notes en Poké Balls | Elles remplacent les étoiles habituelles. Elles sont dessinées en CSS, sans image. |
| Trois critiques à la une à côté du classement | Ce sont les deux entrées du site : lire une bonne critique, ou voir qui est le mieux noté. |
| Filtres juste au-dessus de la liste | Le résultat change sous les yeux de la personne qui filtre. |
| Icônes dessinées pour le projet | Une par type, pour reconnaître le type même sans voir les couleurs. |
| Coins arrondis : 14 px pour les cartes, 8 px pour les boutons et les champs, 4 px pour les étiquettes | Plus l'élément est grand, plus l'arrondi l'est. Une carte ne ressemble pas à un bouton. |
| Reflet sur les cartes à la une, au survol | Une critique épinglée est rare, comme une carte brillante. C'est la seule animation décorative du site. |
| Aucune ombre | Le cadre de couleur suffit à détacher la carte du fond. |
| Thème clair seulement | La page est la moitié blanche de la Poké Ball, et les illustrations officielles sont faites pour un fond clair. |

## Écrans

La liste n'a pas de palier : la grille met autant de colonnes que la largeur le permet, d'une seule sur un téléphone à quatre au-dessus de 1180 px. Le reste change par étapes.

| Largeur | Ce qui change |
|---|---|
| Moins de 640 px | Dans la liste, l'image passe à gauche du titre. Les types défilent du doigt. |
| Moins de 830 px | La une défile du doigt. |
| De 830 à 1120 px | Trois cartes à la une, classement en ligne dessous. |
| Plus de 1120 px | La une et le classement côte à côte. |

Le menu se replie sous 900 px. Les tableaux deviennent des fiches sous 960 px.

## Accessibilité

- Tout s'utilise au clavier, et l'élément actif a un contour épais de 3 px.
- Les boutons font au moins 44 px de haut.
- Un lien « Aller au contenu » permet de sauter le menu.
- Les animations s'arrêtent si le système demande de les réduire.
- Le texte peut être agrandi à 200 % dans le navigateur, même sur un téléphone, sans rien couper.
- En mode contraste élevé de Windows, les types et les notes gardent leurs couleurs, et la page active reste soulignée.
