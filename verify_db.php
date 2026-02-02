<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

// Bootstrap Laravel
$app->make(\Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class)->bootstrap($app);

echo "\n=== VERIFICANDO BASE DE DATOS ===\n\n";

try {
    // Verificar conexión
    $pdo = new \PDO('mysql:host=127.0.0.1;dbname=ProyectoEnero', 'root', '');
    echo "✓ Conectado a ProyectoEnero\n\n";
    
    // Contar usuarios
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $totalUsers = $stmt->fetchColumn();
    echo "Total usuarios: $totalUsers\n";
    
    // Mostrar usuarios admin
    $stmt = $pdo->query("SELECT id, name, email, role, is_active FROM users WHERE role = 'admin'");
    $admins = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    
    if (count($admins) > 0) {
        echo "\n✓ Usuarios ADMIN:\n";
        foreach ($admins as $admin) {
            $status = $admin['is_active'] ? 'ACTIVO' : 'INACTIVO';
            echo "  - {$admin['name']} ({$admin['email']}) - $status\n";
        }
    } else {
        echo "\n⚠ No hay usuarios admin\n";
    }
    
    // Mostrar todos los usuarios
    echo "\nTodos los usuarios:\n";
    $stmt = $pdo->query("SELECT name, email, role, is_active FROM users");
    $allUsers = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    foreach ($allUsers as $user) {
        $status = $user['is_active'] ? '✓' : '✗';
        echo "  - {$user['name']} ({$user['role']}) $status\n";
    }
    
    // Contar documentos
    $stmt = $pdo->query("SELECT COUNT(*) FROM documents");
    $docs = $stmt->fetchColumn();
    echo "\nTotal documentos: $docs\n";
    
    echo "\n=== TODO LISTO ===\n";
    echo "Credenciales admin:\n";
    echo "Email: admin@example.com\n";
    echo "Contraseña: password\n";
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
