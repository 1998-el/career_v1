# Guide de Configuration PostgreSQL

## Configuration requise pour PostgreSQL

Pour connecter votre application à une base de données PostgreSQL avec le nom de base "worker", suivez ces étapes :

### 1. Modifier le fichier .env

Remplacez le contenu actuel de votre fichier `.env` par :

```env
APP_NAME="Career Management Platform"
APP_ENV=local
APP_KEY=base64:2XdG0ut2Ul6+53UZQlX04JD3FzvpdKvSdUqArwa7LyM=
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

# Configuration PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=worker
DB_USERNAME=postgres
DB_PASSWORD=your_password_here

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="${APP_NAME}"
```

### 2. Installer PostgreSQL (si pas déjà installé)

Sur Windows :
- Télécharger PostgreSQL depuis : https://www.postgresql.org/download/windows/
- Installer avec les paramètres par défaut
- Noter le mot de passe de l'utilisateur postgres

### 3. Créer la base de données

Connectez-vous à PostgreSQL et créez la base de données :
```sql
CREATE DATABASE worker;
```

### 4. Installer l'extension PHP PostgreSQL

Assurez-vous que l'extension PHP PostgreSQL est installée :
```bash
# Vérifier si l'extension est installée
php -m | findstr pgsql
```

### 5. Installer les dépendances Laravel

```bash
composer require doctrine/dbal
```

### 6. Exécuter les migrations

```bash
php artisan migrate
```

### 7. Vérifier la connexion

```bash
php artisan tinker
>>> DB::connection()->getPdo()
```

Si tout fonctionne correctement, vous devriez voir un message de connexion réussie.
