@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900">💳 Verificación de Pagos</h1>
            <p class="text-lg text-gray-600 mt-2">Revisa y verifica comprobantes de pago</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex space-x-4 mb-8 border-b border-gray-200">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.payments') }}" class="px-4 py-3 border-b-2 border-indigo-600 text-indigo-600 font-semibold">
                💳 Pagos
            </a>
            <a href="{{ route('admin.users') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                👥 Usuarios
            </a>
            <a href="{{ route('admin.access-logs') }}" class="px-4 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">
                📋 Auditoría
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="flex space-x-4 mb-8">
            <button onclick="filterPayments('all')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold">
                📋 Todos ({{ $allPayments ?? 0 }})
            </button>
            <button onclick="filterPayments('pending_verification')" class="px-4 py-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 rounded-lg font-semibold">
                ⏳ Pendientes ({{ $pendingCount ?? 0 }})
            </button>
            <button onclick="filterPayments('verified')" class="px-4 py-2 bg-green-100 hover:bg-green-200 text-green-800 rounded-lg font-semibold">
                ✅ Verificados ({{ $verifiedCount ?? 0 }})
            </button>
            <button onclick="filterPayments('rejected')" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-800 rounded-lg font-semibold">
                ❌ Rechazados ({{ $rejectedCount ?? 0 }})
            </button>
        </div>

        <!-- Payments Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Usuario</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Documento</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Monto</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Estado</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Fecha</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($payments ?? [] as $payment)
                            <tr class="hover:bg-gray-50 transition payment-row" data-status="{{ $payment->status }}">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $payment->purchase->user->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $payment->purchase->user->email }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $payment->purchase->document->code }}</p>
                                        <p class="text-sm text-gray-600">{{ $payment->purchase->document->name }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-indigo-600">${{ number_format($payment->purchase->amount, 2) }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold
                                        @if($payment->status === 'pending_verification') bg-yellow-100 text-yellow-800
                                        @elseif($payment->status === 'verified') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        @if($payment->status === 'pending_verification')
                                            ⏳ Pendiente
                                        @elseif($payment->status === 'verified')
                                            ✅ Verificado
                                        @else
                                            ❌ Rechazado
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $payment->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($payment->status === 'pending_verification')
                                        <button 
                                            onclick="openPaymentModal({{ $payment->id }}, '{{ $payment->purchase->user->name }}', '{{ $payment->purchase->document->code }}', '{{ $payment->purchase->document->name }}', {{ $payment->purchase->amount }}, '{{ $payment->created_at->format('d/m/Y H:i') }}')"
                                            class="text-indigo-600 hover:text-indigo-700 font-semibold">
                                            👁️ Ver Comprobante
                                        </button>
                                    @else
                                        <p class="text-gray-500 text-sm">Procesado</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-600">
                                    📭 No hay pagos para mostrar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Close Button -->
        <div class="flex justify-between items-center p-6 border-b border-gray-200 sticky top-0 bg-white">
            <h2 class="text-2xl font-bold text-gray-900">📸 Comprobante de Pago</h2>
            <button onclick="closePaymentModal()" class="text-gray-600 hover:text-gray-900">
                ✕
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6">
            <!-- Payment Info -->
            <div class="mb-6 pb-6 border-b border-gray-200">
                <div id="paymentInfo" class="grid grid-cols-2 gap-4">
                    <!-- Loaded dynamically -->
                </div>
            </div>

            <!-- Receipt Image -->
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Imagen del Comprobante</h3>
                <div id="receiptImage" class="bg-gray-100 rounded-lg p-4 text-center">
                    <!-- Loaded dynamically -->
                </div>
            </div>

            <!-- Decision Buttons -->
            <div class="grid grid-cols-2 gap-4">
                <form method="POST" id="verifyForm" class="inline">
                    @csrf
                    <button 
                        type="submit"
                        onclick="submitVerification(event, 'verify')"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition"
                    >
                        ✅ Verificar Pago
                    </button>
                </form>
                <form method="POST" id="rejectForm" class="inline">
                    @csrf
                    <button 
                        type="submit"
                        onclick="submitVerification(event, 'reject')"
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition"
                    >
                        ❌ Rechazar
                    </button>
                </form>
            </div>

            <!-- Notes -->
            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-900 mb-2">📝 Notas (opcional)</label>
                <textarea 
                    id="verificationNotes" 
                    placeholder="Notas sobre la verificación..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                    rows="3"
                ></textarea>
            </div>
        </div>
    </div>
</div>

<script>
    let currentPaymentId = null;

    function openPaymentModal(paymentId, userName, documentCode, documentName, amount, dateCreated) {
        currentPaymentId = paymentId;
        
        document.getElementById('paymentInfo').innerHTML = `
            <div>
                <p class="text-gray-600 text-sm font-semibold">Usuario</p>
                <p class="font-semibold text-gray-900">${userName}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Documento</p>
                <p class="font-semibold text-gray-900">${documentCode}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Descripción</p>
                <p class="font-semibold text-gray-900">${documentName}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Monto</p>
                <p class="font-bold text-indigo-600">$${parseFloat(amount).toFixed(2)}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Fecha Solicitud</p>
                <p class="font-semibold text-gray-900">${dateCreated}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Estado</p>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">⏳ Pendiente de Verificación</span>
            </div>
        `;
        
        // Cargar comprobante usando AJAX
        fetch(`/api/payment/${paymentId}/receipt`)
            .then(response => response.json())
            .then(data => {
                if (data.receipt_path) {
                    document.getElementById('receiptImage').innerHTML = `
                        <img src="${data.receipt_path}" alt="Comprobante" class="w-full rounded-lg max-h-96 object-contain">
                        <p class="text-sm text-gray-600 mt-2">Comprobante subido</p>
                    `;
                } else {
                    document.getElementById('receiptImage').innerHTML = `
                        <div class="py-8 text-gray-500">
                            <p>📄 No hay comprobante disponible</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('receiptImage').innerHTML = `
                    <div class="py-8 text-gray-500">
                        <p>⚠️ No se pudo cargar el comprobante</p>
                    </div>
                `;
            });
        
        document.getElementById('paymentModal').classList.remove('hidden');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
        currentPaymentId = null;
    }

    function submitVerification(event, action) {
        event.preventDefault();
        const notes = document.getElementById('verificationNotes').value;
        let url = `/admin/payments/${currentPaymentId}/${action === 'verify' ? 'verify' : 'reject'}`;
        let formData = new FormData();
        const tokenInput = document.querySelector('input[name="_token"]');
        const token = tokenInput ? tokenInput.value : document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!token) {
            alert('❌ CSRF token no encontrado. Recarga la página e inténtalo de nuevo.');
            return;
        }
        formData.append('_token', token);
        if (notes) formData.append('notes', notes);

        fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async response => {
            if (response.ok) {
                alert(`✅ Pago ${action === 'verify' ? 'verificado' : 'rechazado'} exitosamente`);
                location.reload();
                return;
            }
            // Try to extract error message
            let text = await response.text();
            try {
                const json = JSON.parse(text);
                alert('❌ Error: ' + (json.message || JSON.stringify(json)));
            } catch (e) {
                alert('❌ Error del servidor: ' + response.status + '\n' + text);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Error de red al procesar la solicitud');
        });
    }

    function filterPayments(status) {
        const rows = document.querySelectorAll('.payment-row');
        rows.forEach(row => {
            if (status === 'all' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Close modal on outside click
    document.getElementById('paymentModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePaymentModal();
    });
</script>
@endsection
