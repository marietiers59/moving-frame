import Alpine from 'alpinejs';
import lecteurAudio from './lecteur-audio';
import placementOeuvres from './placement-oeuvres';

export const assets = import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

document.addEventListener('submit', async (e) => {
    const form = e.target.closest('#avis form');
    if (!form) return;

    e.preventDefault();

    const reponse = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form, e.submitter),
    });

    const page = new DOMParser().parseFromString(await reponse.text(), 'text/html');
    const nouveau = page.getElementById('avis');

    if (reponse.ok && nouveau) {
        document.getElementById('avis').replaceWith(nouveau);
    } else {
        location.reload();
    }
});
// Alpine.js (imposé par le sujet) : composants réutilisables dans les vues Blade.
Alpine.data('lecteurAudio', lecteurAudio);
Alpine.data('placementOeuvres', placementOeuvres);
window.Alpine = Alpine;
Alpine.start();
