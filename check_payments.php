<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

echo "\n=== DIAGNOSTICO DE PAGOS ===\n\n";

try {
    $pdo = new \PDO('mysql:host=127.0.0.1;dbname=ProyectoEnero', 'root', '');
    
    // Contar pagos
    $stmt = $pdo->query("SELECT COUNT(*) FROM payments");
    $total = $stmt->fetchColumn();
    echo "Total pagos en BD: $total\n\n";
    
    // Ver todos los pagos
    echo "Todos los pagos:\n";
    $stmt = $pdo->query("
        SELECT p.id, p.status, p.created_at, 
               pu.id as purchase_id, pu.amount,
               u.name as user_name, d.code as doc_code
        FROM payments p
        LEFT JOIN purchases pu ON p.purchase_id = pu.id
        LEFT JOIN users u ON pu.user_id = u.id
        LEFT JOIN documents d ON pu.document_id = d.id
        ORDER BY p.created_at DESC
    ");
    
    $payments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    
    if (count($payments) > 0) {
        foreach ($payments as $p) {
            echo "\nID: {$p['id']}\n";
            echo "  Status: {$p['status']}\n";
            echo "  Usuario: {$p['user_name']}\n";
            echo "  Documento: {$p['doc_code']}\n";
            echo "  Monto: \${$p['amount']}\n";
            echo "  Fecha: {$p['created_at']}\n";
        }
    } else {
        echo "No hay pagos en la BD\n";
    }
    
    // Ver compras
    echo "\n\nCompras en BD:\n";
    $stmt = $pdo->query("
        SELECT pu.id, pu.status, pu.amount, u.name, d.code
        FROM purchases pu
        LEFT JOIN users u ON pu.user_id = u.id
        LEFT JOIN documents d ON pu.document_id = d.id
        ORDER BY pu.created_at DESC
    ");
    
    $purchases = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    echo "Total compras: " . count($purchases) . "\n";
    
    foreach ($purchases as $pu) {
        echo "\nID: {$pu['id']} - Status: {$pu['status']}\n";
        echo "  Usuario: {$pu['name']}\n";
        echo "  Documento: {$pu['code']}\n";
        echo "  Monto: \${$pu['amount']}\n";
    }
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
