@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <a href="{{ route('documents.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold mb-4">
                ← Volver al catálogo
            </a>
            <h1 class="text-4xl font-bold text-gray-900">🛒 Completar Compra</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Step Indicator -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold">
                                ✓
                            </div>
                            <p class="text-sm font-semibold text-gray-900 mt-2">Documento</p>
                        </div>
                        <div class="flex-1 h-1 bg-indigo-600 mx-4 mt-5"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold">
                                ●
                            </div>
                            <p class="text-sm font-semibold text-gray-900 mt-2">Pago</p>
                        </div>
                        <div class="flex-1 h-1 bg-gray-300 mx-4 mt-5"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center font-bold">
                                ●
                            </div>
                            <p class="text-sm font-semibold text-gray-900 mt-2">Confirmación</p>
                        </div>
                    </div>
                </div>

                <!-- Document Summary -->
                <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">📋 Resumen del Documento</h2>
                    
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $document->name }}</h3>
                                <p class="text-gray-600 mt-1">{{ $document->code }} • Versión {{ $document->version }}</p>
                                <p class="text-gray-600 text-sm mt-2">{{ $document->description }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-bold text-indigo-600">${{ number_format($document->price, 2) }}</p>
                                <p class="text-sm text-gray-600 mt-1">Precio único de acceso</p>
                            </div>
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="font-semibold text-blue-900 mb-3">✨ Lo que incluye tu compra:</p>
                        <ul class="grid grid-cols-2 gap-3 text-sm text-blue-800">
                            <li class="flex items-center">
                                <span class="w-4 h-4 bg-blue-600 rounded-full mr-2"></span> Acceso permanente
                            </li>
                            <li class="flex items-center">
                                <span class="w-4 h-4 bg-blue-600 rounded-full mr-2"></span> Descarga PDF
                            </li>
                            <li class="flex items-center">
                                <span class="w-4 h-4 bg-blue-600 rounded-full mr-2"></span> Actualizaciones
                            </li>
                            <li class="flex items-center">
                                <span class="w-4 h-4 bg-blue-600 rounded-full mr-2"></span> Soporte técnico
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">💳 Instrucciones de Pago</h2>
                    
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                        <p class="text-yellow-800 font-semibold">⚠️ Método de Pago</p>
                        <p class="text-yellow-700 text-sm mt-1">
                            Realiza la transferencia y escanea el comprobante QR para continuar.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <p class="font-semibold text-gray-900 mb-2">1️⃣ Datos Bancarios</p>
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <p class="text-gray-600">Banco</p>
                                        <p class="font-semibold text-gray-900">Banco Ejemplo</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600">Cuenta</p>
                                        <p class="font-semibold text-gray-900">123456789</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600">Titular</p>
                                        <p class="font-semibold text-gray-900">UPDS</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600">CUIT</p>
                                        <p class="font-semibold text-gray-900">30-12345678-9</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-900 mb-2">2️⃣ Código QR de Compra</p>
                            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 flex flex-col items-center justify-center">
                                <div class="bg-white p-4 rounded-lg border border-gray-300">
                                    <img src="{{ asset('images/qr-bnb.png') }}" alt="QR BNB" class="w-64 h-64 object-contain">
                                </div>
                                <p class="text-sm text-gray-600 mt-4 text-center">
                                    Código único: <span class="font-mono font-semibold">{{ substr(md5($purchase->id . $purchase->amount), 0, 12) }}</span>
                                </p>
                                <p class="text-xs text-gray-500 mt-2 text-center">
                                    Monto: ${{ number_format($purchase->amount, 2) }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-900 mb-2">3️⃣ Realiza la Transferencia</p>
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <p class="text-gray-600 mb-2">Monto a transferir:</p>
                                <p class="text-2xl font-bold text-indigo-600 mb-4">${{ number_format($document->price, 2) }}</p>
                                <p class="text-sm text-gray-600">
                                    Asegúrate de incluir el monto exacto. El pago será verificado por nuestro equipo.
                                </p>
                            </div>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-900 mb-2">4️⃣ Carga el Comprobante</p>
                            <p class="text-gray-600 text-sm mb-4">
                                Sube una foto clara del comprobante de pago (puede ser captura de pantalla o foto del comprobante bancario).
                            </p>
                            
                            <form id="receiptForm" class="space-y-4">
                                @csrf
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition">
                                    <input 
                                        type="file" 
                                        name="receipt" 
                                        id="receipt"
                                        accept="image/*,.pdf"
                                        class="hidden"
                                        required
                                    />
                                    <label for="receipt" class="cursor-pointer">
                                        <p class="text-5xl mb-2">📷</p>
                                        <p class="font-semibold text-gray-900">Sube tu comprobante</p>
                                        <p class="text-sm text-gray-600 mt-1">o haz clic para seleccionar</p>
                                        <p class="text-xs text-gray-500 mt-2">(JPG, PNG, PDF - máx 5MB)</p>
                                    </label>
                                </div>
                                <div id="fileInfo" class="hidden bg-green-50 border border-green-200 rounded-lg p-3">
                                    <p id="fileName" class="text-green-800 font-semibold"></p>
                                </div>

                                <!-- Preview de comprobante -->
                                <div id="receiptPreview" class="hidden bg-gray-100 p-4 rounded-lg">
                                    <p class="text-sm font-semibold text-gray-700 mb-3">Vista previa del comprobante:</p>
                                    <img id="previewImage" src="" alt="Preview" class="max-w-full h-auto rounded border border-gray-300">
                                </div>

                                <div class="flex gap-3">
                                    <button 
                                        type="submit" 
                                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition"
                                    >
                                        📤 Enviar Comprobante
                                    </button>
                                </div>
                            </form>

                            <!-- Estado de verificación -->
                            @if($purchase->payment)
                                <div class="mt-6 p-4 rounded-lg" id="verificationStatus">
                                    @if($purchase->payment->status === 'pending_verification')
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                            <p class="text-yellow-800 font-semibold">⏳ Esperando verificación</p>
                                            <p class="text-yellow-700 text-sm mt-1">Tu comprobante está en revisión. Por favor, espera a que nuestro equipo lo verifique.</p>
                                        </div>
                                    @elseif($purchase->payment->status === 'verified')
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                            <p class="text-green-800 font-semibold">✅ Comprobante Verificado</p>
                                            <p class="text-green-700 text-sm mt-1">¡Pago confirmado! Ya tienes acceso al documento.</p>
                                        </div>
                                    @elseif($purchase->payment->status === 'rejected')
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                            <p class="text-red-800 font-semibold">❌ Comprobante Rechazado</p>
                                            <p class="text-red-700 text-sm mt-1">{{ $purchase->payment->rejection_reason ?? 'Por favor, carga un nuevo comprobante.' }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">📊 Resumen de Orden</h3>

                    <div class="space-y-4 mb-6 pb-6 border-b border-gray-200">
                        <div class="flex justify-between">
                            <p class="text-gray-600">Documento</p>
                            <p class="font-semibold text-gray-900">{{ $document->code }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-600">Subtotal</p>
                            <p class="font-semibold text-gray-900">${{ number_format($document->price, 2) }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-600">Impuestos</p>
                            <p class="font-semibold text-gray-900">$0.00</p>
                        </div>
                    </div>

                    <div class="flex justify-between mb-6">
                        <p class="text-lg font-bold text-gray-900">Total</p>
                        <p class="text-2xl font-bold text-indigo-600">${{ number_format($document->price, 2) }}</p>
                    </div>

                    <!-- Security Info -->
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="font-semibold text-blue-900 text-sm mb-2">🔒 Seguridad de tu pago</p>
                        <ul class="text-xs text-blue-800 space-y-1">
                            <li>✓ Conexión HTTPS encriptada</li>
                            <li>✓ Datos protegidos</li>
                            <li>✓ Verificación manual de pagos</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const receiptInput = document.getElementById('receipt');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const receiptPreview = document.getElementById('receiptPreview');
    const previewImage = document.getElementById('previewImage');
    const receiptForm = document.getElementById('receiptForm');

    // Mostrar vista previa cuando se selecciona un archivo
    receiptInput.addEventListener('change', function(e) {
        if (this.files.length > 0) {
            const file = this.files[0];
            fileName.textContent = '✓ ' + file.name;
            fileInfo.classList.remove('hidden');

            // Mostrar preview si es imagen
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    receiptPreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                receiptPreview.classList.add('hidden');
            }
        }
    });

    // Enviar comprobante
    document.getElementById('receiptForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const purchaseId = '{{ $purchase->id ?? "" }}';

        if (!purchaseId) {
            alert('Error: Compra no encontrada');
            return;
        }

        try {
            const response = await fetch(`/purchases/${purchaseId}/upload-receipt`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            });

            if (response.ok) {
                alert('✅ Comprobante enviado correctamente.\n\nEspera a que el administrador lo verifique.');
                // Recargar para mostrar estado actualizado
                setTimeout(() => {
                    window.location.href = '/purchases/{{ $purchase->id }}';
                }, 2000);
            } else {
                alert('❌ Error al subir el comprobante');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Error en la solicitud');
        }
    });
</script>
@endsection
