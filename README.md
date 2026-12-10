# VietnamEats

Site de commande en ligne d'un restaurant vietnamien fictif, réalisé en PHP pendant ma 2ᵉ année de BUT Informatique
à l'IUT d'Amiens (octobre 2023 – janvier 2024) : premier site e-commerce de la promotion.

Catalogue de plats, panier enregistré en base, commande avec adresses de facturation et de livraison,
paiement par la plateforme e-Transactions du Crédit Agricole, et petite API REST protégée par jeton.

![Parcours de commande : catalogue, panier, commande, paiement](docs/parcours.jpg)

## Pourquoi un seul commit

Ce dépôt est une **reconstitution faite en décembre 2026**, publiée en une fois.

Le projet d'origine a été développé sous PhpStorm et déployé sur un hébergement Plesk de l'IUT, sans dépôt Git.
L'hébergement a fermé et, dans ma copie locale, une grande partie des fichiers était vide (37 sur 54).
Il me restait :

- le routeur, le `.htaccess` et quelques contrôleurs et vues, intacts ;
- le dump de la base (structure des tables, catalogue et actualités) ;
- la page d'accueil, conservée par l'archive web (août 2024), qui donne la charte graphique.

Pour pouvoir montrer le projet, je l'ai remis en route avec l'aide de Claude Code (assistant de programmation).
Il n'y a donc pas d'historique de développement à montrer : un seul commit, et ce fichier pour le dire.

## Ce qui est d'origine, ce qui a été refait

| Fichiers | État |
| --- | --- |
| `index.php`, `.htaccess`, `controller/c-accueil.php`, `c-mentions-legales.php`, `c-test-produit.php`, `vue/v-accueil.php`, `vue/actualite/v-lstActualite.php` | D'origine, inchangés |
| `controller/c-actualite.php`, `c-produit.php`, `c-test-api-commande.php`, `vue/inc/inc.header.php` | D'origine, corrigés (requêtes préparées, configuration, badge du panier) |
| `vue/inc/inc.head.php`, `inc.footer.php` | Repris de la page archivée |
| Panier, commande, paiement, API, autres vues, `style.css`, `config/`, `model/` | Réécrits |

Les fichiers réécrits suivent la structure d'une autre version du même sujet (même découpage MVC, mêmes tables),
et le front des pages manquantes a été refait dans la charte de la page d'accueil.

Corrections apportées au passage :

- requêtes SQL préparées partout (une injection SQL existait sur la page actualité) ;
- aucun secret dans le code : base, jeton d'API et clés de paiement sont lus dans un fichier `.env` non versionné ;
- la commande n'est marquée payée que par la notification serveur de la banque, dont la signature RSA est vérifiée,
  et non par la page de retour vue par le client ;
- le stock est réservé à l'ajout au panier et rendu au retrait, dans une transaction.

## Données et images

- Les données de la base sont des données de démonstration : client fictif, catalogue et actualités d'origine.
  Le dump d'origine contenait des données personnelles et n'est pas publié.
- Le client est fixé dans `index.php` (`$_SESSION['idClient'] = 1`) : il n'y avait pas de compte client dans le sujet.
- Les photos des plats, du restaurant et des actualités viennent de Wikimedia Commons, dans le domaine public ou sous licence CC0.
- Le logo, généré par IA à l'époque, a été retouché (fautes d'orthographe corrigées, couleurs).

## Lancer le projet

Prérequis : PHP 8 (testé avec 8.2, extension `pdo_mysql`), MySQL ou MariaDB (testé avec MariaDB 10.4).

```sh
# 1. Base de données
mysql -u root -e "CREATE DATABASE vietnameats CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root --default-character-set=utf8mb4 vietnameats < database/vietnameats.sql

# 2. Configuration : copier puis compléter
cp .env.example .env

# 3. Serveur de développement (le routeur reprend les règles du .htaccess)
php -S localhost:8000 dev-router.php
```

Sous Apache (XAMPP, Plesk…), le `.htaccess` suffit, à condition que le site soit à la racine du domaine.

Le paiement n'a pas été rejoué contre la plateforme de la banque lors de la reconstitution :
il faut des identifiants e-Transactions de test pour le faire.
Les pages de retour se consultent directement : `/paiementeffectue/`, `/paiementannule/`, `/paiementrefuse/`, `/paiementattente/`.

## API

Toutes les routes attendent une requête `POST` avec le champ `HTTP_AUTHORIZATION` égal à `API_TOKEN`.

| Route | Réponse |
| --- | --- |
| `/api/` | Catalogue des plats |
| `/api/commande/` · `/api/commande/{id}/` | Commandes, ou une commande avec ses lignes |
| `/api/paiement/` · `/api/paiement/{id}/` | Paiements reçus |
