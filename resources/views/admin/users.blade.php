@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900">👥 Gestión de Usuarios</h1>
            <p class="text-lg text-gray-600 mt-2">Administra y controla los usuarios del sistema</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex space-x-4 mb-8 border-b border-gray-200">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.payments') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                💳 Pagos
            </a>
            <a href="{{ route('admin.users') }}" class="px-4 py-3 border-b-2 border-indigo-600 text-indigo-600 font-semibold">
                👥 Usuarios
            </a>
            <a href="{{ route('admin.access-logs') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                📋 Auditoría
            </a>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Nombre</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Rol</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Estado</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->id }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($user->isAdmin())
                                            bg-red-100 text-red-800
                                        @else
                                            bg-blue-100 text-blue-800
                                        @endif
                                    ">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($user->is_active)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            ✅ Activo
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                            ❌ Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($user->is_active)
                                        <form action="{{ route('admin.users.deactivate', $user) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-xs" onclick="return confirm('¿Desactivar usuario?')">
                                                🔒 Desactivar
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.reactivate', $user) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-800 font-semibold text-xs" onclick="return confirm('¿Reactivar usuario?')">
                                                🔓 Reactivar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No hay usuarios registrados
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
