-- PokéRevieweo, script 2 sur 3 : données de démonstration.
-- À exécuter après 1_creation.sql.
--
-- Comptes et critiques sont fictifs : ce sont les personnages de la région de Kanto.
-- Mot de passe de tous les comptes : Pikachu2026!
-- Les hachages sont pourtant tous différents, car password_hash() ajoute un sel aléatoire.

SET NAMES utf8mb4;
USE pokerevieweo;

INSERT INTO user (id, pseudo, email, password, role) VALUES
(1, 'ProfChen', 'chen@kanto.test', '$2y$10$bQ.YHBLICep/5VvXJvbU4eflbhDRPep/6HhT9.U/UDE8QmphN96ii', 3),
(2, 'Pierre', 'pierre@kanto.test', '$2y$10$YySog/qYH5X5zkjk/GrgFO1eDJ.vRp6AVS/iObmErAHOFVsoArJ5a', 2),
(3, 'Ondine', 'ondine@kanto.test', '$2y$10$QcN4DAdh7m542tfu.VaENupQB.z81f4HuLnVIySrxMEzG4V7J9CUe', 2),
(4, 'MajorBob', 'bob@kanto.test', '$2y$10$dN8AW3vl2/a.GIv0qSC3/e5Ty6KBJaPXvBwrhHe1UjswayHp6V0ga', 2),
(5, 'Erika', 'erika@kanto.test', '$2y$10$x4sMobt1VT0nuJdrRoHUEOTmwa2DWcz8R1IT/.GU/Q3VU33U73Qtm', 2),
(6, 'Koga', 'koga@kanto.test', '$2y$10$Ujg4GGcscOWysF4Xza2DGO.yn2mhtE3jQ2VkLIic4Dg93MrAg10Aq', 2),
(7, 'Morgane', 'morgane@kanto.test', '$2y$10$/i6p/Mk7EPTwue9XsvlYB.5Ca8D/3EHfn14yCZAlR53hYptV28MHK', 2),
(8, 'Auguste', 'auguste@kanto.test', '$2y$10$Un50OiWFJWV4TbnQavBGrez8PpLzpsFxxJrPOGREeMDE0/GJNS8B2', 2),
(9, 'Giovanni', 'giovanni@kanto.test', '$2y$10$NDLc4Zics4TS5HmH27n9Z.yMEF5.MTojpz/XR2SPiGQTrWLFlxQ8i', 2),
(10, 'Peter', 'peter@kanto.test', '$2y$10$nMU/oDPu6yad6My13y7TF.V95tTUyQuY/cDaHz8.LZQNgCJYcWghG', 2),
(11, 'Sacha', 'sacha@kanto.test', '$2y$10$zVQKDN/eoZa1GdY7baguzOGREwbW33EPQVOenNREMx.aVlJLQ3bSG', 1),
(12, 'Régis', 'regis@kanto.test', '$2y$10$7txzv0ivxZoecCHuQL/RtuU6t9nJaigMTUvTt8fAEjCqP3bqIrKfG', 1),
(13, 'Joëlle', 'joelle@kanto.test', '$2y$10$pOULkFqVxIBGuwVWHsT62euL1vBvbxFST61P0X7e8G.QEprvfI6Ti', 1),
(14, 'Jessie', 'jessie@kanto.test', '$2y$10$XRhjVQaKnsOTk0JQ6Ks0T.ERk7fM6Bo.hdd9nrmmPcaRbidNYn53G', 1),
(15, 'James', 'james@kanto.test', '$2y$10$o3hn.by8Xa.9t.0hLfSfWeIrsUXl3OAFsYNmSmVpypL3CfLymQkjm', 1);

-- Les catégories sont les 18 types.
INSERT INTO categorie (id, nom) VALUES
(1, 'Normal'),
(2, 'Feu'),
(3, 'Eau'),
(4, 'Plante'),
(5, 'Électrik'),
(6, 'Glace'),
(7, 'Combat'),
(8, 'Poison'),
(9, 'Sol'),
(10, 'Vol'),
(11, 'Psy'),
(12, 'Insecte'),
(13, 'Roche'),
(14, 'Spectre'),
(15, 'Dragon'),
(16, 'Ténèbres'),
(17, 'Acier'),
(18, 'Fée');

-- Les 151 Pokémon de la première génération, avec leur numéro de Pokédex.
INSERT INTO pokemon (id, nom) VALUES
(1, 'Bulbizarre'), (2, 'Herbizarre'), (3, 'Florizarre'), (4, 'Salamèche'), (5, 'Reptincel'),
(6, 'Dracaufeu'), (7, 'Carapuce'), (8, 'Carabaffe'), (9, 'Tortank'), (10, 'Chenipan'),
(11, 'Chrysacier'), (12, 'Papilusion'), (13, 'Aspicot'), (14, 'Coconfort'), (15, 'Dardargnan'),
(16, 'Roucool'), (17, 'Roucoups'), (18, 'Roucarnage'), (19, 'Rattata'), (20, 'Rattatac'),
(21, 'Piafabec'), (22, 'Rapasdepic'), (23, 'Abo'), (24, 'Arbok'), (25, 'Pikachu'),
(26, 'Raichu'), (27, 'Sabelette'), (28, 'Sablaireau'), (29, 'Nidoran♀'), (30, 'Nidorina'),
(31, 'Nidoqueen'), (32, 'Nidoran♂'), (33, 'Nidorino'), (34, 'Nidoking'), (35, 'Mélofée'),
(36, 'Mélodelfe'), (37, 'Goupix'), (38, 'Feunard'), (39, 'Rondoudou'), (40, 'Grodoudou'),
(41, 'Nosferapti'), (42, 'Nosferalto'), (43, 'Mystherbe'), (44, 'Ortide'), (45, 'Rafflesia'),
(46, 'Paras'), (47, 'Parasect'), (48, 'Mimitoss'), (49, 'Aéromite'), (50, 'Taupiqueur'),
(51, 'Triopikeur'), (52, 'Miaouss'), (53, 'Persian'), (54, 'Psykokwak'), (55, 'Akwakwak'),
(56, 'Férosinge'), (57, 'Colossinge'), (58, 'Caninos'), (59, 'Arcanin'), (60, 'Ptitard'),
(61, 'Têtarte'), (62, 'Tartard'), (63, 'Abra'), (64, 'Kadabra'), (65, 'Alakazam'),
(66, 'Machoc'), (67, 'Machopeur'), (68, 'Mackogneur'), (69, 'Chétiflor'), (70, 'Boustiflor'),
(71, 'Empiflor'), (72, 'Tentacool'), (73, 'Tentacruel'), (74, 'Racaillou'), (75, 'Gravalanch'),
(76, 'Grolem'), (77, 'Ponyta'), (78, 'Galopa'), (79, 'Ramoloss'), (80, 'Flagadoss'),
(81, 'Magnéti'), (82, 'Magnéton'), (83, 'Canarticho'), (84, 'Doduo'), (85, 'Dodrio'),
(86, 'Otaria'), (87, 'Lamantine'), (88, 'Tadmorv'), (89, 'Grotadmorv'), (90, 'Kokiyas'),
(91, 'Crustabri'), (92, 'Fantominus'), (93, 'Spectrum'), (94, 'Ectoplasma'), (95, 'Onix'),
(96, 'Soporifik'), (97, 'Hypnomade'), (98, 'Krabby'), (99, 'Krabboss'), (100, 'Voltorbe'),
(101, 'Électrode'), (102, 'Noeunoeuf'), (103, 'Noadkoko'), (104, 'Osselait'), (105, 'Ossatueur'),
(106, 'Kicklee'), (107, 'Tygnon'), (108, 'Excelangue'), (109, 'Smogo'), (110, 'Smogogo'),
(111, 'Rhinocorne'), (112, 'Rhinoféros'), (113, 'Leveinard'), (114, 'Saquedeneu'), (115, 'Kangourex'),
(116, 'Hypotrempe'), (117, 'Hypocéan'), (118, 'Poissirène'), (119, 'Poissoroy'), (120, 'Stari'),
(121, 'Staross'), (122, 'M. Mime'), (123, 'Insécateur'), (124, 'Lippoutou'), (125, 'Élektek'),
(126, 'Magmar'), (127, 'Scarabrute'), (128, 'Tauros'), (129, 'Magicarpe'), (130, 'Léviator'),
(131, 'Lokhlass'), (132, 'Métamorph'), (133, 'Évoli'), (134, 'Aquali'), (135, 'Voltali'),
(136, 'Pyroli'), (137, 'Porygon'), (138, 'Amonita'), (139, 'Amonistar'), (140, 'Kabuto'),
(141, 'Kabutops'), (142, 'Ptéra'), (143, 'Ronflex'), (144, 'Artikodin'), (145, 'Électhor'),
(146, 'Sulfura'), (147, 'Minidraco'), (148, 'Draco'), (149, 'Dracolosse'), (150, 'Mewtwo'),
(151, 'Mew');

-- statut : 0 masquée, 1 publiée, 2 épinglée
INSERT INTO critique (id, id_user, id_pokemon, note, statut, date_creation, titre, contenu) VALUES
-- Évoli, par ProfChen
(1, 1, 133, 5, 2, '2026-11-16 09:12:00',
'Huit évolutions, aucune mauvaise',
'On me demande souvent quel Pokémon offrir à un enfant qui débute. Je réponds Évoli, puis je pose une question : qu''est-ce que tu aimes ? Avec une pierre, il devient Aquali, Voltali ou Pyroli. Les cinq autres évolutions demandent de l''affection, un lieu précis ou un peu de patience.

Ses statistiques de départ sont modestes, et il faut le savoir avant de l''envoyer contre un champion d''arène. J''avais donné le mien à mon petit-fils, qui l''a oublié au labo. Je m''en suis occupé trois ans et il dort encore sur mes dossiers.'),

-- Dracaufeu, par Auguste
(2, 8, 6, 4, 2, '2026-11-17 18:40:00',
'Le roi du ciel a peur des cailloux',
'J''élève des Pokémon Feu sur une île volcanique, alors je parle en connaissance de cause. Dracaufeu est rapide, il frappe fort en Attaque Spéciale, et quand il ouvre les ailes dans une salle, tout le monde recule.

Son problème, c''est la roche. Feu et Vol y sont tous les deux sensibles, donc il prend quatre fois les dégâts. Un Piège de Roc posé par l''adversaire lui retire la moitié de ses points de vie à chaque entrée sur le terrain.

Et non, il n''est pas de type Dragon. Regardez les deux étiquettes en haut de la carte. Je garde la cinquième Poké Ball pour le jour où il saura esquiver un caillou.'),

-- Onix, par Pierre
(3, 2, 95, 4, 1, '2026-11-18 08:30:00',
'Presque neuf mètres de roche, l''attaque d''un Roucool',
'Onix est le premier Pokémon que je montre aux dresseurs qui entrent dans mon arène, et la moitié d''entre eux fait demi-tour. Sa Défense de base est de 160, les attaques physiques glissent dessus.

Il faut être honnête pour le reste : son Attaque est de 45, exactement comme Roucool, et une attaque Eau ou Plante lui inflige quatre fois les dégâts. Je l''envoie poser Piège de Roc et encaisser un tour ou deux, puis je passe la main. Aucun autre Pokémon ne remplit une arène comme lui.'),

-- Magicarpe, par Ondine
(4, 3, 129, 4, 2, '2026-11-19 20:05:00',
'Il ne sait rien faire, je l''adore',
'Dix en Attaque, vingt points de vie, et une capacité, Trempette, qui ne fait strictement rien. J''ai vu des dresseurs relâcher leur Magicarpe au bout d''une heure, puis pleurer devant un Léviator sauvage.

Il faut le porter jusqu''au niveau 20. Tu l''envoies en premier, tu le rappelles, tu recommences, et tu finis par connaître chaque écaille de ce poisson inutile. Le jour où il évolue, tu comprends pourquoi tu as tenu.

Je retire une Poké Ball parce que les dix-neuf premiers niveaux sont vraiment longs.'),

-- Racaillou, par Pierre
(5, 2, 74, 3, 1, '2026-11-20 12:15:00',
'Un bon début, sauf quand il pleut',
'Je le recommande aux débutants qui acceptent de perdre contre tout ce qui nage. Avec 100 en Défense dès le départ, il bloque les Roucool et les Rattata de la région sans effort.

Son vrai défaut est Destruction : les jeunes dresseurs l''utilisent pour rigoler, puis ils courent au Centre Pokémon. Le mien s''est fait ramasser deux fois par des randonneurs qui le prenaient pour une pierre. Depuis, il porte un ruban.'),

-- Staross, par Ondine
(6, 3, 121, 5, 1, '2026-11-21 17:22:00',
'Rapide, belle, et toujours un coup d''avance',
'Tout le monde attend un gros requin, et c''est une étoile de mer violette qui règle le combat. Avec 115 en Vitesse, Staross frappe presque toujours la première.

Elle apprend Surf, Psyko, Laser Glace et Tonnerre. Un adversaire qui envoie un type Plante ou Vol pour la contrer a déjà perdu. Elle supporte mal les attaques Électrik, alors je ne la laisse jamais face à un Raichu, quoi qu''en dise le Major Bob.'),

-- Psykokwak, par Ondine
(7, 3, 54, 2, 1, '2026-11-22 10:48:00',
'Il a mal à la tête, et maintenant moi aussi',
'Il sort de sa Poké Ball quand personne ne l''a appelé. Il nage comme une enclume, ce qui est un exploit pour un type Eau. En combat, il se tient la tête et me regarde comme si j''allais trouver la solution à sa place.

Et puis, une fois sur vingt, la migraine devient trop forte, ses yeux brillent, et il met tout le monde par terre avec une attaque Psy avant d''oublier ce qu''il vient de faire. Deux Poké Balls : une pour cette fois-là, une parce que je n''arrive pas à m''en séparer.'),

-- Chenipan, par Ondine
(8, 3, 10, 1, 1, '2026-11-23 15:02:00',
'C''est un insecte, la critique s''arrête là',
'Il est vert, il rampe et il a des antennes. On m''explique qu''il devient un très joli papillon dès le niveau 10, que je devrais lui laisser une chance, que ses ventouses sont inoffensives. J''ai écouté tous ces arguments, debout sur une chaise.

La note tient compte du fait que je n''ai pas pu finir l''observation.'),

-- Raichu, par MajorBob
(9, 4, 26, 4, 1, '2026-11-24 07:00:00',
'Faites évoluer vos Pikachu, soldats',
'Rompez les rangs et écoutez. Une Pierre Foudre, dix secondes, et votre Pikachu gagne 20 en Vitesse et 35 en Attaque. Mon Raichu a envoyé la moitié des dresseurs de Bourg Palette au Centre Pokémon de Carmin-sur-Mer, et il s''essuie les pattes en rentrant.

Son seul défaut est sa défense : un Triopikeur bien placé le met au tapis. Il est dans mon équipe depuis le premier jour et je n''ai jamais regretté la pierre.'),

-- Pikachu, par MajorBob
(10, 4, 25, 3, 1, '2026-11-25 07:05:00',
'Très mignon. Passons aux choses sérieuses',
'Le monde entier le connaît, alors je vais parler de ce que personne ne dit : 35 points de vie. Un Pikachu qui se fait toucher est un Pikachu qui rentre à l''infirmerie. Il est rapide, il apprend Tonnerre, et dans une équipe de débutant il rend de vrais services contre les types Eau et Vol.

J''en connais un qui fait exception. Il voyage sur l''épaule d''un gamin à casquette, et je n''ai toujours pas compris comment il a battu mon Raichu.'),

-- Pikachu, par ProfChen
(11, 1, 25, 5, 1, '2026-11-26 11:30:00',
'Il refuse d''entrer dans sa Poké Ball, et il a raison',
'Le premier jour, ce Pikachu a électrocuté son dresseur, un vélo et une partie de mon labo. Il refuse encore sa Poké Ball aujourd''hui.

Je lui mets cinq pour une raison scientifique : c''est le meilleur exemple que je connaisse de ce qu''un Pokémon peut faire quand il a choisi son humain. Les chiffres du Pokédex disent qu''il devrait perdre contre un Onix. Je les ai fait vérifier, ils sont justes, et il a quand même gagné.'),

-- Pikachu, par Ondine
(12, 3, 25, 3, 1, '2026-11-27 19:45:00',
'Il me doit un vélo',
'Je reconnais qu''il est courageux, attachant, et qu''il a sauvé la situation plus souvent que son dresseur. Mais un jour, un éclair est tombé sur mon vélo, et personne ne m''a jamais remboursée.

Côté combat, il est parfait contre mes propres Pokémon, ce qui n''arrange pas son dossier. Rapide, fragile, et redoutable sous la pluie parce que Fatal-Foudre ne rate plus sa cible. Je remonterai la note quand j''aurai un nouveau vélo.'),

-- Rafflesia, par Erika
(13, 5, 45, 5, 1, '2026-11-28 14:10:00',
'Le plus beau pollen de Céladopole',
'Ses pétales sont les plus grands du monde et il les porte avec beaucoup de dignité. Je l''utilise dans ma parfumerie comme dans mon arène. Son pollen endort en quelques secondes, ce qui laisse le temps de préparer une Danse Fleur.

Il craint le feu, la glace, le vol, les attaques Psy et les gens pressés. Un conseil d''entretien : aérez la pièce. J''ai rédigé cette critique en trois fois parce que je m''assoupissais.'),

-- Ronflex, par Erika
(14, 5, 143, 5, 1, '2026-11-29 15:30:00',
'Enfin quelqu''un qui prend la sieste au sérieux',
'Il mange quatre cents kilos de nourriture par jour, puis il s''allonge au milieu de la route 12. Les gens se fâchent, ils ont tort : un Pokémon qui a 160 points de vie et 110 en Attaque s''installe où il veut.

En combat, il encaisse, il utilise Repos, il se réveille en pleine forme et il écrase ce qui reste. Je l''ai réveillé une fois avec une Poké Flûte, pour voir. Il m''a regardée sans colère, avec une grande déception, et je ne recommencerai pas.'),

-- Ronflex, par Pierre
(15, 2, 143, 5, 1, '2026-11-30 19:00:00',
'J''ai dû agrandir la cuisine',
'Je cuisine pour mes Pokémon tous les jours, et Ronflex est le seul qui m''ait fait douter. Le premier soir, il a mangé le dîner, les réserves et le sac qui les contenait.

En combat, je n''ai rien à lui reprocher : 110 en Défense Spéciale, des points de vie à ne plus savoir qu''en faire, et un Plaquage qui règle les discussions. Avec 30 en Vitesse, il frappe presque toujours en dernier, et cela ne le dérange pas du tout. Achetez le riz par palette.'),

-- Saquedeneu, par Erika
(16, 5, 114, 3, 1, '2026-12-01 10:20:00',
'Personne ne sait ce qu''il y a sous les lianes',
'J''ai posé la question à des chercheurs, à des éleveurs et au Saquedeneu lui-même. Il a agité ses lianes et il est parti.

Sa Défense est solide, il pousse doucement tout ce qui l''entoure, et il manque de réponses contre le feu. S''il connaît Pouvoir Antique, il évolue en Bouldeneu et devient franchement impressionnant. Je lui mets trois en attendant, et je continue à chercher où sont ses oreilles.'),

-- Ectoplasma, par Koga
(17, 6, 94, 5, 1, '2026-12-02 23:50:00',
'Le sourire arrive avant lui',
'La température de la pièce baisse de cinq degrés, puis un sourire apparaît sur le mur. Mes élèves s''entraînent des années pour réussir cette entrée, lui la fait sans y penser.

Son Attaque Spéciale atteint 130, et les attaques Normal et Combat passent au travers. Il faut seulement se souvenir qu''il n''a plus Lévitation depuis la septième génération : les attaques Sol le touchent, et elles lui font très mal. Je le conseille aux dresseurs qui dorment avec la lumière allumée.'),

-- Ectoplasma, par Morgane
(18, 7, 94, 4, 1, '2026-12-03 00:15:00',
'Je l''avais vu venir',
'Je connaissais la fin du combat avant qu''il commence, et j''ai perdu quand même. Ses attaques Spectre traversent mes Pokémon Psy comme du papier. En retour, un Psyko bien placé le met K.O., parce que son type Poison y est sensible.

Tout se joue donc sur la vitesse, et avec 110, il frappe souvent le premier. Je retire une Poké Ball parce qu''il a passé la nuit à déplacer mes cuillères.'),

-- Grotadmorv, par Koga
(19, 6, 89, 4, 1, '2026-12-03 22:10:00',
'Grotadmorv d''Alola : les déchets, mais en couleurs',
'La forme de Kanto laisse une trace sur laquelle plus rien ne pousse. À Alola, on nourrit les Grotadmorv avec les ordures de l''île, et le résultat brille comme une flaque d''essence.

Cette forme est de type Poison et Ténèbres, d''où le classement de ma critique, et il ne lui reste qu''une faiblesse : le type Sol. Avec 105 points de vie et 105 en Attaque, il tient très longtemps face aux équipes Psy. Prévoyez une cape de rechange.'),

-- Alakazam, par Morgane
(20, 7, 65, 5, 1, '2026-12-04 13:13:00',
'Un QI de 5 000 et des os en porcelaine',
'Il se souvient de tout ce qu''il a vécu depuis sa naissance, y compris de la fois où vous avez hésité entre deux attaques. Avec 135 en Attaque Spéciale et 120 en Vitesse, il termine la plupart des combats avant que l''adversaire ait lu la description de Psyko.

Sa Défense est de 45 : un Rattata motivé peut lui faire mal. Kadabra n''évolue que par échange, il faut donc avoir au moins un ami. J''ai fait l''échange avec moi-même, à distance, mais cela demande de l''entraînement.'),

-- Mewtwo, par Morgane
(21, 7, 150, 4, 1, '2026-12-05 03:03:00',
'Le combattant parfait, et personne à qui parler',
'Quand on entre dans sa grotte, il sait que vous venez le capturer et il a déjà compté vos Poké Balls. Avec 154 en Attaque Spéciale et 130 en Vitesse, aucune stratégie classique ne tient.

J''ai lu ses pensées une fois. Il se demandait à quoi sert un Pokémon que l''on a fabriqué uniquement pour gagner. Je lui enlève une Poké Ball parce qu''il rend le reste de l''équipe inutile, et je ne crois pas que ce soit lui qui l''ait voulu.'),

-- M. Mime, par Morgane
(22, 7, 122, 2, 1, '2026-12-05 18:25:00',
'Il a construit un mur entre nous, au sens propre',
'J''apprécie le silence, nous aurions dû nous entendre. Protection et Mur Lumière sont excellents dans une équipe défensive, et ses 120 en Défense Spéciale lui permettent de les poser tranquillement.

Seulement, il mime aussi des portes fermées devant ma vraie porte, à trois heures du matin. Je l''ai prêté à une dame de Bourg Palette qui cherchait de l''aide pour le ménage. Elle en est ravie.'),

-- Arcanin, par Auguste
(23, 8, 59, 5, 1, '2026-12-06 09:40:00',
'Le Pokémon Légendaire qui accepte les caresses',
'Le Pokédex le range dans la catégorie « Pokémon Légendaire », et il a raison, même si on le croise surtout avec des agents de police. 110 en Attaque, 95 en Vitesse, et Vitesse Extrême pour finir un adversaire affaibli avant qu''il réagisse.

C''est mon partenaire pour les énigmes de l''arène : il attend la mauvaise réponse avec un enthousiasme un peu gênant. Comptez deux heures de brossage par semaine et un jardin qui ne craint pas les flammes.'),

-- Évoli, par Auguste
(24, 8, 133, 4, 1, '2026-12-07 16:00:00',
'Donnez-lui une Pierre Feu et on en reparle',
'Je n''ai rien contre les boules de poils. J''en ai vu défiler dans mon arène avec leur petit foulard et leur dresseur très fier. Tel quel, Évoli perd contre à peu près tout ce qui mord.

Avec une Pierre Feu, il devient Pyroli, il monte à 130 en Attaque, et je lui ouvre la porte moi-même. Je note donc le potentiel, et je retire une Poké Ball pour les poils sur le tapis.'),

-- Magnéton, par MajorBob
(25, 4, 82, 4, 1, '2026-12-08 07:10:00',
'Trois aimants qui marchent au pas',
'Voilà une recrue comme je les aime : ponctuelle, alignée, silencieuse. Les types Électrik et Acier lui donnent une longue liste de résistances et une immunité totale au Poison. Ses 120 en Attaque Spéciale surprennent ceux qui le prennent pour un objet.

Consigne de sécurité : une attaque Sol lui fait quatre fois les dégâts, on ne le déploie donc jamais face à un Triopikeur. Éloignez aussi vos clés, votre montre et la porte du garage.'),

-- Évoli, par Ondine
(26, 3, 133, 5, 1, '2026-12-08 11:11:00',
'Aquali, évidemment',
'Tout le monde discute de la meilleure évolution. Une Pierre Eau, et il gagne 75 points de vie avec une queue de sirène en prime.

En attendant, le petit Évoli suit les nageurs au bord de mon bassin. Il a peur de l''eau et il y va quand même. Cinq Poké Balls pour le courage. Celui d''Auguste finira en Pyroli, on ne peut pas sauver tout le monde.'),

-- Mackogneur, par Pierre
(27, 2, 68, 4, 1, '2026-12-09 18:18:00',
'Quatre bras, et il porte les courses',
'En combat, il enchaîne les coups sans laisser respirer. Le soir, il m''aide à remettre en place les rochers de l''arène. Avec 130 en Attaque, il tape presque trois fois plus fort que mon Onix.

Grâce au talent Annule Garde, ses attaques ne ratent plus jamais. Celles des autres non plus, il faut y penser avant de l''envoyer contre un type Psy. Il casse environ une tasse par jour.'),

-- Persian, par Giovanni
(28, 9, 53, 5, 1, '2026-12-09 21:00:00',
'Discret, élégant, il ne pose pas de questions',
'Un chef d''entreprise a besoin d''un Pokémon qui sache s''asseoir sur un bureau et regarder les gens jusqu''à ce qu''ils avouent. Persian fait cela mieux que personne.

Il est rapide, 115 en Vitesse, et son attaque Jackpot rapporte un peu d''argent à chaque combat, ce qui n''est jamais à négliger. Il griffe les canapés et les employés en retard. Je n''ai aucun défaut à signaler, et je vous conseille de ne pas en chercher.'),

-- Nidoking, par Giovanni
(29, 9, 34, 4, 1, '2026-12-10 21:30:00',
'Un couteau suisse avec une corne',
'On me parle toujours des Pokémon rares. Les affaires se gagnent avec des Pokémon fiables. Nidoking apprend à peu près tout : Séisme, Laser Glace, Tonnerre, Lance-Flammes, Surf. L''adversaire ne sait jamais ce qui arrive. Moi non plus certains jours, mais je ne le montre pas.

Il craint l''eau, la glace, le sol et les attaques Psy. Une Pierre Lune suffit pour l''obtenir à partir de Nidorino, inutile d''aller cambrioler le Casino de Céladopole.'),

-- Magicarpe, par Giovanni
(30, 9, 129, 1, 1, '2026-12-10 22:05:00',
'Investissement déconseillé',
'On m''en a vendu un cinq cents Pokédollars au pied du Mont Sélénite. Le vendeur parlait d''une affaire exceptionnelle. Il ne combat pas, il ne vole rien, il éclabousse mes chaussures.

J''ai demandé un remboursement. Le vendeur avait disparu, et mes employés ne l''ont toujours pas retrouvé. J''apprends que cette chose devient Léviator si on travaille assez. Je n''ai pas bâti mon entreprise en travaillant.'),

-- Léviator, par Ondine
(31, 3, 130, 4, 1, '2026-12-11 17:40:00',
'Ancien Magicarpe, très rancunier',
'J''en ai eu peur pendant des années, et je trouve encore que c''est une réaction saine. Avec 125 en Attaque, une seule Danse Draco suffit souvent à terminer le combat.

Son point faible est spectaculaire : une attaque Électrik lui fait quatre fois les dégâts, et le Major Bob me le rappelle à chaque réunion. Un Léviator contrarié peut rester fâché un mois entier. Le mien s''est calmé le jour où j''ai arrêté de crier.'),

-- Pikachu, par Giovanni
(32, 9, 25, 5, 0, '2026-12-11 23:59:00',
'Recherche Pikachu précis, forte récompense',
'Celui qui voyage avec un dresseur à casquette, originaire de Bourg Palette. Puissance anormale pour son espèce.

Toute personne qui sait où il dort ce soir peut se présenter à l''arène de Jadielle, porte de derrière. Paiement en liquide.'),

-- Dracolosse, par Peter
(33, 10, 149, 5, 1, '2026-12-12 10:00:00',
'Le tour du monde en seize heures',
'Il fait le tour de la Terre en seize heures et il s''arrête en route pour sauver les marins en difficulté. Je n''ai jamais rencontré un Pokémon aussi fort et aussi poli.

Il a 134 en Attaque, et le talent Multiécaille divise par deux les dégâts du premier coup quand il est en pleine forme. Le type Glace lui fait quatre fois les dégâts, alors on évite les vacances aux Îles Écume. Il faut de la patience : Draco n''évolue qu''au niveau 55.'),

-- Dracaufeu, par Peter
(34, 10, 6, 5, 1, '2026-12-12 10:45:00',
'Je ne comprends pas pourquoi il n''est pas Dragon',
'Il a des ailes, il crache du feu, il fait partie du groupe d''œufs Dragon, et je l''accepte donc dans mon équipe malgré les remarques du Pokédex. En Méga-Dracaufeu X, la question est réglée : il devient Feu et Dragon.

Sous sa forme habituelle, il reste un des meilleurs attaquants spéciaux de Kanto, à condition de lui éviter les rochers. Le mien vole devant, Dracolosse râle derrière.'),

-- Dracaufeu, par Pierre
(35, 2, 6, 3, 1, '2026-12-13 08:20:00',
'Merci pour les victoires faciles',
'Beaucoup de dresseurs choisissent Salamèche, traversent la forêt, puis arrivent devant mon arène de type Roche. Je les vois réfléchir et je leur prépare un thé.

Une fois évolué, Dracaufeu est magnifique, je ne dis pas le contraire. Mais un Éboulement suffit, et je n''ai même pas besoin de mon meilleur Pokémon. Trois Poké Balls, avec une pensée pour ceux qui ont recommencé la partie.'),

-- Artikodin, par ProfChen
(36, 1, 144, 4, 1, '2026-12-13 14:00:00',
'Observé une fois, de loin, avec trois pulls',
'Il apparaît aux voyageurs perdus dans les montagnes, juste avant le blizzard. J''ai passé deux hivers aux Îles Écume pour remplir une page du Pokédex.

Ses plumes laissent une traînée de givre et sa Défense Spéciale atteint 125. Comme Dracaufeu, il prend quatre fois les dégâts des attaques Roche. Je ne mets pas cinq car mon appareil photo a gelé avant que je puisse faire le point.'),

-- Métamorph, par Koga
(37, 6, 132, 4, 1, '2026-12-13 22:22:00',
'Le seul ninja plus discret que moi',
'Il copie l''adversaire, ses attaques et même sa façon de se tenir. Il rate seulement la transformation s''il se met à rire, ce qui arrive plus souvent qu''on ne le pense.

Avec 48 partout, il ne vaut pas grand-chose tout seul et devient redoutable dès que quelqu''un d''autre l''est. J''en utilise un pour garder l''arène pendant que je dors. Deux visiteurs sont repartis avec un badge qui n''en était pas un.'),

-- Insécateur, par Koga
(38, 6, 123, 4, 1, '2026-12-14 06:30:00',
'Des lames propres et aucun bavardage',
'Il coupe un bambou en deux avant que le vent ait tourné. 110 en Attaque, 105 en Vitesse, et une patience que mes élèves devraient copier.

Il faut le protéger du feu et surtout des pierres, qui lui infligent quatre fois les dégâts. Échangé avec une Peau Métal, il devient Cizayox et perd en vitesse ce qu''il gagne en solidité. Je préfère le garder ainsi, pour le bruit que l''on n''entend pas.'),

-- Mew, par ProfChen
(39, 1, 151, 5, 1, '2026-12-14 09:30:00',
'Je n''y croyais pas non plus',
'Pendant des années, des dresseurs m''ont juré qu''il se cachait sous un camion à Carmin-sur-Mer. J''ai fait déplacer le camion, il n''y est pas.

Ses six statistiques sont à 100, et il peut apprendre presque toutes les capacités que l''on enseigne à un Pokémon. Chaque combat est donc une surprise, même pour son dresseur. Je l''ai aperçu une seule fois au-dessus du labo. Je n''ai pas pris de photo, j''étais trop occupé à lui faire signe.'),

-- Mélofée, par Erika
(40, 5, 35, 4, 1, '2026-12-14 16:45:00',
'Elle danse mieux que mes élèves',
'Les soirs de pleine lune, au Mont Sélénite, des dizaines de Mélofée se réunissent pour danser. J''y suis allée avec une couverture et un thermos.

En combat, son type Fée la protège des attaques Dragon, et elle apprend Métronome, qui déclenche une capacité au hasard : j''ai vu la mienne se faire exploser devant un Rattata. Une Pierre Lune la transforme en Mélodelfe, plus solide et beaucoup plus timide. Je garde la mienne comme ça.');

-- Types choisis par les auteurs (un ou deux par critique).
INSERT INTO critique_categorie (id_critique, id_categorie) VALUES
(1, 1),  -- Évoli : Normal
(2, 2), (2, 10),  -- Dracaufeu : Feu, Vol
(3, 13), (3, 9),  -- Onix : Roche, Sol
(4, 3),  -- Magicarpe : Eau
(5, 13), (5, 9),  -- Racaillou : Roche, Sol
(6, 3), (6, 11),  -- Staross : Eau, Psy
(7, 3),  -- Psykokwak : Eau
(8, 12),  -- Chenipan : Insecte
(9, 5),  -- Raichu : Électrik
(10, 5),  -- Pikachu : Électrik
(11, 5),  -- Pikachu : Électrik
(12, 5),  -- Pikachu : Électrik
(13, 4), (13, 8),  -- Rafflesia : Plante, Poison
(14, 1),  -- Ronflex : Normal
(15, 1),  -- Ronflex : Normal
(16, 4),  -- Saquedeneu : Plante
(17, 14), (17, 8),  -- Ectoplasma : Spectre, Poison
(18, 14), (18, 8),  -- Ectoplasma : Spectre, Poison
(19, 8), (19, 16),  -- Grotadmorv : Poison, Ténèbres
(20, 11),  -- Alakazam : Psy
(21, 11),  -- Mewtwo : Psy
(22, 11), (22, 18),  -- M. Mime : Psy, Fée
(23, 2),  -- Arcanin : Feu
(24, 1),  -- Évoli : Normal
(25, 5), (25, 17),  -- Magnéton : Électrik, Acier
(26, 1),  -- Évoli : Normal
(27, 7),  -- Mackogneur : Combat
(28, 1),  -- Persian : Normal
(29, 8), (29, 9),  -- Nidoking : Poison, Sol
(30, 3),  -- Magicarpe : Eau
(31, 3), (31, 10),  -- Léviator : Eau, Vol
(32, 5),  -- Pikachu : Électrik
(33, 15), (33, 10),  -- Dracolosse : Dragon, Vol
(34, 2), (34, 10),  -- Dracaufeu : Feu, Vol
(35, 2), (35, 10),  -- Dracaufeu : Feu, Vol
(36, 6), (36, 10),  -- Artikodin : Glace, Vol
(37, 1),  -- Métamorph : Normal
(38, 12), (38, 10),  -- Insécateur : Insecte, Vol
(39, 11),  -- Mew : Psy
(40, 18);  -- Mélofée : Fée

INSERT INTO `like` (id_user, id_critique) VALUES
(3, 1), (5, 1), (8, 1), (10, 1), (11, 1), (12, 1), (13, 1), (14, 1),
(1, 2), (2, 2), (3, 2), (5, 2), (7, 2), (10, 2), (11, 2), (12, 2), (13, 2), (15, 2),
(1, 3), (3, 3), (9, 3), (11, 3), (13, 3),
(1, 4), (2, 4), (5, 4), (6, 4), (8, 4), (10, 4), (11, 4), (12, 4), (13, 4), (14, 4), (15, 4),
(5, 5), (11, 5), (13, 5),
(1, 6), (5, 6), (7, 6), (11, 6), (12, 6), (13, 6),
(2, 7), (7, 7), (11, 7), (12, 7), (13, 7), (14, 7), (15, 7),
(2, 8), (4, 8), (5, 8), (8, 8), (10, 8), (11, 8), (12, 8), (13, 8), (15, 8),
(2, 9), (8, 9), (9, 9), (12, 9),
(3, 10), (8, 10), (12, 10),
(2, 11), (5, 11), (7, 11), (10, 11), (11, 11), (13, 11),
(2, 12), (12, 12), (13, 12), (15, 12),
(1, 13), (6, 13), (13, 13),
(1, 14), (2, 14), (7, 14), (10, 14), (11, 14), (13, 14), (15, 14),
(3, 15), (5, 15), (11, 15), (13, 15),
(6, 16), (15, 16),
(7, 17), (9, 17), (11, 17), (14, 17), (15, 17),
(6, 18), (11, 18), (12, 18),
(9, 19), (14, 19), (15, 19),
(1, 20), (6, 20), (12, 20), (13, 20),
(1, 21), (9, 21), (10, 21), (11, 21), (12, 21), (13, 21),
(2, 22), (3, 22), (11, 22), (13, 22), (15, 22),
(1, 23), (3, 23), (5, 23), (11, 23), (13, 23),
(1, 24), (4, 24),
(6, 25), (8, 25),
(5, 26), (11, 26), (12, 26), (13, 26),
(3, 27), (4, 27), (13, 27),
(14, 28), (15, 28),
(4, 29), (12, 29), (14, 29), (15, 29),
(3, 30), (11, 30), (12, 30), (14, 30), (15, 30),
(4, 31), (10, 31), (11, 31), (12, 31),
(14, 32), (15, 32),
(1, 33), (3, 33), (8, 33), (11, 33), (12, 33), (13, 33),
(8, 34), (11, 34), (12, 34), (15, 34),
(3, 35), (12, 35),
(5, 36), (10, 36), (11, 36),
(7, 37), (13, 37), (14, 37), (15, 37),
(10, 38), (12, 38),
(5, 39), (7, 39), (10, 39), (11, 39), (13, 39),
(3, 40), (7, 40), (13, 40);
