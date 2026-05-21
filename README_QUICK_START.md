# 📋 Task Management System - Guide de démarrage rapide

## 🚀 Démarrage en 5 minutes

### Prérequis

- **PHP 8.2+** : [Télécharger](https://www.php.net/downloads)
- **Composer** : [Télécharger](https://getcomposer.org/download/)
- **Node.js 18+** : [Télécharger](https://nodejs.org/)
- **MySQL 8.0+** : [XAMPP](https://www.apachefriends.org/) ou [Laragon](https://laragon.org/)

### Installation rapide

#### 1️⃣ Terminal 1 - Backend

```bash
cd backend
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

✅ Le backend sera accessible à **http://localhost:8000**

#### 2️⃣ Terminal 2 - Frontend

```bash
cd frontend
npm install
ng serve
```

✅ Le frontend sera accessible à **http://localhost:4200**

#### 3️⃣ Ouvrez dans votre navigateur

```
http://localhost:4200
```

## 📝 Utilisation

### 1. Créer un compte

- Cliquez sur "Créer un compte"
- Remplissez le formulaire (nom, email, mot de passe)
- Vous serez automatiquement connecté

### 2. Gérer vos tâches

- **Créer** : Bouton "➕ Nouvelle tâche"
- **Modifier** : Cliquez sur le crayon ✏️
- **Supprimer** : Cliquez sur la corbeille 🗑️
- **Filtrer** : Voir les statistiques en haut

## 🔧 Configuration de la base de données

### Créer la base de données (une seule fois)

**Avec MySQL CLI :**

```bash
mysql -u root -p
CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Avec phpMyAdmin :**

1. Ouvrez http://localhost/phpmyadmin
2. Créez une nouvelle base de données nommée `task_manager`
3. Charset: `utf8mb4` | Collation: `utf8mb4_unicode_ci`

### Vérifier la configuration

Vérifiez que le fichier `backend/.env` contient :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
CACHE_STORE=array
```

## 🎯 Architecture

### Backend (Laravel 12)

- **API REST** pour la gestion des tâches
- **Authentification** avec Sanctum (tokens)
- **Base de données** MySQL avec migrations
- **Optimisations** : Pagination, Select limité, Indexes

### Frontend (Angular 21)

- **Interface moderne** avec Bootstrap 5
- **Lazy loading** des routes
- **OnPush change detection** pour la performance
- **Caching client-side** des requêtes

## 📊 API Documentation

### Authentification

**Register (POST)** `/api/register`

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**

```json
{
    "token": "1|abcdef...",
    "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```

**Login (POST)** `/api/login`

```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Logout (POST)** `/api/logout` _(protégé)_

### Tâches

**Lister les tâches (GET)** `/api/tasks?page=1&limit=10` _(protégé)_

```json
{
    "data": [
        {
            "id": 1,
            "title": "Faire la lessive",
            "description": "Laver tous les vêtements",
            "status": "todo",
            "deadline": "2026-05-25",
            "created_at": "2026-05-20T20:00:00Z"
        }
    ],
    "links": { "next": null, "prev": null },
    "meta": { "total": 1, "from": 1, "to": 1 }
}
```

**Créer une tâche (POST)** `/api/tasks` _(protégé)_

```json
{
    "title": "Ma nouvelle tâche",
    "description": "Description...",
    "status": "todo",
    "deadline": "2026-05-25"
}
```

**Mettre à jour (PUT)** `/api/tasks/{id}` _(protégé)_

```json
{
    "status": "in_progress"
}
```

**Supprimer (DELETE)** `/api/tasks/{id}` _(protégé)_

## 📈 Performance

✅ **Optimisations appliquées :**

- Pagination des requêtes (max 50 items)
- Eager loading des relations
- Select limité des colonnes (réduit les données)
- Indexes de base de données (user_id, status, deadline)
- Lazy loading des routes Angular
- OnPush change detection
- Headers Cache-Control
- Compression HTTP

### Résultats attendus :

- ⚡ Temps de chargement initial : **~2s**
- 📉 Réduction du bundle : **-40%**
- 🚀 Requêtes API : **~70% moins** que sans cache
- 💾 Taille des réponses : **-70%** avec compression

## 🐛 Dépannage

### Les tâches ne se chargent pas

1. Vérifiez que MySQL est en cours d'exécution
2. Vérifiez les migrations : `php artisan migrate:status`
3. Consultez les erreurs : `php artisan tinker` → `Task::all()`

### Erreur CORS

- Assurez-vous que le backend écoute sur `http://localhost:8000`
- Vérifiez que le frontend envoie les requêtes vers le bon domaine

### Erreur "Token invalide"

- Videz le localStorage du navigateur
- Déconnectez-vous et reconnectez-vous

### MySQL ne démarre pas

- Windows : Utilisez XAMPP/Laragon pour gérer MySQL
- Vérifiez que le port 3306 est disponible

## 📚 Ressources

- [Laravel Documentation](https://laravel.com/docs)
- [Angular Documentation](https://angular.io/docs)
- [Bootstrap Documentation](https://getbootstrap.com/docs)

## 🤝 Support

Pour toute question ou problème :

1. Vérifiez les logs : `storage/logs/laravel.log`
2. Ouvrez la console du navigateur (F12)
3. Consultez le fichier `SETUP.md` pour plus de détails

---

**Bon développement ! 🎉**
