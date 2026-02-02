<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

// Bootstrap Laravel completamente
$app->make(\Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class)->bootstrap($app);

echo "\n=== DIAGNOSTICO DE AUTENTICACION ===\n\n";

// Conectar a BD
try {
    $pdo = new \PDO('mysql:host=127.0.0.1;dbname=ProyectoEnero', 'root', '');
    echo "✓ Conectado a BD\n\n";
    
    // Ver tabla sessions
    $stmt = $pdo->query("SELECT COUNT(*) FROM sessions");
    $count = $stmt->fetchColumn();
    echo "Sesiones en BD: $count\n\n";
    
    if ($count > 0) {
        echo "Sesiones activas:\n";
        $stmt = $pdo->query("SELECT id, user_id, last_activity FROM sessions LIMIT 5");
        $sessions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($sessions as $session) {
            $time = date('Y-m-d H:i:s', $session['last_activity']);
            echo "  - Sesión: {$session['id']}\n";
            echo "    User ID: {$session['user_id']}\n";
            echo "    Última actividad: $time\n\n";
        }
    }
    
    // Ver usuarios
    echo "Usuarios en BD:\n";
    $stmt = $pdo->query("SELECT id, name, email, role, is_active FROM users");
    $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    foreach ($users as $user) {
        $active = $user['is_active'] ? 'SÍ' : 'NO';
        echo "  - {$user['id']}: {$user['name']} ({$user['email']}) role={$user['role']} activo=$active\n";
    }
    
    echo "\n=== MIDDLEWARE CHECK ===\n\n";
    
    // Simular el middleware IsAdmin
    $admin = $pdo->query("SELECT * FROM users WHERE role='admin' AND is_active=1")->fetch(\PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "✓ Usuario admin existe:\n";
        echo "  ID: {$admin['id']}\n";
        echo "  Nombre: {$admin['name']}\n";
        echo "  Email: {$admin['email']}\n";
        echo "  Role: {$admin['role']}\n";
        echo "  Activo: {$admin['is_active']}\n\n";
    } else {
        echo "✗ NO HAY USUARIO ADMIN ACTIVO\n\n";
    }
    
    echo "=== SOLUCION ===\n\n";
    echo "1. Asegúrate de estar logeado con: admin@example.com / password\n";
    echo "2. Verifica que veas 'Admin User' en el menú (esquina superior derecha)\n";
    echo "3. Si no aparece, cierra sesión y vuelve a logearte\n";
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
