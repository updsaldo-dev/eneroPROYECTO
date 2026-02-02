@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Catalogo de ISO'S UPDS</h1>
            <p class="text-lg text-gray-600">Acceso a estándares y normas internacionales</p>
        </div>

        <!-- Search & Filter -->
        <div class="mb-8 bg-white rounded-lg shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">🔍 Buscar</label>
                    <input 
                        type="text" 
                        id="search" 
                        placeholder="Nombre, código..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📋 Categoría</label>
                    <select id="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Todas</option>
                        <option value="Seguridad">🔒 Seguridad</option>
                        <option value="Calidad">✅ Calidad</option>
                        <option value="Ambiente">🌍 Ambiente</option>
                        <option value="Ocupacional">👷 Ocupacional</option>
                        <option value="Energía">⚡ Energía</option>
                    </select>
                </div>
                
            </div>
        </div>

        <!-- Documents Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($documents as $document)
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                    <!-- Document Header -->
                    <div class="bg-gradient-to-r from-indigo-500 to-blue-500 p-4 text-white">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-semibold opacity-90">{{ $document->category }}</p>
                                <h3 class="text-lg font-bold">{{ $document->code }}</h3>
                            </div>
                            @if($user && $user->hasAccessToDocument($document->id))
                                <span class="bg-green-500 px-3 py-1 rounded-full text-sm font-semibold">✅ Acceso</span>
                            @else
                                <span class="bg-red-500 px-3 py-1 rounded-full text-sm font-semibold">🔒 Bloqueado</span>
                            @endif
                        </div>
                    </div>

                    <!-- Document Content -->
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $document->name }}</h4>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $document->description }}</p>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-4 mb-6 py-4 border-t border-b border-gray-200">
                            <div>
                                <p class="text-xs text-gray-500 uppercase">Versión</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $document->version }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase">Descargas</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $document->download_count }}</p>
                            </div>
                        </div>

                        <!-- Price & Action -->
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Precio acceso</p>
                                <p class="text-2xl font-bold text-indigo-600">${{ number_format($document->price, 2) }}</p>
                            </div>
                            @if($user && $user->hasAccessToDocument($document->id))
                                <a href="{{ route('documents.show', $document) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                                    📖 Ver
                                </a>
                            @else
                                <form action="{{ route('purchases.initiate', $document) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                                        🛒 Comprar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-xl text-gray-600">📭 No hay documentos disponibles</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    // Simple client-side filtering
    document.getElementById('search').addEventListener('keyup', filterDocuments);
    document.getElementById('category').addEventListener('change', filterDocuments);
    document.getElementById('priceRange').addEventListener('change', filterDocuments);

    function filterDocuments() {
        const search = document.getElementById('search').value.toLowerCase();
        const category = document.getElementById('category').value;
        const cards = document.querySelectorAll('[data-document]');

        cards.forEach(card => {
            const matches = 
                (card.textContent.toLowerCase().includes(search)) &&
                (!category || card.getAttribute('data-category') === category);
            
            card.style.display = matches ? 'block' : 'none';
        });
    }
</script>
@endsection
