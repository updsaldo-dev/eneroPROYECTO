<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

// Check users and their roles
$users = \App\Models\User::all();

echo "\n=== USUARIOS EN LA BASE DE DATOS ===\n";
echo "Total usuarios: " . $users->count() . "\n\n";

foreach ($users as $user) {
    echo "ID: {$user->id}\n";
    echo "Nombre: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Rol: {$user->role}\n";
    echo "isAdmin(): " . ($user->isAdmin() ? 'SÍ' : 'NO') . "\n";
    echo "Activo: " . ($user->is_active ? 'SÍ' : 'NO') . "\n";
    echo "---\n\n";
}

?>
