@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900"> Panel de Administración</h1>
            <p class="text-lg text-gray-600 mt-2">Gestión de pagos, usuarios y auditoría</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex space-x-4 mb-8 border-b border-gray-200">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-3 border-b-2 border-indigo-600 text-indigo-600 font-semibold">
                 Dashboard
            </a>
            <a href="{{ route('admin.payments') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                 Pagos
            </a>
            <a href="{{ route('admin.users') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                 Usuarios
            </a>
            <a href="{{ route('admin.documents.index') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                 ISOs
            </a>
            <a href="{{ route('admin.access-logs') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                 Auditoría
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">👥 Usuarios Activos</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $activeUsers ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">👤</div>
                </div>
                <p class="text-sm text-gray-500 mt-4">{{ $totalUsers ?? 0 }} total registrados</p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">📚 Documentos Vendidos</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $documentsSold ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">📊</div>
                </div>
                <p class="text-sm text-gray-500 mt-4">{{ $totalDocuments ?? 0 }} documentos disponibles</p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">⏳ Pagos Pendientes</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingPayments ?? 0 }}</p>
                    </div>
                    <div class="text-4xl">⏳</div>
                </div>
                <a href="{{ route('admin.payments') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-semibold mt-4 inline-block">
                    Ver pagos →
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">💰 Ingresos Totales</p>
                        <p class="text-3xl font-bold text-green-600 mt-2">${{ number_format($totalRevenue ?? 0, 2) }}</p>
                    </div>
                    <div class="text-4xl">💵</div>
                </div>
                <p class="text-sm text-gray-500 mt-4">Pagos verificados</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Payments -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">💳 Últimos Pagos</h2>
                <div class="space-y-4">
                    @forelse($recentPayments ?? [] as $payment)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $payment->purchase->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $payment->purchase->document->code }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-900">${{ number_format($payment->purchase->amount, 2) }}</p>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                    @if($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($payment->status === 'verified') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $payment->status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-center py-4">No hay pagos recientes</p>
                    @endforelse
                </div>
                <a href="{{ route('admin.payments') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mt-6 inline-block">
                    Ver todos los pagos →
                </a>
            </div>

            <!-- Recent Users -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">👥 Últimos Usuarios</h2>
                <div class="space-y-4">
                    @forelse($recentUsers ?? [] as $user)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold 
                                    @if($user->is_active) text-green-600
                                    @else text-red-600
                                    @endif">
                                    @if($user->is_active) 
                                        ✅ Activo
                                    @else
                                        🔒 Inactivo
                                    @endif
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-center py-4">No hay usuarios recientes</p>
                    @endforelse
                </div>
                <a href="{{ route('admin.users') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold mt-6 inline-block">
                    Ver todos los usuarios →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
