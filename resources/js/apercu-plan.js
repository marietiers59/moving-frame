// Ticket #16 : aperçu du plan d'une salle avant validation du formulaire.
// Analogie : la cabine d'essayage. On voit l'image choisie sur son ordinateur
// avant de l'envoyer au serveur, sans rien enregistrer tant qu'on n'a pas validé.
// URL.createObjectURL() fabrique une adresse temporaire (blob:) vers le fichier local.
// Aucun style ici : l'apparence est laissée aux classes CSS des MMI.

const TYPES_ACCEPTES = ['image/jpeg', 'image/png', 'image/webp'];
const TAILLE_MAX = 2 * 1024 * 1024; // 2 Mo, comme la règle max:2048 du contrôleur

export default function apercuPlan(urlActuelle = null) {
    return {
        urlActuelle,          // plan déjà enregistré (modification), ou null (création)
        url: urlActuelle,     // image affichée dans l'aperçu
        nomFichier: null,
        erreur: null,

        choisir(evenement) {
            this.liberer();
            const fichier = evenement.target.files[0];

            if (!fichier) {
                this.annuler(evenement.target);
                return;
            }
            if (!TYPES_ACCEPTES.includes(fichier.type)) {
                this.annuler(evenement.target, 'Le plan doit être une image JPEG, PNG ou WebP.');
                return;
            }
            if (fichier.size > TAILLE_MAX) {
                this.annuler(evenement.target, 'Le plan ne doit pas dépasser 2 Mo.');
                return;
            }

            this.erreur = null;
            this.nomFichier = fichier.name;
            this.url = URL.createObjectURL(fichier);
        },

        // Revient au plan enregistré (ou à rien) et vide le champ fichier.
        annuler(champ, erreur = null) {
            this.liberer();
            if (champ) champ.value = '';
            this.erreur = erreur;
            this.nomFichier = null;
            this.url = this.urlActuelle;
        },

        // Rend la mémoire de l'adresse temporaire précédente.
        liberer() {
            if (this.url && this.url.startsWith('blob:')) {
                URL.revokeObjectURL(this.url);
            }
        },

        get estNouveau() {
            return this.url !== null && this.url !== this.urlActuelle;
        },
    };
}
