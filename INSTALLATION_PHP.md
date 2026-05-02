# Installation du Projet PHP/MySQL

## Prérequis
- XAMPP/WAMP/MAMP (avec Apache, MySQL et PHP activés)
- Navigateur web

## Étapes d'installation

### 1. Placer le projet dans le dossier htdocs
Copiez le dossier entier `autok` dans le dossier `htdocs` de votre serveur (ex: `C:\xampp\htdocs\autok` sous Windows).

### 2. Créer la base de données
1. Ouvrez phpMyAdmin (généralement accessible à l'adresse http://localhost/phpmyadmin)
2. Créez une nouvelle base de données nommée `luxe_auto_db`
3. Importez le fichier `database.sql` dans cette base de données

### 3. Configurer la connexion à la base de données
Ouvrez le fichier `config.php` et vérifiez les paramètres de connexion :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'luxe_auto_db');
define('DB_USER', 'root'); // Nom d'utilisateur MySQL
define('DB_PASS', '');     // Mot de passe MySQL (généralement vide pour XAMPP)
```

### 4. Activer le mod_rewrite (pour les URLs propres)
Si vous utilisez Apache, assurez-vous que le module mod_rewrite est activé dans votre configuration Apache.

### 5. Accéder au site
- Site principal : http://localhost/autok/
- Panneau d'administration : http://localhost/autok/admin.php

## Identifiants de connexion Admin
- Nom d'utilisateur : `admin`
- Mot de passe : `password` (ou utilisez le hash dans la base de données)

**Important :** Pour l'admin, le mot de passe initial est haché dans la base de données. Vous pouvez le modifier dans phpMyAdmin ou créer un nouvel utilisateur.

## Fonctionnalités
- Affichage des voitures
- Filtrage par catégorie
- Recherche
- Gestion des favoris
- Panier d'achat
- Panneau d'administration complet (CRUD)
- Gestion des commandes clients
