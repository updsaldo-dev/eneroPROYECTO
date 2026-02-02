<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::latest()->paginate(20);
        return view('admin.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.documents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:documents,code',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'version' => 'required|string',
            'file' => 'nullable|file',
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');
            $data['file_path'] = $path;
        }

        $data['download_count'] = 0;

        Document::create($data);

        return redirect()->route('admin.documents.index')->with('success', 'ISO creada correctamente');
    }

    public function edit(Document $document)
    {
        return view('admin.documents.create', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:documents,code,' . $document->id,
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'version' => 'required|string',
            'file' => 'nullable|file',
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');
            $data['file_path'] = $path;
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')->with('success', 'ISO actualizada correctamente');
    }

    public function destroy(Document $document)
    {
        $document->delete();
        return redirect()->route('admin.documents.index')->with('success', 'ISO eliminada');
    }
}
