@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-blue-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8">
        <!-- Logo -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-indigo-600">UPDS</h2>
            <p class="text-gray-600 mt-2">Sistema de Acceso a Documentos</p>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Iniciar Sesión</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-600 font-semibold">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Correo Electrónico
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    placeholder="ejemplo@correo.com"
                />
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Contraseña
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    placeholder="••••••••"
                />
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-2 focus:ring-indigo-500"
                />
                <label for="remember" class="ml-2 text-sm text-gray-600">
                    Recuérdame
                </label>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200"
            >
                Iniciar Sesión
            </button>
        </form>

        <!-- Register Link -->
        <p class="text-center text-gray-600 mt-6">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:text-indigo-700">
                Regístrate aquí
            </a>
        </p>

        <!-- Demo Info -->
        <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm text-blue-800 font-semibold mb-2">👤 Credenciales de Prueba:</p>
            <p class="text-sm text-blue-700 mb-1"><strong>Admin:</strong> admin@example.com</p>
            <p class="text-sm text-blue-700"><strong>Contraseña:</strong> password</p>
        </div>
    </div>
</div>
@endsection
