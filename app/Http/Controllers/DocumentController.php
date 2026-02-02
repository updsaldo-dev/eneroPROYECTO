<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Purchase;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::all();
        $user = Auth::user();
        return view('documents.index', compact('documents', 'user'));
    }

    public function show(Document $document)
    {
        $user = Auth::user();

        return view('documents.show', compact('document', 'user'));
    }

    public function download(Document $document)
    {
        $user = Auth::user();
        if (!$user->hasAccessToDocument($document->id)) {
            abort(403);
        }
        // contador de descargas por usuario
        $alreadyDownloaded = \App\Models\AccessLog::where('user_id', $user->id)
            ->where('document_id', $document->id)
            ->where('action', 'download')
            ->exists();

        // preueba si es q no funciona 
        $path = $document->file_path;
        if (empty($path)) {
            return redirect()->back()->with('error', 'El archivo no está disponible para descarga.');
        }

        
        $candidates = [
            $path,
            storage_path('app/' . ltrim($path, '/')),
            storage_path('app/public/' . ltrim($path, '/')),
            public_path(ltrim($path, '/')),
        ];

        $found = null;
        foreach ($candidates as $candidate) {
            if ($candidate && file_exists($candidate)) {
                $found = $candidate;
                break;
            }
        }

        if (!$found) {
            return redirect()->back()->with('error', 'El archivo solicitado no existe en el servidor.');
        }

        if (!$alreadyDownloaded) {
            $document->increment('download_count');
        }

        // contador de auditoría
        \App\Models\AccessLog::create([
            'user_id' => $user->id,
            'document_id' => $document->id,
            'action' => 'download',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return response()->download($found);
    }
}
