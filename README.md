# Application de Bienveillance - Symfony

Application web développée avec Symfony pour encourager les utilisateurs à pratiquer et partager des actions bienveillantes au quotidien.

## Fonctionnalités

### Pour les visiteurs non authentifiés
- Afficher un défi aléatoire sur la page d'accueil
- Consulter la liste des défis validés
- Consulter les retours d'expérience validés
- Accéder à l'API pour récupérer un défi aléatoire

### Pour les utilisateurs authentifiés
- Proposer de nouveaux défis
- Partager leurs expériences sur les défis
- Commenter les retours d'expérience
- Faire des dons

### Pour les administrateurs
- Modérer les défis proposés
- Modérer les retours d'expérience
- Modérer les commentaires
- Gérer les utilisateurs

## Installation

1. Installer les dépendances :
```bash
composer install
```

2. Configurer la base de données dans le fichier `.env` :
```
DATABASE_URL="mysql://user:password@host:port/database?serverVersion=8&charset=utf8mb4"
```

3. Créer la base de données et les tables :
```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
```

4. Lancer le serveur de développement :
```bash
symfony server:start
```

## Structure de la base de données

L'application utilise les tables suivantes :
- `Utilisateur` : Gestion des utilisateurs et leurs rôles
- `Defi` : Défis de bienveillance (officiels ou proposés)
- `Retour` : Retours d'expérience des utilisateurs sur les défis
- `Commentaire` : Commentaires sur les retours
- `Citation` : Citations inspirantes
- `Don` : Dons des utilisateurs

## API

### Endpoint : Récupérer un défi aléatoire

**URL** : `/api/defi/aleatoire`  
**Méthode** : `GET`  
**Accès** : Public

**Réponse JSON** :
```json
{
  "id": 1,
  "titre": "Titre du défi",
  "description": "Description du défi",
  "date_creation": "2024-01-01",
  "type": "officiel"
}
```

## Documentation des routes

Voir le fichier `DOCUMENTATION_ROUTES.md` pour la liste complète des routes de l'application.

## Technologies utilisées

- Symfony 6.4
- Doctrine ORM
- Twig
- Bootstrap 5
- PHP 8.1+

## Auteur

Projet réalisé dans le cadre d'un devoir sur le framework PHP Symfony.

