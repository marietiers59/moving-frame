// Carrousel des résultats de recherche d'œuvres.
// Fonctionne sans JS (défilement horizontal + snap) ; le JS ajoute flèches et points.
document.querySelectorAll('[data-carrousel]').forEach((carrousel) => {
    const liste = carrousel.querySelector('.recherche-oeuvres__liste');
    const prec = carrousel.querySelector('[data-carrousel-prec]');
    const suiv = carrousel.querySelector('[data-carrousel-suiv]');
    const points = carrousel.parentElement.querySelector('.carrousel__points');
    if (!liste) return;

    const pas = () => {
        const carte = liste.querySelector('.carte-oeuvre');
        const gap = parseFloat(getComputedStyle(liste).columnGap) || 0;
        return carte ? carte.offsetWidth + gap : liste.clientWidth;
    };
    const nbPages = () => Math.max(1, Math.ceil((liste.scrollWidth - 1) / liste.clientWidth));
    const pageCourante = () => Math.round(liste.scrollLeft / liste.clientWidth);

    const construirePoints = () => {
        if (!points) return;
        points.innerHTML = '';
        const n = nbPages();
        points.hidden = n < 2;
        for (let i = 0; i < n; i++) {
            const li = document.createElement('li');
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'carrousel__point';
            b.setAttribute('aria-label', `Aller au groupe ${i + 1} sur ${n}`);
            b.addEventListener('click', () => liste.scrollTo({ left: i * liste.clientWidth }));
            li.appendChild(b);
            points.appendChild(li);
        }
    };

    // Effet coverflow : les cartes au centre du carrousel sont à taille pleine,
    // celles sur les côtés rétrécissent progressivement.
    const miseAEchelle = () => {
        const centre = liste.clientWidth / 2;
        const gap = parseFloat(getComputedStyle(liste).columnGap) || 0;
        liste.querySelectorAll('.carte-oeuvre').forEach((carte) => {
            const pas = carte.offsetWidth + gap;
            const milieu = carte.offsetLeft + carte.offsetWidth / 2 - liste.scrollLeft;
            const d = Math.abs(milieu - centre) / pas;
            const echelle = Math.min(1, Math.max(0.7, 1 - 0.2 * Math.max(0, d - 0.5)));
            carte.style.scale = echelle.toFixed(3);
        });
    };

    const maj = () => {
        miseAEchelle();
        const max = liste.scrollWidth - liste.clientWidth - 2;
        if (prec) prec.disabled = liste.scrollLeft <= 2;
        if (suiv) suiv.disabled = liste.scrollLeft >= max;
        if (points) {
            const p = pageCourante();
            points.querySelectorAll('.carrousel__point').forEach((b, i) => {
                b.setAttribute('aria-current', i === p ? 'true' : 'false');
            });
        }
    };

    prec?.addEventListener('click', () => liste.scrollBy({ left: -pas() }));
    suiv?.addEventListener('click', () => liste.scrollBy({ left: pas() }));
    liste.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') { e.preventDefault(); liste.scrollBy({ left: pas() }); }
        if (e.key === 'ArrowLeft')  { e.preventDefault(); liste.scrollBy({ left: -pas() }); }
    });
    liste.addEventListener('scroll', () => requestAnimationFrame(maj), { passive: true });
    window.addEventListener('resize', () => { construirePoints(); maj(); });

    construirePoints();
    maj();
});
