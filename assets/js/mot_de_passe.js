// Connexion et inscription : voir ce qu'on tape, et savoir tout de suite si ça convient.
import { creer } from './commun.js';

const champs = [...document.querySelectorAll('input[type="password"]')];
const [motDePasse, confirmation] = champs;
const bouton = creer('button', 'lien', 'Afficher le mot de passe');

bouton.type = 'button';
motDePasse.after(bouton);

function montrer(visible) {
    for (const champ of champs) {
        champ.type = visible ? 'text' : 'password';
    }
    bouton.textContent = visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe';
}

bouton.addEventListener('click', () => montrer(motDePasse.type === 'password'));

// Un champ resté en clair pourrait être retenu par la saisie automatique du navigateur.
motDePasse.form.addEventListener('submit', () => montrer(false));

// La page de connexion n'a pas de confirmation : la suite ne concerne que l'inscription.
if (confirmation) {
    const aideLongueur = creer('p', 'aide');
    const aideConfirmation = creer('p', 'aide');
    aideConfirmation.setAttribute('role', 'status');
    bouton.before(aideLongueur);
    confirmation.after(aideConfirmation);

    motDePasse.form.addEventListener('input', () => {
        const manque = motDePasse.minLength - motDePasse.value.length;
        const aComparer = confirmation.value.length >= motDePasse.value.length && confirmation.value !== '';

        aideLongueur.textContent = motDePasse.value !== '' && manque > 0
            ? `Encore ${manque} caractère${manque > 1 ? 's' : ''}`
            : '';
        aideConfirmation.textContent = aComparer && confirmation.value !== motDePasse.value
            ? 'Les deux mots de passe sont différents.'
            : '';
    });
}
