// Page d'entrée (#55) : le logo animé occupe tout l'écran (dessiné sur la toile, quitte à rogner les marges).
// Il ne se joue que quand la fenêtre est active et se fige sur sa dernière image. 1,5 s plus tard, un vortex
// au centre de l'écran s'ouvre en spirale et dévoile l'accueil, chargé derrière pendant la lecture.

const PAUSE_FIN = 1500; // durée de l'image figée avant le vortex, en millisecondes
const DUREE_VORTEX = 1200;
const LARGEUR_CALCUL = 960; // le vortex est calculé à cette largeur puis agrandi à l'écran

const fenetreActive = () => document.visibilityState === 'visible' && document.hasFocus();
const mouvementReduit = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
const adoucir = (x) => x * x * (3 - 2 * x);

function videoPossible(video) {
    if (mouvementReduit() || navigator.connection?.saveData) return false;
    return Boolean(video?.canPlayType) && (video.canPlayType('video/webm; codecs=av01.0.05M.10') !== ''
        || video.canPlayType('video/mp4') !== '');
}

// Dessine la source sur tout le contexte sans la déformer : les bords qui dépassent sont rognés.
function couvrir(ctx, source) {
    const { width: l, height: h } = ctx.canvas;
    const ls = source.videoWidth || source.naturalWidth;
    const hs = source.videoHeight || source.naturalHeight;
    if (!ls || !hs) return;
    const k = Math.max(l / ls, h / hs);
    ctx.drawImage(source, (l - ls * k) / 2, (h - hs * k) / 2, ls * k, hs * k);
}

// Prépare le calcul du vortex : l'image de départ en petit, et pour chaque pixel sa distance et son angle au centre.
function preparerVortex(source, l, h) {
    const lc = Math.min(LARGEUR_CALCUL, l);
    const hc = Math.round((lc * h) / l);
    const petit = document.createElement('canvas');
    petit.width = lc;
    petit.height = hc;
    const ctx = petit.getContext('2d', { willReadFrequently: true });
    couvrir(ctx, source);

    const n = lc * hc;
    const rayon = new Float32Array(n);
    const angle = new Float32Array(n);
    for (let y = 0, i = 0; y < hc; y++) {
        for (let x = 0; x < lc; x++, i++) {
            rayon[i] = Math.hypot(x - lc / 2, y - hc / 2);
            angle[i] = Math.atan2(y - hc / 2, x - lc / 2);
        }
    }
    return {
        petit, ctx, lc, hc, rayon, angle,
        depart: ctx.getImageData(0, 0, lc, hc).data,
        image: ctx.createImageData(lc, hc),
        diagonale: Math.hypot(lc, hc) / 2,
    };
}

// Une image du vortex, p de 0 à 1 : l'image s'enroule autour du centre et s'écarte,
// et un trou au bord diffus et spiralé s'ouvre du centre vers les bords.
function dessinerVortex(ctx, v, p) {
    const { lc, hc, rayon, angle, depart, diagonale: D } = v;
    const sortie = v.image.data;
    const e = adoucir(p);
    const cx = lc / 2;
    const cy = hc / 2;
    const flou = 0.16 * D;

    for (let i = 0; i < rayon.length; i++) {
        const r = rayon[i];
        const phi = angle[i];
        const bord = e * 1.35 * D + 0.1 * D * Math.sin(2 * (phi - 3 * Math.PI * e) + (6 * r) / D) - 0.15 * D;
        const opacite = Math.min(1, Math.max(0, (r - bord + flou) / (2 * flou)));
        const o = i * 4;
        if (opacite === 0) {
            sortie[o + 3] = 0;
            continue;
        }
        const torsion = e * 3.5 * Math.PI * Math.exp(-r / (0.6 * D));
        const rs = r * (1 - 0.35 * e);
        const a = phi - torsion;
        const sx = Math.min(lc - 1, Math.max(0, Math.round(cx + rs * Math.cos(a))));
        const sy = Math.min(hc - 1, Math.max(0, Math.round(cy + rs * Math.sin(a))));
        const s = (sy * lc + sx) * 4;
        sortie[o] = depart[s];
        sortie[o + 1] = depart[s + 1];
        sortie[o + 2] = depart[s + 2];
        sortie[o + 3] = 255 * opacite;
    }
    v.ctx.putImageData(v.image, 0, 0);

    const { width: l, height: h } = ctx.canvas;
    ctx.clearRect(0, 0, l, h);
    ctx.drawImage(v.petit, 0, 0, l, h);
}

export default () => ({
    video: false, // vrai : la vidéo est dessinée en plein écran ; faux : l'image fixe
    fini: false,
    vortex: false,
    minuteur: null,
    precharge: false,

    init() {
        const video = this.$refs.video;
        if (!videoPossible(video)) return this.versImage();

        this.video = true;
        this.redimensionner();
        window.addEventListener('resize', () => this.redimensionner());

        video.addEventListener('loadeddata', () => this.peindre());
        video.addEventListener('play', () => this.suivreLecture());
        video.addEventListener('canplaythrough', () => this.precharger(), { once: true });
        video.preload = 'auto';
        video.load();

        const suivre = () => this.suivreFenetre();
        document.addEventListener('visibilitychange', suivre);
        window.addEventListener('focus', suivre);
        window.addEventListener('blur', suivre);
        suivre();
    },

    redimensionner() {
        if (this.vortex) return;
        const toile = this.$refs.toile;
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        toile.width = window.innerWidth * ratio;
        toile.height = window.innerHeight * ratio;
        if (this.video) this.peindre();
    },

    // Recopie l'image courante de la vidéo sur la toile, qui couvre toute la page.
    peindre() {
        if (!this.vortex) couvrir(this.$refs.toile.getContext('2d'), this.$refs.video);
    },

    suivreLecture() {
        const video = this.$refs.video;
        const suivante = () => {
            this.peindre();
            if (!video.paused && !video.ended) attendre();
        };
        const attendre = () => (video.requestVideoFrameCallback
            ? video.requestVideoFrameCallback(suivante)
            : requestAnimationFrame(suivante));
        attendre();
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

    // Pendant la lecture, l'accueil se charge dans le cadre caché (il servira de fond au vortex),
    // et le navigateur télécharge la visite des salles. Les vidéos des œuvres seulement sur une connexion rapide.
    precharger() {
        if (this.precharge) return;
        this.precharge = true;
        const { accueil, pages = [], fichiers = [], videos = [] } = JSON.parse(this.$refs.toile.parentElement.dataset.prechargement || '{}');
        if (!accueil) return;

        if (this.video && !mouvementReduit()) this.$refs.accueil.src = accueil;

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
        const urls = [...pages, ...(lente ? [] : [...fichiers, ...videos])];
        for (const url of urls) {
            const lien = document.createElement('link');
            lien.rel = 'prefetch';
            lien.href = url;
            document.head.append(lien);
        }
    },

    versImage() {
        this.video = false;
        this.precharger();
        this.finir();
    },

    finir() {
        if (this.fini) return;
        this.fini = true;
        this.peindre();
        this.$nextTick(() => this.$refs.entrer.focus({ preventScroll: true }));
        // Le vortex suit la vidéo plein écran ; avec l'image fixe, le visiteur entre avec le lien.
        if (this.video) this.minuteur = setTimeout(() => this.lancerVortex(), PAUSE_FIN);
    },

    // Un clic pendant la lecture va à la dernière image ; sur l'image figée, il lance le vortex.
    cliquer() {
        if (this.fini) return this.entrer();
        const video = this.$refs.video;
        if (video.duration) video.currentTime = video.duration;
        video.pause();
        video.addEventListener('seeked', () => this.peindre(), { once: true });
        this.finir();
    },

    entrer() {
        if (!this.video) return location.assign(this.$refs.entrer.href);
        this.lancerVortex();
    },

    lancerVortex() {
        if (this.vortex) return;
        clearTimeout(this.minuteur);
        this.precharger();
        const video = this.$refs.video;
        video.pause();

        const toile = this.$refs.toile;
        const accueil = this.$refs.entrer.href;
        let v;
        try {
            v = preparerVortex(video, toile.width, toile.height);
        } catch {
            // Image illisible (vidéo d'une autre origine sans en-têtes CORS) : on va à l'accueil sans vortex.
            return location.assign(accueil);
        }
        const cadre = this.$refs.accueil;
        cadre.width = window.innerWidth;
        cadre.height = window.innerHeight;
        this.vortex = true; // affiche l'accueil sous la toile, à la place de la scène

        const debut = performance.now();
        const image = (maintenant) => {
            const p = Math.min(1, (maintenant - debut) / DUREE_VORTEX);
            try {
                dessinerVortex(toile.getContext('2d'), v, p);
            } catch {
                return location.assign(accueil);
            }
            if (p < 1) return requestAnimationFrame(image);
            location.assign(accueil);
        };
        requestAnimationFrame(image);
    },
});
