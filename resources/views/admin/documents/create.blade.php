@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold">{{ isset($document) ? 'Editar ISO' : 'Crear ISO' }}</h1>
            <p class="text-sm text-gray-600">Rellena los datos de la norma</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ isset($document) ? route('admin.documents.update', $document) : route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($document)) @method('PUT') @endif

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Código</label>
                        <input name="code" value="{{ old('code', $document->code ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input name="name" value="{{ old('name', $document->name ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Categoría</label>
                        <input name="category" value="{{ old('category', $document->category ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Versión</label>
                        <input name="version" value="{{ old('version', $document->version ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Precio</label>
                        <input name="price" type="number" step="0.01" value="{{ old('price', $document->price ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Descripción</label>
                        <textarea name="description" rows="4" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">{{ old('description', $document->description ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Archivo (PDF u otro)</label>
                        <input type="file" name="file" class="mt-1 block w-full" />
                        @if(isset($document) && $document->file_path)
                            <p class="text-sm text-gray-500 mt-2">Archivo actual: {{ $document->file_path }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.documents.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">{{ isset($document) ? 'Actualizar' : 'Crear' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
