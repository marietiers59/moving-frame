let arretVisite = null;

function initVisite(racine) {
  arretVisite?.abort();
  arretVisite = new AbortController();
  const { signal } = arretVisite;
  const donnees = JSON.parse(racine.querySelector(".visite-donnees").textContent);
  const oeuvres = donnees.oeuvres;
  const scene   = racine.querySelector(".visite-scene");
  const camera  = racine.querySelector(".visite-camera");
  const anneau  = racine.querySelector(".visite-anneau");
  const btnG    = racine.querySelector(".visite-pas.gauche");
  const btnD    = racine.querySelector(".visite-pas.droite");
  const barre   = racine.querySelector(".visite-barre");
  const murs    = [];
  const N       = oeuvres.length;
  let pas       = 0;   // nombre de murs parcourus (positif ou négatif)

  if (N === 0) {
    barre.hidden = true;
    return;
  }

  // Les murs forment un polygone autour de la caméra.
  // Avec 2 ou 3 œuvres, chaque œuvre est placée sur deux murs (4 ou 6 faces).
  const F = N < 2 ? N : (N < 4 ? N * 2 : N);
  const angle = 360 / Math.max(F, 1);
  const distance = F >= 3 ? 320 / Math.tan(Math.PI / F) : 320;
  camera.style.perspective = distance + "px";

  const rayon = Math.ceil(Math.hypot(distance, 320));
  ["sol", "plafond"].forEach(nom => {
    const plan = document.createElement("div");
    plan.className = "visite-" + nom;
    plan.style.width = plan.style.height = 2 * rayon + "px";
    plan.style.marginLeft = plan.style.marginTop = -rayon + "px";
    anneau.append(plan);
  });

  // Création des murs
  for (let f = 0; f < F; f++) {
    const o = oeuvres[f % N];
    const mur = document.createElement("section");
    mur.className = "visite-mur";
    mur.style.transform = `rotateY(${-f * angle}deg) translateZ(${-distance}px)`;
    mur.innerHTML = `
      <img class="fond" src="${donnees.mur}" alt="">
      <figure class="visite-tableau"><a href="${o.lien}"><img src="${o.image}" alt=""></a></figure>
      <button class="visite-pupitre" type="button" aria-label="Voir la fiche de l'œuvre"></button>`;
    mur.querySelector(".visite-tableau img").alt = o.nom;

    anneau.append(mur);
    murs.push(mur);
  }

  const compteur = racine.querySelector(".visite-barre__compteur");
  const nomBarre = racine.querySelector(".visite-barre__nom");
  const metaBarre = racine.querySelector(".visite-barre__meta");
  const actionBarre = racine.querySelector(".visite-barre__action");
  let courante = oeuvres[0];

  function afficher() {
    const face = ((pas % F) + F) % F;
    anneau.style.transform = `translateZ(${distance}px) rotateY(${pas * angle}deg)`;
    murs.forEach((mur, i) => {
      mur.classList.toggle("actif", i === face);
      mur.inert = i !== face;
    });

    // La barre indique l'œuvre du mur qui fait face
    const indice = face % N;
    courante = oeuvres[indice];
    compteur.textContent = `${String(indice + 1).padStart(2, "0")} / ${String(N).padStart(2, "0")}`;
    nomBarre.textContent = courante.nom;
    metaBarre.textContent = [courante.auteur, courante.date].filter(Boolean).join(", ");
  }

  actionBarre.addEventListener("click", () => ouvrirZoom(courante));
  // Le bouton du pupitre (dessiné dans le décor du mur) ouvre aussi la fiche.
  // Au clavier, le clic arrive sur le bouton ; à la souris, il passe par la scène (voir plus bas).
  murs.forEach(mur => mur.querySelector(".visite-pupitre").addEventListener("click", e => {
    e.stopPropagation();
    ouvrirZoom(courante);
  }));

  // La mascotte se tourne vers le mur suivant et sautille pendant la rotation
  const mascotte = racine.querySelector(".visite-mascotte");
  function aller(sens) {
    pas += sens;
    afficher();
    mascotte.classList.toggle("vers-gauche", sens < 0);
    mascotte.classList.remove("marche");
    void mascotte.offsetWidth; // relance l'animation même si on clique pendant qu'elle joue
    mascotte.classList.add("marche");
  }

  // Cartel de musée : vidéo de l'œuvre et fiche (titre, auteur, date, texte)
  const modale = document.createElement("dialog");
  modale.className = "visite-modale";
  racine.append(modale);
  modale.addEventListener("click", e => { if (e.target === modale) fermerZoom(); });

  // Le tableau grossit jusqu'à devenir la vidéo de la fiche (View Transitions),
  // et rapetisse sur le mur à la fermeture. Sans support, la fiche s'ouvre d'un coup.
  const zoomPossible = document.startViewTransition && !matchMedia("(prefers-reduced-motion: reduce)").matches;
  const tableauActif = () => racine.querySelector(".visite-mur.actif .visite-tableau img");
  const nommer = (element, nom) => { if (element) element.style.viewTransitionName = nom; };

  function ouvrirZoom(o) {
    if (!zoomPossible) return ouvrir(o);
    nommer(tableauActif(), "oeuvre-zoom");
    document.startViewTransition(() => {
      nommer(tableauActif(), "");
      ouvrir(o);
      nommer(modale.querySelector("video"), "oeuvre-zoom");
    });
  }

  function fermerZoom() {
    if (!zoomPossible || !modale.open) return modale.close();
    document.startViewTransition(() => {
      nommer(modale.querySelector("video"), "");
      modale.close();
      nommer(tableauActif(), "oeuvre-zoom");
    }).finished.finally(() => nommer(tableauActif(), ""));
  }
  // Échap passe aussi par le zoom arrière
  modale.addEventListener("cancel", e => { e.preventDefault(); fermerZoom(); });

  // Clic sur le tableau : avec la perspective, le navigateur ne trouve pas le tableau sous
  // la souris (le clic arrive sur la caméra). Le mur actif fait face, à plat : on calcule
  // donc nous-mêmes la place du tableau, au centre et à 40 % de la hauteur de la scène.
  function surLeTableau(e) {
    const image = tableauActif();
    if (!image) return false;
    const s = scene.getBoundingClientRect();
    const echelle = s.width / 640;
    return Math.abs(e.clientX - (s.left + s.width / 2)) <= image.offsetWidth * echelle / 2
        && Math.abs(e.clientY - (s.top + s.height * 0.4)) <= image.offsetHeight * echelle / 2;
  }
  // Le pupitre est hors du centre : on se sert de sa boîte à l'écran, projetée par le navigateur
  function surLePupitre(e) {
    const pupitre = racine.querySelector(".visite-mur.actif .visite-pupitre");
    if (!pupitre || !pupitre.offsetWidth) return false;
    const r = pupitre.getBoundingClientRect();
    return e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
  }
  scene.addEventListener("click", e => {
    if (!surLeTableau(e) && !surLePupitre(e)) return;
    e.preventDefault(); // le lien du tableau reste pour le clavier
    ouvrirZoom(courante);
  });
  scene.addEventListener("mousemove", e => {
    scene.classList.toggle("sur-tableau", surLeTableau(e));
    scene.classList.toggle("sur-pupitre", surLePupitre(e));
  });

  // Bouton de vote : icône FontAwesome (cœur ou cœur brisé) et son compteur
  function bouton(valeur, classe, compte, actif) {
    const b = document.createElement("button");
    b.type = "button";
    b.className = "visite-modale-coeur";
    b.setAttribute("aria-pressed", String(actif));
    b.setAttribute("aria-label", valeur ? "J'aime" : "J'aime pas");
    const i = document.createElement("i");
    i.className = `fa-solid ${classe}`;
    i.setAttribute("aria-hidden", "true");
    const nombre = document.createElement("span");
    nombre.textContent = compte;
    b.append(i, nombre);
    return b;
  }

  function ouvrir(o) {
    modale.innerHTML = "";

    // En-tête : titre à gauche, croix de fermeture à droite
    const entete = document.createElement("div");
    entete.className = "visite-modale-entete";
    const titre = document.createElement("h2");
    titre.className = "visite-modale-titre";
    titre.textContent = o.nom;
    const fermer = document.createElement("button");
    fermer.type = "button";
    fermer.className = "visite-modale-fermer";
    fermer.setAttribute("aria-label", "Fermer");
    fermer.textContent = "×";
    fermer.addEventListener("click", () => fermerZoom());
    entete.append(titre, fermer);

    // Gauche : le lecteur vidéo, puis les votes et les commentaires dessous
    const media = document.createElement("div");
    media.className = "visite-modale-media";
    const video = document.createElement("video");
    video.src = o.video;
    video.poster = o.image;
    video.controls = true;
    media.append(video);

    const actions = document.createElement("div");
    actions.className = "visite-modale-actions";

    if (o.connecte) {
      const aime = bouton(true, "fa-heart", o.likes, o.monAvis === true);
      const aimePas = bouton(false, "fa-heart-crack", o.dislikes, o.monAvis === false);
      const votes = [aime, aimePas];
      votes.forEach((b, i) => {
        const valeur = i === 0;
        b.addEventListener("click", async () => {
          const rep = await fetch(o.avisUrl, {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": o.csrf },
            body: JSON.stringify({ avis: valeur }),
          });
          const d = await rep.json();
          o.likes = d.likes; o.dislikes = d.dislikes; o.monAvis = d.monAvis;
          aime.querySelector("span").textContent = d.likes;
          aimePas.querySelector("span").textContent = d.dislikes;
          aime.setAttribute("aria-pressed", String(d.monAvis === true));
          aimePas.setAttribute("aria-pressed", String(d.monAvis === false));
        });
      });
      actions.append(aime, aimePas);
    } else {
      const compteur = document.createElement("span");
      compteur.className = "visite-modale-compteur";
      const coeur = document.createElement("i");
      coeur.className = "fa-solid fa-heart";
      const brise = document.createElement("i");
      brise.className = "fa-solid fa-heart-crack";
      compteur.append(coeur, ` ${o.likes}    `, brise, ` ${o.dislikes}`);
      actions.append(compteur);
    }

    const commenter = document.createElement("a");
    commenter.className = "visite-modale-lien";
    if (o.connecte) {
      commenter.href = o.page;
      commenter.textContent = "Écrire un commentaire";
    } else {
      commenter.href = o.login;
      commenter.textContent = "Connecte-toi pour aimer et commenter";
    }
    actions.append(commenter);

    const colonneGauche = document.createElement("div");
    colonneGauche.append(media, actions);

    // Droite : auteur, texte, date et tags, puis les commentaires
    const contenu = document.createElement("div");
    const auteur = document.createElement("p");
    auteur.className = "visite-modale-auteur";
    auteur.textContent = o.auteur || "";
    const texte = document.createElement("p");
    texte.className = "visite-modale-texte";
    texte.textContent = o.texte || "";
    const pied = document.createElement("div");
    pied.className = "visite-modale-pied";
    if (o.date) {
      const date = document.createElement("span");
      date.textContent = o.date;
      pied.append(date);
    }
    (o.tags || []).forEach(t => {
      const tag = document.createElement("span");
      tag.textContent = t;
      pied.append(tag);
    });
    const titreCom = document.createElement("h3");
    titreCom.textContent = "Commentaires";
    contenu.append(auteur, texte, pied, titreCom);
    if (!o.commentaires.length) {
      const vide = document.createElement("p");
      vide.textContent = "Aucun commentaire.";
      contenu.append(vide);
    }
    o.commentaires.forEach(c => {
      const bloc = document.createElement("div");
      bloc.className = "visite-modale-commentaire";
      const entete = document.createElement("h4");
      entete.textContent = `${c.titre} (${c.auteur})`;
      const contenuCom = document.createElement("p");
      contenuCom.textContent = c.contenu;
      bloc.append(entete, contenuCom);
      contenu.append(bloc);
    });

    const corps = document.createElement("div");
    corps.className = "visite-modale-corps";
    corps.append(colonneGauche, contenu);
    modale.append(entete, corps);
    modale.showModal();
  }

  modale.addEventListener("close", () => modale.querySelector("video")?.pause());

  if (oeuvres.length < 2) {
    btnG.hidden = btnD.hidden = true;
  } else {
    btnG.addEventListener("click", () => aller(-1));
    btnD.addEventListener("click", () => aller(1));
    document.addEventListener("keydown", e => {
      if (modale.open) return;
      if (e.key === "ArrowLeft")  aller(-1);
      if (e.key === "ArrowRight") aller(1);
    }, { signal });

    // Sur écran tactile, un glissement horizontal du doigt change de mur :
    // vers la gauche pour l'œuvre suivante, vers la droite pour la précédente.
    let depart = null;
    scene.addEventListener("touchstart", e => {
      depart = e.touches.length === 1 ? { x: e.touches[0].clientX, y: e.touches[0].clientY } : null;
    }, { passive: true, signal });
    // Un glissement horizontal ne doit pas faire défiler ni zoomer la page
    scene.addEventListener("touchmove", e => {
      if (!depart || e.touches.length !== 1) return;
      const dx = e.touches[0].clientX - depart.x;
      const dy = e.touches[0].clientY - depart.y;
      if (e.cancelable && Math.abs(dx) > Math.abs(dy)) e.preventDefault();
    }, { passive: false, signal });
    scene.addEventListener("touchend", e => {
      if (!depart) return;
      const dx = e.changedTouches[0].clientX - depart.x;
      const dy = e.changedTouches[0].clientY - depart.y;
      depart = null;
      if (Math.abs(dx) < 40 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
      e.preventDefault(); // pas de clic sur le tableau à la fin du glissement
      aller(dx < 0 ? 1 : -1);
    }, { signal });
  }

  // La scène 640 × 440 remplit l'écran, donc le mur peut dépasser de l'écran.
  // --tableau est le facteur qui garde le tableau (240 × 160, centré à 40 % de la hauteur)
  // dans la largeur visible, et entre l'en-tête (84 px) et la barre du bas (140 px)
  // sur un téléphone tenu en largeur.
  function redimensionner() {
    const largeur = document.documentElement.clientWidth;
    const hauteur = innerHeight;
    const echelle = Math.max(largeur / 640, hauteur / 440);
    const parLargeur = (largeur - 48) / (240 * echelle);
    const parHauteur = 2 * Math.min(hauteur * 0.4 - 84, hauteur * 0.6 - 140) / (160 * echelle);
    scene.style.setProperty("--scale", echelle);
    scene.style.setProperty("--tableau", Math.max(0.3, Math.min(1, parLargeur, parHauteur)));
  }
  addEventListener("resize", redimensionner, { signal });
  redimensionner();

  // Premier affichage sans rotation
  anneau.style.transition = "none";
  afficher();
  anneau.getBoundingClientRect();
  anneau.style.transition = "";
}

document.querySelectorAll(".visite").forEach(initVisite);

// Changement de salle sans rechargement : le rideau se ferme pendant que la nouvelle
// salle se télécharge, la visite est remplacée derrière, puis le rideau se rouvre.
const COULEURS_SALLES = ["#77BB68", "#1295E5", "#64266F", "#323A83", "#77BB68"]; // couleurs des tickets
const DUREE_RIDEAU = 650;
const attendre = ms => new Promise(fin => setTimeout(fin, ms));

function rideau(couleur, nom) {
  const r = document.createElement("div");
  r.className = "rideau";
  r.style.setProperty("--couleur", couleur);
  r.setAttribute("aria-hidden", "true");
  r.innerHTML = '<div class="rideau__pan"></div><div class="rideau__pan"></div><p class="rideau__nom"></p>';
  r.querySelector(".rideau__nom").textContent = nom;
  document.body.append(r);
  return r;
}

async function changerSalle(url, ajouterHistorique) {
  const tickets = [...document.querySelectorAll(".visite-salles .salle-ticket")];
  const lien = tickets.find(t => t.href === url);
  const index = tickets.indexOf(lien);
  const r = rideau(COULEURS_SALLES[Math.max(index, 0) % 5], lien?.querySelector("img").alt ?? "");
  r.getBoundingClientRect();
  r.classList.add("rideau--ferme");

  try {
    const [reponse] = await Promise.all([fetch(url), attendre(DUREE_RIDEAU + 150)]);
    const page = new DOMParser().parseFromString(await reponse.text(), "text/html");
    const nouvelle = page.querySelector(".visite");
    if (!reponse.ok || !nouvelle) throw new Error("pas une salle");

    document.querySelector(".visite").replaceWith(nouvelle);
    document.title = page.title;
    if (ajouterHistorique) history.pushState(null, "", url);
    initVisite(nouvelle);
  } catch {
    location.href = url; // en cas de souci, on charge la page normalement
    return;
  }

  r.classList.remove("rideau--ferme");
  await attendre(DUREE_RIDEAU + 100);
  r.remove();
}

const sansAnimation = matchMedia("(prefers-reduced-motion: reduce)").matches;

// Délégation : les tickets sont remplacés à chaque changement de salle
document.addEventListener("click", e => {
  const lien = e.target.closest(".visite-salles .salle-ticket");
  if (!lien || sansAnimation || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
  e.preventDefault();
  if (!lien.classList.contains("salle-ticket--active")) changerSalle(lien.href, true);
});

// Boutons précédent / suivant du navigateur entre deux salles
if (document.querySelector(".visite")) {
  history.replaceState(null, "", location.href);
  addEventListener("popstate", () => changerSalle(location.href, false));
}
