import { creer } from './commun.js';

const champ = document.querySelector('#filtre-tableau');
const lignes = document.querySelectorAll('[data-recherche]');

function simplifier(texte) {
    return texte.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase().trim();
}

if (champ) {
    const bilan = creer('p', 'aide');
    bilan.setAttribute('role', 'status');
    champ.after(bilan);
    champ.parentElement.hidden = false;

    champ.addEventListener('input', () => {
        const recherche = simplifier(champ.value);
        let trouvees = 0;

        for (const ligne of lignes) {
            ligne.hidden = !simplifier(ligne.dataset.recherche).includes(recherche);
            trouvees += ligne.hidden ? 0 : 1;
        }

        if (recherche === '') {
            bilan.textContent = '';
        } else if (trouvees === 0) {
            bilan.textContent = 'Aucune ligne ne correspond.';
        } else {
            bilan.textContent = `${trouvees} sur ${lignes.length}`;
        }
    });
}
