# Gestion des événements — PHP natif

Application de gestion d'événements développée en **PHP natif**, PDO et MySQL (sans Laravel, sans framework et sans Composer).

## Prérequis
- PHP 8.1+ avec extensions PDO et pdo_mysql
- MySQL 8+ ou MariaDB
- Apache (XAMPP/WAMP) ou serveur PHP intégré

## Installation
1. Créer une base MySQL nommée `gestion_evenements`.
2. Importer `database/schema.sql` dans phpMyAdmin ou MySQL.
3. Modifier les paramètres dans `app/config/database.php`.
4. Placer le dossier `gestion-evenements` dans `htdocs` (XAMPP), puis ouvrir `http://localhost/gestion-evenements/public/`.
5. Pour le serveur intégré depuis le dossier du projet : `php -S localhost:8000 -t public`, puis ouvrir `http://localhost:8000`.

Le premier compte créé reçoit le rôle administrateur. Les comptes suivants sont participants. L'administrateur peut changer les rôles.

## Fonctionnalités
- Inscription, connexion et déconnexion sécurisées (password_hash/password_verify)
- Sessions PHP et protection CSRF
- Profils utilisateur
- Rôles : admin, organizer, participant
- Gestion des lieux et des événements
- Inscription et annulation aux événements
- Gestion des inscriptions par organisateur

Aucun composant Laravel/Blade, aucune migration Laravel, aucun package Composer.
