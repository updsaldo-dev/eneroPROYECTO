<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Acceso a Documentos Normativos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="text-2xl font-bold text-indigo-600">UPDS - Proyecto -> Aldo Ortiz</div>
                <div class="flex gap-4">
                    @if(auth()->check())
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button class="text-gray-700 hover:text-indigo-600">Cerrar sesión</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Registrarse</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl font-bold text-gray-900 mb-6">
                    Acceso Digital a Normas ISO y Estándares Internacionales
                </h1>
                <p class="text-xl text-gray-600 mb-8">
                    Obtén acceso instantáneo a documentos normativos verificados y actualizados.
                </p>
                @if(auth()->check())
                    <a href="{{ route('documents.index') }}" class="inline-block bg-indigo-600 text-white px-8 py-4 rounded-lg hover:bg-indigo-700 font-semibold">
                        Ver Catálogo
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-indigo-600 text-white px-8 py-4 rounded-lg hover:bg-indigo-700 font-semibold">
                        Comenzar Ahora
                    </a>
                @endif
            </div>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-4xl mb-4">🔒</div>
                    <h3 class="font-bold text-lg mb-2">Acceso Seguro</h3>
                    <p class="text-gray-600">Autenticación y control de accesos garantizados</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-4xl mb-4">📚</div>
                    <h3 class="font-bold text-lg mb-2">Documentos Actualizados</h3>
                    <p class="text-gray-600">Normas vigentes y certificadas</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-4xl mb-4">💳</div>
                    <h3 class="font-bold text-lg mb-2">Compra Individual</h3>
                    <p class="text-gray-600">O por paquetes según necesidad</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-4xl mb-4">⚡</div>
                    <h3 class="font-bold text-lg mb-2">Acceso Instantáneo</h3>
                    <p class="text-gray-600">Comienza a usar inmediatamente</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Catálogo Preview -->
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Documentos Disponibles</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($documents ?? [] as $doc)
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 hover:shadow-lg transition">
                        <h3 class="font-bold text-lg mb-2">{{ $doc->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ $doc->description }}</p>
                        <div class="flex justify-between items-center">
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded text-sm">
                                {{ $doc->category }}
                            </span>
                            <span class="font-bold text-indigo-600">${{ $doc->price }}</span>
                        </div>
                        <div class="mt-4 flex items-center">
                            🔒 <span class="ml-2 text-sm text-gray-600">Acceso restringido</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="font-bold mb-4">UPDS</h3>
                    <p class="text-gray-400">Sistema de acceso a documentos normativos</p>
                </div>
                <div>
                    <h3 class="font-bold mb-4">Enlaces</h3>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">Términos</a></li>
                        <li><a href="#" class="hover:text-white">Política de Privacidad</a></li>
                        <li><a href="#" class="hover:text-white">Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold mb-4">Contacto</h3>
                    <p class="text-gray-400">contacto@upds.com</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
            </div>
        </div>
    </footer>
</body>
</html>
