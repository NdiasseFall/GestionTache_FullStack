#!/bin/bash

# Script de vérification et de diagnostic
# À exécuter dans le répertoire racine du projet

echo "🔍 Vérification de la configuration..."
echo ""

# Vérifier PHP
echo "✓ Vérification de PHP:"
php -v 2>&1 | head -1

# Vérifier Composer
echo ""
echo "✓ Vérification de Composer:"
composer --version 2>&1

# Vérifier Node.js
echo ""
echo "✓ Vérification de Node.js:"
node --version 2>&1
npm --version 2>&1

# Vérifier Angular CLI
echo ""
echo "✓ Vérification d'Angular CLI:"
npx ng version 2>&1 | head -5

echo ""
echo "===================="
echo "✅ Configuration vérifiée!"
echo ""
echo "Prochaines étapes:"
echo "1. Terminal 1: cd backend && php artisan serve"
echo "2. Terminal 2: cd frontend && ng serve"
echo "3. Ouvrez http://localhost:4200 dans votre navigateur"
