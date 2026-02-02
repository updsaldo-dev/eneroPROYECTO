<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

echo "\n=== CHECK RECEIPTS ===\n\n";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=ProyectoEnero', 'root', '');
    $sql = "SELECT p.id AS payment_id, p.status, p.created_at, pu.id AS purchase_id, pu.amount, p.receipt_path, u.name AS user_name, u.email AS user_email, d.code AS doc_code
            FROM payments p
            LEFT JOIN purchases pu ON p.purchase_id = pu.id
            LEFT JOIN users u ON pu.user_id = u.id
            LEFT JOIN documents d ON pu.document_id = d.id
            ORDER BY p.created_at DESC";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "No payments found\n";
        exit;
    }
    foreach ($rows as $r) {
        echo "Payment ID: {$r['payment_id']}\n";
        echo "  Status: {$r['status']}\n";
        echo "  User: {$r['user_name']} ({$r['user_email']})\n";
        echo "  Doc: {$r['doc_code']}\n";
        echo "  Amount: {$r['amount']}\n";
        echo "  Receipt path (db): " . ($r['receipt_path'] ?? 'NULL') . "\n";
        if (!empty($r['receipt_path'])) {
            $storagePath = __DIR__ . '/storage/app/public/' . $r['receipt_path'];
            $publicPath = __DIR__ . '/public/storage/' . $r['receipt_path'];
            echo "  storage path: $storagePath\n";
            echo "  public path: $publicPath\n";
            echo "  exists in storage/app/public: " . (file_exists($storagePath) ? 'YES' : 'NO') . "\n";
            echo "  exists in public/storage: " . (file_exists($publicPath) ? 'YES' : 'NO') . "\n";
        }
        echo "\n";
    }

    // Check public/storage symlink
    $link = __DIR__ . '/public/storage';
    echo "public/storage exists: " . (file_exists($link) ? 'YES' : 'NO') . "\n";
    if (file_exists($link)) {
        echo "  is_link: " . (is_link($link) ? 'YES' : 'NO') . "\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

?>