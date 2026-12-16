// Ticket #40 : lecteur audio personnalisé (Alpine.js), avec liste de lecture.
// Analogie : la balise <audio> est le moteur caché sous le capot ;
// ce composant est le tableau de bord (boutons, jauges) que l'on construit nous-mêmes.
// Aucun style ici : l'apparence est laissée aux classes CSS des MMI.

const PAS = 10;              // secondes sautées par un clic sur « reculer » / « avancer »
const DELAI_RAPIDE = 400;    // ms d'appui avant de passer en défilement rapide
const CADENCE_RAPIDE = 100;  // ms entre deux sauts en défilement rapide
const SAUT_RAPIDE = 2;       // secondes par saut rapide (≈ vitesse x20)

export default function lecteurAudio(pistes = [], debut = 0) {
    return {
        pistes,              // [{ src, titre, auteur }]
        index: debut,        // piste en cours (indice dans pistes)
        ordre: [],           // ordre de passage (mélangé si aléatoire)
        enLecture: false,
        duree: 0,
        position: 0,
        volume: 1,
        muet: false,
        aleatoire: false,
        repetition: false,
        rapide: false,       // vrai pendant un défilement rapide (appui long)
        minuteur: null,
        intervalle: null,

        init() {
            const audio = this.$refs.audio;
            this.ordre = this.pistes.map((_, i) => i);

            audio.addEventListener('loadedmetadata', () => { this.duree = audio.duration || 0; });
            audio.addEventListener('durationchange', () => { this.duree = audio.duration || 0; });
            audio.addEventListener('timeupdate', () => { this.position = audio.currentTime; });
            audio.addEventListener('play', () => { this.enLecture = true; });
            audio.addEventListener('pause', () => { this.enLecture = false; });
            audio.addEventListener('ended', () => this.finDePiste());
            audio.addEventListener('volumechange', () => { this.volume = audio.volume; this.muet = audio.muted; });

            this.charger(this.index, false);
        },

        get piste() {
            return this.pistes[this.index] ?? { src: '', titre: '', auteur: '' };
        },

        // Place de la piste en cours dans l'ordre de passage
        get rang() {
            return this.ordre.indexOf(this.index);
        },

        charger(i, lire = true) {
            const audio = this.$refs.audio;
            this.index = i;
            this.position = 0;
            this.duree = 0;
            audio.src = this.piste.src;
            audio.load();
            if (lire) audio.play();
        },

        // --- Lecture ---
        basculer() {
            const audio = this.$refs.audio;
            audio.paused ? audio.play() : audio.pause();
        },

        stop() {
            const audio = this.$refs.audio;
            audio.pause();
            audio.currentTime = 0;
        },

        // Redémarrer la piste depuis le début, sans changer l'état lecture/pause
        rembobiner() {
            this.$refs.audio.currentTime = 0;
        },

        // --- Navigation dans la liste ---
        suivant() {
            const prochain = this.rang + 1;
            if (prochain < this.ordre.length) return this.charger(this.ordre[prochain], this.enLecture);
            if (this.repetition) return this.charger(this.ordre[0], this.enLecture);
        },

        // Comme sur un baladeur : après 3 s, « précédent » revient au début de la piste
        precedent() {
            if (this.position > 3) return this.rembobiner();
            const avant = this.rang - 1;
            if (avant >= 0) return this.charger(this.ordre[avant], this.enLecture);
            if (this.repetition) return this.charger(this.ordre[this.ordre.length - 1], this.enLecture);
            this.rembobiner();
        },

        choisir(i) {
            this.charger(i, true);
        },

        finDePiste() {
            const dernier = this.rang === this.ordre.length - 1;
            if (!dernier) return this.charger(this.ordre[this.rang + 1], true);
            if (this.repetition) return this.charger(this.ordre[0], true);
            this.stop();
        },

        // --- Reculer / avancer : clic = pas de PAS secondes, appui long = défilement rapide ---
        decaler(secondes) {
            const audio = this.$refs.audio;
            audio.currentTime = Math.min(Math.max(audio.currentTime + secondes, 0), this.duree || 0);
        },

        appuyer(sens) {
            this.relacher();
            this.rapide = false;
            this.minuteur = setTimeout(() => {
                this.rapide = true;
                this.intervalle = setInterval(() => this.decaler(sens * SAUT_RAPIDE), CADENCE_RAPIDE);
            }, DELAI_RAPIDE);
        },

        relacher() {
            clearTimeout(this.minuteur);
            clearInterval(this.intervalle);
        },

        // Le clic arrive après le relâchement : on ne fait le pas que si l'appui était court
        cliquerPas(sens) {
            if (this.rapide) { this.rapide = false; return; }
            this.decaler(sens * PAS);
        },

        // --- Barre de progression et volume ---
        chercher(secondes) {
            this.$refs.audio.currentTime = Number(secondes);
        },

        changerVolume(valeur) {
            const audio = this.$refs.audio;
            audio.volume = Number(valeur);
            audio.muted = audio.volume === 0;
        },

        basculerMuet() {
            this.$refs.audio.muted = !this.$refs.audio.muted;
        },

        // --- Modes ---
        // Aléatoire : on mélange l'ordre de passage (mélange de Fisher-Yates),
        // en gardant la piste en cours en tête pour ne pas couper l'écoute.
        basculerAleatoire() {
            this.aleatoire = !this.aleatoire;
            const autres = this.pistes.map((_, i) => i).filter((i) => i !== this.index);
            if (this.aleatoire) {
                for (let i = autres.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [autres[i], autres[j]] = [autres[j], autres[i]];
                }
                this.ordre = [this.index, ...autres];
            } else {
                this.ordre = this.pistes.map((_, i) => i);
            }
        },

        // Répétition non-stop : la liste repart au début après la dernière piste
        basculerRepetition() {
            this.repetition = !this.repetition;
        },

        // 75 -> "1:15"
        formater(secondes) {
            const s = Math.floor(secondes || 0);
            return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
        },
    };
}
