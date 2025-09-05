# Guide de Test API Manager Carrée

## 🚀 Démarrage rapide

### 1. Démarrer le serveur Laravel
```bash
php artisan serve
```
Le serveur sera accessible sur `http://localhost:8000`

### 2. Importer dans Postman
1. Ouvrir Postman
2. Cliquer sur "Import" 
3. Sélectionner `postman_collection.json`
4. Importer `postman_environment.json`

### 3. Configuration de la base de données
```bash
# Créer la base de données
php artisan migrate:fresh

# Optionnel : ajouter des données de test
php artisan db:seed
```

## 📋 Tests par étapes

### Étape 1 : Inscription initiale
**Endpoint:** `POST /api/auth/register/step1`
- Utiliser les données de test fournies
- Vérifier la réponse 201 Created
- Noter l'ID utilisateur retourné

### Étape 2 : Vérification email
**Endpoint:** `POST /api/auth/register/step2/verify-email`
- Pour les tests, récupérer le code depuis les logs :
```bash
# Dans le fichier storage/logs/laravel.log
# Chercher : "Email verification code: XXXXXX"
```

### Étape 3 : Complétion du profil
**Endpoint:** `POST /api/auth/register/step3/complete-profile`
- Utiliser l'ID utilisateur de l'étape 1
- Tous les champs sont optionnels sauf `user_id` et `birth_date`

### Étape 4 : Connexion
**Endpoint:** `POST /api/auth/login`
- Utiliser les mêmes identifiants que l'inscription
- Postman gère automatiquement le cookie de session

### Étape 5 : Routes protégées
**Endpoints nécessitant une authentification:**
- `GET /api/user`
- `GET /api/profile`
- `PUT /api/profile`
- `PUT /api/profile/career`

## 🔧 Données de test alternatives

### Utilisateur 1 - Développeur
```json
{
  "first_name": "Marie",
  "last_name": "Martin",
  "email": "marie.martin@example.com",
  "password": "dev123456",
  "birth_date": "1992-08-20",
  "current_position": "Full Stack Developer",
  "current_company": "StartupXYZ",
  "years_experience": 4
}
```

### Utilisateur 2 - Designer
```json
{
  "first_name": "Pierre",
  "last_name": "Bernard",
  "email": "pierre.bernard@example.com",
  "password": "design789",
  "birth_date": "1988-03-15",
  "current_position": "UX/UI Designer",
  "current_company": "Design Studio",
  "years_experience": 8
}
```

### Utilisateur 3 - Manager
```json
{
  "first_name": "Sophie",
  "last_name": "Dubois",
  "email": "sophie.dubois@example.com",
  "password": "manage2024",
  "birth_date": "1985-11-10",
  "current_position": "Product Manager",
  "current_company": "Tech Solutions",
  "years_experience": 12
}
```

## 🐛 Dépannage

### Erreur 404
- Vérifier que `php artisan serve` est en cours d'exécution
- Vérifier l'URL complète : `http://localhost:8000/api/...`

### Erreur 422 (Validation)
- Vérifier que tous les champs requis sont présents
- Vérifier le format de l'email
- Vérifier que le mot de passe fait au moins 8 caractères

### Erreur 401 (Non autorisé)
- S'assurer d'être connecté avant d'accéder aux routes protégées
- Vérifier que le cookie de session est bien transmis

### Code de vérification email
Pour les tests en développement, vous pouvez :
1. Vérifier les logs Laravel : `storage/logs/laravel.log`
2. Utiliser MailHog ou Mailtrap pour capturer les emails
3. Temporairement, modifier le service pour retourner le code dans la réponse

## 📊 Scripts de test Postman

### Test de validation automatique
Les scripts de test Postman incluent :
- Vérification des codes de statut
- Sauvegarde automatique de l'ID utilisateur
- Validation de la structure JSON

### Variables d'environnement
- `base_url`: URL de base de l'API
- `email`: Email de l'utilisateur de test
- `password`: Mot de passe de l'utilisateur
- `user_id`: ID de l'utilisateur (automatiquement rempli)

## 📝 Notes importantes

1. **Environnement de développement**: Utilisez `localhost:8000`
2. **HTTPS en production**: Remplacer `http://` par `https://`
3. **Base de données**: Les IDs commencent à 1 après un `migrate:fresh`
4. **Cookies**: Postman gère automatiquement la session après le login
5. **Tests automatisés**: Les scripts inclus valident les réponses JSON

## 🔄 Flux de test complet

1. **Register Step 1** → **Verify Email** → **Complete Profile** → **Login** → **Test Protected Routes**
2. **Login** → **Get User Info** → **Update Profile** → **Logout**
3. **Register** → **Resend Code** → **Verify** → **Complete Profile**
