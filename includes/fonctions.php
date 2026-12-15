<?php

function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function get(string $champ): string
{
    $valeur = $_GET[$champ] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Les navigateurs envoient \r\n pour un retour à la ligne : on garde \n, comme en JavaScript.
function post(string $champ): string
{
    $valeur = $_POST[$champ] ?? '';
    return is_string($valeur) ? trim(str_replace("\r\n", "\n", $valeur)) : '';
}

// Sans trim() : dans un mot de passe, un espace au début ou à la fin compte.
function post_brut(string $champ): string
{
    $valeur = $_POST[$champ] ?? '';
    return is_string($valeur) ? $valeur : '';
}

// « 12 » donne 12. Tout ce qui n'est pas un nombre entier donne 0.
function entier($valeur): int
{
    return (int) filter_var($valeur, FILTER_VALIDATE_INT);
}

function est_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function rediriger(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// Message gardé en session pour être affiché après une redirection.
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function messages_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function afficher(string $vue, array $donnees = []): void
{
    $moi = utilisateur();
    $flashs = messages_flash();
    extract($donnees);

    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . '/../views/' . $vue . '.php';
    require __DIR__ . '/../views/layout/footer.php';
}

function erreur(int $code, string $message = ''): void
{
    $pages = [
        400 => ['Demande incomplète', "Le site n'a pas compris cette demande."],
        403 => ['Accès réservé', "Ton compte n'a pas accès à cette page."],
        404 => ['Page introuvable', "Cette page n'existe pas, ou n'existe plus."],
    ];
    [$titre, $messageParDefaut] = $pages[$code];

    http_response_code($code);
    afficher('erreur', [
        'titre' => $titre,
        'code' => $code,
        'message' => $message ?: $messageParDefaut,
    ]);
    exit;
}

function date_fr(string $date): string
{
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
        'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $temps = strtotime($date);

    return date('j', $temps) . ' ' . $mois[date('n', $temps) - 1] . ' ' . date('Y', $temps);
}

// Coupe entre deux mots.
function extrait(string $texte, int $longueur): string
{
    $texte = str_replace("\n", ' ', $texte);
    if (mb_strlen($texte) <= $longueur) {
        return $texte;
    }
    $debut = mb_substr($texte, 0, $longueur);
    return rtrim(mb_substr($debut, 0, mb_strrpos($debut, ' ') ?: $longueur), ' ,;:.') . '…';
}

// « Électrik » devient « electrik » : nom de classe CSS et d'icône.
function slug(string $nom): string
{
    return strtr(mb_strtolower($nom), ['é' => 'e', 'è' => 'e']);
}

function numero_pokedex(int $numero): string
{
    return 'N° ' . str_pad((string) $numero, 3, '0', STR_PAD_LEFT);
}

function image_pokemon(int $numero): string
{
    return 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/'
        . $numero . '.png';
}

// Message sous un champ de formulaire. Le lecteur d'écran le lit avec le champ (aria-describedby).
function erreur_champ(array $erreurs, string $champ): string
{
    if (!isset($erreurs[$champ])) {
        return '';
    }
    return '<p class="champ-erreur" id="erreur-' . $champ . '">' . e($erreurs[$champ]) . '</p>';
}

function attributs_erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? ' aria-invalid="true" aria-describedby="erreur-' . $champ . '"' : '';
}

// 4.6667 devient « 4,7 » et 5.0000 devient « 5 ».
function moyenne_fr($moyenne): string
{
    return str_replace(',0', '', number_format((float) $moyenne, 1, ',', ''));
}

function pluriel(int $nombre, string $mot): string
{
    return $nombre . ' ' . $mot . ($nombre > 1 ? 's' : '');
}

function repondre_json(int $code, array $donnees): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

// Petit dessin en pixels, celui des premiers jeux.
function sprite_pokemon(int $numero): string
{
    return 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/' . $numero . '.png';
}
