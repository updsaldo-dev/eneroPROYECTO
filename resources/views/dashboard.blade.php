@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8">Mi Panel de Control</h1>
    
    <div class="grid md:grid-cols-4 gap-6 mb-12">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 text-sm">Documentos Comprados</h3>
            <p class="text-3xl font-bold text-indigo-600">{{ auth()->user()->purchases()->where('status', 'completed')->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 text-sm">Compras Pendientes</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ auth()->user()->purchases()->where('status', 'pending')->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 text-sm">Gasto Total</h3>
            <p class="text-3xl font-bold text-green-600">${{ auth()->user()->purchases()->where('status', 'completed')->sum('amount') }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 text-sm">Descargas</h3>
            <p class="text-3xl font-bold text-blue-600">{{ \App\Models\AccessLog::where('user_id', auth()->id())->where('action', 'download')->count() }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-xl font-bold mb-6">Acciones Rápidas</h2>
        <div class="flex gap-4">
            <a href="{{ route('documents.index') }}" class="bg-indigo-600 text-white px-6 py-3 rounded hover:bg-indigo-700">
                Ver Catálogo
            </a>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 text-white px-6 py-3 rounded hover:bg-gray-700">
                Panel Admin
            </a>
        </div>
    </div>
</div>
@endsection
