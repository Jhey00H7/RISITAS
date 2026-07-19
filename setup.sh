#!/bin/bash
# RISITAS - Setup Scripts

# Este archivo contiene los comandos necesarios para configurar RISITAS

echo "================================"
echo "  RISITAS - Setup Script"
echo "================================"
echo ""

# 1. Instalar dependencias de PHP
echo "1. Instalando dependencias de PHP..."
composer install

# 2. Generar app key
echo "2. Generando APP_KEY..."
cp .env.example .env
php artisan key:generate

# 3. Instalar dependencias de Node
echo "3. Instalando dependencias de Node.js..."
npm install

# 4. Compilar assets
echo "4. Compilando assets (CSS y JS)..."
npm run build

# 5. Ejecutar migraciones
echo "5. Ejecutando migraciones de base de datos..."
php artisan migrate

# 6. Popular base de datos (opcional)
echo "6. ¿Deseas popular la BD con datos de prueba? (y/n)"
read -r response
if [ "$response" = "y" ]; then
    php artisan db:seed
fi

# 7. Crear link de storage
echo "7. Creando link de storage..."
php artisan storage:link

# 8. Limpiar caché
echo "8. Limpiando caché..."
php artisan cache:clear
php artisan config:cache

echo ""
echo "================================"
echo "  ✅ Instalación completada!"
echo "================================"
echo ""
echo "Para iniciar el servidor de desarrollo, ejecuta:"
echo "  php artisan serve"
echo ""
echo "La aplicación estará disponible en: http://localhost:8000"
echo ""
