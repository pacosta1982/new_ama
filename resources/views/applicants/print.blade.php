<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Postulantes</title>
    <style>
        @media print {
            @page {
                size: landscape;
                margin: 1cm;
            }
            .no-print {
                display: none;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header .info {
            font-size: 10px;
            color: #666;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .print-button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .rank {
            text-align: center;
            font-weight: bold;
            color: #2563eb;
        }

        .score {
            text-align: center;
            font-weight: bold;
            color: #059669;
        }

        .no-score {
            text-align: center;
            color: #9ca3af;
            font-style: italic;
        }

        .estado {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button no-print">
        <svg style="display: inline-block; vertical-align: middle; width: 16px; height: 16px; margin-right: 5px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
        </svg>
        Imprimir
    </button>

    <div class="header">
        <h1>Lista de Postulantes - Subsidio de Vivienda</h1>
        <div class="info">
            <strong>Ordenado por:</strong>
            @if($sortBy === 'score')
                Puntaje ({{ $sortDirection === 'desc' ? 'Mayor a Menor' : 'Menor a Mayor' }})
            @else
                Fecha de Envío ({{ $sortDirection === 'desc' ? 'Más Reciente' : 'Más Antigua' }})
            @endif
            <br>
            <strong>Total de postulantes:</strong> {{ $applicants->count() }}
            <br>
            <strong>Generado:</strong> {{ $generatedAt->format('d/m/Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px;">#</th>
                <th style="width: 200px;">Nombre</th>
                <th style="width: 100px;">CI</th>
                <th style="width: 80px;">Edad</th>
                <th style="width: 120px;">Teléfono</th>
                <th style="width: 150px;">Municipio</th>
                <th style="width: 120px;">Estado</th>
                @if($sortBy === 'score')
                    <th style="width: 80px;">Puntaje</th>
                @endif
                <th style="width: 90px;">Fecha Envío</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applicants as $index => $applicant)
                <tr>
                    <td class="rank">{{ $index + 1 }}</td>
                    <td>{{ $applicant->postulante_nombre ?? 'N/A' }}</td>
                    <td>{{ $applicant->postulante_ci ?? '-' }}</td>
                    <td style="text-align: center;">{{ $applicant->postulante_edad ?? '-' }}</td>
                    <td>{{ $applicant->postulante_telefono ?? '-' }}</td>
                    <td>{{ $applicant->inmueble_municipio ?? '-' }}</td>
                    <td>
                        @if($applicant->estado)
                            <span class="estado" style="background-color: {{ $applicant->estado->color }}20; color: {{ $applicant->estado->color }};">
                                {{ $applicant->estado->nombre }}
                            </span>
                        @else
                            <span style="color: #9ca3af;">Sin estado</span>
                        @endif
                    </td>
                    @if($sortBy === 'score')
                        <td>
                            @if($applicant->score)
                                <span class="score">{{ number_format($applicant->score->puntaje_total, 2) }}</span>
                            @else
                                <span class="no-score">-</span>
                            @endif
                        </td>
                    @endif
                    <td style="text-align: center;">{{ $applicant->fecha_envio ? $applicant->fecha_envio->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $sortBy === 'score' ? '9' : '8' }}" style="text-align: center; padding: 20px; color: #9ca3af;">
                        No se encontraron postulantes.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Este documento es generado automáticamente por el Sistema de Gestión de Postulantes</p>
        <p>Para más información, contacte con el administrador del sistema</p>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); };
    </script>
</body>
</html>
