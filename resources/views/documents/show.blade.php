@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header with Back Button -->
        <div class="mb-8">
            <a href="{{ route('documents.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold mb-4">
                ← Volver al catálogo
            </a>
        </div>

        <!-- Document Header -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 p-8 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="inline-block bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                            {{ $document->category }}
                        </span>
                        <h1 class="text-4xl font-bold mb-2">{{ $document->name }}</h1>
                        <p class="text-lg opacity-90">{{ $document->code }} • v{{ $document->version }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm opacity-75">Precio de acceso</p>
                        <p class="text-4xl font-bold">${{ number_format($document->price, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Document Info -->
            <div class="p-8 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">📋 Descripción</h2>
                <p class="text-gray-600 text-lg leading-relaxed">{{ $document->description }}</p>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 p-8 bg-gray-50">
                <div>
                    <p class="text-sm text-gray-600 uppercase font-semibold">📥 Descargas</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $document->download_count }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 uppercase font-semibold">📅 Versión</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $document->version }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 uppercase font-semibold">🏷️ Código</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $document->code }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 uppercase font-semibold">💰 Precio</p>
                    <p class="text-3xl font-bold text-indigo-600">${{ number_format($document->price, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Document Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">📄 Contenido del Documento</h2>
                    
                    @if($user && $user->hasAccessToDocument($document->id))
                        <!-- PDF Viewer Placeholder -->
                        <div class="bg-gray-100 rounded-lg p-12 text-center border-2 border-dashed border-gray-300 mb-6">
                            <p class="text-gray-600 text-lg">📎 Documento PDF embebido aquí</p>
                            <p class="text-sm text-gray-500 mt-2">Sistema listo para visualizador PDF</p>
                        </div>

                        <!-- Download Button (GET link) -->
                        <a href="{{ url('/documents/' . $document->id . '/download') }}" 
                            class="w-full inline-block text-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition">
                            📥 Descargar Documento
                        </a>
                    @else
                        <!-- Preview (Locked) -->
                        <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg p-12 text-center">
                            <p class="text-5xl mb-4">🔒</p>
                            <p class="text-2xl font-bold text-gray-800 mb-2">Contenido Bloqueado</p>
                            <p class="text-gray-600 mb-6">Necesitas comprar acceso para ver este documento</p>
                            <a href="{{ route('documents.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg">
                                ← Volver a comprar
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">📊 Información de Acceso</h3>

                    @if($user && $user->hasAccessToDocument($document->id))
                        <div class="bg-green-50 border-2 border-green-200 rounded-lg p-4 mb-6">
                            <p class="text-green-800 font-semibold text-center">✅ Acceso Habilitado</p>
                        </div>

                        @php
                            $purchase = $user->purchases()
                                ->where('document_id', $document->id)
                                ->where('status', 'completed')
                                ->first();
                        @endphp

                        @if($purchase)
                            <div class="space-y-3 text-sm">
                                <div>
                                    <p class="text-gray-600">Comprado el:</p>
                                    <p class="font-semibold text-gray-900">{{ $purchase->purchased_at->format('d/m/Y H:i') }}</p>
                                </div>
                                @if($purchase->expires_at)
                                    <div>
                                        <p class="text-gray-600">Expira el:</p>
                                        <p class="font-semibold text-gray-900">{{ $purchase->expires_at->format('d/m/Y') }}</p>
                                    </div>
                                @endif
                                <div class="pt-3 border-t border-gray-200">
                                    <p class="text-gray-600">Monto pagado:</p>
                                    <p class="text-xl font-bold text-green-600">${{ number_format($purchase->amount, 2) }}</p>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4 mb-6">
                            <p class="text-red-800 font-semibold text-center">🔒 Acceso Bloqueado</p>
                        </div>

                        <p class="text-gray-600 text-sm mb-6">
                            Para acceder a este documento, debes completar una compra y verificación de pago.
                        </p>

                        <form action="{{ route('purchases.initiate', $document) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition">
                                🛒 Comprar Acceso
                            </button>
                        </form>

                        <p class="text-xs text-gray-500 text-center mt-4">
                            Precio: <strong>${{ number_format($document->price, 2) }}</strong>
                        </p>
                    @endif

                    <!-- Features -->
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h4 class="font-semibold text-gray-900 mb-4">✨ Incluye:</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center">
                                <span class="w-5 h-5 bg-indigo-600 text-white rounded-full flex items-center justify-center mr-3 text-xs">✓</span>
                                Acceso permanente
                            </li>
                            <li class="flex items-center">
                                <span class="w-5 h-5 bg-indigo-600 text-white rounded-full flex items-center justify-center mr-3 text-xs">✓</span>
                                Descarga PDF
                            </li>
                            <li class="flex items-center">
                                <span class="w-5 h-5 bg-indigo-600 text-white rounded-full flex items-center justify-center mr-3 text-xs">✓</span>
                                Actualizaciones futuras
                            </li>
                            <li class="flex items-center">
                                <span class="w-5 h-5 bg-indigo-600 text-white rounded-full flex items-center justify-center mr-3 text-xs">✓</span>
                                Soporte técnico
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
