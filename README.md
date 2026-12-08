# MonÉvénement — Application de gestion des événements

Application web en **PHP natif, PDO, MySQL, HTML, CSS et JavaScript**. Aucun Laravel, framework ou Composer requis.

## Prérequis
- PHP 8.1+ avec PDO et pdo_mysql
- MySQL 8+ ou MariaDB
- Apache (XAMPP/WAMP) ou serveur PHP intégré

## Installation locale
1. Créer une base MySQL nommée `gestion_evenements`.
2. Importer `database/schema.sql` via phpMyAdmin.
3. Vérifier les paramètres de connexion dans `app/config/database.php`.
4. Avec XAMPP, placer le dossier dans `htdocs` et ouvrir `http://localhost/gestion-evenements/public/`.
5. Ou depuis la racine du projet, lancer `php -S localhost:8000 -t public`, puis ouvrir `http://localhost:8000`.

Le premier compte créé reçoit le rôle administrateur. Les comptes suivants sont participants. L'administrateur peut attribuer les rôles administrateur, organisateur ou participant depuis la page Utilisateurs.

## Espaces et fonctionnalités

### Administrateur
- Tableau de bord et statistiques globales
- Gestion des utilisateurs et attribution des rôles
- Création, modification et suppression des événements
- Gestion complète des lieux
- Consultation de toutes les inscriptions et participations
- Consultation des listes de présence

### Organisateur
- Tableau de bord de ses événements
- Création et modification de ses événements
- Consultation des inscrits à ses événements
- Validation, refus ou annulation des inscriptions
- Enregistrement des présences (présent / absent)
- Impression ou export PDF via la fonction d'impression du navigateur

### Participant
- Consultation et recherche des événements
- Consultation des détails (date, heures, lieu, organisateur, places disponibles)
- Demande d'inscription et annulation
- Consultation de ses participations et de l'historique des présences
- Modification du profil

## Sécurité
- Mots de passe hachés avec `password_hash` / `password_verify`
- Requêtes préparées PDO
- Sessions PHP et régénération d'identifiant à la connexion
- Protection CSRF des formulaires POST
- Contrôle d'accès par rôle et vérification de propriété des événements

## Notes
- Les demandes d'inscription sont créées avec le statut « en attente » et doivent être confirmées par un administrateur ou l'organisateur.
- La capacité d'un événement ne peut pas dépasser celle du lieu.
- Aucun composant Laravel/Blade, aucune migration Laravel, aucun package Composer.
