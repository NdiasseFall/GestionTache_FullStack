@echo off
REM Script de vérification pour Windows

echo.
echo 🔍 Verification de la configuration...
echo.

REM Vérifier PHP
echo ✓ Verification de PHP:
php -v 2>&1 | findstr /R "^PHP"

REM Vérifier Composer
echo.
echo ✓ Verification de Composer:
composer --version 2>&1

REM Vérifier Node.js
echo.
echo ✓ Verification de Node.js:
node --version 2>&1
npm --version 2>&1

REM Vérifier Angular CLI
echo.
echo ✓ Verification d'Angular CLI:
call npx ng version 2>&1 | findstr /R "Angular CLI:"

echo.
echo ====================
echo ✅ Configuration verifiee!
echo.
echo Prochaines etapes:
echo 1. Terminal 1: cd backend ^&^& php artisan serve
echo 2. Terminal 2: cd frontend ^&^& ng serve
echo 3. Ouvrez http://localhost:4200 dans votre navigateur
echo.
pause
