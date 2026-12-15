<?php

function trouver_user(int $id): ?array
{
    $user = requete('SELECT id, pseudo, email, role FROM user WHERE id = ?', [$id])->fetch();
    return $user ?: null;
}

// La seule fonction qui lit le mot de passe haché : il ne sert qu'à la connexion.
function trouver_user_par_email(string $email): ?array
{
    $user = requete('SELECT id, pseudo, password FROM user WHERE email = ?', [$email])->fetch();
    return $user ?: null;
}

// Renvoie les erreurs rangées par champ. Tableau vide : tout est bon.
function valider_inscription(string $pseudo, string $email, string $password, string $confirmation): array
{
    $erreurs = [];

    if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 20) {
        $erreurs['pseudo'] = 'Le pseudo doit faire entre 3 et 20 caractères.';
    } elseif (!preg_match('/^[\p{L}\p{N}_-]+$/u', $pseudo)) {
        $erreurs['pseudo'] = 'Le pseudo accepte les lettres, les chiffres, le tiret et le tiret bas.';
    } elseif (requete('SELECT 1 FROM user WHERE pseudo = ?', [$pseudo])->fetch()) {
        $erreurs['pseudo'] = 'Ce pseudo est déjà pris.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erreurs['email'] = "Cette adresse email n'est pas valide.";
    } elseif (trouver_user_par_email($email)) {
        $erreurs['email'] = 'Un compte existe déjà avec cet email.';
    }

    // bcrypt ignore tout ce qui dépasse 72 octets : mieux vaut le dire que couper en silence.
    if (mb_strlen($password) < 8) {
        $erreurs['password'] = 'Le mot de passe doit faire au moins 8 caractères.';
    } elseif (strlen($password) > 72) {
        $erreurs['password'] = 'Le mot de passe ne peut pas dépasser 72 caractères.';
    }

    if ($confirmation !== $password) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
    }

    return $erreurs;
}

// Le rôle n'est pas un paramètre : tout nouveau compte est un simple utilisateur.
function creer_user(string $pseudo, string $email, string $password): int
{
    requete(
        'INSERT INTO user (pseudo, email, password, role) VALUES (?, ?, ?, ?)',
        [$pseudo, $email, password_hash($password, PASSWORD_DEFAULT), ROLE_UTILISATEUR]
    );
    return (int) db()->lastInsertId();
}

function lister_users(): array
{
    return requete(
        'SELECT u.id, u.pseudo, u.email, u.role,
                (SELECT COUNT(*) FROM critique c WHERE c.id_user = u.id) AS nb_critiques
         FROM user u
         ORDER BY u.role DESC, u.pseudo'
    )->fetchAll();
}

function changer_role(int $id, int $role): void
{
    requete('UPDATE user SET role = ? WHERE id = ?', [$role, $id]);
}

// Ses critiques et ses likes partent avec lui (ON DELETE CASCADE dans la base).
function supprimer_user(int $id): void
{
    requete('DELETE FROM user WHERE id = ?', [$id]);
}
