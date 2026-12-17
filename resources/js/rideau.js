// Rideau de théâtre aux couleurs des tickets : il se ferme, la page change derrière, puis il se rouvre.
// Utilisé entre deux salles (visite-salle.js) et de l'accueil vers une salle (rideau-accueil.js).

export const COULEURS_SALLES = ["#77BB68", "#1295E5", "#64266F", "#323A83", "#77BB68"]; // couleurs des tickets
export const DUREE_RIDEAU = 650;
export const CLE_ARRIVEE = "rideau-arrivee"; // sessionStorage : couleur du rideau à rouvrir dans la salle
export const attendre = ms => new Promise(fin => setTimeout(fin, ms));

export function rideau(couleur, nom) {
  const r = document.createElement("div");
  r.className = "rideau";
  r.style.setProperty("--couleur", couleur);
  r.setAttribute("aria-hidden", "true");
  r.innerHTML = '<div class="rideau__pan"></div><div class="rideau__pan"></div><p class="rideau__nom"></p>';
  r.querySelector(".rideau__nom").textContent = nom;
  document.body.append(r);
  return r;
}

// Couleur du ticket d'un lien de salle, d'après sa place dans la liste des tickets
export function couleurTicket(lien) {
  const tickets = [...document.querySelectorAll(".salle-ticket")];
  return COULEURS_SALLES[Math.max(tickets.indexOf(lien), 0) % COULEURS_SALLES.length];
}

// Arrivée dans une salle depuis l'accueil : le rideau est déjà fermé (voir le <head> du layout),
// il affiche le nom de la salle puis se rouvre.
export async function rouvrirArrivee() {
  const couleur = sessionStorage.getItem(CLE_ARRIVEE);
  sessionStorage.removeItem(CLE_ARRIVEE);
  if (!couleur) return;

  const actif = document.querySelector(".visite-salles .salle-ticket--active img");
  const r = rideau(couleur, actif?.alt ?? "");
  r.querySelectorAll(".rideau__pan, .rideau__nom").forEach(e => { e.style.transition = "none"; });
  r.classList.add("rideau--ferme");
  r.getBoundingClientRect();
  r.querySelectorAll(".rideau__pan, .rideau__nom").forEach(e => { e.style.transition = ""; });
  document.documentElement.classList.remove("rideau-arrivee");

  await attendre(400); // le temps de lire le nom de la salle
  r.classList.remove("rideau--ferme");
  await attendre(DUREE_RIDEAU + 100);
  r.remove();
}
