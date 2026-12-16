# Audit d'accessibilité de MOVING FRAME (ticket #45)

Référentiel : RGAA 4.1 (version française des WCAG 2.1, niveau AA).
Date : 16/12/2026, sur la branche `dev`.
Méthode : lecture de toutes les vues Blade et de `resources/css/app.css`, puis tests automatiques
(`tests/Feature/AccessibiliteTest.php`). Les contrôles à l'œil (contrastes mesurés, zoom, lecteur
d'écran) restent à faire sur le site déployé : voir la dernière partie.

Répartition : la partie **HTML** est corrigée dans la MR du ticket #45 (équipe Info).
Tout ce qui touche à l'**aspect** (CSS, couleurs, images) revient à l'équipe MMI : voir la partie « À faire par les MMI ».

## 1. Corrigé dans le HTML (MR #45)

| Critère RGAA | Problème trouvé | Correction | Fichiers |
|---|---|---|---|
| 8.6 Titre de page pertinent | Toutes les pages avaient le même `<title>` | Chaque vue passe `['title' => …]` au layout | toutes les vues |
| 12.7 Lien d'évitement | Aucun moyen de sauter l'en-tête au clavier | Premier lien « Aller au contenu » vers `<main id="contenu">` | `layout/app` |
| 12.6 Zones de navigation | Lien de recherche hors de toute zone `nav` | `<nav aria-label="Menu principal">` | `layout/app` |
| 8.7 Changement de langue | Boutons « Login » / « Logout » en anglais dans une page en français | « Connexion » / « Déconnexion » | `layout/app` |
| 6.1 Lien image | Le logo avait `aria-label` **et** `alt`, avec deux textes différents | Un seul nom : `alt="MOVING FRAME, retour à l'accueil"` | `layout/app` |
| 6.1 Lien explicite | Mini-carte : liens qui ne contiennent qu'un chiffre (`title` n'est pas lu partout) | `aria-label="Salle 2 : nom de la salle"` | `partials/salles-nav` |
| 6.1 Lien explicite | « Modifier », « Supprimer », « Définir comme entrée » répétés sur chaque ligne | `aria-label` qui nomme le tag, la salle ou le commentaire | `tags/index`, `salles/index`, `oeuvres/show` |
| 11.1 Étiquette de champ | Formulaire de commentaire : seulement des `placeholder` | `aria-label` (affichage inchangé) | `oeuvres/show` |
| 11.1 Étiquette de champ | Modification de commentaire : champs sans aucun texte | `<label>` visibles | `commentaires/edit` |
| 11.2 / WCAG 2.5.3 Nom visible | Lecteur audio : « Stop » annoncé « Arrêter », « Muet » annoncé « Couper le son »… | Chaque `aria-label` commence par le texte visible | `partials/lecteur-audio` |
| 11.10 Aide à la saisie | Aide « Ctrl + clic » non reliée à la liste | `aria-describedby` | `parcours/edit` |
| 11.10 Champs obligatoires | Champs de commentaire obligatoires côté serveur, pas dans le HTML | `required` | `oeuvres/show`, `commentaires/edit` |
| 5.4 / 5.7 Tableaux | Tableau des salles sans titre, en-têtes sans `scope` | `aria-label` sur `<table>`, `scope="col"` | `salles/index` |
| 7.5 Messages de statut | Messages d'erreur et de succès non annoncés | `role="alert"` / `role="status"` | `salles/*`, `parcours/edit` |
| 9.3 Listes | Tags d'une œuvre en `<span>` à la suite | `<ul>` | `oeuvres/show` |
| 9.2 Structure | Zone des avis en `<div>` anonyme | `<section aria-label="Avis des visiteurs">` | `oeuvres/show` |
| 11.9 Boutons | `<button>` sans `type` dans les formulaires d'avis et de commentaire | `type="submit"` | `oeuvres/show`, `commentaires/edit` |

Déjà conformes : `lang="fr"`, connexion et inscription (labels, `autocomplete`, erreurs en `role="alert"`),
recherche d'œuvres (labels, `role="search"`, compteur en `role="status"`, pagination nommée),
vignettes décoratives en `alt=""` quand le nom de l'œuvre est déjà dans le lien, page 404.

## 2. À faire par les MMI (aspect, CSS)

| Critère RGAA | Constat | Piste |
|---|---|---|
| 12.7 | Le lien « Aller au contenu » s'affiche en haut de chaque page | Classe `.lien-evitement` : le masquer hors écran et le faire apparaître au focus clavier |
| 10.7 Focus visible | `app.css` ne définit aucun style `:focus-visible` ; `.btn-login`, `.btn-salles`, `.salle-rond` changent au survol seulement | Ajouter un contour visible au focus sur tous les liens et boutons |
| 3.2 Contrastes | Texte `--gris-fonce` (#5E5E5E) et `--gris-texte` (#555) posé sur le fond bleu #1295E5 / l'image `fond-accueil.png` : ratio probablement sous 4,5:1 | Mesurer avec l'outil « Contrast » de Firefox ou WebAIM, foncer le texte ou ajouter un fond |
| 13.8 / WCAG 2.3.3 Animations | Rotation du cylindre et fondus entre salles | Respecter `@media (prefers-reduced-motion: reduce)` et prévoir un bouton pause |
| 10.4 / 10.11 Zoom et petits écrans | En-tête `position: sticky` et `padding: 48px` | Vérifier à 200 % de zoom et à 320 px de large que rien ne déborde ni ne se cache |
| 10.1 Styles dans le HTML | `salles/show` contient des `style="…"` (plan et position des œuvres) | Les coordonnées peuvent rester en ligne, mais hauteur et fond iraient dans le CSS |
| 1.2 / 1.3 Images | Illustrations à venir (portes, salles) | `alt=""` si décoratif, sinon un texte qui dit ce que l'image apporte |
| 4.1 / 4.2 Médias | Œuvres vidéo et audio | Prévoir sous-titres ou transcription pour les vidéos parlées, et un texte qui décrit chaque œuvre sonore |

## 3. Reste à vérifier à la main sur le site déployé

1. Parcourir chaque page **au clavier seul** (Tab, Maj+Tab, Entrée, Espace) : tout doit être atteignable et l'ordre logique.
2. Écouter l'accueil, une salle et une œuvre avec **NVDA** (Windows) ou **VoiceOver** (Mac) : titres, liens et boutons doivent avoir du sens hors contexte.
3. Mesurer les **contrastes** une fois le CSS des MMI fini.
4. Zoomer à **200 %** et passer en largeur **320 px**.
5. Valider le HTML de chaque page sur validator.w3.org (critère 8.2).

## 4. Tests automatiques

`tests/Feature/AccessibiliteTest.php` vérifie sur les pages publiques (accueil, contact, connexion,
inscription, recherche, salle, œuvre) et sur la 404 :
langue `fr`, titre de page non vide, un seul `<main>` avec lien d'évitement, un seul `<h1>`,
`alt` sur chaque image, un nom pour chaque lien et bouton, une étiquette pour chaque champ.
Lancer : `php artisan test --filter=Accessibilite`.
