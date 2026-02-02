<?php
require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Document;
use App\Models\Purchase;

echo "=== DOCUMENTOS ===\n";
$isaDoc = Document::where('code', 'ISA-EXAMPLE-2026')->first();
if ($isaDoc) {
    echo "ID: {$isaDoc->id}\n";
    echo "Code: {$isaDoc->code}\n";
    echo "Name: {$isaDoc->name}\n";
    echo "File Path: {$isaDoc->file_path}\n";
    echo "Price: {$isaDoc->price}\n";
    echo "Download Count: {$isaDoc->download_count}\n";
} else {
    echo "Documento ISA-EXAMPLE-2026 NO ENCONTRADO\n";
}

echo "\n=== COMPRAS PARA ISO-14001 O ISA ===\n";
$purchases = Purchase::whereHas('document', function($q) {
    $q->whereIn('code', ['ISO-14001-2015', 'ISA-EXAMPLE-2026']);
})
->with(['user', 'document'])
->latest()
->limit(5)
->get();

if ($purchases->count() > 0) {
    foreach ($purchases as $p) {
        echo "ID: {$p->id} | User: {$p->user->email} | Doc: {$p->document->code} | Status: {$p->status}\n";
    }
} else {
    echo "No hay compras para estos documentos\n";
}

echo "\n=== ÚLTIMAS 3 COMPRAS (CUALQUIER DOCUMENTO) ===\n";
$latestPurchases = Purchase::with(['user', 'document'])->latest()->limit(3)->get();
foreach ($latestPurchases as $p) {
    echo "ID: {$p->id} | User: {$p->user->email} | Doc: {$p->document->code} | Status: {$p->status}\n";
}

echo "\n=== USUARIOS DISPONIBLES ===\n";
$users = \App\Models\User::limit(3)->get();
foreach ($users as $u) {
    echo "ID: {$u->id} | Email: {$u->email} | Name: {$u->name}\n";
}
?>
