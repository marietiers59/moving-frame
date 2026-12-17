// Quand on aime une œuvre, des gouttes de peinture aux couleurs de la charte jaillissent du cœur.
// Délégation sur le document : marche pour la fiche de la visite et pour la page de l'œuvre.
const COULEURS = ['#77BB68', '#1295E5', '#64266F', '#323A83'];

function eclabousser(bouton) {
    const r = bouton.getBoundingClientRect();
    const x = r.left + r.width / 2;
    const y = r.top + r.height / 2;
    // Dans la fiche de la visite (<dialog>, au premier plan), les gouttes doivent être dedans pour passer devant
    const parent = bouton.closest('dialog') || document.body;

    for (let i = 0; i < 14; i++) {
        const angle = (i / 14) * 2 * Math.PI + Math.random() * 0.4;
        const distance = 40 + Math.random() * 45;
        const taille = 7 + Math.random() * 8;
        const goutte = document.createElement('span');
        goutte.setAttribute('aria-hidden', 'true');
        Object.assign(goutte.style, {
            position: 'fixed', left: `${x}px`, top: `${y}px`, zIndex: 1000,
            width: `${taille}px`, height: `${taille}px`, marginLeft: `${-taille / 2}px`, marginTop: `${-taille / 2}px`,
            background: COULEURS[i % COULEURS.length],
            borderRadius: '50% 0 50% 50%', // goutte pointue vers l'extérieur
            pointerEvents: 'none',
        });
        parent.append(goutte);

        const dx = Math.cos(angle) * distance;
        const dy = Math.sin(angle) * distance;
        const rotation = `${(angle * 180) / Math.PI + 45}deg`;
        goutte.animate([
            { transform: `translate(0, 0) rotate(${rotation}) scale(.3)`, opacity: 1 },
            { transform: `translate(${dx}px, ${dy}px) rotate(${rotation}) scale(1)`, opacity: 1, offset: 0.55 },
            { transform: `translate(${dx * 1.1}px, ${dy + 28}px) rotate(${rotation}) scale(.6)`, opacity: 0 },
        ], { duration: 750, easing: 'cubic-bezier(.2, .8, .3, 1)' }).finished.then(() => goutte.remove());
    }

    bouton.querySelector('i')?.animate(
        [{ transform: 'scale(1)' }, { transform: 'scale(1.6)' }, { transform: 'scale(.9)' }, { transform: 'scale(1)' }],
        { duration: 450, easing: 'ease-out' },
    );
}

document.addEventListener('click', (e) => {
    const bouton = e.target.closest('.coeur-bouton, .visite-modale-coeur');
    // Seulement quand on ajoute un « J'aime », pas quand on le retire ni pour « J'aime pas »
    if (!bouton || bouton.getAttribute('aria-label') !== "J'aime" || bouton.getAttribute('aria-pressed') === 'true') return;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    eclabousser(bouton);
});
