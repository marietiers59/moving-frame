## Galerie virtuelle

Groupe but26_groupe9

## Version initiale

Pour lancer avec succès une première version de votre site web pendant la phase de développement, il faut exécuter les
commandes suivantes sur votre machine de développement :

```shell
# A partir de la racine de votre projet

# installation des dépendances
composer install 
# installation des outils pour la construction du front
npm install 
# liaison avec le SGBD et la base de données utilisée
cp .env.example .env


#########################################################
#
# Ici il faut modifier en particulier les variables suivantes
#
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=marathon_24
# DB_USERNAME=root
# DB_PASSWORD=
#
#
#########################################################

# Génération de la clé initiale

php artisan key:generate

# génération des tables dans votre base de données

php artisan migrate

# ou pour ré-initialiser

php artisan migrate:fresh

# Initialisation des données de départ

cp -r resources/images storage/app/public

# Création du lien physique en storage/app/public et public/storage

php artisan storage:link

# Ajout de données aléatoire dans les tables de la base de données

php artisan db:seed

# Lancement de l'application web pour le développement

composer run dev
```

Si toutes les commandes précédentes ont été exécutées, votre application doit être accessible à
l'adresse [http://localhost:8000](http://localhost:8000)

## Le déploiement sur la machine marathon

Chaque modification de la branche main de votre projet sur [gitlab](https://gitlab.univ-artois.fr) entraine le
déploiement de votre site sur la machine marathon.

### Création des variables d'environnement

Pour que le déploiement se déroule bien, il faut configurer deux variables dans votre projet sur gitlab.

- Une variable `NAME` qui doit contenir votre nom de login sur la machine marathon qui vous a été délivré en début de
  marathon.
- Une variable `SSH_PRIVATE_KEY` qui doit contenir votre clé privée qui a été calculée pour vous et qui se trouve dans
  le fichier `~/.ssh/id_rsa` sur la machine marathon.

Pour modifier ces 2 variables, il faut

1. afficher dans votre navigateur, la page de votre projet sur gitlab.

   ![](./resources/docs/images/projet_gitlab.png)

2. Puis sélectionner _Paramètres_ ou _Setting_ et l'entrée _intégration et livraisons continues_ ou _CI/CD_.

   ![](./resources/docs/images/entree_variables.png)

3. Créez la variable `NAME`

   ![](./resources/docs/images/cle_name.png)
4. Créez la variable `SSH_PRIVATE_KEY`

   ![](./resources/docs/images/cle_ssh_private_key.png)

**Sélectionnez l'option "Visible" dans la catégorie "Visibility, protection et masquage" pour que la variable soit
accessible dans les _pipelines_ de votre projet.**

### Commandes sur la machine marathon

Lors du premier déploiement, vous devez initialiser l'environnement de votre site sur le serveur marathon.

Comme, la connexion avec la base de données.
Pour cela, vous devez à nouveau modifier le fichier `.env`.

Les commandes à taper lors du premier déploiement :

```shell
# liaison avec le SGBD et la base de données utilisée
cp .env.example .env

#########################################################
#
# Ici il faut modifier en particulier les variables suivantes
#
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=but25_groupeXX
# DB_USERNAME=but25_groupeXX
# DB_PASSWORD=password_but25_groupeXX
#
# L'application n'est pas servie à la racine du domaine mais dans un sous-répertoire
# (http://marathon.ipa.iutlens.local/~but25_groupeXX). APP_URL et ASSET_URL doivent donc
# TOUTES LES DEUX contenir ce chemin complet, y compris le sous-répertoire :
#
# APP_URL=http://marathon.ipa.iutlens.local/~but25_groupeXX
# ASSET_URL=http://marathon.ipa.iutlens.local/~but25_groupeXX
#
# Et le disque utilisé pour les fichiers "uploadés" doit être "public" (pas "local") :
#
# FILESYSTEM_DISK=public
#
#########################################################

# Génération de la clé initiale

php artisan key:generate

# génération des tables dans votre base de données

php artisan migrate

# ou pour ré-initialiser

php artisan migrate:fresh

# Initialisation des données de départ

cp -r resources/images storage/app/public

# Création du lien physique en storage/app/public et public/storage

php artisan storage:link

# Ajout de données aléatoire dans les tables de la base de données

php artisan db:seed

# Installation des outils pour la construction du front et compilation des assets.
# IMPORTANT : ASSET_URL doit déjà être correctement positionnée dans le .env ci-dessus
# AVANT cette étape, car elle est figée en dur dans les CSS compilés (polices notamment) :
# relancer `npm run build` si vous modifiez APP_URL/ASSET_URL après coup.

npm install
npm run build

```

À partir de là, votre site doit être visible avec l'url : `http://marathon/~but25_groupeXX` avec `XX` votre numéro
de groupe.

> **Attention** : si vous utilisez `php artisan config:cache` sur la machine marathon, les valeurs de `.env`
> (notamment `APP_URL`, `ASSET_URL`, `FILESYSTEM_DISK`) sont figées dans `bootstrap/cache/config.php`. Toute
> modification ultérieure du `.env` doit être suivie d'un nouveau `php artisan config:cache` (ou
> `php artisan config:clear`), sinon les anciennes valeurs restent utilisées silencieusement.  
  
  
# Aide aux développeurs

[Visualiser l'UML interactif](https://claude.ai/artifact/3pgXkT4i9ESPYcfFQeS5WF)

| Lettre | HTTP (route) | Eloquent | SQL |
|---|---|---|---|
| C (Create) | `POST /…` | créer un modèle | INSERT |
| R (Read) | `GET /…` | lire un ou plusieurs modèles | SELECT |
| U (Update) | `PUT /…/{tag}` | modifier le modèle | UPDATE |
| D (Delete) | `DELETE /…/{tag}` | supprimer le modèle | DELETE |

## Aide de l'IA

Ce projet a été réalisé avec l'aide de Claude (Claude Code, IA d'Anthropic) pour une partie du
travail de l'équipe Info : diagramme UML interactif, code Laravel (contrôleurs, policies, routes,
vues HTML sans style, composants Alpine.js), tests automatisés, audit d'accessibilité et
résolution de conflits de fusion.
