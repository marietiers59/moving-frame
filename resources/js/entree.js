// Page d'entrée (#55) : le logo animé se joue quand la fenêtre est active et se fige sur sa
// dernière image. 1,5 s plus tard, l'image est aspirée dans un vortex qui s'efface, puis on va à l'accueil,
// préchargé pendant la lecture avec la visite des salles.

const PAUSE_FIN = 1500; // durée de l'image figée avant le vortex, en millisecondes
const DUREE_VORTEX = 1800;
const ANNEAUX = 40; // le vortex est dessiné en anneaux elliptiques qui tournent de plus en plus vite vers le centre
const TOURS = 2.2; // rotation du centre à la fin, en tours

const fenetreActive = () => document.visibilityState === 'visible' && document.hasFocus();
const mouvementReduit = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
const adoucir = (x) => x * x * (3 - 2 * x);

function videoPossible(video) {
    if (mouvementReduit() || navigator.connection?.saveData) return false;
    return Boolean(video?.canPlayType) && (video.canPlayType('video/webm; codecs=av01.0.05M.10') !== ''
        || video.canPlayType('video/mp4') !== '');
}

// Une image du vortex. p va de 0 (image intacte) à 1 (tout est aspiré et effacé).
function dessinerVortex(ctx, source, cadre, fond, p) {
    const { width: l, height: h } = ctx.canvas;
    const cx = cadre.x + cadre.l / 2;
    const cy = cadre.y + cadre.h / 2;
    const rayon = Math.hypot(cadre.l, cadre.h) / 2;
    const aplati = cadre.h / cadre.l; // ellipse du vortex : celle de l'image

    ctx.globalCompositeOperation = 'source-over';
    ctx.fillStyle = fond;
    ctx.fillRect(0, 0, l, h);

    // Calque du vortex, dessiné à part pour pouvoir lui donner un bord diffus.
    const calque = dessinerVortex.calque ??= document.createElement('canvas');
    calque.width = l;
    calque.height = h;
    const c = calque.getContext('2d');
    const echelle = 1 - 0.85 * p * p; // le vortex tourne d'abord sur place, puis se resserre

    for (let i = 0; i < ANNEAUX; i++) {
        const r = 1 - i / ANNEAUX; // de l'extérieur vers le centre
        const angle = p * TOURS * 2 * Math.PI * (1 - r) ** 1.6;
        c.save();
        c.beginPath();
        c.ellipse(cx, cy, rayon * r * echelle, rayon * r * echelle * aplati, 0, 0, 2 * Math.PI);
        c.clip();
        c.translate(cx, cy);
        c.rotate(angle);
        c.scale(echelle * (1 - 0.25 * p * r), echelle * (1 - 0.25 * p * r));
        c.drawImage(source, -cadre.l / 2, -cadre.h / 2, cadre.l, cadre.h);
        c.restore();
    }

    // Bord diffus : un dégradé elliptique qui se resserre et s'éteint.
    c.globalCompositeOperation = 'destination-in';
    c.save();
    c.translate(cx, cy);
    c.scale(1, aplati);
    const bord = Math.max(1, rayon * echelle * (1 - 0.6 * p));
    const degrade = c.createRadialGradient(0, 0, 0, 0, 0, bord);
    degrade.addColorStop(0, `rgb(0 0 0 / ${1 - p})`);
    degrade.addColorStop(Math.max(0.05, 0.75 - 0.6 * p), `rgb(0 0 0 / ${(1 - p) * 0.9})`);
    degrade.addColorStop(1, 'rgb(0 0 0 / 0)');
    c.fillStyle = degrade;
    c.fillRect(-l, -h / aplati, 2 * l, 2 * h / aplati);
    c.restore();

    ctx.drawImage(calque, 0, 0);
}

export default () => ({
    video: false, // vrai : la vidéo est affichée ; faux : l'image fixe
    fini: false,
    vortex: false,
    minuteur: null,
    precharge: false,

    init() {
        const video = this.$refs.video;
        if (!videoPossible(video)) return this.versImage();

        this.video = true;
        video.preload = 'auto';
        video.load();

        video.addEventListener('canplaythrough', () => this.precharger(), { once: true });

        const suivre = () => this.suivreFenetre();
        document.addEventListener('visibilitychange', suivre);
        window.addEventListener('focus', suivre);
        window.addEventListener('blur', suivre);
        suivre();
    },

    // La vidéo ne tourne que dans la fenêtre active : sinon elle attend ou se met en pause.
    suivreFenetre() {
        if (!this.video || this.fini) return;
        if (fenetreActive()) {
            this.$refs.video.play().catch(() => this.versImage());
        } else {
            this.$refs.video.pause();
        }
    },

    // Une fois la vidéo prête, le navigateur prépare l'accueil et la visite en arrière-plan :
    // rendu complet de l'accueil là où c'est possible (règles de spéculation), simple téléchargement ailleurs.
    // Les vidéos des œuvres ne sont préchargées que sur une connexion rapide.
    precharger() {
        if (this.precharge) return;
        this.precharge = true;
        const { accueil, pages = [], fichiers = [], videos = [] } = JSON.parse(this.$refs.toile.parentElement.dataset.prechargement || '{}');
        if (!accueil) return;

        if (HTMLScriptElement.supports?.('speculationrules')) {
            const regles = document.createElement('script');
            regles.type = 'speculationrules';
            regles.textContent = JSON.stringify({
                prerender: [{ source: 'list', urls: [accueil] }],
                prefetch: [{ source: 'list', urls: pages }],
            });
            document.head.append(regles);
        }

        const connexion = navigator.connection;
        const lente = connexion?.saveData || ['slow-2g', '2g', '3g'].includes(connexion?.effectiveType);
        const urls = [accueil, ...pages, ...(lente ? [] : [...fichiers, ...videos])];
        for (const url of urls) {
            const lien = document.createElement('link');
            lien.rel = 'prefetch';
            lien.href = url;
            document.head.append(lien);
        }
    },

    versImage() {
        this.precharger();
        this.video = false;
        this.finir();
    },

    finir() {
        if (this.fini) return;
        this.fini = true;
        this.$nextTick(() => this.$refs.entrer.focus({ preventScroll: true }));
        // Avec le mouvement réduit, pas de vortex : le visiteur entre avec le lien.
        if (!mouvementReduit()) this.minuteur = setTimeout(() => this.lancerVortex(), PAUSE_FIN);
    },

    // Un clic pendant la lecture va à la dernière image ; sur l'image figée, il lance le vortex.
    cliquer() {
        if (this.fini) return this.entrer();
        const video = this.$refs.video;
        if (video.duration) video.currentTime = video.duration;
        video.pause();
        this.finir();
    },

    entrer() {
        if (mouvementReduit()) return location.assign(this.$refs.entrer.href);
        this.lancerVortex();
    },

    lancerVortex() {
        if (this.vortex) return;
        this.vortex = true;
        clearTimeout(this.minuteur);
        this.$refs.video.pause();

        const toile = this.$refs.toile;
        const page = toile.parentElement; // la toile couvre toute la page d'entrée
        const zone = page.getBoundingClientRect();
        const scene = this.$refs.cadre.getBoundingClientRect();
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        toile.width = zone.width * ratio;
        toile.height = zone.height * ratio;
        const ctx = toile.getContext('2d');

        const source = this.video ? this.$refs.video : this.$refs.image;
        // L'image occupe le cadre sans être déformée (comme object-fit: contain).
        const ls = source.videoWidth || source.naturalWidth || 16;
        const hs = source.videoHeight || source.naturalHeight || 9;
        const k = Math.min(scene.width / ls, scene.height / hs) * ratio;
        const cadre = {
            l: ls * k,
            h: hs * k,
            x: (scene.left - zone.left) * ratio + (scene.width * ratio - ls * k) / 2,
            y: (scene.top - zone.top) * ratio + (scene.height * ratio - hs * k) / 2,
        };
        const couleur = getComputedStyle(page).backgroundColor;
        const fond = !couleur || couleur === 'transparent' || couleur.endsWith(', 0)') ? '#fff' : couleur;

        const debut = performance.now();
        const image = (maintenant) => {
            const p = Math.min(1, (maintenant - debut) / DUREE_VORTEX);
            dessinerVortex(ctx, source, cadre, fond, adoucir(p));
            if (p < 1) return requestAnimationFrame(image);
            location.assign(this.$refs.entrer.href);
        };
        requestAnimationFrame(image);
    },
});
