# MonEvenement

Plateforme web de gestion des événements universitaires et professionnels.

## Technologies
- Laravel 13 / PHP 8.3+
- Blade (HTML)
- CSS personnalisé
- JavaScript vanilla
- MySQL ou MariaDB

## Fonctionnalités de cette première version
- Tableau de bord avec indicateurs
- Catalogue et fiches détaillées des événements
- Création et validation des événements
- Catégories : conférences, forums, formations, séminaires, ateliers, réunions, activités culturelles et journées portes ouvertes
- Interface responsive violet / corail / crème / midnight

## Installation
1. Dans un terminal, entrer dans `mon-evenement-laravel`.
2. Installer les dépendances : `composer install`.
3. Copier `.env.example` vers `.env` (Windows PowerShell : `Copy-Item .env.example .env`).
4. Créer une base MySQL nommée `mon_evenement`, puis renseigner DB_USERNAME et DB_PASSWORD dans `.env`.
5. Générer la clé : `php artisan key:generate`.
6. Créer les tables et les catégories : `php artisan migrate --seed`.
7. Lancer : `php artisan serve`.
8. Ouvrir http://127.0.0.1:8000.

Cette branche contient une première version fonctionnelle du catalogue et de la création d'événements. L'authentification, les permissions par rôle et les inscriptions des participants constituent les prochaines étapes.