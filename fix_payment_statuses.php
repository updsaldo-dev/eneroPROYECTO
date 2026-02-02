<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

echo "\n=== FIX PAYMENT STATUSES ===\n\n";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=ProyectoEnero', 'root', '');
    // Update payments that have a receipt but are not verified: set to pending_verification
    $update = $pdo->exec("UPDATE payments SET status = 'pending_verification' WHERE receipt_path IS NOT NULL AND status != 'verified'");
    echo "Rows updated in payments: $update\n";
    // Also ensure purchases linked have status pending
    $update2 = $pdo->exec("UPDATE purchases p JOIN payments pay ON pay.purchase_id = p.id SET p.status = 'pending' WHERE pay.receipt_path IS NOT NULL AND pay.status = 'pending_verification'");
    echo "Rows updated in purchases: $update2\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>