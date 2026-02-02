<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Payment;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    public function initiate(Document $document)
    {
        $user = Auth::user();
        
        // Verificar si ya tiene acceso
        if ($user->hasAccessToDocument($document->id)) {
            return redirect()->route('documents.show', $document)->with('info', 'Ya tienes acceso a este documento');
        }

        // Crear compra pendiente
        $purchase = Purchase::firstOrCreate(
            ['user_id' => $user->id, 'document_id' => $document->id],
            [
                'amount' => $document->price,
                'status' => 'pending',
            ]
        );

        // Generar código QR si no existe
        if (!$purchase->payment) {
            $qrCode = $this->generateQrCode($purchase);
            
            Payment::create([
                'purchase_id' => $purchase->id,
                'qr_code' => $qrCode,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('purchases.show', $purchase);
    }

    public function show(Purchase $purchase)
    {
        // Verificar que el usuario sea el propietario de la compra
        if (Auth::user()->id !== $purchase->user_id) {
            return abort(403, 'No tienes permiso para ver esta compra');
        }
        
        $document = $purchase->document;
        return view('purchases.show', compact('purchase', 'document'));
    }

    public function uploadReceipt(Purchase $purchase)
    {
        // Verificar que el usuario sea el propietario de la compra
        if (Auth::user()->id !== $purchase->user_id) {
            return abort(403, 'No tienes permiso para actualizar esta compra');
        }

        if (request()->hasFile('receipt')) {
            $path = request()->file('receipt')->store('receipts', 'public');
            
            $purchase->payment->update([
                'receipt_path' => $path,
                'status' => 'pending_verification',
            ]);
        }

        return redirect()->route('purchases.show', $purchase)->with('success', 'Comprobante enviado para verificación');
    }

    public function verifyReceipt(Purchase $purchase)
    {
        // Verificar que el usuario sea el propietario de la compra
        if (Auth::user()->id !== $purchase->user_id) {
            return response()->json(['verified' => false, 'message' => 'No tienes permiso'], 403);
        }

        $payment = $purchase->payment;
        
        if (!$payment || !$payment->receipt_path) {
            return response()->json(['verified' => false, 'message' => 'No hay comprobante cargado'], 400);
        }

        // El comprobante está cargado, solo falta que el admin lo verifique
        return response()->json([
            'verified' => false,
            'message' => '⏳ Tu comprobante ha sido enviado. El administrador lo verificará pronto.',
            'status' => 'pending_admin_verification'
        ], 202);
    }

    private function verifyReceiptData(Purchase $purchase): bool
    {
        return true;
    }

    private function generateQrCode(Purchase $purchase): string
    {
        $qrData = "purchase_{$purchase->id}_" . md5($purchase->id . $purchase->amount);
        return $qrData;
    }
}

