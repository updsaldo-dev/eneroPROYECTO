<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Models\Document;

Route::get('/', function () {
    $documents = Document::limit(3)->get();
    return view('welcome', compact('documents'));
})->name('home');

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.post');

Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest')->name('register');

Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Documentos
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    // Permitir descarga por GET
    Route::get('/documents/{document}/download', [DocumentController::class, 'download']);
    Route::post('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    // Compras
    Route::post('/documents/{document}/purchase', [PurchaseController::class, 'initiate'])->name('purchases.initiate');
    Route::get('/documents/{document}/purchase', [PurchaseController::class, 'initiate'])->name('purchases.initiate.get');
    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
    Route::post('/purchases/{purchase}/upload-receipt', [PurchaseController::class, 'uploadReceipt'])->name('purchases.upload-receipt');
    Route::post('/purchases/{purchase}/verify-receipt', [PurchaseController::class, 'verifyReceipt'])->name('purchases.verify-receipt');
});

// Admin 
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Admin: manage documents (ISOs)
    Route::get('/documents', [AdminDocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [AdminDocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [AdminDocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [AdminDocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [AdminDocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [AdminDocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::post('/payments/{payment}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/payments/{payment}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/deactivate', [AdminController::class, 'deactivateUser'])->name('users.deactivate');
    Route::post('/users/{user}/reactivate', [AdminController::class, 'reactivateUser'])->name('users.reactivate');
    Route::get('/access-logs', [AdminController::class, 'accessLogs'])->name('access-logs');
});

// API routes for admin
Route::middleware(['auth', 'admin'])->prefix('api')->group(function () {
    Route::get('/payment/{payment}/receipt', function (\App\Models\Payment $payment) {
        $purchase = $payment->purchase;

        // El comprobante se guarda en la entidad Payment (receipt_path),
        // pero por seguridad intentamos leer también desde Purchase si existe.
        $path = $payment->receipt_path ?? ($purchase->receipt_path ?? null);
        $receiptPath = $path ? asset('storage/' . ltrim($path, '/')) : null;

        return response()->json([
            'receipt_path' => $receiptPath,
            'user_name' => $purchase->user->name,
            'document_code' => $purchase->document->code,
            'amount' => $purchase->amount,
        ]);
    });
});
