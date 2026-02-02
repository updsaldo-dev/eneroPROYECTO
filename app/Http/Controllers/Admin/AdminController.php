<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Models\Purchase;
use App\Models\AccessLog;
use App\Mail\VerificationApproved;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function dashboard()
    {
        $activeUsers = User::where('is_active', true)->count();
        $totalUsers = User::count();
        $documentsSold = Purchase::where('status', 'completed')->count();
        $totalDocuments = \App\Models\Document::count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        $totalRevenue = Purchase::where('status', 'completed')->sum('amount');
        $totalAccess = AccessLog::count();
        $recentPayments = Payment::with(['purchase.user', 'purchase.document'])->latest()->limit(5)->get();
        $recentUsers = User::latest()->limit(5)->get();
        
        return view('admin.dashboard', compact(
            'activeUsers', 'totalUsers', 'documentsSold', 'totalDocuments',
            'pendingPayments', 'totalRevenue', 'totalAccess', 'recentPayments', 'recentUsers'
        ));
    }

    public function payments()
    {
        $payments = Payment::where('status', 'pending_verification')->with(['purchase.user', 'purchase.document'])->paginate(15);
        $allPayments = Payment::count();
        $pendingCount = Payment::where('status', 'pending_verification')->count();
        $verifiedCount = Payment::where('status', 'verified')->count();
        $rejectedCount = Payment::where('status', 'rejected')->count();
        return view('admin.payments', compact('payments', 'allPayments', 'pendingCount', 'verifiedCount', 'rejectedCount'));
    }

    public function verifyPayment(Payment $payment)
    {
        $payment->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Activar acceso
        $purchase = $payment->purchase;
        $purchase->update([
            'status' => 'completed',
            'purchased_at' => now(),
        ]);

        // Generar URL del documento
        $documentUrl = route('documents.show', $purchase->document->id);

        // Enviar email al usuario
        try {
            Mail::to($purchase->user->email)->send(new VerificationApproved($purchase, $documentUrl));
        } catch (\Exception $e) {
            // Si falla el email, no interrumpir el proceso
            \Log::error('Error al enviar email de verificación: ' . $e->getMessage());
        }

        return redirect()->route('admin.payments')->with('success', 'Pago verificado y email enviado al usuario');
    }

    public function rejectPayment(Payment $payment)
    {
        $payment->update([
            'status' => 'rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $payment->purchase->update(['status' => 'rejected']);

        return redirect()->route('admin.payments')->with('success', 'Pago rechazado');
    }

    public function users()
    {
        $users = User::paginate(20);
        return view('admin.users', compact('users'));
    }

    public function deactivateUser(User $user)
    {
        $user->update(['is_active' => false]);

        // Revocar accesos
        Purchase::where('user_id', $user->id)->where('status', 'completed')->update(['status' => 'rejected']);

        return redirect()->route('admin.users')->with('success', 'Usuario desactivado');
    }

    public function reactivateUser(User $user)
    {
        $user->update(['is_active' => true]);
        return redirect()->route('admin.users')->with('success', 'Usuario reactivado');
    }

    public function accessLogs()
    {
        $logs = AccessLog::with(['user', 'document'])->latest()->paginate(50);
        return view('admin.access-logs', compact('logs'));
    }
}
