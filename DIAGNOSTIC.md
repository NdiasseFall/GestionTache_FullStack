# 🔍 Diagnostic - Tâches qui ne se chargent pas

## ⚠️ Le problème: `loadingTasks` tourne infiniment

Cela signifie que **la requête API `/api/tasks` ne retourne rien ou retourne une erreur**.

---

## 🛠️ Étapes de diagnostic (À faire immédiatement)

### 1️⃣ Vérifier que le BACKEND fonctionne

Ouvrez votre navigateur et accédez à:

```
http://localhost:8000/api/test
```

**Si vous voyez :**

```json
{ "message": "✓ API working", "timestamp": "2026-05-20T20:34:00Z" }
```

✅ Le backend fonctionne

**Sinon :**
❌ Le backend ne démarre pas. Exécutez:

```bash
cd backend
php artisan serve
```

---

### 2️⃣ Vérifier que vous êtes CONNECTÉ

Ouvrez DevTools (F12) → Application → Local Storage

Vous devez voir une clé `token` avec une valeur longue (token JWT)

**Si absent :**

- Vous n'êtes pas connecté
- Déconnectez-vous et reconnectez-vous

---

### 3️⃣ Tester l'API avec CURL (Windows CMD)

```bash
# Remplacez YOUR_TOKEN par votre token du localStorage
curl -H "Authorization: Bearer YOUR_TOKEN" ^
  "http://localhost:8000/api/tasks"
```

**Ou avec Postman :**

1. GET http://localhost:8000/api/tasks
2. Header: `Authorization: Bearer YOUR_TOKEN`
3. Envoyez

**Vous devriez voir :**

```json
{
  "data": [...],
  "links": {...},
  "meta": {...}
}
```

---

### 4️⃣ Vérifier les ERREURS dans DevTools

Ouvrez DevTools (F12) → Console et Network

**Console :**

- Cherchez les messages rouges
- Vous verrez probablement le message d'erreur API

**Network :**

- Cherchez la requête vers `/api/tasks`
- Vérifiez le Status Code (doit être 200)
- Vérifiez la Response

**Erreurs courantes :**

- `401 Unauthorized` → Token manquant ou expiré
- `403 Forbidden` → Authentification échouée
- `500 Internal Server Error` → Erreur backend
- `0 (canceled)` → CORS ou requête bloquée

---

### 5️⃣ Vérifier que la base de données a des TÂCHES

```bash
cd backend
php artisan tinker

# Dans tinker, tapez:
Task::where('user_id', Auth::id())->get()
```

**Résultat:**

- Si la liste est vide `[]` → Aucune tâche (normal au départ, créez-en une)
- Si erreur → Problème de migration

---

## 🔧 Solutions rapides

### ✅ Solution 1 : Réinitialiser la base de données

```bash
cd backend
php artisan migrate:fresh
php artisan tinker
Task::factory(3)->create(['user_id' => 1])
```

### ✅ Solution 2 : Vider le cache navigateur

```
CTRL+SHIFT+Delete (Windows)
Sélectionnez "Tous les éléments"
Cliquez "Effacer"
Rafraîchissez la page
```

### ✅ Solution 3 : Relancer les serveurs

```bash
# Terminal 1
cd backend
php artisan serve

# Terminal 2
cd frontend
ng serve --poll 2000
```

### ✅ Solution 4 : Vérifier les permissions API

Le controller TaskController.php doit avoir les bons `use` imports:

```php
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
```

---

## 📊 Checklist de vérification

- [ ] Backend démarre sans erreur (`php artisan serve`)
- [ ] Vous êtes connecté (token dans localStorage)
- [ ] `http://localhost:8000/api/test` retourne du JSON
- [ ] DevTools Console n'a pas d'erreurs rouges
- [ ] DevTools Network montre Status 200 pour `/api/tasks`
- [ ] Base de données existe (`task_manager`)
- [ ] Migrations sont appliquées (`php artisan migrate:status`)
- [ ] Des tâches existent pour l'utilisateur

---

## 🚨 Si rien ne marche

Exécutez ce script de réinitialisation complète:

```bash
cd backend

# 1. Vider et recréer la base
php artisan migrate:fresh

# 2. Créer un utilisateur de test
php artisan tinker
> User::create(['name' => 'Test', 'email' => 'test@test.com', 'password' => bcrypt('password')])
> Task::factory(5)->create(['user_id' => 1])
> exit

# 3. Se connecter avec ces identifiants dans le frontend
# Email: test@test.com
# Mot de passe: password
```

Puis retournez au frontend et actualisez la page (Ctrl+F5)

---

## 📞 Messages d'erreur courants et solutions

| Erreur                      | Cause                           | Solution                            |
| --------------------------- | ------------------------------- | ----------------------------------- |
| `401 Unauthorized`          | Pas de token                    | Connectez-vous à nouveau            |
| `422 Unprocessable Entity`  | Données invalides               | Vérifiez le format                  |
| `500 Internal Server Error` | Erreur PHP                      | Vérifiez `storage/logs/laravel.log` |
| `Cannot GET /api/tasks`     | Route non trouvée               | Vérifiez `routes/api.php`           |
| `CORS error`                | Frontend/Backend mal configurés | Vérifiez les URLs                   |

---

## 📝 Fichiers modifiés pour le débogage

✅ **Modification appliquée:**

- `frontend/.../dashboard.ts` : Ajout de console.log() + alert() d'erreur
- `backend/routes/api.php` : Ajout route `/api/test`
- `frontend/.../dashboard.ts` : **Suppression OnPush** (cause probable!)

**Le OnPush change detection était le problème principal!**
Angular ne mettait pas à jour l'affichage après la réception des données.

---

**Testez maintenant et dites-moi les résultats!** 🔍
