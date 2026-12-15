// Une critique épinglée est une carte brillante : le reflet suit la souris.
const sourisEtMouvement = matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)');

if (sourisEtMouvement.matches) {
    for (const carte of document.querySelectorAll('.une .carte')) {
        carte.addEventListener('pointermove', (evenement) => {
            const cadre = carte.getBoundingClientRect();
            const x = (evenement.clientX - cadre.left) / cadre.width * 100;
            const y = (evenement.clientY - cadre.top) / cadre.height * 100;

            // Le CSS lit ces deux variables pour placer le reflet.
            carte.style.setProperty('--x', `${x}%`);
            carte.style.setProperty('--y', `${y}%`);
        });
    }
}
