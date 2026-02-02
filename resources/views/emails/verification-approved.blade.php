<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento Verificado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 20px;
        }
        .success-badge {
            display: inline-block;
            background-color: #4caf50;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .document-info {
            background-color: #f9f9f9;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .document-info p {
            margin: 8px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #764ba2;
        }
        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ ¡Tu Documento ha sido Verificado!</h1>
        </div>

        <div class="content">
            <div class="success-badge">Verificación Aprobada</div>

            <p>Hola <strong>{{ $purchase->user->name }}</strong>,</p>

            <p>Nos complace informarte que tu comprobante de pago ha sido verificado y aprobado correctamente.</p>

            <div class="document-info">
                <p><strong>📄 Documento:</strong> {{ $documentName }}</p>
                <p><strong>💰 Monto:</strong> ${{ number_format($purchase->amount, 2) }}</p>
                <p><strong>📅 Fecha:</strong> {{ $purchase->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>✓ Verificado:</strong> {{ now()->format('d/m/Y H:i') }}</p>
            </div>

            <p>Ya puedes acceder a tu documento en la plataforma. Haz clic en el botón de abajo para ver los detalles:</p>

            <center>
                <a href="{{ $documentUrl }}" class="btn">Ver Documento</a>
            </center>

            <p>El documento está disponible en formato PDF y Word en tu área de descargas.</p>

            <p><strong>¿Preguntas?</strong></p>
            <p>Si tienes cualquier duda o problema, no dudes en contactarnos respondiendo a este correo.</p>

            <p>Saludos,<br>
            <strong>Sistema UPDS</strong></p>
        </div>

        <div class="footer">
            <p>&copy; 2026 UPDS - Sistema de Acceso a Documentos Normativos</p>
            <p>Este es un correo automático, por favor no respondas directamente.</p>
        </div>
    </div>
</body>
</html>
