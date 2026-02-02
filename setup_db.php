<?php
/**
 * Script para configurar la base de datos y ejecutar migraciones
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

// Obtener el container de Laravel
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

echo "================================\n";
echo " Configurando Base de Datos\n";
echo "================================\n\n";

// 1. Crear la base de datos si no existe
echo "[1/3] Creando base de datos...\n";
$pdo = new \PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
$pdo->exec("CREATE DATABASE IF NOT EXISTS ProyectoEnero");
echo "✓ Base de datos lista\n\n";

// 2. Ejecutar migraciones
echo "[2/3] Ejecutando migraciones...\n";
\Artisan::call('migrate:fresh', ['--force' => true]);
echo "✓ Migraciones completadas\n\n";

// 3. Ejecutar seeders
echo "[3/3] Sembrando datos iniciales...\n";
\Artisan::call('db:seed', ['--force' => true]);
echo "✓ Datos iniciales creados\n\n";

echo "================================\n";
echo " Configuracion Completada!\n";
echo "================================\n\n";

// Mostrar usuario admin creado
echo "Usuario admin para iniciar sesión:\n";
echo "Email: admin@example.com\n";
echo "Contraseña: password\n\n";

echo "Pasos siguientes:\n";
echo "1. php artisan serve\n";
echo "2. Accede a http://localhost:8000\n";
echo "3. Inicia sesión con admin@example.com\n";
echo "4. Haz clic en 'Panel Admin' en el menú\n";
?>
