@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900">📋 Auditoría - Registros de Acceso</h1>
            <p class="text-lg text-gray-600 mt-2">Historial completo de acceso a documentos</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex space-x-4 mb-8 border-b border-gray-200">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.payments') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                💳 Pagos
            </a>
            <a href="{{ route('admin.users') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                👥 Usuarios
            </a>
            <a href="{{ route('admin.access-logs') }}" class="px-4 py-3 border-b-2 border-indigo-600 text-indigo-600 font-semibold">
                📋 Auditoría
            </a>
        </div>

        <!-- Access Logs Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Fecha/Hora</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Usuario</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Documento</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Acción</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">IP Address</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">User Agent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($logs as $log)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $log->user->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $log->document->code ?? 'N/A' }} - {{ $log->document->name ?? 'Eliminado' }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($log->action === 'download')
                                            bg-blue-100 text-blue-800
                                        @elseif($log->action === 'view')
                                            bg-green-100 text-green-800
                                        @else
                                            bg-gray-100 text-gray-800
                                        @endif
                                    ">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">
                                    {{ $log->ip_address }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <span class="truncate block" title="{{ $log->user_agent }}">
                                        {{ Str::limit($log->user_agent, 40) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No hay registros de acceso
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
