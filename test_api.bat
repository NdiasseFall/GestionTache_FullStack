@echo off
REM Test API simple pour Windows

echo.
echo 🔍 Test de l'API Task Management System
echo.

REM 1. Vérifier que le backend est accessible
echo 1️⃣ Verification que le backend est accessible...
curl -s http://localhost:8000/api/test > nul
if %errorlevel% equ 0 (
  echo ✅ Backend accessible
) else (
  echo ❌ Backend non accessible - assurez-vous que 'php artisan serve' est en cours
  pause
  exit /b 1
)

echo.
echo 2️⃣ Test d'enregistrement...
echo Création utilisateur test...
for /f "tokens=*" %%A in ('curl -s -X POST http://localhost:8000/api/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\": \"Test User\", \"email\": \"testuser@example.com\", \"password\": \"password123\"}"') do (
  echo %%A
)

echo.
echo 3️⃣ Vérifiez dans le navigateur
echo Ouvrez: http://localhost:4200
echo Enregistrez-vous ou connectez-vous
echo Puis vérifiez si les tâches se chargent

echo.
echo Pour déboguer:
echo 1. Ouvrez DevTools (F12) sur http://localhost:4200
echo 2. Onglet Console - cherchez les erreurs rouges
echo 3. Onglet Network - vérifiez que /api/tasks retourne Status 200
echo.
pause
