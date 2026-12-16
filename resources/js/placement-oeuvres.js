// Placement des œuvres sur le plan d'une salle par glisser-déposer (#29).
// Le lâcher envoie coord_x / coord_y au serveur avec fetch.
// Au clavier : flèches pour déplacer (Maj = 1 px, sinon 10 px), Entrée pour enregistrer.

const PAS = 10;
const PAS_FIN = 1;

export default function placementOeuvres(oeuvres = [], jeton = '') {
    return {
        oeuvres,          // [{ id, nom, vignette, x, y, url }]
        jeton,            // jeton CSRF de Laravel
        enCours: null,    // id de l'œuvre attrapée
        message: '',      // annonce lue par les lecteurs d'écran (aria-live)

        attraper(evenement, oeuvre) {
            this.enCours = oeuvre.id;
            evenement.dataTransfer.effectAllowed = 'move';
            evenement.dataTransfer.setData('text/plain', String(oeuvre.id));
        },

        survoler(evenement) {
            // Sans preventDefault, le navigateur refuse le lâcher sur le plan
            evenement.preventDefault();
            evenement.dataTransfer.dropEffect = 'move';
        },

        lacher(evenement) {
            evenement.preventDefault();
            const id = Number(evenement.dataTransfer.getData('text/plain')) || this.enCours;
            const oeuvre = this.oeuvres.find((o) => o.id === id);
            this.enCours = null;
            if (!oeuvre) return;

            const { x, y } = this.coordonnees(evenement, this.$refs.plan);
            oeuvre.x = x;
            oeuvre.y = y;
            this.enregistrer(oeuvre);
        },

        // Position de la souris (pixels de l'écran) -> pixels de l'image du plan.
        coordonnees(evenement, plan) {
            const cadre = plan.getBoundingClientRect();
            const echelleX = (plan.naturalWidth || cadre.width) / cadre.width;
            const echelleY = (plan.naturalHeight || cadre.height) / cadre.height;
            const largeur = plan.naturalWidth || cadre.width;
            const hauteur = plan.naturalHeight || cadre.height;

            return {
                x: borner(Math.round((evenement.clientX - cadre.left) * echelleX), 0, largeur),
                y: borner(Math.round((evenement.clientY - cadre.top) * echelleY), 0, hauteur),
            };
        },

        // Déplacement au clavier (accessibilité), enregistré avec Entrée.
        clavier(evenement, oeuvre) {
            const pas = evenement.shiftKey ? PAS_FIN : PAS;
            const deplacements = {
                ArrowLeft: [-pas, 0],
                ArrowRight: [pas, 0],
                ArrowUp: [0, -pas],
                ArrowDown: [0, pas],
            };

            if (evenement.key === 'Enter') {
                evenement.preventDefault();
                this.enregistrer(oeuvre);
                return;
            }
            const deplacement = deplacements[evenement.key];
            if (!deplacement) return;

            evenement.preventDefault();
            const plan = this.$refs.plan;
            oeuvre.x = borner(oeuvre.x + deplacement[0], 0, plan.naturalWidth || Infinity);
            oeuvre.y = borner(oeuvre.y + deplacement[1], 0, plan.naturalHeight || Infinity);
            this.message = `${oeuvre.nom} : (${oeuvre.x}, ${oeuvre.y}), Entrée pour enregistrer.`;
        },

        async enregistrer(oeuvre) {
            this.message = `Enregistrement de ${oeuvre.nom}…`;
            try {
                const reponse = await fetch(oeuvre.url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': this.jeton,
                    },
                    body: JSON.stringify({ coord_x: oeuvre.x, coord_y: oeuvre.y }),
                });
                const donnees = await reponse.json();
                if (!reponse.ok) {
                    throw new Error(donnees.message || 'Erreur');
                }
                oeuvre.x = donnees.coord_x;
                oeuvre.y = donnees.coord_y;
                this.message = donnees.message;
            } catch (erreur) {
                this.message = `La position de ${oeuvre.nom} n'a pas pu être enregistrée (${erreur.message}).`;
            }
        },
    };
}

function borner(valeur, min, max) {
    return Math.min(Math.max(valeur, min), max);
}
