# Documentation des Routes de l'Application de Bienveillance

## Routes Publiques (Accessibles sans authentification)

### Page d'accueil
- **Route**: `/`
- **Nom**: `app_home`
- **Contrôleur**: `HomeController::index()`
- **Description**: Affiche un défi aléatoire pour les visiteurs non authentifiés

### Liste des défis
- **Route**: `/defis`
- **Nom**: `app_defis_list`
- **Contrôleur**: `DefiController::list()`
- **Description**: Affiche tous les défis validés

### Détail d'un défi
- **Route**: `/defi/{id}`
- **Nom**: `app_defi_show`
- **Contrôleur**: `DefiController::show()`
- **Description**: Affiche les détails d'un défi et ses retours d'expérience

### Liste des retours
- **Route**: `/retours`
- **Nom**: `app_retours_list`
- **Contrôleur**: `RetourController::list()`
- **Description**: Affiche tous les retours d'expérience validés

### Détail d'un retour
- **Route**: `/retour/{id}`
- **Nom**: `app_retour_show`
- **Contrôleur**: `RetourController::show()`
- **Description**: Affiche un retour d'expérience et ses commentaires

### Authentification
- **Route**: `/login`
- **Nom**: `login`
- **Contrôleur**: `SecurityController::login()`
- **Description**: Page de connexion

- **Route**: `/register`
- **Nom**: `app_register`
- **Contrôleur**: `SecurityController::register()`
- **Description**: Page d'inscription

- **Route**: `/logout`
- **Nom**: `logout`
- **Contrôleur**: `SecurityController::logout()`
- **Description**: Déconnexion (gérée par le firewall Symfony)

## Routes Utilisateur Authentifié (ROLE_USER requis)

### Proposer un défi
- **Route**: `/defi/nouveau`
- **Nom**: `app_defi_new`
- **Contrôleur**: `DefiController::new()`
- **Description**: Permet aux utilisateurs authentifiés de proposer un nouveau défi

### Partager une expérience
- **Route**: `/defi/{id}/retour/nouveau`
- **Nom**: `app_retour_new`
- **Contrôleur**: `RetourController::new()`
- **Description**: Permet de partager une expérience sur un défi

### Ajouter un commentaire
- **Route**: `/retour/{id}/commentaire/nouveau`
- **Nom**: `app_commentaire_new`
- **Contrôleur**: `CommentaireController::new()`
- **Description**: Permet d'ajouter un commentaire sur un retour d'expérience

### Faire un don
- **Route**: `/don/nouveau`
- **Nom**: `app_don_new`
- **Contrôleur**: `DonController::new()`
- **Description**: Permet de faire un don à l'application

## Routes Administrateur (ROLE_ADMIN requis)

### Tableau de bord admin
- **Route**: `/admin`
- **Nom**: `app_admin`
- **Contrôleur**: `AdminController::index()`
- **Description**: Tableau de bord avec statistiques et liens vers les sections de modération

### Gestion des défis
- **Route**: `/admin/defis`
- **Nom**: `app_admin_defis`
- **Contrôleur**: `AdminController::defis()`
- **Description**: Liste tous les défis (validés et en attente)

- **Route**: `/admin/defi/{id}/valider`
- **Nom**: `app_admin_defi_valider`
- **Contrôleur**: `AdminController::validerDefi()`
- **Description**: Valide un défi en attente

- **Route**: `/admin/defi/{id}/supprimer`
- **Nom**: `app_admin_defi_supprimer`
- **Contrôleur**: `AdminController::supprimerDefi()`
- **Description**: Supprime un défi

### Gestion des retours
- **Route**: `/admin/retours`
- **Nom**: `app_admin_retours`
- **Contrôleur**: `AdminController::retours()`
- **Description**: Liste tous les retours (validés et en attente)

- **Route**: `/admin/retour/{id}/valider`
- **Nom**: `app_admin_retour_valider`
- **Contrôleur**: `AdminController::validerRetour()`
- **Description**: Valide un retour en attente

- **Route**: `/admin/retour/{id}/supprimer`
- **Nom**: `app_admin_retour_supprimer`
- **Contrôleur**: `AdminController::supprimerRetour()`
- **Description**: Supprime un retour

### Gestion des commentaires
- **Route**: `/admin/commentaires`
- **Nom**: `app_admin_commentaires`
- **Contrôleur**: `AdminController::commentaires()`
- **Description**: Liste tous les commentaires (validés et en attente)

- **Route**: `/admin/commentaire/{id}/valider`
- **Nom**: `app_admin_commentaire_valider`
- **Contrôleur**: `AdminController::validerCommentaire()`
- **Description**: Valide un commentaire en attente

- **Route**: `/admin/commentaire/{id}/supprimer`
- **Nom**: `app_admin_commentaire_supprimer`
- **Contrôleur**: `AdminController::supprimerCommentaire()`
- **Description**: Supprime un commentaire

### Gestion des utilisateurs
- **Route**: `/admin/utilisateurs`
- **Nom**: `app_admin_utilisateurs`
- **Contrôleur**: `AdminController::utilisateurs()`
- **Description**: Liste tous les utilisateurs

- **Route**: `/admin/utilisateur/{id}/supprimer`
- **Nom**: `app_admin_utilisateur_supprimer`
- **Contrôleur**: `AdminController::supprimerUtilisateur()`
- **Description**: Supprime un utilisateur

## API (Publique)

### Récupérer un défi aléatoire
- **Route**: `/api/defi/aleatoire`
- **Nom**: `api_defi_aleatoire`
- **Contrôleur**: `ApiController::defiAleatoire()`
- **Méthode**: `GET`
- **Description**: Retourne un défi validé aléatoire au format JSON
- **Réponse JSON**:
  ```json
  {
    "id": 1,
    "titre": "Titre du défi",
    "description": "Description du défi",
    "date_creation": "2024-01-01",
    "type": "officiel"
  }
  ```
- **Codes de réponse**:
  - `200`: Succès
  - `404`: Aucun défi disponible

## Hiérarchie des Rôles

- **ROLE_USER**: Utilisateur authentifié (peut proposer des défis, partager des expériences, commenter)
- **ROLE_MODERATEUR**: Modérateur (hérite de ROLE_USER, peut voir les contenus en attente)
- **ROLE_ADMIN**: Administrateur (hérite de ROLE_MODERATEUR, accès complet à l'administration)

## Notes

- Tous les contenus proposés par les utilisateurs (défis, retours, commentaires) sont en attente de modération par défaut
- Seuls les contenus validés sont visibles par les utilisateurs non administrateurs
- Les administrateurs peuvent voir et gérer tous les contenus, y compris ceux en attente

