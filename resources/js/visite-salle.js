function initVisite(racine) {
  const donnees = JSON.parse(racine.querySelector(".visite-donnees").textContent);
  const oeuvres = donnees.oeuvres;
  const scene   = racine.querySelector(".visite-scene");
  const camera  = racine.querySelector(".visite-camera");
  const anneau  = racine.querySelector(".visite-anneau");
  const legende = racine.querySelector(".visite-legende");
  const btnG    = racine.querySelector(".visite-pas.gauche");
  const btnD    = racine.querySelector(".visite-pas.droite");
  const murs    = [];
  const N       = oeuvres.length;
  let pas       = 0;   // nombre de murs parcourus (positif ou négatif)

  if (N === 0) {
    legende.textContent = "Aucune œuvre dans cette salle.";
    btnG.hidden = btnD.hidden = true;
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
      <figure class="visite-tableau"><a href="${o.lien}"><img src="${o.image}" alt=""></a></figure>`;
    mur.querySelector(".visite-tableau img").alt = o.nom;

    anneau.append(mur);
    murs.push(mur);
  }

  function afficher() {
    const face = ((pas % F) + F) % F;
    const actuel = face % N;
    anneau.style.transform = `translateZ(${distance}px) rotateY(${pas * angle}deg)`;
    murs.forEach((mur, i) => {
      mur.classList.toggle("actif", i === face);
      mur.inert = i !== face;
    });
    legende.textContent = `${oeuvres[actuel].nom} · ${actuel + 1} / ${N}`;
  }

  function aller(sens) {
    pas += sens;
    afficher();
  }

  if (oeuvres.length < 2) {
    btnG.hidden = btnD.hidden = true;
  } else {
    btnG.addEventListener("click", () => aller(-1));
    btnD.addEventListener("click", () => aller(1));
    document.addEventListener("keydown", e => {
      if (e.key === "ArrowLeft")  aller(-1);
      if (e.key === "ArrowRight") aller(1);
    });
  }

  // La scène 640 × 440 remplit l'écran
  function redimensionner() {
    scene.style.setProperty("--scale", Math.max(innerWidth / 640, innerHeight / 440));
  }
  addEventListener("resize", redimensionner);
  redimensionner();

  // Premier affichage sans rotation
  anneau.style.transition = "none";
  afficher();
  anneau.getBoundingClientRect();
  anneau.style.transition = "";
}

document.querySelectorAll(".visite").forEach(initVisite);
