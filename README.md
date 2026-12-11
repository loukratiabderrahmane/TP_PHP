# Travaux pratiques PHP

Ce dépôt regroupe deux travaux pratiques réalisés dans le cadre
du module Développement Web Dynamique à l'ENSA de Safi.

L'objectif est de mettre en pratique les notions étudiées en cours,
notamment la programmation PHP, la gestion des formulaires,
les bases de données et les sessions.

## TP1 — Gestion des étudiants

Une application web permettant d'inscrire des étudiants et de
rechercher leurs informations dans une base de données MySQL.

### Fonctionnalités

- Inscription des étudiants.
- Validation des données côté client et serveur.
- Recherche par nom, prénom et filière.
- Enregistrement et récupération des données avec PDO.
- Interface adaptée aux différentes tailles d'écran.

## TP2 — ChatSpace

Une application de messagerie de groupe permettant à plusieurs
utilisateurs de communiquer depuis une interface web, sans
recharger la page.

### Fonctionnalités

- Création de comptes utilisateurs.
- Authentification et gestion des sessions.
- Protection des mots de passe avec password_hash().
- Envoi et réception des messages.
- Actualisation automatique avec AJAX et Fetch API.
- Affichage du nom de l'expéditeur et de la date d'envoi.
- Interface responsive.

## Technologies utilisées

| Technologie | Utilisation |
|-------------|-------------|
| PHP         | Traitement côté serveur |
| MySQL       | Gestion des données |
| PDO         | Communication avec la base de données |
| HTML / CSS  | Structure et interface |
| JavaScript  | Interactions côté client |
| AJAX        | Communication asynchrone |
| XAMPP       | Environnement de développement |

## Structure du dépôt

    TP_PHP/
    ├── TP1_Formulaire/
    ├── TP2_Chat/
    ├── .gitignore
    └── README.md

Chaque TP dispose également de sa propre branche :

- `TP1_Formulaire`
- `TP2_Chat`

La branche `main` regroupe les deux applications.

## Installation

1. Cloner le dépôt :

       git clone https://github.com/loukratiabderrahmane/TP_PHP.git

2. Placer le dossier dans `htdocs` de XAMPP.

3. Démarrer Apache et MySQL.

4. Importer le fichier `database.sql` du TP concerné
   depuis phpMyAdmin.

5. Créer le fichier de configuration de la base de données
   à partir du fichier example fourni et adapter les
   paramètres de connexion.

6. Accéder aux applications depuis le navigateur :

   - TP1 : http://localhost/TP_PHP/TP1_Formulaire/
   - TP2 : http://localhost/TP_PHP/TP2_Chat/

## Aperçu des applications

### Gestion des étudiants

Formulaire d'inscription et recherche des étudiants.

### ChatSpace

Interface de messagerie et discussion de groupe.

## Auteur

**Abderrahmane Loukrati**

Élève ingénieur en Ingénierie des Données et Intelligence
Artificielle (IDIA).

ENSA Safi — Université Cadi Ayyad.

Année universitaire 2026/2027.