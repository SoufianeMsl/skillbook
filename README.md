# Skillbook Academy

Boutique pédagogique de formations numériques. Le visiteur peut explorer le catalogue, consulter une fiche et constituer un panier.

[**Explorer la boutique démo ↗**](https://soufianemsl.github.io/portfolio/demos/skillbook/) · [Portfolio](https://soufianemsl.github.io/portfolio/) · [Soufiane Moslih](https://github.com/SoufianeMsl)

## Deux façons de découvrir le projet

| | Démonstration web | Application PHP |
| --- | --- | --- |
| Catalogue | Neuf exemples, catégories et recherche | Produits et catégories MySQL |
| Panier | Stockage local et simulation | Sessions PHP et quantités |
| Commandes | Simulation sans paiement | Enregistrement des lignes de commande et suivi des statuts |
| Administration | — | Utilisateurs, catalogue, commandes et tableau de bord |

La version publique repose sur [docs](docs). Elle utilise des exemples et des prix fictifs. Aucun paiement n’est traité. Les scripts PHP sont destinés au développement local.

## Installation de la version PHP

Prévoyez PHP 8 avec PDO MySQL et un serveur MySQL local. Créez une base vide nommée `skillbook` et un compte de développement dédié à cette base. Importez les deux scripts dans l’ordre avec un compte autorisé à créer les tables.

```sh
git clone https://github.com/SoufianeMsl/skillbook.git
cd skillbook
mysql -u skillbook_dev -p skillbook < database/schema.sql
mysql -u skillbook_dev -p skillbook < database/demo.sql
```

Définissez les paramètres dans l’environnement du serveur. Exemple sous Bash avec saisie masquée du mot de passe.

```bash
export DB_HOST=127.0.0.1 DB_PORT=3306
export DB_NAME=skillbook DB_USER=skillbook_dev
read -rs -p "Mot de passe MySQL " DB_PASSWORD
export DB_PASSWORD
php -S 127.0.0.1:8000
```

Ouvrez [le catalogue local](http://127.0.0.1:8000/). Pour essayer la boutique, créez un compte client de test puis ajoutez un article au panier. Réservez les fonctions d’administration à votre environnement de test. Ne placez aucune clé ou donnée client dans Git.

## Repères dans le code

- [CNX](CNX/db.php) ouvre la connexion PDO.
- [database](database) fournit le schéma et les exemples pour une base neuve.
- [produits](produits) et [cart](cart) gèrent le catalogue et la commande.
- [auth](auth) et [admin](admin) gèrent les comptes et l’espace de gestion.

Pour lancer uniquement la démo, exécutez `python -m http.server 8000 --bind 127.0.0.1 --directory docs` depuis la racine du dépôt.
