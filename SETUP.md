# 🚀 Guide de Configuration Corrigé

## Étapes de configuration rapide

### Backend - Configuration Laravel

```bash
cd backend

# 1. Installer les dépendances
composer install

# 2. Générer la clé d'application (si pas déjà fait)
php artisan key:generate

# 3. Créer la base de données
# IMPORTANT: Assurez-vous que MySQL est en cours d'exécution
# Windows: Utilisez XAMPP, WAMP, Laragon ou tout autre serveur MySQL

# 4. Exécuter les migrations
php artisan migrate

# 5. Démarrer le serveur (dans un nouveau terminal)
php artisan serve
# Le serveur sera disponible à http://localhost:8000
```

### Frontend - Configuration Angular

```bash
cd frontend

# 1. Installer les dépendances
npm install

# 2. Démarrer le serveur de développement (dans un nouveau terminal)
ng serve
# Accédez à http://localhost:4200
```

### 🔧 Configuration de la base de données

Vérifiez que `.env` backend contient:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
CACHE_STORE=array
```

Si vous n'avez pas créé la base de données:

```bash
# Avec MySQL CLI
mysql -u root -p
> CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
> EXIT;
```

### ✅ Vérifier que tout fonctionne

1. **Backend** - Vérifiez dans le navigateur:
    - `http://localhost:8000/api/register` (POST) - Créer un compte
    - `http://localhost:8000/api/login` (POST) - Se connecter

2. **Frontend** - Accédez à:
    - `http://localhost:4200`
    - Enregistrez-vous ou connectez-vous
    - Les tâches doivent se charger

### 🛠️ Commandes utiles

```bash
# Backend
php artisan tinker                  # Interactive shell
php artisan migrate:reset          # Réinitialiser les migrations
php artisan migrate:fresh          # Réinitialiser + réappliquer
php artisan cache:clear            # Vider le cache

# Frontend
ng serve --open                    # Démarrer et ouvrir le navigateur
npm run build                      # Build de production
npm run build -- --optimization   # Build optimisé
```

### ⚠️ Dépannage courant

**Les tâches ne se chargent pas:**

- Vérifiez que MySQL est en cours d'exécution
- Vérifiez les migrations: `php artisan migrate:status`
- Vérifiez les erreurs: `php artisan tinker` puis `Task::all()`

**Erreur CORS:**

- Assurez-vous que le backend écoute sur `http://localhost:8000`
- Vérifiez que `FRONTEND_URL` n'est pas défini dans `.env` (ou défini à `http://localhost:4200`)

**Erreur d'authentification:**

- Vérifiez que le token est stocké dans localStorage
- Ouvrez DevTools > Application > Local Storage

### 📊 Variables d'optimisation déjà appliquées

✅ **Backend:**

- Pagination des requêtes (max 50 items)
- Select limité des colonnes
- Eager loading des relations
- Indexes de base de données
- Headers Cache-Control

✅ **Frontend:**

- Lazy loading des routes
- OnPush change detection
- Caching client-side
- Compression HTTP

## Prochaines étapes (optionnel)

- Activer Redis pour plus de performance
- Ajouter des tests unitaires
- Déployer en production
