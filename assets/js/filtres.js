// Liste des critiques : recherche, filtres et pages sans recharger la page.
import { creer } from './commun.js';

const formulaire = document.querySelector('#filtres');
const resultats = document.querySelector('#resultats');
const annonce = document.querySelector('#annonce');

let minuteur;
let requete;

// Dans le champ de recherche, on attend une pause de 250 ms avant d'interroger le serveur.
formulaire.addEventListener('input', (evenement) => {
    clearTimeout(minuteur);
    minuteur = setTimeout(
        () => charger(lireFormulaire()),
        evenement.target.type === 'search' ? 250 : 0
    );
});

formulaire.addEventListener('submit', (evenement) => {
    evenement.preventDefault();
    clearTimeout(minuteur);
    charger(lireFormulaire());
});

// « Page suivante » et « Effacer les filtres » sont de vrais liens, refaits à chaque chargement.
resultats.addEventListener('click', async (evenement) => {
    const lien = evenement.target.closest('.pagination a, a[data-effacer]');

    // Ctrl + clic garde son sens : ouvrir dans un nouvel onglet.
    if (!lien || evenement.ctrlKey || evenement.metaKey || evenement.shiftKey) {
        return;
    }
    evenement.preventDefault();

    if (lien.hasAttribute('data-effacer')) {
        viderFormulaire();
    }
    await charger(new URL(lien.href).searchParams);
    resultats.focus({ preventScroll: true });
    resultats.scrollIntoView();
});

// Seuls les filtres utilisés vont dans l'adresse : index.php?q=mew&note=4
function lireFormulaire() {
    const parametres = new URLSearchParams(new FormData(formulaire));

    for (const nom of ['q', 'note', 'tri', 'type']) {
        if (parametres.get(nom).trim() === '') {
            parametres.delete(nom);
        }
    }
    if (parametres.get('tri') === 'recentes') {
        parametres.delete('tri');
    }
    return parametres;
}

function viderFormulaire() {
    const { q, note, tri, type } = formulaire.elements;
    q.value = '';
    note.value = '';
    tri.value = 'recentes';
    type.value = '';
}

// PHP renvoie les cartes déjà prêtes : un seul modèle de carte pour tout le site.
async function charger(parametres) {
    requete?.abort();
    requete = new AbortController();

    resultats.setAttribute('aria-busy', 'true');
    history.replaceState(null, '', parametres.toString() ? `index.php?${parametres}` : 'index.php');

    try {
        const reponse = await fetch(`ajax_critiques.php?${parametres}`, { signal: requete.signal });
        if (!reponse.ok) {
            throw new Error(`Réponse ${reponse.status}`);
        }
        resultats.innerHTML = await reponse.text();
        annoncer();
    } catch (erreur) {
        // Annulée par une recherche plus récente, qui s'occupe de la suite.
        if (erreur.name === 'AbortError') {
            return;
        }
        afficherPanne(parametres);
    }

    resultats.removeAttribute('aria-busy');
}

// Lu par les lecteurs d'écran : « 39 critiques, Page 2 sur 4 »
function annoncer() {
    const textes = [...resultats.querySelectorAll('.nombre, .pagination p')];
    annonce.textContent = textes.map((p) => p.textContent).join(', ');
}

function afficherPanne(parametres) {
    const message = "La liste n'a pas pu être chargée. Vérifie ta connexion, puis réessaie.";
    const bloc = creer('div', 'vide');
    const bouton = creer('button', 'bouton bouton-second', 'Réessayer');

    bouton.addEventListener('click', () => charger(parametres));
    bloc.append(creer('p', '', message), bouton);
    resultats.replaceChildren(bloc);
    annonce.textContent = message;
}
