export function creer(balise, classe = '', texte = '') {
    const element = document.createElement(balise);
    element.className = classe;
    element.textContent = texte;
    return element;
}

const menu = document.querySelector('#menu');
const boutonMenu = document.querySelector('.bouton-menu');

function ouvrirMenu(ouvert) {
    menu.classList.toggle('ouvert', ouvert);
    boutonMenu.setAttribute('aria-expanded', ouvert);
}

boutonMenu.addEventListener('click', () => {
    ouvrirMenu(!menu.classList.contains('ouvert'));
});

document.addEventListener('keydown', (evenement) => {
    if (evenement.key === 'Escape' && menu.classList.contains('ouvert')) {
        ouvrirMenu(false);
        boutonMenu.focus();
    }
});

for (const image of document.images) {
    image.classList.toggle('absente', image.complete && image.naturalWidth === 0);
}

document.addEventListener('error', surveillerImage, true);
document.addEventListener('load', surveillerImage, true);

function surveillerImage(evenement) {
    if (evenement.target.matches('img')) {
        evenement.target.classList.toggle('absente', evenement.type === 'error');
    }
}

const notification = creer('div', 'notification');
notification.setAttribute('role', 'alert');
notification.hidden = true;
document.body.append(notification);

export function notifier(message, lien = null) {
    const depart = document.activeElement;
    const texte = creer('p', '', message);
    const fermer = creer('button', 'bouton bouton-second', 'Fermer');

    if (lien) {
        const a = creer('a', '', lien.texte);
        a.href = lien.adresse;
        texte.append(' ', a);
    }
    fermer.addEventListener('click', () => {
        notification.hidden = true;
        depart.focus();
    });

    notification.replaceChildren(texte, fermer);
    notification.hidden = false;
}

// Envoi formulaires

document.addEventListener('submit', (evenement) => {
    const formulaire = evenement.target;

    if (formulaire.dataset.confirmer) {
        evenement.preventDefault();
        demanderConfirmation(formulaire, evenement.submitter);
    } else if (formulaire.dataset.envoye) {
        evenement.preventDefault();
    } else {
        formulaire.dataset.envoye = 'oui';
        setTimeout(() => delete formulaire.dataset.envoye, 3000);
    }
});

function demanderConfirmation(formulaire, bouton) {
    const fenetre = creer('dialog');
    const question = creer('p', '', formulaire.dataset.confirmer);
    const choix = creer('div');
    const oui = creer('button', 'bouton', bouton.textContent);
    const non = creer('button', 'bouton bouton-second', 'Annuler');

    question.id = 'question';
    fenetre.setAttribute('aria-labelledby', 'question');
    non.autofocus = true;

    oui.addEventListener('click', () => {
        fenetre.close();
        delete formulaire.dataset.confirmer;
        formulaire.requestSubmit(bouton);
    });
    non.addEventListener('click', () => fenetre.close());
    fenetre.addEventListener('close', () => fenetre.remove());

    choix.append(oui, non);
    fenetre.append(question, choix);
    document.body.append(fenetre);
    fenetre.showModal();
}
