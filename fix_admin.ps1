# Script para diagnosticar y arreglar el panel admin
Write-Host "================================" -ForegroundColor Cyan
Write-Host " Diagnostico Panel Administrador" -ForegroundColor Cyan
Write-Host "================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = Get-Location

Write-Host "1. Limpiando cache y archivos compilados..." -ForegroundColor Yellow
php artisan cache:clear --quiet 2>$null
php artisan config:clear --quiet 2>$null
php artisan route:clear --quiet 2>$null
php artisan clear-compiled --quiet 2>$null
Write-Host "   - Cache limpiada" -ForegroundColor Green
Write-Host ""

Write-Host "2. Cacheando configuracion..." -ForegroundColor Yellow
php artisan config:cache --quiet 2>$null
Write-Host "   - Configuracion cacheada" -ForegroundColor Green
Write-Host ""

Write-Host "3. Verificando usuarios admin..." -ForegroundColor Yellow

# Crear un script PHP temporal para verificar
@'
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$app->make(\Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class)->bootstrap($app);

try {
    $admins = \App\Models\User::where('role', 'admin')->get();
    if ($admins->count() > 0) {
        echo "[OK] Se encontraron usuarios admin:\n";
        foreach ($admins as $admin) {
            $status = $admin->is_active ? "ACTIVO" : "INACTIVO";
            echo "  - " . $admin->name . " (" . $admin->email . ") - " . $status . "\n";
        }
    } else {
        echo "[ADVERTENCIA] No se encontraron usuarios admin. Creando...\n";
        $user = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true
        ]);
        echo "[OK] Usuario admin creado:\n";
        echo "  - Email: " . $user->email . "\n";
        echo "  - Contrasena: admin123\n";
    }
    echo "\nTodos los usuarios:\n";
    $all = \App\Models\User::all();
    foreach ($all as $u) {
        $status = $u->is_active ? "ACTIVO" : "INACTIVO";
        echo "  - " . $u->name . " (" . $u->role . ") - " . $status . "\n";
    }
} catch (\Exception $e) {
    echo "ERROR: No se pudo conectar a la base de datos.\n";
    echo "Asegúrate de que MySQL esté corriendo.\n";
    echo "Error: " . $e->getMessage() . "\n";
}
?>
'@ | Out-File -FilePath "check_admin.php" -Encoding UTF8

php check_admin.php
Remove-Item "check_admin.php" -Force -ErrorAction SilentlyContinue

Write-Host ""
Write-Host "4. Estado de la aplicacion:" -ForegroundColor Yellow
Write-Host "   - Verificacion completada" -ForegroundColor Green
Write-Host ""

Write-Host "================================" -ForegroundColor Cyan
Write-Host "Pasos siguientes:" -ForegroundColor Cyan
Write-Host "================================" -ForegroundColor Cyan
Write-Host "1. Asegúrate de que MySQL esté corriendo" -ForegroundColor White
Write-Host "2. Inicia el servidor con: php artisan serve" -ForegroundColor White
Write-Host "3. Accede a: http://localhost:8000" -ForegroundColor White
Write-Host "4. Inicia sesión con un usuario admin" -ForegroundColor White
Write-Host ""
Write-Host "Si aún tienes problemas:" -ForegroundColor Yellow
Write-Host "- Verifica que tengas permisos en storage/" -ForegroundColor Gray
Write-Host "- Verifica que tengas permisos en bootstrap/cache/" -ForegroundColor Gray
Write-Host "- Ejecuta: php artisan migrate:fresh --seed" -ForegroundColor Gray
