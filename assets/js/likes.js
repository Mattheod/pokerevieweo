// Like en AJAX : le serveur enregistre, puis la page affiche sa réponse sans se recharger.
import { notifier } from './commun.js';

const jeton = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// Un seul écouteur pour toute la page : il marche aussi pour les cartes ajoutées par filtres.js.
document.addEventListener('click', (evenement) => {
    const bouton = evenement.target.closest('button[data-like]');

    if (bouton && !bouton.hasAttribute('aria-busy')) {
        liker(bouton);
    }
});

async function liker(bouton) {
    const id = bouton.dataset.like;
    bouton.setAttribute('aria-busy', 'true');

    try {
        const reponse = await fetch('ajax_like.php', {
            method: 'POST',
            body: new URLSearchParams({ id_critique: id, csrf: jeton }),
        });
        const donnees = await reponse.json();

        if (reponse.ok) {
            afficherLike(id, donnees.like, donnees.nb);
        } else if (reponse.status === 401) {
            notifier(donnees.erreur, { texte: 'Se connecter', adresse: `connexion.php?critique=${id}` });
        } else {
            notifier(donnees.erreur);
        }
    } catch {
        notifier("Ton like n'a pas été enregistré. Vérifie ta connexion, puis réessaie.");
    }

    bouton.removeAttribute('aria-busy');
}

// La même critique peut être à la une et dans la liste : on met à jour tous ses boutons.
function afficherLike(id, like, nombre) {
    for (const bouton of document.querySelectorAll(`button[data-like="${id}"]`)) {
        bouton.setAttribute('aria-pressed', like);
        bouton.querySelector('[data-nb-likes]').textContent = nombre;
    }
}
