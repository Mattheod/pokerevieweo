// Publier ou modifier une critique : aperçu de la carte, deux types au plus, compteur.
import { creer } from './commun.js';

const formulaire = document.querySelector('#formulaire-critique');
const { id_pokemon: pokemon, titre, contenu } = formulaire.elements;
const cases = [...formulaire.querySelectorAll('[name="types[]"]')];

const apercu = document.querySelector('#apercu');
const carte = apercu.querySelector('.carte');
const image = creer('img');
const compteur = creer('p', 'compteur');

// Après une erreur de saisie, le texte n'est pas encore enregistré non plus.
let modifie = document.querySelector('.champ-erreur') !== null;

image.alt = '';
apercu.querySelector('.types').before(image);
contenu.after(compteur);
apercu.hidden = false;
mettreAJour();

formulaire.addEventListener('input', () => {
    modifie = true;
    mettreAJour();
});

formulaire.addEventListener('submit', () => {
    modifie = false;
});

// Fermer la page en cours d'écriture : le navigateur demande confirmation.
window.addEventListener('beforeunload', (evenement) => {
    if (modifie) {
        evenement.preventDefault();
    }
});

function mettreAJour() {
    afficherPokemon();
    afficherTypes();
    afficherNote();
    afficherTexte();
}

function afficherPokemon() {
    const numero = pokemon.value;
    const nom = pokemon.selectedOptions[0].dataset.nom;

    carte.querySelector('.carte-nom').textContent = nom ?? 'Ton Pokémon';
    carte.querySelector('.carte-numero').textContent = numero ? `N° ${numero.padStart(3, '0')}` : '';

    // data-image contient l'adresse de l'image numéro 0, qui sert de modèle.
    const adresse = apercu.dataset.image.replace('0.png', `${numero}.png`);
    image.hidden = numero === '';
    if (numero && image.src !== adresse) {
        image.src = adresse;
    }
}

function afficherTypes() {
    const choisies = cases.filter((c) => c.checked);

    // Deux types choisis : les autres cases se bloquent.
    for (const c of cases) {
        c.disabled = choisies.length >= 2 && !c.checked;
    }

    const [premier, second] = choisies.map((c) => c.dataset.type);
    const embleme = premier ? `assets/img/types.svg#${premier}` : '#';
    carte.querySelector('.carte-embleme use').setAttribute('href', embleme);

    carte.className = 'carte';
    if (premier) {
        carte.classList.add(`type-${premier}`);
    }
    if (second) {
        carte.classList.add(`second-${second}`);
    }

    // L'étiquette de l'aperçu reprend l'icône et le nom de la case cochée.
    const etiquettes = choisies.map((c) => {
        const etiquette = creer('li', `type type-${c.dataset.type}`);
        etiquette.append(...c.nextElementSibling.cloneNode(true).childNodes);
        return etiquette;
    });
    carte.querySelector('.types').replaceChildren(...etiquettes);
}

function afficherNote() {
    const note = Number(formulaire.elements.note.value);
    const balles = [1, 2, 3, 4, 5].map((n) => creer('span', n <= note ? 'ball' : 'ball ball-vide'));
    carte.querySelector('.note').replaceChildren(...balles);
}

function afficherTexte() {
    const texte = contenu.value.trim();

    carte.querySelector('.carte-titre').textContent = titre.value.trim() || 'Ton titre';
    carte.querySelector('.carte-extrait').textContent = extrait(texte, 120) || 'Le début de ton texte.';

    // [...texte] compte un emoji pour un seul caractère, comme mb_strlen() en PHP.
    const longueur = [...texte].length;
    const manque = contenu.minLength - longueur;
    compteur.textContent = manque > 0
        ? `Encore ${manque} caractère${manque > 1 ? 's' : ''}`
        : `${longueur} caractères sur ${contenu.maxLength}`;
}

// Coupe entre deux mots, comme la fonction PHP du même nom.
function extrait(texte, longueur) {
    if (texte.length <= longueur) {
        return texte;
    }
    const debut = texte.slice(0, longueur).replaceAll('\n', ' ');
    const espace = debut.lastIndexOf(' ');
    return `${debut.slice(0, espace > 0 ? espace : longueur).replace(/[ ,;:.]+$/, '')}…`;
}
