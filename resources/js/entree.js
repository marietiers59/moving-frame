// Page d'entrée : au clic, le logo s'anime et quatre coups de pinceau colorient la page.

// Début de chaque coup, en fraction de la durée de l'animation : à recaler sur la vidéo.
const DEBUTS = [0.14, 0.34, 0.54, 0.76];
const DUREE_COUP = 0.19;
// Moment où le bleu nuit passe derrière le logo, qui devient blanc.
const LOGO_BLANC = 0.84;
const DUREE_SANS_VIDEO = 4500;

// Les quatre coups : couleur de la charte, départ, point de contrôle, arrivée, épaisseur.
function tracerCoups(l, h) {
    const bande = h * 0.46;
    const nuit = Math.min(l * 1.3, Math.max(l * 0.62, 640));
    return [
        ['#77BB68', [-0.3 * l, 0.22 * h], [0.5 * l, 0.02 * h], [1.3 * l, 0.17 * h], bande],
        ['#1295E5', [1.3 * l, 0.46 * h], [0.5 * l, 0.62 * h], [-0.3 * l, 0.48 * h], bande],
        ['#64266F', [-0.3 * l, 0.88 * h], [0.5 * l, 0.72 * h], [1.3 * l, 0.86 * h], bande],
        ['#323A83', [0.5 * l, -0.35 * h], [0.56 * l, 0.5 * h], [0.48 * l, 1.35 * h], nuit],
    ].map(([couleur, a, c, b, epaisseur]) => ({ couleur, a, c, b, poils: poils(epaisseur) }));
}

// Un coup de pinceau = des dizaines de poils parallèles, chacun avec son retard.
function poils(epaisseur) {
    const n = Math.ceil(epaisseur / 5);
    return Array.from({ length: n }, (_, i) => ({
        ecart: (i / (n - 1) - 0.5) * epaisseur,
        largeur: 7 + Math.random() * 7,
        retard: Math.random() * 0.22 + Math.abs(i / (n - 1) - 0.5) * 0.25,
        teinte: Math.random() * 0.22 - 0.11,
        fait: 0,
    }));
}

function peindre(ctx, coup, avancement) {
    const { a, b, c } = coup;
    for (const poil of coup.poils) {
        const jusqua = Math.min(1, Math.max(0, avancement * 1.35 - poil.retard));
        if (jusqua <= poil.fait) continue;

        ctx.beginPath();
        const pas = Math.ceil((jusqua - poil.fait) * 40);
        for (let k = 0; k <= pas; k++) {
            const u = poil.fait + (jusqua - poil.fait) * (k / pas);
            const v = 1 - u;
            const dx = v * (c[0] - a[0]) + u * (b[0] - c[0]);
            const dy = v * (c[1] - a[1]) + u * (b[1] - c[1]);
            const d = Math.hypot(dx, dy);
            ctx.lineTo(
                v * v * a[0] + 2 * v * u * c[0] + u * u * b[0] - (dy / d) * poil.ecart,
                v * v * a[1] + 2 * v * u * c[1] + u * u * b[1] + (dx / d) * poil.ecart,
            );
        }
        ctx.lineCap = 'round';
        ctx.lineWidth = poil.largeur;
        ctx.strokeStyle = coup.couleur;
        ctx.stroke();
        // Voile clair ou foncé par-dessus : c'est ce qui donne la texture de peinture.
        ctx.strokeStyle = poil.teinte > 0 ? `rgb(255 255 255 / ${poil.teinte})` : `rgb(0 0 0 / ${-poil.teinte})`;
        ctx.stroke();
        poil.fait = jusqua;
    }
}

const adoucir = (x) => (x < 0.5 ? 4 * x ** 3 : 1 - (2 - 2 * x) ** 3 / 2);

export default () => ({
    etat: 'attente', // attente, peinture, fini
    blanc: false,
    t: 0,
    coups: [],

    init() {
        this.redimensionner();
    },

    redimensionner() {
        const toile = this.$refs.toile;
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        toile.width = window.innerWidth * ratio;
        toile.height = window.innerHeight * ratio;
        toile.getContext('2d').setTransform(ratio, 0, 0, ratio, 0, 0);
        this.coups = tracerCoups(window.innerWidth, window.innerHeight);
        this.dessiner(this.t);
    },

    dessiner(t) {
        this.t = t;
        this.blanc = t >= LOGO_BLANC;
        const ctx = this.$refs.toile.getContext('2d');
        this.coups.forEach((coup, i) => {
            const x = (t - DEBUTS[i]) / DUREE_COUP;
            if (x > 0) peindre(ctx, coup, adoucir(Math.min(1, x)));
        });
    },

    lancer() {
        if (this.etat !== 'attente') return;
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return this.finir();

        this.etat = 'peinture';
        const video = this.$refs.video;
        video?.play().catch(() => {});
        const debut = performance.now();

        const image = (maintenant) => {
            if (this.etat !== 'peinture') return;
            // Avec la vidéo on suit sa tête de lecture ; si elle ne part pas, on suit l'horloge.
            const t = video && video.currentTime > 0 && video.duration
                ? (video.ended ? 1 : video.currentTime / video.duration)
                : (maintenant - debut) / DUREE_SANS_VIDEO;
            if (t >= 1) return this.finir();
            this.dessiner(t);
            requestAnimationFrame(image);
        };
        requestAnimationFrame(image);
    },

    finir() {
        this.etat = 'fini';
        this.$refs.video?.pause();
        this.dessiner(1);
        this.$nextTick(() => this.$refs.entrer.focus());
    },
});
