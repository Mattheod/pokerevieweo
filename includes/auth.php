<?php

const ROLE_UTILISATEUR = 1;
const ROLE_CRITIQUE = 2;
const ROLE_ADMIN = 3;

const NOMS_ROLES = [
    ROLE_UTILISATEUR => 'Utilisateur',
    ROLE_CRITIQUE => 'Critique',
    ROLE_ADMIN => 'Administrateur',
];

function connecter(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['id_user'] = $id;
}

function deconnecter(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function utilisateur(): ?array
{
    static $utilisateur = null;

    if ($utilisateur === null && isset($_SESSION['id_user'])) {
        $utilisateur = trouver_user($_SESSION['id_user']);
    }
    return $utilisateur;
}

function est_connecte(): bool
{
    return utilisateur() !== null;
}

function a_le_role(int $role): bool
{
    return est_connecte() && utilisateur()['role'] >= $role;
}

function exiger_role(int $role): void
{
    if (!est_connecte()) {
        if (!est_post()) {
            $_SESSION['retour'] = basename($_SERVER['SCRIPT_NAME']) . '?' . ($_SERVER['QUERY_STRING'] ?? '');
        }
        flash('info', 'Connecte-toi pour ouvrir cette page.');
        rediriger('connexion.php');
    }
    if (!a_le_role($role)) {
        erreur(403);
    }
}

function page_retour(): string
{
    $page = $_SESSION['retour'] ?? 'index.php';
    unset($_SESSION['retour']);
    return $page;
}

function peut_gerer(array $critique): bool
{
    return a_le_role(ROLE_ADMIN)
        || (a_le_role(ROLE_CRITIQUE) && $critique['id_user'] === utilisateur()['id']);
}

function jeton_csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function champ_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jeton_csrf() . '">';
}

function csrf_valide(): bool
{
    return hash_equals(jeton_csrf(), post('csrf'));
}

function verifier_csrf(): void
{
    if (!csrf_valide()) {
        erreur(403, 'Ce formulaire a expiré. Recharge la page et recommence.');
    }
}
