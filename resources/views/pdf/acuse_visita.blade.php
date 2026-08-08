<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acuse de Visita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }
        .section {
            margin-bottom: 15px;
        }
        .label {
            font-weight: bold;
        }
        .firma-container {
            margin-top: 40px;
            text-align: center;
        }
        .firma-img {
            max-width: 250px;
            max-height: 100px;
            border-bottom: 1px solid #000;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">ACUSE DE VISITA EN CAMPO</h1>
        <p>Solvenza - Gestión de Cobranza</p>
    </div>

    <div class="section">
        <p><span class="label">Fecha y Hora:</span> {{ now()->format('d/m/Y H:i:s') }}</p>
        <p><span class="label">ID Visita:</span> #{{ $visita->ID_Visita }}</p>
        <p><span class="label">ID Cuenta:</span> #{{ $cuenta->ID_Cuenta ?? 'N/A' }}</p>
        <p><span class="label">Saldo Actual:</span> ${{ number_format($cuenta->Saldo_Actual ?? 0, 2) }}</p>
        
        @if(($montoDescuento ?? 0) > 0)
            <p><span class="label">Monto Descuento (Quita):</span> ${{ number_format($montoDescuento, 2) }}</p>
        @endif

        <p><span class="label">Observaciones:</span> {{ $visita->Observaciones }}</p>
    </div>

    @if(!empty($firmaBase64))
    <div class="firma-container">
        <p><span class="label">Firma de conformidad del deudor:</span></p>
        <br>
        <img src="{{ $firmaBase64 }}" class="firma-img" alt="Firma Digital">
    </div>
    @endif

</body>
</html>