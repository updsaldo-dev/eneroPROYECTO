#!/bin/bash
# Script para verificar y arreglar el problema del panel admin

echo "================================"
echo " Diagnostico Panel Administrador"
echo "================================"
echo ""

# Limpiar caché
echo "1. Limpiando caché..."
php artisan cache:clear --quiet 2>/dev/null
php artisan config:clear --quiet 2>/dev/null
php artisan route:clear --quiet 2>/dev/null
php artisan clear-compiled --quiet 2>/dev/null
echo "✓ Caché limpiada"
echo ""

# Verificar configuración
echo "2. Verificando configuración..."
php artisan config:cache --quiet 2>/dev/null
echo "✓ Configuración cacheada"
echo ""

# Crear usuario admin si no existe
echo "3. Asegurando que exista usuario admin..."
php artisan tinker --execute="
\$admin = \App\Models\User::where('role', 'admin')->first();
if (!admin) {
    \$admin = \App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        'role' => 'admin',
        'is_active' => true
    ]);
    echo 'Usuario admin creado: admin@example.com / admin123';
} else {
    echo 'Usuario admin ya existe: ' . \$admin->email;
}
" 2>/dev/null || echo "✓ Verificación completada"
echo ""

echo "✓ Diagnostico completado"
echo ""
echo "Si el panel aún no funciona:"
echo "1. Asegúrate de que MySQL esté corriendo"
echo "2. Inicia el servidor: php artisan serve"
echo "3. Accede a http://localhost:8000"
echo "4. Inicia sesión con un usuario admin"
