
# Appfreshopia

Bienvenue dans Appfreshopia — une petite application PHP pour gérer un panier, passer des commandes et administrer le contenu via un espace d'administration.

## Description

Appfreshopia est une application web PHP conçue pour une boutique simple. Elle fournit :
- un catalogue de produits (fichiers front-end simples),
- un panier (`panier.php`, `ajouter_panier.php`, `modifier_panier.php`),
- un processus de validation de commande (`valider_commande.php`),
- une zone d'administration pour gérer le site (`admin_dashboard.php`),
- une gestion basique des connexions (`connexion.php`, `logout.php`).

Le projet est volontairement léger et pensé pour tourner localement via MAMP (ou tout autre serveur Apache + PHP + MySQL).

## Arborescence principale

- `freshopia.php` — page d'accueil / point d'entrée public
- `panier.php` — affichage du panier
- `ajouter_panier.php` — ajoute un article au panier
- `modifier_panier.php` — modifie les quantités du panier
- `valider_commande.php` — validation / envoi de la commande
- `connexion.php` — formulaire de connexion pour l'administration
- `admin_dashboard.php` — tableau de bord de l'espace admin
- `logout.php` — déconnexion
- `test_mamp.php` — script de test pour vérifier l'environnement MAMP
- `config/` — configuration et fichiers liés à la base de données
  - `bd_kemla.sql` — sauvegarde / export SQL du schéma et données initiales
  - `db.php` — connexion à la base de données (modifiez les identifiants ici)
  - `cookies.php` — gestion des cookies et consentement
- `images/` — images utilisées par l'application

## Technologies utilisées

- Langage : PHP (compatible PHP 7.x / 8.x selon votre configuration)
- Serveur : Apache (via MAMP sous macOS/Windows ou équivalent)
- Base de données : MySQL / MariaDB (fichier d'export : `config/bd_kemla.sql`)
- Authentification : session PHP (fichier `connexion.php` / `logout.php`)
- Stockage du code : fichiers PHP plats (pas de framework)

## Base de données (BD)

1. Le fichier `config/bd_kemla.sql` contient le schéma et les données initiales à importer.
2. Ouvrez phpMyAdmin (ou un client MySQL) et créez une base de données (ex. `appfreshopia`).
3. Importez `config/bd_kemla.sql` dans la base de données créée.
4. Configurez la connexion DB dans `config/db.php` : renseignez l'hôte, le nom de la BD, l'utilisateur et le mot de passe.

Recommandations de sécurité :
- Utiliser des utilisateurs MySQL avec des droits minimaux pour l'application.
- Activer les requêtes préparées (PDO or mysqli prepared statements) pour éviter les injections SQL.

## Espace administrateur

- Accès : utilisez `connexion.php` pour vous authentifier. ( email:admin@gmail.com / mdp:admin123 )
-  Une fois connecté, vous êtes redirigé vers `admin_dashboard.php`.
- Fonctions : tableau de bord, gestion basique des commandes / consultations. Le code d'administration est minimal et prévu pour être étendu.



