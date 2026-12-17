# Accessibilité de MOVING FRAME (RGAA et WCAG)

*Rapport du 17 décembre 2026, version `dev` a0dca58.*

## Pourquoi l'accessibilité compte

Un musée virtuel n'a pas de marches à l'entrée, mais il peut avoir des obstacles tout aussi réels : un texte trop pâle pour une personne malvoyante, un bouton impossible à atteindre au clavier, une animation qui donne la nausée, une image sans description pour une personne aveugle qui utilise un lecteur d'écran.

En France, environ une personne sur cinq vit avec un handicap, permanent ou temporaire, et chacun de nous peut se retrouver un jour avec un bras dans le plâtre, un écran en plein soleil ou une connexion lente. Rendre le site accessible, c'est ouvrir la porte du musée à tous les visiteurs, pas seulement à ceux qui voient bien, entendent bien et tiennent une souris.

Deux référentiels encadrent cette démarche :
- les **WCAG 2.2** (Web Content Accessibility Guidelines), la norme internationale du W3C ;
- le **RGAA 4.1** (Référentiel général d'amélioration de l'accessibilité), sa déclinaison française, obligatoire pour les services publics.

## Méthode

- Contrôle automatique avec **axe-core** (règles WCAG 2.0, 2.1 et 2.2, niveaux A et AA) sur 9 pages : entrée (`/`), accueil, une salle, la recherche d'œuvres, la fiche d'une œuvre, la connexion, l'inscription, le contact et la page 404.
- Relecture de l'audit du ticket #45 (`docs/accessibilite/audit-rgaa.md`).

Un outil automatique ne détecte qu'environ un tiers des critères : il repère un contraste insuffisant, mais ne peut pas juger si un texte alternatif a du sens. Les vérifications manuelles restent indispensables (voir plus bas).

## Résultats

### Ce qui est conforme

- Aucune erreur automatique sur l'entrée, l'accueil, la visite d'une salle, le contact et la page 404.
- Lien d'évitement « Aller au contenu » présent et stylé (RGAA 12.7).
- Animations adaptées au réglage « réduire les animations » du système (`prefers-reduced-motion`, WCAG 2.3.3).
- Langue de la page déclarée (`lang="fr"`) et titres de page renseignés.

### Ce qui reste à corriger

| Page | Problème | Critère | Mesure | Piste |
|---|---|---|---|---|
| `/oeuvres/{id}` | Auteur, thème et raisons des œuvres similaires en gris `#555` sur bleu clair `#96c0dd` | RGAA 3.2, WCAG 1.4.3 | 3,86:1 (4,5:1 attendu) | Foncer le texte (par exemple `#333`) ou éclaircir le fond |
| `/login`, `/register` | Texte « Se souvenir de moi » et liens, mêmes couleurs | RGAA 3.2, WCAG 1.4.3 | 3,86:1 | Idem |
| `/oeuvres` | Bouton de pagination désactivé, `#387aa2` sur `#1295e5` | RGAA 3.2, WCAG 1.4.3 | 1,44:1 | Texte foncé sur fond clair, en gardant un aspect « grisé » |
| `/oeuvres` | Les 4 points du carrousel mesurent 10 px | WCAG 2.5.8 | 10 × 10 px (24 × 24 px attendu) | Agrandir la zone cliquable (padding) sans changer la taille du point visible |

### Ce qui reste à vérifier à la main

1. Parcourir chaque page **au clavier seul** (Tab, Maj+Tab, Entrée, Espace) : tout doit être atteignable, dans un ordre logique, avec un focus visible.
2. Écouter l'accueil, une salle et une œuvre avec un **lecteur d'écran** (NVDA sous Windows, VoiceOver sous macOS).
3. Zoomer à **200 %** et passer en largeur **320 px** : rien ne doit déborder ni disparaître.
4. Prévoir des **sous-titres ou une transcription** pour les vidéos parlées et une description pour les œuvres sonores (RGAA 4.1 et 4.2).

## Conclusion

MOVING FRAME part sur de bonnes bases : la visite, l'accueil et les pages principales ne présentent aucune erreur automatique, et des choix comme le lien d'évitement ou le respect du réglage « réduire les animations » montrent que l'accessibilité a été pensée dès la conception.

Il reste des marges de progrès, surtout sur les **contrastes** et la **taille des cibles tactiles**, qui se corrigent en quelques lignes de CSS, puis sur les vérifications manuelles au clavier et au lecteur d'écran. L'accessibilité n'est pas une case à cocher une fois pour toutes mais une démarche continue : chaque nouvelle page ou œuvre ajoutée est l'occasion de refaire ces contrôles et de faire un pas de plus vers un musée ouvert à tous.
