# MOVING FRAME

**L'animation à l'ère du numérique**

Musée virtuel réalisé en trois jours lors du **Marathon du web 2026** (IUT de Lens, BUT 2e année, 15 au 17 décembre 2026), par l'équipe Poupoune.
Le visiteur entre dans un musée dessiné, passe le guichet, puis parcourt cinq salles consacrées à l'évolution de l'animation : pixel art et jeu vidéo, dessin numérique, images de synthèse, art génératif et création par IA.

<p align="center">
  <a href="https://moving-frame.vercel.app/"><img src="https://img.shields.io/badge/Visiter_le_mus%C3%A9e-en_ligne-0a96e6?style=for-the-badge" alt="Visiter le musée en ligne" height="44"></a>
</p>

> Démo en ligne : la version finale de l'équipe, telle que rendue, avec le vrai contenu du musée. Elle repart à neuf régulièrement : vos essais (comptes, commentaires, likes) n'y restent pas.

[![Accueil du musée](docs/captures/accueil.png)](https://moving-frame.vercel.app/)

## Fonctionnalités

- Visite des salles dans l'ordre d'un parcours, avec un plan interactif de chaque salle.
- Fiche de chaque œuvre : image, vidéo ou son, description, tags, likes, commentaires, œuvres similaires et statistiques.
- Recherche et filtrage des œuvres par nom, description, auteur, thème de salle ou tag.
- Espace d'administration : création, modification, verrouillage et suppression des salles, choix de la salle d'entrée, construction du parcours, placement des œuvres au glisser-déposer, gestion des tags.
- Comptes visiteur, commissaire et administrateur, avec des droits différents (policies Laravel).
- Page 404 personnalisée, lecteur audio personnalisé, site responsive.
- Audit d'accessibilité RGAA / WCAG et suite de tests automatisés (Pest).

| Gestion des salles | Visite sur téléphone |
|---|---|
| ![Gestion des salles](docs/captures/gestion-des-salles.png) | ![Visite sur téléphone](docs/captures/visite-telephone.png) |

## Technologies

Laravel 13 (PHP 8.3+), Fortify pour l'authentification, Blade, Alpine.js, Vite, Tailwind CSS 4, Pest, GitLab CI (déploiement par SSH et rsync).

## Équipe

- **BUT Informatique** (développement) : Marie Tiers, Maxence Royon, Alice Demey.
- **BUT MMI** (design, intégration, communication) : Noam Vin, Camille Ritaine, Lilou-Charlotte Mousset, Alexandre Drague.

## Mon rôle (Marie Tiers)

- Fonctionnalités : gestion des tags, recherche et filtrage des œuvres, œuvres similaires, statistiques d'une œuvre, plan interactif de la salle, positionnement des œuvres au glisser-déposer, page 404, lecteur audio, intégration de la vidéo du logo.
- Qualité : audit d'accessibilité RGAA / WCAG du site, tests et analyse statique, correction de bugs de droits d'accès et d'erreurs 500.
- Organisation : relecture et fusion des merge requests, gestion des jalons et des tags de version sur GitLab, wiki du projet.

## Contenu du dépôt

- Racine : l'application Laravel. Installation et déploiement : [docs/INSTALLATION.md](docs/INSTALLATION.md).
- `prototype/` : la maquette HTML du premier jour (façade, rideau, atrium, salles), avec son historique.
- `docs/accessibilite/` : l'audit et le rapport d'accessibilité.
- `public/videos/groupe-9.mp4` : la vidéo de présentation du projet, ouverte par le bouton « En savoir plus » de l'accueil.
- `livrables/` : identité graphique et articles rendus.

Le dépôt d'origine est hébergé sur le GitLab de l'Université d'Artois ; celui-ci en est une copie avec tout l'historique des commits.

## Aide de l'IA

Une partie du travail de l'équipe Info a été réalisée avec l'aide de Claude (Claude Code, IA d'Anthropic) : diagramme UML interactif, code Laravel, tests automatisés, audit d'accessibilité et résolution de conflits de fusion.
