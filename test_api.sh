#!/bin/bash
# Script de test API simple

echo "🔍 Test de l'API Task Management System"
echo ""

# Vérifier que le backend est accessible
echo "1️⃣ Vérification que le backend est accessible..."
RESPONSE=$(curl -s http://localhost:8000/api/test)
if echo "$RESPONSE" | grep -q "API working"; then
  echo "✅ Backend accessible"
else
  echo "❌ Backend non accessible - assurez-vous que 'php artisan serve' est en cours d'exécution"
  exit 1
fi

echo ""
echo "2️⃣ Test d'enregistrement..."
REGISTER_RESPONSE=$(curl -s -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123"
  }')

echo "Response: $REGISTER_RESPONSE"

# Extraire le token
TOKEN=$(echo "$REGISTER_RESPONSE" | grep -o '"token":"[^"]*"' | cut -d'"' -f4)

if [ -z "$TOKEN" ]; then
  echo "❌ Erreur lors de l'enregistrement"
  exit 1
fi

echo "✅ Token obtenu: $TOKEN"

echo ""
echo "3️⃣ Test de récupération des tâches..."
TASKS_RESPONSE=$(curl -s -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/tasks)

echo "Response: $TASKS_RESPONSE"

if echo "$TASKS_RESPONSE" | grep -q "data"; then
  echo "✅ API fonctionne correctement!"
else
  echo "❌ Erreur lors de la récupération des tâches"
fi

echo ""
echo "Pour tester le frontend, ouvrez: http://localhost:4200"
echo "Identifiants: test@example.com / password123"
