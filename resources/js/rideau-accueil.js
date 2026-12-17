import { CLE_ARRIVEE, DUREE_RIDEAU, attendre, couleurTicket, rideau } from './rideau';

// Accueil : « Visiter les salles » et les tickets ferment le rideau avant d'ouvrir la salle,
// qui le rouvre à son arrivée (rouvrirArrivee dans visite-salle.js).
document.addEventListener('click', async (e) => {
    const lien = e.target.closest('.accueil .salle-ticket, .accueil .btn-salles');
    // Un lien vers un autre site (target="_blank") s'ouvre normalement, sans rideau
    if (!lien || lien.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) return;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    e.preventDefault();

    const ticket = lien.classList.contains('salle-ticket');
    const couleur = couleurTicket(ticket ? lien : document.querySelector('.accueil .salle-ticket'));
    const r = rideau(couleur, ticket ? lien.querySelector('img').alt : '');
    r.getBoundingClientRect();
    r.classList.add('rideau--ferme');

    sessionStorage.setItem(CLE_ARRIVEE, couleur);
    await attendre(DUREE_RIDEAU);
    location.href = lien.href;
});

// Retour arrière vers l'accueil : la page restaurée depuis le cache ne doit pas garder le rideau fermé
addEventListener('pageshow', (e) => {
    if (e.persisted) document.querySelectorAll('.rideau').forEach((r) => r.remove());
});
