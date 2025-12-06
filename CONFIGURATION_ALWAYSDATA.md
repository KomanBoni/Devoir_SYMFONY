# Configuration AlwaysData

## Étape 1 : Créer le fichier .env.local

Créez un fichier `.env.local` à la racine du projet avec le contenu suivant :

```env
###> symfony/framework-bundle ###
APP_ENV=dev
APP_SECRET=votre-cle-secrete-changez-moi-en-production
###< symfony/framework-bundle ###

###> doctrine/doctrine-bundle ###
DATABASE_URL="mysql://koman:DemarZorojuro3005@mysql-koman.alwaysdata.net:3306/koman_admin?serverVersion=8&charset=utf8mb4"
###< doctrine/doctrine-bundle ###
```

## Étape 2 : Créer les migrations

```bash
php bin/console make:migration
```

## Étape 3 : Exécuter les migrations

```bash
php bin/console doctrine:migrations:migrate
```

Cela créera toutes les tables dans votre base de données AlwaysData.

## Alternative : Utiliser schema:update (si les tables n'existent pas)

Si vous préférez créer les tables directement sans migrations :

```bash
php bin/console doctrine:schema:update --force
```

**Note** : Cette commande supprimera et recréera les tables si elles existent déjà. Utilisez-la avec précaution en production.

