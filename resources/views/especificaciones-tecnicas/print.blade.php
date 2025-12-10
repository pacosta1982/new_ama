<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especificaciones Técnicas - {{ $applicant->postulante_nombre }}</title>
    <style>
        @media print {
            @page {
                margin: 1cm;
            }
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: #fff;
        }

        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 10mm;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .header h2 {
            font-size: 14px;
            color: #333;
            font-weight: normal;
        }

        .info-section {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #f9f9f9;
        }

        .info-section h3 {
            font-size: 13px;
            margin-bottom: 8px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .info-row {
            display: flex;
            margin-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            width: 150px;
            flex-shrink: 0;
        }

        .info-value {
            flex: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background-color: #333;
            color: #fff;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            font-weight: bold;
            font-size: 11px;
        }

        table td {
            font-size: 11px;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tfoot {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        table tfoot td {
            border-top: 2px solid #333;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .price-positive {
            color: #d32f2f;
        }

        .price-negative {
            color: #388e3c;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .print-button:hover {
            background-color: #1976D2;
        }

        .observations {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }

        .observations h3 {
            font-size: 13px;
            margin-bottom: 10px;
        }

        .observation-item {
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }

        .observation-item:last-child {
            border-bottom: none;
        }

        .observation-rubro {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button no-print">Imprimir</button>

    <div class="container">
        <div class="header">
            <h1>ESPECIFICACIONES TÉCNICAS DE OBRA</h1>
            <h2>Ministerio de Urbanismo, Vivienda y Hábitat</h2>
        </div>

        <div class="info-section">
            <h3>Información del Beneficiario</h3>
            <div class="info-row">
                <span class="info-label">Nombre Completo:</span>
                <span class="info-value">{{ $applicant->postulante_nombre }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Cédula de Identidad:</span>
                <span class="info-value">{{ $applicant->postulante_ci }}</span>
            </div>
            @if($applicant->inmueble_direccion)
                <div class="info-row">
                    <span class="info-label">Dirección:</span>
                    <span class="info-value">{{ $applicant->inmueble_direccion }}</span>
                </div>
            @endif
            @if($applicant->inmueble_barrio)
                <div class="info-row">
                    <span class="info-label">Barrio:</span>
                    <span class="info-value">{{ $applicant->inmueble_barrio }}</span>
                </div>
            @endif
            @if($applicant->inmueble_municipio)
                <div class="info-row">
                    <span class="info-label">Municipio:</span>
                    <span class="info-value">{{ $applicant->inmueble_municipio }}</span>
                </div>
            @endif
        </div>

        @if($especificaciones->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 30%;">Rubro</th>
                        <th style="width: 15%;" class="text-center">Unidad</th>
                        <th style="width: 10%;" class="text-right">Cantidad</th>
                        <th style="width: 12%;" class="text-right">Precio Ref.</th>
                        <th style="width: 12%;" class="text-right">Precio Actual</th>
                        <th style="width: 16%;" class="text-right">Costo Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalGeneral = 0;
                        $counter = 1;
                    @endphp
                    @foreach ($especificaciones as $esp)
                        @php
                            $totalGeneral += $esp->costo_total;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $counter++ }}</td>
                            <td>{{ $esp->rubro->name }}</td>
                            <td class="text-center">{{ $esp->rubro->measurementUnit->name }} ({{ $esp->rubro->measurementUnit->symbol }})</td>
                            <td class="text-right">{{ number_format($esp->cantidad, 2) }}</td>
                            <td class="text-right">
                                {{ $esp->rubro->precio_unitario ? '₲ ' . number_format($esp->rubro->precio_unitario, 2) : '-' }}
                            </td>
                            <td class="text-right {{ $esp->diferencia_precio > 0 ? 'price-positive' : ($esp->diferencia_precio < 0 ? 'price-negative' : '') }}">
                                ₲ {{ number_format($esp->precio_actual, 2) }}
                                @if($esp->diferencia_precio !== null && $esp->diferencia_precio != 0)
                                    <br><small>({{ $esp->diferencia_precio > 0 ? '+' : '' }}{{ number_format($esp->porcentaje_diferencia, 1) }}%)</small>
                                @endif
                            </td>
                            <td class="text-right">₲ {{ number_format($esp->costo_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right">TOTAL GENERAL:</td>
                        <td class="text-right">₲ {{ number_format($totalGeneral, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            @php
                $especificacionesConObservaciones = $especificaciones->filter(fn($e) => $e->observaciones);
            @endphp

            @if($especificacionesConObservaciones->count() > 0)
                <div class="observations">
                    <h3>Observaciones</h3>
                    @foreach($especificacionesConObservaciones as $esp)
                        <div class="observation-item">
                            <div class="observation-rubro">{{ $esp->rubro->name }}:</div>
                            <div>{{ $esp->observaciones }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <div style="text-align: center; padding: 40px; border: 1px solid #ddd; background-color: #f9f9f9;">
                <p>No hay especificaciones técnicas registradas para este beneficiario.</p>
            </div>
        @endif

        <div class="footer">
            <p>Documento generado el {{ now()->format('d/m/Y H:i') }}</p>
            <p>Sistema de Gestión de Subsidios - Ministerio de Urbanismo, Vivienda y Hábitat</p>
        </div>
    </div>

    <script>
        // Auto-print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
